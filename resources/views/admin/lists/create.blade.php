@extends('admin.layout')

@section('title', 'New Data Source')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('lists.index') }}" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">New Data Source</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <form action="{{ route('lists.store') }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Code (API Endpoint)</label>
                    <input type="text" name="code" placeholder="e.g. PRODUCTS" class="w-full p-3 border border-slate-200 rounded-xl font-mono uppercase focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none" required>
                    <p class="text-[11px] text-slate-400 mt-1">This will be accessible at /v1/list/{CODE}</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Display Name</label>
                    <input type="text" name="name" placeholder="e.g. Product List" class="w-full p-3 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Initial Data (JSON Array)</label>
                    <textarea name="items" rows="10" class="w-full p-3 border border-slate-200 rounded-xl font-mono text-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none" placeholder='[
    {"id": 1, "name": "Item A", "price": 100},
    {"id": 2, "name": "Item B", "price": 200}
]'></textarea>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                    Create Data Source
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
