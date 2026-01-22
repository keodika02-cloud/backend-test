@extends('admin.layout')

@section('title', 'Tạo Action Mới')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tạo Action Mới</h1>
            <p class="text-sm text-slate-500">Thiết lập hành động tương tác (điều hướng, API...).</p>
        </div>
        <a href="{{ route('actions.index') }}" class="text-slate-500 hover:text-slate-700 font-bold text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8">
        <form action="{{ route('actions.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Code -->
            <div class="space-y-1">
                <label for="code" class="block text-sm font-bold text-slate-700">Mã Action (Code)</label>
                <input type="text" name="code" id="code" required 
                    class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 font-mono text-amber-600 font-bold outline-none"
                    placeholder="go_home">
            </div>

            <div class="grid grid-cols-2 gap-6">
                <!-- Type -->
                <div class="space-y-1">
                    <label for="type" class="block text-sm font-bold text-slate-700">Loại (Type)</label>
                    <select name="type" id="type" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none bg-white">
                        <option value="NAVIGATE">Điều hướng (Navigate)</option>
                        <option value="API_CALL">Gọi API (API Call)</option>
                        <option value="OPEN_MODAL">Mở Modal</option>
                        <option value="LOGOUT">Đăng xuất</option>
                    </select>
                </div>

                <!-- Target -->
                <div class="space-y-1">
                    <label for="target" class="block text-sm font-bold text-slate-700">Đích (Target/URL)</label>
                    <input type="text" name="target" id="target" 
                        class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none"
                        placeholder="home_screen">
                </div>
            </div>

            <!-- Params -->
            <div class="space-y-1">
                <label for="params" class="block text-sm font-bold text-slate-700">Tham số (Params - JSON)</label>
                <textarea name="params" id="params" rows="4"
                    class="w-full p-4 border border-slate-200 rounded-xl font-mono text-sm bg-slate-800 text-green-400 outline-none focus:ring-2 focus:ring-amber-500">{}</textarea>
                <p class="text-xs text-slate-400">Dữ liệu gửi kèm (ví dụ ID, token...).</p>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-amber-500 text-white rounded-xl font-bold shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition-all active:scale-95">
                    Tạo Action
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
