@extends('admin.layout')

@section('title', 'Data Sources')

@section('content')
<div class="max-w-[1600px] mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Sources</h1>
            <p class="text-sm text-slate-500">Manage dynamic lists/data for your app.</p>
        </div>
        <a href="{{ route('lists.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold text-sm shadow-lg shadow-blue-500/20 transition-all active:scale-95">
            <i class="fas fa-plus"></i> New Data Source
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($lists as $list)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-bold font-mono">{{ $list->code }}</span>
                    <span class="text-xs text-slate-400">{{ $list->type }}</span>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-1">{{ $list->name }}</h3>
                <p class="text-xs text-slate-500 mb-4">{{ count($list->items ?? []) }} items</p>
                
                <div class="flex items-center gap-2 border-t border-slate-50 pt-3">
                    <a href="{{ route('lists.edit', $list->id) }}" class="flex-1 text-center py-2 bg-slate-50 text-slate-600 rounded-lg text-xs font-bold hover:bg-slate-100 transition-colors">
                        Edit Data
                    </a>
                    <form action="{{ route('lists.destroy', $list->id) }}" method="POST" onsubmit="return confirm('Delete this list?')">
                        @csrf
                        @method('DELETE')
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="px-5 py-2 bg-slate-50 border-t border-slate-100 text-[10px] font-mono text-slate-400 truncate">
                GET /v1/list/{{ $list->code }}
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
