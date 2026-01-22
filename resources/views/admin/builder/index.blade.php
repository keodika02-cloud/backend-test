@extends('admin.layout')

@section('title', 'Page Builder: ' . $screen->code)

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Sticky Header -->
<div class="sticky top-16 z-30 bg-white/80 backdrop-blur border-b border-slate-200 -mx-6 px-6 py-3 mb-6 flex justify-between items-center transition-all shadow-sm" id="builder-header">
    <div class="flex items-center gap-3">
        <a href="{{ route('screens.index') }}" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="font-bold text-slate-800 leading-tight">Layout Builder</h1>
            <p class="text-xs text-slate-500">Editing <span class="font-mono font-medium text-blue-600">{{ $screen->code }}</span></p>
        </div>
    </div>
    
    <div class="flex items-center gap-3">
        <button onclick="resetLayout()" class="px-3 py-2 text-xs font-medium text-slate-500 hover:text-red-600 transition-colors">
            <i class="fas fa-trash-alt mr-1"></i> Clear All
        </button>
        <span id="save-status" class="text-xs font-medium text-emerald-600 transition-opacity opacity-0 flex items-center gap-1">
            <i class="fas fa-check-circle"></i> Saved
        </span>
        <button id="btn-save" class="px-5 py-2 rounded-xl bg-slate-900 text-white font-medium shadow-lg shadow-slate-500/20 hover:bg-slate-800 transition-all flex items-center gap-2">
            <i class="fas fa-save"></i> Save Layout
        </button>
    </div>
</div>

<div class="grid grid-cols-12 gap-6 h-[calc(100vh-140px)]">
    
    <!-- LEFT: TOOLBOX (Library) -->
    <div class="col-span-3 h-full flex flex-col bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 font-semibold text-slate-700 text-sm flex justify-between items-center">
            <span><i class="fas fa-cubes mr-2 text-slate-400"></i> Components</span>
            <span class="text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">Drag & Drop</span>
        </div>
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            
            @php
                $grouped = $components ?? collect();
                $sections = [
                    'header' => ['label' => 'Headers', 'icon' => 'fa-heading', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100'],
                    'body' => ['label' => 'Body Modules', 'icon' => 'fa-layer-group', 'color' => 'text-orange-600', 'bg' => 'bg-orange-100'],
                    'footer' => ['label' => 'Footers', 'icon' => 'fa-shoe-prints', 'color' => 'text-purple-600', 'bg' => 'bg-purple-100'],
                ];
            @endphp

            @foreach($sections as $type => $meta)
            @if(isset($grouped[$type]))
            <div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 mt-2">{{ $meta['label'] }}</div>
                <div class="space-y-2">
                    @foreach($grouped[$type] as $comp)
                    <button onclick="addModule({{ $comp->id }})" class="w-full text-left px-3 py-2 rounded-lg border border-slate-100 bg-white hover:border-blue-300 hover:bg-blue-50 transition-all flex items-center gap-3 group">
                        <div class="w-8 h-8 rounded {{ $meta['bg'] }} {{ $meta['color'] }} flex items-center justify-center"><i class="fas {{ $meta['icon'] }}"></i></div>
                        <div>
                            <div class="text-xs font-bold text-slate-700">{{ $comp->name }}</div>
                            <div class="text-[10px] text-slate-400">
                                @if($comp->data_source) <span class="text-emerald-600"><i class="fas fa-database"></i> {{ $comp->data_source }}</span>
                                @else Static Content @endif
                            </div>
                        </div>
                        <i class="fas fa-plus ml-auto text-slate-300 group-hover:text-blue-500"></i>
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
            @endforeach

            @if($grouped->isEmpty())
                <div class="text-center py-8 text-slate-400">
                    <p class="text-xs">No components found.</p>
                    <a href="{{ route('components.create') }}" class="text-xs text-blue-600 hover:underline">Create one now</a>
                </div>
            @endif

        </div>
    </div>

    <!-- CENTER: CANVAS -->
    <div class="col-span-5 h-full flex flex-col bg-slate-50/50 rounded-2xl border-2 border-dashed border-slate-300 relative">
        <div class="p-4 bg-white/80 backdrop-blur border-b border-slate-200 flex justify-between items-center rounded-t-2xl">
            <span class="font-bold text-slate-800 text-sm">Layout Assembly</span>
            <span class="text-xs text-slate-500">Header &bull; Body &bull; Footer</span>
        </div>
        
        <div id="canvas-area" class="flex-1 overflow-y-auto p-4 space-y-4">
            <!-- Dynamic Content -->
        </div>
    </div>

    <!-- RIGHT: PREVIEW -->
    <div class="col-span-4 h-full flex flex-col items-center justify-center">
        <div class="phone-frame bg-white border-[12px] border-slate-900 rounded-[50px] shadow-2xl h-[700px] w-[350px] overflow-hidden relative shadow-slate-400/50">
             <!-- Notch -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-8 bg-black rounded-b-2xl z-20 flex justify-center items-center"></div>
            <!-- Content -->
            <div id="preview-container" class="w-full h-full overflow-y-auto bg-white pt-10 scrollbar-hide flex flex-col">
                <!-- Live Preview -->
            </div>
            <!-- Home Indicator -->
            <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-32 h-1 bg-black/20 rounded-full z-20"></div>
        </div>
        <div class="mt-4 text-xs font-medium text-slate-400">Live Simulation</div>
    </div>
</div>

<!-- Config Modal (Same as before) -->
<div id="config-modal" class="fixed inset-0 z-50 hidden transition-opacity opacity-0 pointer-events-none" style="transition: opacity 0.2s;">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeConfig()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl shadow-2xl w-96 p-6 scale-95 transition-transform duration-200" id="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-slate-800">Edit Component</h3>
            <button onclick="closeConfig()" class="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-500"><i class="fas fa-times"></i></button>
        </div>
        
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Style Token</label>
                <select id="modal-style" class="w-full p-3 rounded-lg border border-slate-200 bg-slate-50 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">
                    <option value="">-- Use Default --</option>
                    @foreach($styles as $code => $json)
                        <option value="STYLE:{{$code}}">{{$code}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-3">
             <button onclick="closeConfig()" class="px-4 py-2 text-slate-600 font-medium hover:bg-slate-50 rounded-lg">Cancel</button>
            <button onclick="saveConfig()" class="px-6 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800 font-medium shadow-lg shadow-slate-500/30">Save</button>
        </div>
    </div>
</div>

<script>
    // --- DATABASE ---
    const styleDB = @json($styles);
    const componentDB = @json($components->flatten()->keyBy('id'));

    // --- INITIAL STATE ---
    let layoutState = @json(is_string($screen->layout) ? json_decode($screen->layout) : $screen->layout);
    if (!layoutState || typeof layoutState !== 'object') layoutState = {};
    if (!layoutState.header) layoutState.header = null;
    if (!layoutState.body) layoutState.body = { components: [] };
    if (!layoutState.footer) layoutState.footer = null;

    // --- RENDERERS ---
    function renderCanvas() {
        const c = document.getElementById('canvas-area');
        c.innerHTML = '';
        
        // 1. Header Zone
        const hZone = document.createElement('div');
        hZone.className = 'border-2 border-dashed border-slate-200 rounded-xl p-2 min-h-[60px] flex flex-col justify-center items-center bg-white mb-4 relative group';
        if (layoutState.header) {
            hZone.className = 'rounded-xl shadow-sm border border-slate-200 bg-white p-4 relative group hover:border-blue-400 transition-all';
             const compName = layoutState.header._name || 'Header Component'; // Use saved name or fallback
            hZone.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center"><i class="fas fa-heading"></i></div>
                    <div><div class="font-bold text-slate-800 text-sm">${compName}</div><div class="text-xs text-slate-500">Fixed Top</div></div>
                </div>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button onclick="openConfig('header')" class="p-2 text-slate-400 hover:text-blue-600"><i class="fas fa-cog"></i></button>
                    <button onclick="removeModule('header')" class="p-2 text-slate-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                </div>
            `;
        } else {
             hZone.innerHTML = `<span class="text-xs font-semibold text-slate-400 uppercase">Header Zone (Empty)</span>`;
        }
        c.appendChild(hZone);

        // 2. Body Zone
        const bZone = document.createElement('div');
        bZone.className = 'flex-1 space-y-3';
        if (layoutState.body.components.length === 0) {
             bZone.innerHTML = `<div class="border-2 border-dashed border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-slate-400">
                <i class="fas fa-plus-circle text-2xl mb-2"></i>
                <span class="text-sm">Add Body Modules</span>
             </div>`;
        } else {
            layoutState.body.components.forEach((comp, idx) => {
                let label = comp._name || comp.type || 'Component';
                let icon = 'fa-cube';
                let color = 'bg-white'; // default
                if(comp.type === 'list') { icon = 'fa-database'; color = 'bg-emerald-50 border-emerald-200'; }

                const el = document.createElement('div');
                el.className = `p-4 rounded-xl border ${color === 'bg-white' ? 'border-slate-200' : color} ${color} hover:border-blue-400 transition-all shadow-sm relative group flex items-center gap-3`;
                el.innerHTML = `
                    <div class="w-8 h-8 rounded bg-slate-100 flex items-center justify-center text-slate-500"><i class="fas ${icon}"></i></div>
                    <span class="font-semibold text-sm text-slate-700">${label}</span>
                    <div class="ml-auto flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                         <button onclick="openConfig('body', ${idx})" class="p-2 text-slate-400 hover:text-blue-600"><i class="fas fa-cog"></i></button>
                         <button onclick="removeModule('body', ${idx})" class="p-2 text-slate-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                    </div>
                `;
                bZone.appendChild(el);
            });
        }
        c.appendChild(bZone);

         // 3. Footer Zone
        const fZone = document.createElement('div');
        fZone.className = 'border-2 border-dashed border-slate-200 rounded-xl p-2 min-h-[60px] flex flex-col justify-center items-center bg-white mt-4 relative group';
        if (layoutState.footer) {
            fZone.className = 'rounded-xl shadow-sm border border-slate-200 bg-white p-4 relative group hover:border-purple-400 transition-all mt-4';
            const compName = layoutState.footer._name || 'Footer Component';
            fZone.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center"><i class="fas fa-shoe-prints"></i></div>
                    <div><div class="font-bold text-slate-800 text-sm">${compName}</div><div class="text-xs text-slate-500">Fixed Bottom</div></div>
                </div>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button onclick="openConfig('footer')" class="p-2 text-slate-400 hover:text-blue-600"><i class="fas fa-cog"></i></button>
                    <button onclick="removeModule('footer')" class="p-2 text-slate-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                </div>
            `;
        } else {
             fZone.innerHTML = `<span class="text-xs font-semibold text-slate-400 uppercase">Footer Zone (Empty)</span>`;
        }
        c.appendChild(fZone);
    }

    // --- LOGIC (CRUD Based) ---
    window.addModule = function(compId) {
        const comp = componentDB[compId];
        if(!comp) return alert('Component not found!');

        const instance = JSON.parse(JSON.stringify(comp.layout_json || {})); // Deep clone
        // Mixin metadata
        instance._name = comp.name;
        instance._db_id = comp.id; 
        if(comp.style_token) instance.style = comp.style_token; // Default style
        if(comp.data_source) instance.dataSource = comp.data_source;
        if(comp.type === 'list') instance.type = 'list'; // Ensure type match

        if (comp.type === 'header') {
            layoutState.header = instance;
        } else if (comp.type === 'footer') {
            layoutState.footer = instance;
        } else {
             layoutState.body.components.push(instance);
        }
        renderCanvas(); renderPreview();
    };

    window.removeModule = function(zone, idx) {
        if (zone === 'header') layoutState.header = null;
        else if (zone === 'footer') layoutState.footer = null;
        else if (zone === 'body') layoutState.body.components.splice(idx, 1);
        renderCanvas(); renderPreview();
    };
    
    window.resetLayout = function() {
        if(confirm('Clear entire layout?')) {
            layoutState = { header: null, body: { components: [] }, footer: null };
            renderCanvas(); renderPreview();
        }
    };

    // --- PREVIEW ---
    function resolveStyle(t) {
        if (!t) return '';
        if (t.includes(' ')) return t;
        if (t.startsWith('STYLE:') && styleDB[t.replace('STYLE:', '')]) {
            try { return JSON.parse(styleDB[t.replace('STYLE:', '')]).style; } catch(e){}
        }
        return '';
    }

    function renderPreview() {
        const c = document.getElementById('preview-container');
        c.innerHTML = '';

    function renderPreview() {
        const c = document.getElementById('preview-container');
        c.innerHTML = '';
        
        // Header
        if (layoutState.header) {
            const h = document.createElement('div'); h.className = resolveStyle(layoutState.header.style);
            if (layoutState.header.components) layoutState.header.components.forEach(cmp => h.appendChild(renderComp(cmp)));
            c.appendChild(h);
        }
        // Body
        const b = document.createElement('div');
        b.className = (layoutState.body.style ? resolveStyle(layoutState.body.style) : 'flex-1 bg-slate-50 overflow-y-auto pb-24'); // Ensure scroll
        if (layoutState.body.components) layoutState.body.components.forEach(cmp => b.appendChild(renderComp(cmp)));
        c.appendChild(b);

        // Footer
        if (layoutState.footer) {
             const f = document.createElement('div');
             f.className = resolveStyle(layoutState.footer.style) + ' absolute bottom-0 w-full flex justify-around items-center';
             if (layoutState.footer.items) layoutState.footer.items.forEach(i => {
                 const btn = document.createElement('div');
                 if (i.isFab) {
                     btn.className = '-mt-10 w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg border-4 border-white'; btn.innerHTML = '<i class="fas fa-plus"></i>';
                 } else {
                     btn.className = 'flex flex-col items-center';
                     btn.innerHTML = `<i class="fas fa-${i.icon === 'Home' ? 'home' : (i.icon === 'User' ? 'user' : 'file-alt')} ${i.active ? 'text-blue-600' : 'text-slate-400'} text-lg"></i><span class="text-[10px] ${i.active ? 'text-blue-600 font-bold' : 'text-slate-400'}">${i.label}</span>`;
                 }
                 f.appendChild(btn);
             });
             c.appendChild(f);
             b.className += ' pb-24';
        }
    }

    function renderComp(c) {
        const d = document.createElement('div');
        const s = resolveStyle(c.style);
        
        // Dynamic List Simulation (REAL DATA)
        if (c.type === 'list' && c.dataSource) {
            d.className = s + ' p-4';
            // Placeholder while loading
            if(!c._loaded) {
                d.innerHTML = `<div class="p-3 bg-emerald-50 border border-emerald-100 rounded-lg text-emerald-700 text-xs font-medium text-center animate-pulse"><i class="fas fa-circle-notch fa-spin mr-2"></i> Fetching ${c.dataSource}...</div>`;
                c._loaded = true; // prevent infinite loop if re-rendering often

                // Fetch Real Data
                fetch('/api/v1/list/' + c.dataSource.replace('LIST_', ''))
                    .then(r => r.json())
                    .then(res => {
                        if(res.status && res.data) {
                            c._data = res.data; // Cache data
                            renderCanvas();
                            renderPreview();
                        } else {
                            d.innerHTML = `<div class="text-red-500 text-xs">Failed to load data</div>`;
                        }
                    })
                    .catch(err => {
                         console.error('Data Fetch Error:', err);
                         d.innerHTML = `<div class="text-red-500 text-xs">API Error</div>`;
                    });
                return d;
            }

            // Render Cachded Data
            if(c._data) {
                 d.innerHTML = '';
                 c._data.forEach(i => {
                     // Try to guess fields based on common patterns
                     const title = i.name || i.title || i.code || ('Item #' + i.id);
                     const sub = i.email || i.status || i.created_at || '';
                     const row = document.createElement('div');
                     row.className = 'flex items-center justify-between p-3 mb-2 bg-white rounded-xl border border-slate-100 shadow-sm';
                     row.innerHTML = `<div><div class="font-bold text-slate-800 text-sm whitespace-nowrap overflow-hidden text-ellipsis w-48">${title}</div><div class="text-[10px] text-slate-500">${sub}</div></div><div class="font-bold text-slate-800 text-sm"><i class="fas fa-chevron-right text-slate-300"></i></div>`;
                     d.appendChild(row);
                 });
                 if(c._data.length === 0) d.innerHTML = `<div class="text-xs text-slate-400 text-center py-2">No data found</div>`;
            }
            return d;
        }

        if (c.type === 'container' || c.type === 'column') { d.className = 'flex flex-col ' + s; if(c.children)c.children.forEach(x=>d.appendChild(renderComp(x))); }
        else if (c.type === 'row') { d.className = 'flex flex-row ' + s; if(c.children)c.children.forEach(x=>d.appendChild(renderComp(x))); }
        else if (c.type === 'text') { d.className = s; d.innerText = c.text; }
        else if (c.type === 'image') { const i = document.createElement('img'); i.src = c.url; i.className = s; return i; }
        else if (c.type === 'input') { d.className = s; d.innerHTML = `<i class="fas fa-search text-slate-400"></i><span class="text-slate-400">${c.placeholder}</span>`; }
        else if (c.type === 'avatar') { d.className = s + ' flex items-center justify-center text-white font-bold bg-slate-900 rounded-full'; d.innerText = c.text; }
        else if (c.type === 'grid') { 
            d.className = s + ' flex flex-wrap';
            if (c.items) c.items.forEach(i => {
                const g = document.createElement('div'); g.className = 'w-1/4 flex flex-col items-center mb-4';
                g.innerHTML = `<div class="w-12 h-12 rounded-2xl ${i.color} bg-opacity-10 flex items-center justify-center text-xl mb-1"><i class="fas fa-cube ${i.color.replace('bg-', 'text-')}"></i></div><span class="text-[10px] font-medium text-slate-600">${i.label}</span>`;
                d.appendChild(g);
            });
        }
        else if (c.type === 'horizontal_scroll') {
            d.className = s + ' flex gap-3 overflow-x-auto p-4';
            if(c.items) c.items.forEach(i => {
                const k = document.createElement('div'); k.className = 'min-w-[140px] p-3 rounded-xl border border-slate-100 bg-white shadow-sm flex flex-col justify-between h-32';
                k.innerHTML = `<div class="text-xs text-slate-400 uppercase">${i.title}</div><div class="text-2xl font-bold text-slate-800">${i.value}</div>`;
                d.appendChild(k);
            });
        }
        return d;
    }

    // --- MODAL & SAVE (Same as before but improved error) ---
    let cfgTarget = null; let cfgIdx = null;
    window.openConfig = (z,i) => { cfgTarget=z; cfgIdx=i; document.getElementById('config-modal').classList.remove('hidden', 'opacity-0', 'pointer-events-none'); document.getElementById('modal-content').classList.remove('scale-95'); };
    window.closeConfig = () => { document.getElementById('config-modal').classList.add('hidden'); };
    window.saveConfig = () => { let o = cfgTarget==='header'?layoutState.header:(cfgTarget==='footer'?layoutState.footer:layoutState.body.components[cfgIdx]); if(o) o.style=document.getElementById('modal-style').value; renderCanvas(); renderPreview(); closeConfig(); };

    document.getElementById('btn-save').addEventListener('click', function() {
        const btn = this; btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner animate-spin"></i> Saving...';
        
        // USE RELATIVE URL TO AVOID MIXED CONTENT ISSUES
        const saveUrl = window.location.href; 

        fetch(saveUrl, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ layout: JSON.stringify(layoutState) })
        })
        .then(async r => {
            const data = await r.json();
            if(!r.ok) throw new Error(data.message || r.statusText);
            return data;
        })
        .then(data => {
            btn.disabled = false; btn.innerHTML = '<i class="fas fa-save"></i> Save Layout';
            document.getElementById('save-status').style.opacity = '1';
            setTimeout(()=>document.getElementById('save-status').style.opacity = '0', 3000);
        })
        .catch(e => {
            console.error('SAVE ERROR:', e);
            btn.disabled = false; btn.innerHTML = '<i class="fas fa-save"></i> Save Layout';
            alert('Save Failed: ' + e.message + '. Check console for details.');
        });
    });

    renderCanvas(); renderPreview();
</script>
@endsection
