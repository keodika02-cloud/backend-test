@extends('admin.layout')

@section('title', 'Tạo Style Mới')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tạo Style Mới</h1>
            <p class="text-sm text-slate-500">Định nghĩa style mới cho giao diện ứng dụng.</p>
        </div>
        <a href="{{ route('styles.index') }}" class="text-slate-500 hover:text-slate-700 font-bold text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8">
        <form action="{{ route('styles.store') }}" method="POST" class="space-y-6" id="styleForm">
            @csrf

            <!-- Code -->
            <div class="space-y-1">
                <label for="code" class="block text-sm font-bold text-slate-700">Mã Style (Code)</label>
                <input type="text" name="code" id="code" required 
                    class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 font-mono text-purple-600 font-bold outline-none"
                    placeholder="btn-primary">
                <p class="text-xs text-slate-400">Dùng mã này để áp dụng style vào block.</p>
            </div>

            <!-- Visual Editor -->
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200">
                <h3 class="text-sm font-bold text-slate-700 mb-4 uppercase">Thuộc tính cơ bản</h3>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 mb-1 block">Background Color</label>
                        <div class="flex gap-2">
                             <input type="color" id="editor-bg" class="h-10 w-10 rounded border border-slate-300 cursor-pointer" onchange="updateJson()">
                             <input type="text" id="editor-bg-text" class="flex-1 px-3 py-2 border border-slate-200 rounded text-sm font-mono" placeholder="#ffffff" onchange="updateColorInput('bg', this.value)">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 mb-1 block">Text Color</label>
                        <div class="flex gap-2">
                             <input type="color" id="editor-text" class="h-10 w-10 rounded border border-slate-300 cursor-pointer" onchange="updateJson()">
                             <input type="text" id="editor-text-text" class="flex-1 px-3 py-2 border border-slate-200 rounded text-sm font-mono" placeholder="#000000" onchange="updateColorInput('text', this.value)">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 mb-1 block">Border Radius (px)</label>
                        <input type="number" id="editor-radius" class="w-full px-3 py-2 border border-slate-200 rounded text-sm" placeholder="4" onchange="updateJson()">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 mb-1 block">Font Size (px)</label>
                        <input type="number" id="editor-size" class="w-full px-3 py-2 border border-slate-200 rounded text-sm" placeholder="14" onchange="updateJson()">
                    </div>
                </div>
            </div>

            <!-- JSON Output -->
            <div class="space-y-1">
                <label for="properties" class="block text-sm font-bold text-slate-700">JSON Properties (Nâng cao)</label>
                <textarea name="properties" id="properties" rows="4" required
                    class="w-full p-4 border border-slate-200 rounded-xl font-mono text-sm bg-slate-800 text-green-400 outline-none focus:ring-2 focus:ring-purple-500">{}</textarea>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-xl font-bold shadow-lg shadow-purple-500/20 hover:bg-purple-700 transition-all active:scale-95">
                    Tạo Style
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateJson() {
        const bg = document.getElementById('editor-bg').value;
        const text = document.getElementById('editor-text').value;
        const radius = document.getElementById('editor-radius').value;
        const size = document.getElementById('editor-size').value;

        // Sync text inputs
        document.getElementById('editor-bg-text').value = bg;
        document.getElementById('editor-text-text').value = text;

        const props = {};
        if(bg) props.backgroundColor = bg;
        if(text) props.color = text;
        if(radius) props.borderRadius = parseInt(radius);
        if(size) props.fontSize = parseInt(size);

        document.getElementById('properties').value = JSON.stringify(props, null, 2);
    }

    function updateColorInput(type, val) {
        if(type === 'bg') document.getElementById('editor-bg').value = val;
        if(type === 'text') document.getElementById('editor-text').value = val;
        updateJson();
    }
</script>
@endsection
