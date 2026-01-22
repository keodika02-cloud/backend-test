@extends('admin.layout')

@section('title', 'Manage Components')

@section('content')
@section('title', 'Component Library')

@section('content')
<div class="max-w-[1600px] mx-auto">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Component Library</h1>
            <p class="text-sm text-slate-500">Reusable content blocks for your screens.</p>
        </div>
        <a href="{{ route('components.create') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-bold text-sm shadow-lg shadow-indigo-500/20 transition-all active:scale-95">
            <i class="fas fa-plus"></i> New Component
        </a>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($components as $comp)
            <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col overflow-hidden relative">
                
                <!-- Card Header / Preview Placeholder -->
                <div class="h-32 bg-slate-50 flex items-center justify-center border-b border-slate-100 relative pattern-grid">
                     <div class="w-16 h-16 rounded-2xl bg-white shadow-sm flex items-center justify-center text-3xl text-indigo-400 group-hover:text-indigo-600 group-hover:scale-110 transition-all">
                        @if(Str::contains(strtolower($comp->name), 'header')) <i class="fas fa-heading"></i>
                        @elseif(Str::contains(strtolower($comp->name), 'footer')) <i class="fas fa-shoe-prints"></i>
                        @elseif(Str::contains(strtolower($comp->name), 'card')) <i class="far fa-id-card"></i>
                        @elseif(Str::contains(strtolower($comp->name), 'button')) <i class="fas fa-square"></i>
                        @else <i class="fas fa-cube"></i>
                        @endif
                     </div>

                     <!-- Type Badge -->
                     <div class="absolute top-3 right-3">
                         <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wide bg-white/80 backdrop-blur border border-slate-200 text-slate-500 shadow-sm">
                             {{ $comp->type }}
                         </span>
                     </div>
                </div>

                <!-- Info -->
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-bold text-slate-800 text-lg mb-1 truncate">{{ $comp->name }}</h3>
                    
                    <div class="space-y-2 mb-4">
                        @if($comp->style_token)
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <i class="fas fa-paint-brush w-4 text-center text-slate-300"></i>
                            <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">{{ $comp->style_token }}</span>
                        </div>
                        @endif
                        @if($comp->data_source)
                        <div class="flex items-center gap-2 text-xs text-emerald-600">
                            <i class="fas fa-database w-4 text-center"></i>
                            <span class="font-medium truncate">{{ $comp->data_source }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-50">
                        <span class="text-[10px] text-slate-400">ID: {{ $comp->id }}</span>
                        <div class="flex gap-2">
                             <a href="{{ route('components.edit', $comp->id) }}" class="text-slate-400 hover:text-indigo-600 transition-colors">
                                <i class="fas fa-edit"></i>
                            </a>
                             <form action="{{ route('components.destroy', $comp->id) }}" method="POST" onsubmit="return confirm('Delete?');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Add New -->
         <a href="{{ route('components.create') }}" class="group border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center min-h-[250px] text-slate-400 hover:border-indigo-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-slate-100 group-hover:bg-indigo-100 flex items-center justify-center mb-3 transition-colors">
                <i class="fas fa-plus text-xl"></i>
            </div>
            <span class="font-bold text-sm">New Component</span>
        </a>
    </div>
</div>

<style>
    .pattern-grid { background-image: linear-gradient(#e2e8f0 1px, transparent 1px), linear-gradient(90deg, #e2e8f0 1px, transparent 1px); background-size: 20px 20px; }
</style>
@endsection
