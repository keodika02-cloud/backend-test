@extends('admin.layout')

@section('title', 'Edit Style: ' . $style->code)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('styles.index') }}" class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Style</h1>
                <div class="flex items-center gap-2 text-sm text-slate-500 font-mono mt-1">
                    <span class="px-2 py-0.5 bg-slate-100 rounded border border-slate-200">{{ $style->code }}</span>
                </div>
            </div>
        </div>
        <button type="button" id="btn-save" class="px-6 py-2.5 bg-slate-900 text-white font-bold rounded-xl shadow-lg shadow-slate-500/20 hover:bg-slate-800 transition-all active:scale-95 flex items-center gap-2">
            <i class="fas fa-save"></i> Save Changes
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- LEFT: Visual Controls -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Typography -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 relative group">
                <div class="absolute top-4 right-4 text-slate-300"><i class="fas fa-font"></i></div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4">Typography</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Font Size</label>
                        <select id="ctrl-text-size" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 transition-colors">
                            <option value="">Default</option>
                            <option value="text-xs">XS (Tiny)</option>
                            <option value="text-sm">SM (Small)</option>
                            <option value="text-base">Base (Normal)</option>
                            <option value="text-lg">LG (Large)</option>
                            <option value="text-xl">XL (Extra Large)</option>
                            <option value="text-2xl">2XL (Huge)</option>
                            <option value="text-3xl">3XL (Display)</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Font Weight</label>
                        <select id="ctrl-font-weight" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 transition-colors">
                            <option value="">Default</option>
                            <option value="font-light">Light</option>
                            <option value="font-normal">Normal</option>
                            <option value="font-medium">Medium</option>
                            <option value="font-semibold">Semibold</option>
                            <option value="font-bold">Bold</option>
                        </select>
                    </div>
                    <div>
                         <label class="text-xs font-semibold text-slate-500 mb-1 block">Text Color</label>
                         <div class="flex flex-wrap gap-2" id="palette-text">
                             <!-- Computed by JS -->
                         </div>
                    </div>
                    <div>
                         <label class="text-xs font-semibold text-slate-500 mb-1 block">Alignment</label>
                         <div class="flex bg-slate-50 rounded-lg p-1 border border-slate-200">
                             <button type="button" onclick="setAlign('text-left')" class="flex-1 py-1 rounded text-slate-500 hover:bg-white hover:shadow-sm" title="Left"><i class="fas fa-align-left"></i></button>
                             <button type="button" onclick="setAlign('text-center')" class="flex-1 py-1 rounded text-slate-500 hover:bg-white hover:shadow-sm" title="Center"><i class="fas fa-align-center"></i></button>
                             <button type="button" onclick="setAlign('text-right')" class="flex-1 py-1 rounded text-slate-500 hover:bg-white hover:shadow-sm" title="Right"><i class="fas fa-align-right"></i></button>
                         </div>
                    </div>
                </div>
            </div>

            <!-- Appearance (Background & Radius) -->
             <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 relative group">
                <div class="absolute top-4 right-4 text-slate-300"><i class="fas fa-fill-drip"></i></div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4">Appearance</h3>
                <div class="space-y-4">
                    <div>
                         <label class="text-xs font-semibold text-slate-500 mb-2 block">Background Color</label>
                         <div class="flex flex-wrap gap-2" id="palette-bg">
                             <!-- Computed by JS -->
                         </div>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                             <label class="text-xs font-semibold text-slate-500 mb-1 block">Rounded (Radius)</label>
                             <input type="range" id="ctrl-rounded" min="0" max="5" step="1" class="w-full h-2 bg-slate-100 rounded-lg appearance-none cursor-pointer">
                             <div class="flex justify-between text-[10px] text-slate-400 font-mono mt-1"><span>None</span><span>Full</span></div>
                        </div>
                        <div>
                             <label class="text-xs font-semibold text-slate-500 mb-1 block">Shadow</label>
                             <select id="ctrl-shadow" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 transition-colors">
                                <option value="">None</option>
                                <option value="shadow-sm">Small</option>
                                <option value="shadow">Medium</option>
                                <option value="shadow-lg">Large</option>
                                <option value="shadow-xl">Extra Large</option>
                             </select>
                        </div>
                    </div>
                </div>
            </div>

             <!-- Spacing -->
             <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 relative group">
                <div class="absolute top-4 right-4 text-slate-300"><i class="fas fa-arrows-alt"></i></div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4">Spacing</h3>
                <div class="grid grid-cols-2 gap-4">
                     <div>
                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Padding (Inner)</label>
                        <select id="ctrl-padding" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 transition-colors">
                            <option value="">0</option>
                            <option value="p-2">Small (2)</option>
                            <option value="p-4">Medium (4)</option>
                            <option value="p-6">Large (6)</option>
                            <option value="p-8">Extra (8)</option>
                            <option value="px-4 py-2">Button (px-4 py-2)</option>
                        </select>
                    </div>
                </div>
             </div>

        </div>

        <!-- RIGHT: Preview & Output -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Sticky Preview -->
            <div class="sticky top-6 space-y-6">
                <!-- Preview Card -->
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-8 flex items-center justify-center min-h-[300px] relative overflow-hidden">
                    <div class="absolute top-3 left-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Live Preview</div>
                    
                    <!-- THE PREVIEW ELEMENT -->
                    <div id="preview-box" class="transition-all duration-300 transform">
                        Sample Content
                    </div>

                </div>

                <!-- Code Output -->
                <div class="bg-slate-900 rounded-2xl p-6 shadow-xl relative overflow-hidden">
                    <div class="flex justify-between items-center mb-3">
                        <label class="text-xs font-bold text-blue-400 uppercase tracking-wider">Generated Tailwind CSS</label>
                        <span class="text-[10px] text-slate-500 bg-slate-800 px-2 py-0.5 rounded">Auto-generated</span>
                    </div>
                    <textarea id="output-classes" class="w-full h-24 bg-slate-800 text-green-400 font-mono text-xs p-3 rounded-lg border border-slate-700 focus:border-blue-500 outline-none resize-none mb-2" readonly></textarea>
                     <div class="text-[10px] text-slate-500">
                        * This code is saved to your database and served to the app.
                    </div>
                </div>
                 
                  <!-- Legacy JSON (Hidden) -->
                 <form id="main-form" action="{{ route('styles.update', $style->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('PUT')
                    <textarea name="properties" id="json-input"></textarea>
                </form>

            </div>
        </div>

    </div>
</div>

<script>
    // --- 1. STATE & CONFIG ---
    let currentClasses = new Set();
    const colors = ['slate', 'red', 'orange', 'emerald', 'blue', 'indigo', 'purple', 'pink'];
    const shades = ['50', '100', '200', '500', '600', '800', '900'];
    
    // Parse Initial Data
    const initialProps = @json($style->properties);
    const initialStyleStr = (typeof initialProps === 'string' ? JSON.parse(initialProps) : initialProps).style || '';
    
    // --- 2. BUILDERS ---
    
    function buildPalette(type) { // type = 'text' or 'bg'
        const container = document.getElementById(type === 'text' ? 'palette-text' : 'palette-bg');
        container.innerHTML = '';
        
        // Transparent / None
        const none = document.createElement('button');
        none.className = 'w-6 h-6 rounded-full border border-slate-200 bg-white relative hover:scale-110 transition-transform';
        none.title = 'None';
        none.onclick = () => setClassGroup(type, '');
        none.innerHTML = '<div class="absolute inset-0 m-auto w-full h-[1px] bg-red-400 -rotate-45"></div>';
        container.appendChild(none);

        colors.forEach(c => {
            const shade = (type === 'bg' ? '100' : '600'); // Default shades
            const shadeDark = (type === 'bg' ? '500' : '800');
            
            const btn = document.createElement('button');
            const className = `${type}-${c}-${shade}`;
            btn.className = `w-6 h-6 rounded-full ${type === 'bg' ? 'bg-'+c+'-500' : 'bg-'+c+'-500'} border-2 border-white shadow-sm hover:scale-110 transition-transform ring-1 ring-transparent hover:ring-${c}-300`;
            btn.style.backgroundColor = getComputedStyle(document.documentElement).getPropertyValue(`--color-${c}-500`); 
            // Tailwind colors in JS verify is hard without map. Just use class logic.
            
            btn.onclick = () => {
                // Remove existing of same group
                currentClasses.forEach(cl => { if(cl.startsWith(type+'-')) currentClasses.delete(cl); });
                currentClasses.add(type + '-' + c + '-' + (type==='bg' ? '100' : '600')); // Simple Logic
                
                // For sophisticated users, we might need shade picker. For now Fixed.
                update();
            }
            container.appendChild(btn);
        });
    }

    // --- 3. LOGIC ---
    
    function setClassGroup(prefix, value) {
        // Remove all classes starting with prefix
        const toRemove = [];
        currentClasses.forEach(c => {
            if(c.startsWith(prefix)) toRemove.push(c);
        });
        toRemove.forEach(c => currentClasses.delete(c));
        
        if(value) currentClasses.add(value);
        update();
    }
    
    function setAlign(val) {
        ['text-left', 'text-center', 'text-right'].forEach(c => currentClasses.delete(c));
        if(val) currentClasses.add(val);
        update();
    }

    function update() {
        const clsArr = Array.from(currentClasses);
        const str = clsArr.join(' ');
        
        // Update Preview
        const p = document.getElementById('preview-box');
        p.className = 'transition-all duration-300 transform ' + str;
        
        // Update Output
        document.getElementById('output-classes').value = str;
        
        // Update Hidden JSON
        const json = { style: str };
        document.getElementById('json-input').value = JSON.stringify(json);
    }
    
    // --- 4. INIT ---
    // Load initial classes
    initialStyleStr.split(' ').forEach(c => {
         if(c.trim()) currentClasses.add(c.trim());
    });
    
    // Init Visual Controls (naive 2-way binding for select boxes)
    const selects = {
        'ctrl-text-size': ['text-xs', 'text-sm', 'text-base', 'text-lg', 'text-xl', 'text-2xl', 'text-3xl'],
        'ctrl-font-weight': ['font-light', 'font-normal', 'font-medium', 'font-semibold', 'font-bold'],
        'ctrl-shadow': ['shadow-sm', 'shadow', 'shadow-lg', 'shadow-xl'],
        'ctrl-padding': ['p-2', 'p-4', 'p-6', 'p-8', 'px-4 py-2']
    };
    
    Object.keys(selects).forEach(id => {
        const el = document.getElementById(id);
        el.addEventListener('change', (e) => {
            selects[id].forEach(c => currentClasses.delete(c)); // clear group
            const v = e.target.value;
            // Handle split values (px-4 py-2)
            if(v.includes(' ')) {
                 v.split(' ').forEach(sub => currentClasses.add(sub));
            } else if(v) {
                currentClasses.add(v);
            }
            update();
        });
    });

    document.getElementById('ctrl-rounded').addEventListener('input', (e) => {
        ['rounded', 'rounded-lg', 'rounded-xl', 'rounded-2xl', 'rounded-full'].forEach(c => currentClasses.delete(c));
        const map = ['','rounded','rounded-lg','rounded-xl','rounded-2xl','rounded-full'];
        if(map[e.target.value]) currentClasses.add(map[e.target.value]);
        update();
    });

    document.getElementById('btn-save').addEventListener('click', () => {
        document.getElementById('main-form').submit();
    });

    buildPalette('text');
    buildPalette('bg');
    update();

</script>
@endsection
