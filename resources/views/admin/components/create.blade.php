@extends('admin.layout')

@section('title', 'Tạo Component Mới')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tạo Component Mới</h1>
            <p class="text-sm text-slate-500">Tạo các khối giao diện tái sử dụng (Header, Footer, Card...).</p>
        </div>
        <a href="{{ route('components.index') }}" class="text-slate-500 hover:text-slate-700 font-bold text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Section -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8">
            <form action="{{ route('components.store') }}" method="POST" class="space-y-6" id="compForm">
                @csrf

                <!-- Name -->
                <div class="space-y-1">
                    <label for="name" class="block text-sm font-bold text-slate-700">Tên Component</label>
                    <input type="text" name="name" id="name" required oninput="updatePreview()"
                        class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="e.g. Header Trang Chủ">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Type -->
                    <div class="space-y-1">
                        <label for="type" class="block text-sm font-bold text-slate-700">Loại (Type)</label>
                        <select name="type" id="type" required onchange="updatePreview()" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="body">Body (Nội dung)</option>
                            <option value="header">Header (Đầu trang)</option>
                            <option value="footer">Footer (Chân trang)</option>
                        </select>
                    </div>

                    <!-- Style Token -->
                    <div class="space-y-1">
                        <label for="style_token" class="block text-sm font-bold text-slate-700">Style Token</label>
                        <select name="style_token" id="style_token" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none bg-white font-mono text-xs">
                            <option value="">-- Chọn Style --</option>
                            @foreach($styles as $code => $props)
                                <option value="{{ $code }}">{{ $code }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- HTML Content -->
                <div class="space-y-1">
                    <label for="html_content" class="block text-sm font-bold text-slate-700">Nội dung HTML (Tùy chọn)</label>
                    <textarea name="html_content" id="html_content" rows="6" oninput="updatePreview()"
                        class="w-full p-4 border border-slate-200 rounded-xl font-mono text-sm bg-slate-50 outline-none focus:ring-2 focus:ring-indigo-500" placeholder="<div>Content...</div>"></textarea>
                     <p class="text-xs text-slate-400">Nhập HTML tĩnh nếu component này không dùng Block Engine.</p>
                </div>

                 <!-- Data Source -->
                <div class="space-y-1">
                    <label for="data_source" class="block text-sm font-bold text-slate-700">Nguồn Dữ Liệu (API Endpoint)</label>
                    <input type="text" name="data_source" id="data_source" 
                        class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-mono text-sm text-green-600"
                        placeholder="/api/v1/products">
                </div>

                <div class="pt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-700 transition-all active:scale-95">
                        Tạo Component
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Section -->
        <div class="lg:col-span-1">
            <div class="sticky top-8">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Mobile Preview</h3>
                <div class="w-[300px] h-[600px] bg-white border-8 border-slate-800 rounded-[3rem] overflow-hidden shadow-2xl relative flex flex-col mx-auto">
                    <!-- Notch -->
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-slate-800 rounded-b-2xl z-20"></div>
                    
                    <!-- Screen Content -->
                    <div class="flex-1 bg-slate-50 relative flex flex-col" id="preview-screen">
                        <!-- Dynamic Preview -->
                        <div id="preview-header" class="hidden h-14 bg-indigo-600 flex items-center justify-between px-4 text-white shadow-sm pt-2">
                             <i class="fas fa-chevron-left"></i>
                             <span class="font-bold text-sm">Header</span>
                             <i class="fas fa-search"></i>
                        </div>
                        
                        <div id="preview-body" class="flex-1 p-4 overflow-y-auto">
                            <!-- Helper Text -->
                            <div id="preview-placeholder" class="text-center text-slate-300 mt-20">
                                <i class="fas fa-cube text-4xl mb-2"></i>
                                <p class="text-xs">Preview Area</p>
                            </div>
                            <!-- Actual Content -->
                            <div id="preview-content"></div>
                        </div>

                        <div id="preview-footer" class="hidden h-16 bg-white border-t border-slate-200 flex items-center justify-around text-slate-400">
                            <i class="fas fa-home text-indigo-600"></i>
                            <i class="fas fa-search"></i>
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updatePreview() {
        const type = document.getElementById('type').value;
        const html = document.getElementById('html_content').value;
        const name = document.getElementById('name').value;

        // Elements
        const header = document.getElementById('preview-header');
        const footer = document.getElementById('preview-footer');
        const bodyContent = document.getElementById('preview-content');
        const placeholder = document.getElementById('preview-placeholder');

        // Reset
        header.classList.add('hidden');
        footer.classList.add('hidden');
        placeholder.classList.add('hidden');
        bodyContent.innerHTML = '';

        if(type === 'header') {
            header.classList.remove('hidden');
            header.querySelector('span').innerText = name || 'Header';
            bodyContent.innerHTML = '<div class="opacity-50 border-2 border-dashed border-slate-300 p-4 rounded text-center text-xs text-slate-400">Page Content...</div>';
        } else if(type === 'footer') {
            footer.classList.remove('hidden');
             bodyContent.innerHTML = '<div class="opacity-50 border-2 border-dashed border-slate-300 p-4 rounded text-center text-xs text-slate-400 mt-auto">Page Content...</div>';
             document.getElementById('preview-screen').classList.add('justify-end'); // Push to bottom visual check
        } else {
             // Body
             document.getElementById('preview-screen').classList.remove('justify-end');
             if(html) {
                 bodyContent.innerHTML = html;
             } else {
                 bodyContent.innerHTML = `
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                        <h3 class="font-bold text-slate-800 mb-2">${name || 'Component Name'}</h3>
                        <div class="h-2 bg-slate-100 rounded w-3/4 mb-2"></div>
                        <div class="h-2 bg-slate-100 rounded w-1/2"></div>
                    </div>
                 `;
             }
        }
    }

    // Init
    updatePreview();
</script>
@endsection
