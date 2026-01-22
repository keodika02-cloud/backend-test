@extends('admin.layout')

@section('title', 'Edit Data Source')

@section('content')
<div class="max-w-4xl mx-auto h-[calc(100vh-100px)] flex flex-col">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('lists.index') }}" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $list->name }}</h1>
                <div class="text-xs font-mono text-purple-600 bg-purple-50 px-2 py-0.5 rounded inline-block">
                    GET /v1/list/{{ $list->code }}
                </div>
            </div>
        </div>
        <div>
            <button onclick="formatJson()" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold hover:bg-slate-200 mr-2">
                <i class="fas fa-code mr-1"></i> Format JSON
            </button>
            <button onclick="document.getElementById('edit-form').submit()" class="px-5 py-2 bg-blue-600 text-white font-bold rounded-lg shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all active:scale-95">
                <i class="fas fa-save mr-1"></i> Save Changes
            </button>
        </div>
    </div>

    <div class="flex-1 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <form id="edit-form" action="{{ route('lists.update', $list->id) }}" method="POST" class="flex-1 flex flex-col">
            @csrf
            @method('PUT')
            
            <div class="p-4 border-b border-slate-100 bg-slate-50">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Display Name</label>
                <input type="text" name="name" value="{{ $list->name }}" class="w-full p-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none text-sm">
            </div>

            <div class="flex-1 relative">
                <textarea id="json-editor" name="items" class="w-full h-full p-4 font-mono text-sm text-slate-700 outline-none resize-none" spellcheck="false">{{ json_encode($list->items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</textarea>
            </div>
        </form>
    </div>
</div>

<script>
    function formatJson() {
        const textarea = document.getElementById('json-editor');
        try {
            const val = JSON.parse(textarea.value);
            textarea.value = JSON.stringify(val, null, 4);
        } catch(e) {
            alert('Invalid JSON: ' + e.message);
        }
    }
</script>
@endsection
