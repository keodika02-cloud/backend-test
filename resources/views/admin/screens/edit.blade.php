@extends('admin.layout')

@section('title', 'Edit Screen: ' . $screen->title)

@section('content')
<!-- Load SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<div class="max-w-[1600px] mx-auto h-[calc(100vh-100px)] flex flex-col">
    
    <!-- 1. Header Toolbar -->
    <div class="flex items-center justify-between mb-4 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center gap-4">
            <a href="{{ route('screens.index') }}" class="w-10 h-10 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-500 hover:text-blue-600 hover:border-blue-200 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $screen->title }}</h1>
                <div class="flex items-center gap-2 text-xs text-slate-400 font-mono">
                    <span class="px-2 py-0.5 bg-slate-100 rounded">{{ $screen->code }}</span>
                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded uppercase font-bold text-[10px] tracking-wider">{{ $screen->status ?? 'DRAFT' }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
             <div class="flex bg-slate-100 rounded-lg p-1">
                <button onclick="setSimulatorParams('light')" class="px-3 py-1.5 rounded text-xs font-bold text-slate-600 hover:bg-white hover:shadow-sm transition-all" id="btn-mode-light"><i class="fas fa-sun mr-1"></i> Light</button>
                <button onclick="setSimulatorParams('dark')" class="px-3 py-1.5 rounded text-xs font-bold text-slate-500 hover:bg-white hover:shadow-sm transition-all" id="btn-mode-dark"><i class="fas fa-moon mr-1"></i> Dark</button>
            </div>
            
            <div class="h-6 w-px bg-slate-200 mx-2"></div>
            
            <!-- Settings Button -->
            <button onclick="openSettingsModal()" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition-colors" title="Cài đặt màn hình (Header/Footer)">
                <i class="fas fa-cog"></i>
            </button>

            <!-- Activate Button -->
            <form id="publish-form" action="{{ route('screens.publish', $screen->id) }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="target_code" id="publish-target">
            </form>
            <button onclick="deployScreen()" class="px-3 py-2.5 bg-purple-600 text-white font-bold rounded-xl shadow-lg shadow-purple-500/20 hover:bg-purple-700 transition-all active:scale-95 flex items-center gap-2 text-xs">
                <i class="fas fa-rocket"></i> Activate
            </button>

            <form id="main-form" action="{{ route('screens.update', $screen->id) }}" method="POST">
                @csrf
                <button type="submit" class="hidden"></button> <!-- Prevent enter key submit -->
                @method('PUT')
                <textarea name="layout_config" id="layout-json" class="hidden"></textarea>
                <!-- Metadata Input -->
                <textarea name="metadata" id="metadata-json" class="hidden">{{ json_encode($screen->metadata ?? []) }}</textarea>
                
                <button type="button" onclick="saveLayout()" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all active:scale-95 flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Screen
                </button>
            </form>
        </div>
    </div>

    <!-- Settings Modal -->
    <div id="settings-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-2xl w-96 p-6 shadow-2xl transform transition-all scale-95 opacity-0" id="settings-modal-content">
            <h3 class="font-bold text-lg mb-4">Cài đặt Màn hình</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Tiêu đề Header</label>
                    <input type="text" id="meta-title" class="w-full p-2 border border-slate-200 rounded-lg text-sm" placeholder="Mặc định: {{ $screen->title }}">
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-slate-700">Hiện Header</label>
                    <input type="checkbox" id="meta-header-show" class="w-5 h-5 text-blue-600 rounded">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Màu nền Header</label>
                    <div class="flex gap-2">
                        <input type="color" id="meta-header-bg" class="h-8 w-14 rounded cursor-pointer border-0 p-0">
                        <input type="text" id="meta-header-bg-text" class="flex-1 p-2 border border-slate-200 rounded-lg text-xs font-mono uppercase" placeholder="#FFFFFF">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Màu chữ Header</label>
                    <div class="flex gap-2">
                        <input type="color" id="meta-header-text" class="h-8 w-14 rounded cursor-pointer border-0 p-0">
                        <input type="text" id="meta-header-text-input" class="flex-1 p-2 border border-slate-200 rounded-lg text-xs font-mono uppercase" placeholder="#000000">
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button onclick="closeSettingsModal()" class="px-4 py-2 text-slate-500 font-bold text-sm hover:bg-slate-100 rounded-lg">Hủy</button>
                <button onclick="saveSettingsModal()" class="px-4 py-2 bg-blue-600 text-white font-bold text-sm rounded-lg hover:bg-blue-700">Lưu Cài đặt</button>
            </div>
        </div>
    </div>

    <script>
        // Metadata State
        let screenMeta = {!! json_encode($screen->metadata ?? ['header'=>['show'=>true, 'bg'=>'#ffffff', 'color'=>'#000000']]) !!};
        if(!screenMeta.header) screenMeta.header = {show: true, bg: '#ffffff', color: '#000000'};

        function openSettingsModal() {
            const modal = document.getElementById('settings-modal');
            const content = document.getElementById('settings-modal-content');
            
            // Allow display:flex to apply first
            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);

            // Populate fields
            document.getElementById('meta-title').value = screenMeta.title || '';
            document.getElementById('meta-header-show').checked = screenMeta.header.show !== false;
            document.getElementById('meta-header-bg').value = screenMeta.header.bg || '#ffffff';
            document.getElementById('meta-header-bg-text').value = screenMeta.header.bg || '#ffffff';
            document.getElementById('meta-header-text').value = screenMeta.header.color || '#000000';
            document.getElementById('meta-header-text-input').value = screenMeta.header.color || '#000000';
        }

        function closeSettingsModal() {
            const modal = document.getElementById('settings-modal');
            const content = document.getElementById('settings-modal-content');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }

        function saveSettingsModal() {
            screenMeta.title = document.getElementById('meta-title').value;
            screenMeta.header.show = document.getElementById('meta-header-show').checked;
            screenMeta.header.bg = document.getElementById('meta-header-bg-text').value;
            screenMeta.header.color = document.getElementById('meta-header-text-input').value;
            
            // Update hidden input
            document.getElementById('metadata-json').value = JSON.stringify(screenMeta);
            
            closeSettingsModal();
            // Optional: Update Simulator Header if we had one
        }

        // Sync Color Inputs
        ['meta-header-bg', 'meta-header-text'].forEach(id => {
            document.getElementById(id).addEventListener('input', (e) => {
                let textId = id.includes('bg') ? 'meta-header-bg-text' : 'meta-header-text-input';
                document.getElementById(textId).value = e.target.value;
            });
        });

        function deployScreen() {
            const currentCode = "{{ $screen->code }}";
            const target = prompt("Nhập mã màn hình muốn kích hoạt (ví dụ 'home' để thay thế màn hình chính):", currentCode);
            if(target) {
                if(confirm(`Bạn có chắc muốn kích hoạt màn hình này thành '${target}'? Màn hình '${target}' cũ (nếu có) sẽ được sao lưu.`)) {
                    document.getElementById('publish-target').value = target;
                    document.getElementById('publish-form').submit();
                }
            }
        }
    </script>

    <!-- 2. Main Workspace -->
    <div class="flex-1 grid grid-cols-12 gap-6 overflow-hidden">
        
        <!-- LEFT: Component Library & Tree -->
        <div class="col-span-3 flex flex-col gap-6 overflow-hidden">
            
            <!-- Library -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col h-1/2 overflow-hidden">
                <div class="p-4 border-b border-slate-100 font-bold text-slate-700 text-sm uppercase tracking-wider bg-slate-50 flex justify-between items-center">
                    <span><i class="fas fa-shapes mr-2"></i> Toolbox</span>
                    <button onclick="toggleHelp()" class="text-blue-500 hover:text-blue-700 text-xs font-bold"><i class="fas fa-question-circle"></i> Help</button>
                </div>
                <div class="p-4 grid grid-cols-1 gap-3 overflow-y-auto">
                    <!-- Container Block -->
                    <button onclick="addNode('CONTAINER')" class="flex items-center gap-4 p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group text-left relative">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-blue-500 shadow-sm">
                            <i class="fas fa-box text-lg"></i>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-slate-700 group-hover:text-blue-700">Container</span>
                            <span class="block text-[10px] text-slate-500 leading-tight mt-0.5 help-text">
                                A vertical wrapper. Use this to group elements or add padding/margins.
                            </span>
                        </div>
                    </button>

                    <!-- Row Block -->
                    <button onclick="addNode('ROW')" class="flex items-center gap-4 p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group text-left">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-blue-500 shadow-sm">
                            <i class="fas fa-columns text-lg"></i>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-slate-700 group-hover:text-blue-700">Row</span>
                            <span class="block text-[10px] text-slate-500 leading-tight mt-0.5 help-text">
                                Horizontal layout. Arranges items side-by-side (left to right).
                            </span>
                        </div>
                    </button>

                    <!-- Text Block -->
                    <button onclick="addNode('TEXT')" class="flex items-center gap-4 p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group text-left">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-blue-500 shadow-sm">
                            <i class="fas fa-font text-lg"></i>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-slate-700 group-hover:text-blue-700">Text</span>
                            <span class="block text-[10px] text-slate-500 leading-tight mt-0.5 help-text">
                                Simple text label. Supports typography styles and alignment.
                            </span>
                        </div>
                    </button>

                    <!-- Button Block -->
                    <button onclick="addNode('BUTTON')" class="flex items-center gap-4 p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group text-left">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-blue-500 shadow-sm">
                            <i class="far fa-square text-lg"></i>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-slate-700 group-hover:text-blue-700">Button</span>
                            <span class="block text-[10px] text-slate-500 leading-tight mt-0.5 help-text">
                                Touchable action. Can trigger Navigation or API calls.
                            </span>
                        </div>
                    </button>
                    
                     <!-- Image Block (New) -->
                    <button onclick="addNode('IMAGE')" class="flex items-center gap-4 p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group text-left">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-blue-500 shadow-sm">
                            <i class="far fa-image text-lg"></i>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-slate-700 group-hover:text-blue-700">Image</span>
                            <span class="block text-[10px] text-slate-500 leading-tight mt-0.5 help-text">
                                Display an image from a URL.
                            </span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Tree View -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col h-1/2 overflow-hidden">
                <div class="p-4 border-b border-slate-100 font-bold text-slate-700 text-sm uppercase tracking-wider bg-slate-50 flex justify-between items-center">
                    <span><i class="fas fa-layer-group mr-2"></i> Layers</span>
                    <button onclick="refreshTree()" class="text-slate-400 hover:text-blue-600"><i class="fas fa-sync-alt"></i></button>
                </div>
                <div id="tree-root" class="flex-1 overflow-y-auto p-2 space-y-1">
                    <!-- JS Rendered -->
                </div>
            </div>

        </div>

        <!-- CENTER: Mobile Simulator (Live Preview) -->
        <div class="col-span-6 flex flex-col items-center justify-center bg-slate-100 rounded-3xl border border-slate-200 shadow-inner relative overflow-hidden pattern-dots">
            
            <!-- Phone Frame -->
            <div class="relative w-[375px] h-[812px] bg-white rounded-[40px] shadow-2xl border-[8px] border-slate-900 overflow-hidden transform scale-90 origin-center transition-all duration-500" id="simulator-frame">
                
                <!-- Notch -->
                <div class="absolute top-0 left-0 right-0 h-8 bg-slate-900 z-50 flex justify-center rounded-b-xl w-32 mx-auto"></div>

                <!-- Status Bar Mock -->
                <div class="h-10 w-full bg-white flex justify-between items-end px-6 pb-2 text-[10px] font-bold text-slate-900 select-none z-40 relative">
                    <span>9:41</span>
                    <div class="flex gap-1">
                        <i class="fas fa-signal"></i>
                        <i class="fas fa-wifi"></i>
                        <i class="fas fa-battery-full"></i>
                    </div>
                </div>

                <!-- Canvas Content -->
                <div id="simulator-content" class="h-full w-full overflow-y-auto bg-slate-50 pb-20 scrollbar-hide">
                    <!-- DYNAMIC CONTENT HERE -->
                </div>

                <!-- Home Indicator -->
                 <div class="absolute bottom-1 left-0 right-0 flex justify-center pb-2 pointer-events-none">
                    <div class="w-32 h-1 bg-slate-900/20 rounded-full"></div>
                </div>

            </div>

        </div>

        <!-- RIGHT: Inspector (Properties) -->
        <div class="col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
            <div class="p-4 border-b border-slate-100 font-bold text-slate-700 text-sm uppercase tracking-wider bg-slate-50">
                <i class="fas fa-sliders-h mr-2"></i> Properties
            </div>
            <div id="inspector-content" class="p-6 flex-1 overflow-y-auto">
                 <div class="text-center text-slate-400 mt-20">
                    <i class="fas fa-mouse-pointer text-4xl mb-4 opacity-30"></i>
                    <p>Select a component layer to edit.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .pattern-dots { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 20px 20px; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .drag-ghost { opacity: 0.4; background: #e2e8f0; border: 2px dashed #94a3b8; }
    .drag-chosen { background: #f1f5f9; }
</style>

<script>
    // --- 1. STATE (Prompt 6: Flat List Model) ---
    // rootLayout is now an ARRAY of blocks.
    let rootLayout = @json(isset($screen) && $screen->layout_config ? $screen->layout_config : []);
    
    // Normalize: if it was object (old version), wrap in array or take children
    if(!Array.isArray(rootLayout)) {
        if(rootLayout.children) rootLayout = rootLayout.children;
        else rootLayout = [rootLayout]; 
    }
    // If empty/invalid after normalization
    if(!Array.isArray(rootLayout)) rootLayout = [];

    let selectedIndex = null; // Single index for flat list
    let simulatorMode = 'light';
    
    // Data Sources
    const appStyles = @json($styles);
    const appActions = @json($actions);

    // --- 2. LOGIC: List & Selection ---

    function getSelectedBlock() {
        if(selectedIndex === null) return null;
        return rootLayout[selectedIndex];
    }

    function selectBlock(index) {
        selectedIndex = index;
        renderList();
        renderInspector();
    }
    
    // --- 3. LIST RENDER (Prompt 6: To-do List Style) ---
    
    function renderList() {
        const container = document.getElementById('tree-root');
        container.innerHTML = '';
        
        // Init Sortable on the Root Container
        // Ensure we only init once or destroy previous? 
        // Simple way: re-create container content.
        
        const listContainer = document.createElement('div');
        listContainer.className = 'space-y-2';
        
        rootLayout.forEach((block, index) => {
            const el = createBlockItem(block, index);
            listContainer.appendChild(el);
        });
        
        container.appendChild(listContainer);
        
        // Sortable
        new Sortable(listContainer, {
            animation: 150,
            ghostClass: 'drag-ghost',
            onEnd: function(evt) {
                // Array Move
                const item = rootLayout.splice(evt.oldIndex, 1)[0];
                rootLayout.splice(evt.newIndex, 0, item);
                
                // Update selection index if needed
                if(selectedIndex === evt.oldIndex) selectedIndex = evt.newIndex;
                else if(selectedIndex > evt.oldIndex && selectedIndex <= evt.newIndex) selectedIndex--;
                else if(selectedIndex < evt.oldIndex && selectedIndex >= evt.newIndex) selectedIndex++;
                
                renderList();
                renderSimulator();
            }
        });
    }
    
    function createBlockItem(block, index) {
        const isSelected = index === selectedIndex;
        
        const row = document.createElement('div');
        row.className = `flex items-center gap-3 p-3 rounded-lg cursor-pointer border transition-all ${isSelected ? 'bg-blue-50 border-blue-200 shadow-sm' : 'bg-white border-slate-100 hover:border-blue-100 hover:bg-slate-50'}`;
        row.onclick = () => selectBlock(index);
        
        // Icon based on type
        let iconName = 'fa-cube';
        let colorClass = 'text-slate-400';
        
        if(block.type === 'CONTAINER') { iconName = 'fa-box'; colorClass = 'text-orange-400'; }
        if(block.type === 'ROW') { iconName = 'fa-columns'; colorClass = 'text-indigo-400'; }
        if(block.type === 'TEXT') { iconName = 'fa-font'; colorClass = 'text-green-500'; }
        if(block.type === 'BUTTON') { iconName = 'fa-square'; colorClass = 'text-blue-500'; }
        if(block.type === 'IMAGE') { iconName = 'fa-image'; colorClass = 'text-purple-500'; }
        
        row.innerHTML = `
            <div class="w-8 h-8 rounded bg-slate-100 flex items-center justify-center ${colorClass} bg-opacity-20">
                <i class="fas ${iconName}"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-bold text-slate-700 truncate">${block.type}</div>
                <div class="text-xs text-slate-400 truncate">${block.value || 'No content'}</div>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="removeBlock(${index}, event)" class="w-6 h-6 rounded flex items-center justify-center text-slate-300 hover:text-red-500 hover:bg-red-50 transition-colors">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </div>
        `;
        
        // Add group class for hover effect
        row.classList.add('group');
        
        return row;
    }

    function refreshTree() {
        renderList();
    }
    
    // --- 4. SIMULATOR (Flat Loop) ---
    
    function renderSimulator() {
        const stage = document.getElementById('simulator-content');
        stage.innerHTML = '';
        stage.className = `h-full w-full overflow-y-auto pb-20 scrollbar-hide ${simulatorMode === 'dark' ? 'bg-slate-900 text-white' : 'bg-slate-50 text-slate-800'}`;
        
        // Loop through flat list
        rootLayout.forEach(block => {
            stage.appendChild(buildDom(block));
        });
    }
    
    function buildDom(node) {
        const el = document.createElement('div');
        
        // 1. Base Classes
        let classes = []; 
        
        // 2. Hydrate Style
        if(node.style_code && appStyles[node.style_code]) {
            try {
                const s = JSON.parse(appStyles[node.style_code]);
                if(s.style) classes.push(s.style);
            } catch(e) {}
        }
        
        // 3. Hydrate Action
        if(node.action_code && appActions[node.action_code]) {
            try {
                let a = appActions[node.action_code];
                if(typeof a === 'string') a = JSON.parse(a);
                
                el.dataset.actionType = a.type || 'UNKNOWN';
                el.dataset.actionTarget = a.target || '';
                classes.push('cursor-pointer hover:opacity-80 active:scale-95 transition-transform');
                el.title = `Action: ${a.type}`;
            } catch(e) {}
        }
        
        // 4. Content Logic
        // Even though list is flat, a block might be a "Container" with children logic internally?
        // For Prompt 6 "Block Library", we treat them as atomic or simplistically.
        // Let's assume standard rendering.
        
        if(node.type === 'ROW') classes.push('flex flex-row gap-2 items-center');
        else if(node.type === 'COLUMN') classes.push('flex flex-col gap-2');
        
        if(node.type === 'TEXT') {
            el.innerText = node.value || 'Text Block';
        } else if(node.type === 'BUTTON') {
             const btn = document.createElement('button');
             btn.innerText = node.value || 'Button';
             // If block has wrapper style, apply to el. But button needs its own style usually.
             // For simplicity, append btn to el or just make el the button.
             // Making el the wrapper and text inside.
             el.innerText = node.value || 'Button';
             classes.push('text-center font-bold'); // Default basics
        } else {
             // Container/Row placeholders
             if((!node.children || node.children.length===0) && !node.value) {
                 el.classList.add('min-h-[50px]', 'border-2', 'border-dashed', 'border-slate-300', 'flex', 'items-center', 'justify-center', 'text-slate-300', 'text-xs');
                 el.innerText = node.type;
             }
        }

        // Apply
        el.className = classes.join(' ');
        
        // --- INLINE STYLES (Custom Design) ---
        if(node.custom_style) {
            Object.assign(el.style, node.custom_style);
        }

        // Recursion for children? Prompt 6 says "Flat List" but "Blocks". 
        // If a block has children, we render them. But UI only manages Top Level.
        // So we support children rendering, but we don't expose UI to edit them deeply (unless we add 'Edit Block' modal later).
        if(node.children && Array.isArray(node.children)) {
            node.children.forEach(c => el.appendChild(buildDom(c)));
        }
        
        return el;
    }
    
    function setSimulatorParams(mode) {
        simulatorMode = mode;
        renderSimulator();
    }

    // --- 5. INSPECTOR ---
    
    function renderInspector() {
        const container = document.getElementById('inspector-content');
        const node = getSelectedBlock();
        
        if(!node) {
             container.innerHTML = '<p class="text-slate-400 text-center mt-10">Select a block to edit</p>';
             return;
        }

        container.innerHTML = `
            <div class="space-y-6">
                <!-- Header -->
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">
                        <i class="fas fa-cube"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Block Properties</div>
                        <div class="font-bold text-slate-800">${node.type}</div>
                    </div>
                </div>

                <!-- Fields -->
                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-500 uppercase">Block Type</label>
                        <select onchange="updateBlockProp('type', this.value)" class="w-full p-2.5 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:bg-white transition-colors">
                            <option value="CONTAINER" ${node.type==='CONTAINER'?'selected':''}>Container (Box)</option>
                            <option value="ROW" ${node.type==='ROW'?'selected':''}>Row (Horizontal)</option>
                            <option value="TEXT" ${node.type==='TEXT'?'selected':''}>Text Label</option>
                            <option value="BUTTON" ${node.type==='BUTTON'?'selected':''}>Action Button</option>
                            <option value="IMAGE" ${node.type==='IMAGE'?'selected':''}>Image</option>
                        </select>
                    </div>
                    
                    ${(node.type === 'TEXT' || node.type === 'BUTTON') ? `
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-500 uppercase">Content Text</label>
                        <textarea oninput="updateBlockProp('value', this.value)" rows="3" class="w-full p-3 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none">${node.value || ''}</textarea>
                    </div>
                    ` : ''}

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-500 uppercase flex justify-between">
                            <span>Visual Style</span>
                            <a href="{{ route('styles.index') }}" target="_blank" class="text-blue-500 hover:text-blue-700">Edit Styles <i class="fas fa-external-link-alt ml-1"></i></a>
                        </label>
                        <select onchange="updateBlockProp('style_code', this.value)" class="w-full p-2.5 border border-slate-200 rounded-lg text-sm bg-white font-mono text-xs text-blue-600">
                            <option value="">-- No Style --</option>
                            ${Object.keys($styles).map(code => 
                                `<option value="${code}" ${node.style_code==='${code}'?'selected':''}>${code}</option>`
                            ).join('')}
                        </select>
                    </div>
                    
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-500 uppercase">Click Action</label>
                        <select onchange="updateBlockProp('action_code', this.value)" class="w-full p-2.5 border border-slate-200 rounded-lg text-sm bg-white font-mono text-xs text-purple-600">
                            <option value="">-- No Action --</option>
                             ${Object.keys($actions).map(code => 
                                `<option value="${code}" ${node.action_code==='${code}'?'selected':''}>${$actions[code]}</option>`
                            ).join('')}
                        </select>
                <!-- Inline Style Customization -->
                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <label class="text-xs font-bold text-slate-500 uppercase block mb-3">Custom Design (Inline)</label>
                        
                        <!-- Colors -->
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <label class="text-[10px] text-slate-400 block mb-1">Text Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" onchange="updateBlockStyle('color', this.value)" value="${node.custom_style?.color || '#000000'}" class="h-8 w-8 rounded border border-slate-200 cursor-pointer">
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 block mb-1">Background</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" onchange="updateBlockStyle('backgroundColor', this.value)" value="${node.custom_style?.backgroundColor || '#ffffff'}" class="h-8 w-8 rounded border border-slate-200 cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <!-- Spacing -->
                         <div class="mb-3">
                            <label class="text-[10px] text-slate-400 block mb-1">Padding (px): <span id="lbl-pad">${node.custom_style?.padding || '0'}</span></label>
                            <input type="range" min="0" max="50" value="${parseInt(node.custom_style?.padding || 0)}" class="w-full" oninput="updateBlockStyle('padding', this.value + 'px'); document.getElementById('lbl-pad').innerText = this.value">
                        </div>
                        
                        <!-- Radius -->
                         <div class="mb-3">
                            <label class="text-[10px] text-slate-400 block mb-1">Radius (px): <span id="lbl-rad">${node.custom_style?.borderRadius || '0'}</span></label>
                            <input type="range" min="0" max="30" value="${parseInt(node.custom_style?.borderRadius || 0)}" class="w-full" oninput="updateBlockStyle('borderRadius', this.value + 'px'); document.getElementById('lbl-rad').innerText = this.value">
                        </div>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-slate-100">
                    <button onclick="removeBlock(${selectedIndex}, event)" class="w-full py-2 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors">
                        <i class="fas fa-trash-alt mr-2"></i> Delete Block
                    </button>
                </div>
            </div>
        `;
    }

    function updateBlockStyle(prop, val) {
        if(selectedIndex === null) return;
        if(!rootLayout[selectedIndex].custom_style) rootLayout[selectedIndex].custom_style = {};
        rootLayout[selectedIndex].custom_style[prop] = val;
        renderSimulator();
    }

    function updateBlockProp(key, val) {
        if(selectedIndex === null) return;
        rootLayout[selectedIndex][key] = val;
        renderList();     // Update icon/text in list
        renderSimulator(); // Update preview
    }

    // --- 6. ACTIONS ---
    
    window.addNode = function(type) {
        // Always add to end of Root Array
        const newBlock = { 
            type: type, 
            style_code: '', 
            value: type === 'TEXT' ? 'New Text' : (type === 'BUTTON' ? 'Click Me' : ''),
            children: [] 
        };
        rootLayout.push(newBlock);
        
        // Auto select new block
        selectedIndex = rootLayout.length - 1;
        renderList();
        renderSimulator();
        renderInspector();
    };

    window.removeBlock = function(index, e) {
        if(e) e.stopPropagation();
        if(confirm('Delete this block?')) {
            rootLayout.splice(index, 1);
            selectedIndex = null;
            renderList();
            renderSimulator();
            renderInspector();
        }
    };
    
    window.saveLayout = function() {
        document.getElementById('layout-json').value = JSON.stringify(rootLayout);
        document.getElementById('main-form').submit();
    }

    // --- HELP GUIDE ---
    function toggleHelp() {
        const els = document.querySelectorAll('.help-text');
        els.forEach(el => {
            el.classList.toggle('hidden');
        });
    }

    // INIT
    renderList();
    renderSimulator();
    // Initially hide help text
    toggleHelp();

</script>
<style>
    .help-text { display: block; }
    .help-text.hidden { display: none; }
</style>
@endsection
