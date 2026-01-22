@extends('admin.layout')

@section('title', 'Screens')

@section('content')
@section('title', 'Screens & Layouts')

@section('content')
<div class="max-w-[1600px] mx-auto">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Screens & Layouts</h1>
            <p class="text-sm text-slate-500">Manage your application screens and layouts.</p>
        </div>
        <a href="{{ route('screens.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold text-sm shadow-lg shadow-blue-500/20 transition-all active:scale-95">
            <i class="fas fa-plus"></i> New Screen
        </a>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($screens as $screen)
            <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all overflow-hidden flex flex-col pt-1">
                
                <!-- Toolbar Overlay -->
                <div class="px-4 py-3 flex items-center justify-between border-b border-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full {{ $screen->status === 'published' ? 'bg-green-500' : 'bg-amber-500' }}"></div>
                        <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">{{ $screen->status ?? 'DRAFT' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <!-- Duplicate Button -->
                        <form action="{{ route('screens.duplicate', $screen->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-slate-300 hover:text-blue-600" title="Nhân bản (Tạo layout Tết/Hè...)">
                                <i class="fas fa-copy"></i>
                            </button>
                        </form>
                        <!-- Settings -->
                        <button class="text-slate-300 hover:text-blue-600"><i class="fas fa-ellipsis-h"></i></button>
                    </div>
                </div>

                <!-- Preview Area -->
                <div class="h-40 bg-slate-50 flex items-center justify-center relative overflow-hidden group-hover:bg-blue-50/30 transition-colors">
                    <div class="text-center opacity-40 group-hover:opacity-100 transition-opacity transform group-hover:scale-110 duration-500">
                        <i class="fas fa-mobile-alt text-6xl text-slate-300"></i>
                    </div>
                    
                    <!-- Overlay Button -->
                    <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/5 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <a href="{{ route('screens.edit', $screen->id) }}" class="px-5 py-2 bg-white text-blue-600 font-bold rounded-full shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-transform">
                            Open Builder
                        </a>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-5 flex-1 flex flex-col relative bg-white">
                    <h3 class="font-bold text-slate-800 text-lg mb-1 group-hover:text-blue-600 transition-colors">{{ $screen->title }}</h3>
                    <div class="font-mono text-xs text-slate-400 mb-4 bg-slate-50 inline-block px-2 py-1 rounded self-start">
                        /{{ $screen->code }}
                    </div>
                    
                    <div class="mt-auto flex items-center gap-2 pt-4 border-t border-slate-50">
                        <a href="{{ route('screens.edit', $screen->id) }}" class="flex-1 text-center py-2 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">
                            <i class="fas fa-magic mr-1"></i> Visual Builder
                        </a>
                        <a href="{{ route('screens.edit', $screen->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" title="Edit JSON">
                            <i class="fas fa-code"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Add New Card -->
         <a href="{{ route('screens.create') }}" class="group border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center min-h-[300px] text-slate-400 hover:border-blue-400 hover:text-blue-600 hover:bg-blue-50 transition-all cursor-pointer">
            <div class="w-14 h-14 rounded-full bg-slate-100 group-hover:bg-blue-100 flex items-center justify-center mb-4 transition-colors">
                <i class="fas fa-plus text-2xl"></i>
            </div>
            <span class="font-bold text-lg">Create New Screen</span>
            <span class="text-xs mt-1 opacity-70">Start from scratch</span>
        </a>
    </div>
</div>
@endsection
