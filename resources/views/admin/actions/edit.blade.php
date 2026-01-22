@extends('admin.layout')

@section('title', 'Edit Action: ' . $action->code)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
             <a href="{{ route('actions.index') }}" class="w-10 h-10 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-500 hover:text-blue-600 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Action</h1>
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <span class="font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600">{{ $action->code }}</span>
                </div>
            </div>
        </div>
        <button type="submit" form="action-form" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-xl shadow hover:bg-blue-700 transition-colors">
            <i class="fas fa-save mr-2"></i> Save Action
        </button>
    </div>

    <div class="grid grid-cols-12 gap-6">
        
        <!-- VISUAL FORM -->
        <div class="col-span-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700"><i class="fas fa-sliders-h mr-2"></i> Configuration</h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Type and Target -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase">Action Type</label>
                            <select id="input-type" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none transition-all" onchange="updateJson()">
                                <option value="NAVIGATE">Navigate (Go to Screen)</option>
                                <option value="API_CALL">API Call (Fetch Data)</option>
                                <option value="OPEN_MODAL">Open Modal</option>
                                <option value="SHOW_ALERT">Show Alert/Toast</option>
                                <option value="LOGOUT">Logout</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase">Target / Endpoint</label>
                            <input type="text" id="input-target" class="w-full p-3 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 transition-all font-mono text-sm" placeholder="e.g. HOME, /api/user..." oninput="updateJson()">
                        </div>
                    </div>

                    <!-- Params Builder -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-500 uppercase">Parameters</label>
                            <button type="button" onclick="addParam()" class="text-xs font-bold text-blue-600 hover:bg-blue-50 px-2 py-1 rounded transition-colors">+ Add Param</button>
                        </div>
                        <div id="params-container" class="space-y-2 p-3 bg-slate-50 rounded-xl border border-dashed border-slate-300 min-h-[100px]">
                            <!-- JS Generated -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PREVIEW JSON -->
        <div class="col-span-4">
            <div class="bg-slate-900 rounded-2xl shadow-lg border border-slate-800 overflow-hidden text-slate-300 flex flex-col h-full">
                <div class="p-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-500"><i class="fas fa-code mr-2"></i> Result JSON</h3>
                </div>
                <div class="p-4 font-mono text-xs flex-1 relative group">
                    <form id="action-form" action="{{ route('actions.update', $action->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <textarea name="definition" id="final-json" class="w-full h-[300px] bg-transparent outline-none text-green-400 resize-none font-mono" readonly></textarea>
                    </form>
                    <div class="absolute inset-0 bg-slate-900/10 pointer-events-none group-hover:bg-transparent transition-colors"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Init Data
    let definition = @json($action->definition ? json_decode($action->definition) : ['type' => 'NAVIGATE', 'target' => '', 'params' => []]);
    // Safety check if it was string
    if(typeof definition === 'string') {
        try { definition = JSON.parse(definition); } catch(e) { definition = {type: 'NAVIGATE', params: {}}; }
    }
    
    // 2. Populate UI
    document.getElementById('input-type').value = definition.type || 'NAVIGATE';
    document.getElementById('input-target').value = definition.target || '';
    
    // Params
    let params = definition.params || {};
    
    // 3. Render
    function renderParams() {
        const container = document.getElementById('params-container');
        container.innerHTML = '';
        
        Object.keys(params).forEach((key, idx) => {
            const val = params[key];
            const div = document.createElement('div');
            div.className = 'flex items-center gap-2';
            div.innerHTML = `
                <input type="text" placeholder="Key" value="${key}" class="w-1/3 p-2 rounded border border-slate-200 text-xs font-mono" onchange="updateParamKey('${key}', this.value)">
                <span class="text-slate-400">:</span>
                <input type="text" placeholder="Value" value="${val}" class="flex-1 p-2 rounded border border-slate-200 text-xs" onchange="updateParamVal('${key}', this.value)">
                <button onclick="removeParam('${key}')" class="text-slate-400 hover:text-red-500 px-2"><i class="fas fa-times"></i></button>
            `;
            container.appendChild(div);
        });
        
        if(Object.keys(params).length === 0) {
            container.innerHTML = '<div class="text-center text-slate-400 text-xs italic py-4">No parameters defined.</div>';
        }
    }
    
    // 4. Update Logic
    function updateJson() {
        definition.type = document.getElementById('input-type').value;
        definition.target = document.getElementById('input-target').value;
        definition.params = params;
        
        document.getElementById('final-json').value = JSON.stringify(definition, null, 4);
    }
    
    // 5. Param Helpers
    window.addParam = function() {
        const newKey = 'param_' + Object.keys(params).length;
        params[newKey] = '';
        renderParams();
        updateJson();
    }
    
    window.removeParam = function(key) {
        delete params[key];
        renderParams();
        updateJson();
    }
    
    window.updateParamKey = function(oldKey, newKey) {
        if(oldKey === newKey) return;
        if(params[newKey]) return alert('Key already exists');
        const val = params[oldKey];
        delete params[oldKey];
        params[newKey] = val;
        renderParams(); // Re-render to sort/show correct input
        updateJson();
    }
    
    window.updateParamVal = function(key, val) {
        params[key] = val;
        updateJson();
    }

    // Init
    renderParams();
    updateJson();
</script>
@endsection
