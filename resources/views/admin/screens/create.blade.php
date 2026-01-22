@extends('admin.layout')

@section('title', 'Tạo Màn Hình Mới')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tạo Màn Hình Mới</h1>
            <p class="text-sm text-slate-500">Khởi tạo màn hình mới cho ứng dụng của bạn.</p>
        </div>
        <a href="{{ route('screens.index') }}" class="text-slate-500 hover:text-slate-700 font-bold text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8">
        <form action="{{ route('screens.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Title -->
            <div class="space-y-1">
                <label for="title" class="block text-sm font-bold text-slate-700">Tên Màn Hình</label>
                <input type="text" name="title" id="title" required 
                    class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                    placeholder="Ví dụ: Trang cá nhân">
                <p class="text-xs text-slate-400">Tên hiển thị dễ nhớ cho màn hình này.</p>
            </div>

            <!-- Code -->
            <div class="space-y-1">
                <label for="code" class="block text-sm font-bold text-slate-700">Mã Màn Hình (Code - Duy nhất)</label>
                <div class="relative">
                    <span class="absolute left-4 top-2.5 text-slate-400 font-bold">/</span>
                    <input type="text" name="code" id="code" required 
                        class="w-full pl-8 pr-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-mono text-blue-600 font-bold"
                        placeholder="home">
                </div>
                <p class="text-xs text-slate-400">Mã định danh dùng để điều hướng (ví dụ: 'home', 'settings').</p>
            </div>

            <!-- Status -->
            <div class="space-y-1">
                 <label class="block text-sm font-bold text-slate-700">Trạng thái khởi tạo</label>
                 <div class="flex gap-4">
                     <label class="flex items-center gap-2 cursor-pointer">
                         <input type="radio" name="status" value="draft" checked class="text-blue-600 focus:ring-blue-500">
                         <span class="text-slate-600">Nháp (Draft)</span>
                     </label>
                     <label class="flex items-center gap-2 cursor-pointer">
                         <input type="radio" name="status" value="published" class="text-green-600 focus:ring-green-500">
                         <span class="text-slate-600">Xuất bản (Published)</span>
                     </label>
                 </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all active:scale-95">
                    Tạo Màn Hình
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
