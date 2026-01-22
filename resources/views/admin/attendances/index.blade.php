@extends('admin.layout')

@section('title', 'Attendance Logs')

@section('content')
<div class="max-w-[1600px] mx-auto">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Attendance Logs</h1>
            <p class="text-sm text-slate-500">Track employee check-ins and check-outs in real-time.</p>
        </div>
        <div class="flex gap-3">
             <div class="relative">
                <input type="date" class="pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100" value="{{ date('Y-m-d') }}">
                <i class="fas fa-calendar absolute left-3 top-2.5 text-slate-400"></i>
            </div>
            <button class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 font-medium text-sm transition-colors">
                <i class="fas fa-filter"></i> Filter
            </button>
            <button class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold text-sm shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                <i class="fas fa-download"></i> Export Report
            </button>
        </div>
    </div>

    <!-- Stats Row in future? -->

    <!-- Table Card -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Time</th>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $log->avatar }}" class="w-9 h-9 rounded-full border border-slate-200 object-cover">
                                <div>
                                    <div class="font-bold text-slate-900 text-sm">{{ $log->employee }}</div>
                                    <div class="text-xs text-slate-400">ID: {{ $log->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                            {{ $log->date }}
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-slate-700">
                            {{ $log->time }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            <i class="fas fa-map-marker-alt mr-1 text-slate-300"></i> {{ $log->location }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusClass = 'bg-slate-100 text-slate-600';
                                $icon = 'fa-circle';
                                if($log->status === 'ON_TIME') { $statusClass = 'bg-green-100 text-green-700'; $icon = 'fa-check-circle'; }
                                if($log->status === 'LATE') { $statusClass = 'bg-orange-100 text-orange-700'; $icon = 'fa-exclamation-circle'; }
                                if($log->status === 'EARLY') { $statusClass = 'bg-blue-100 text-blue-700'; $icon = 'fa-clock'; }
                                if($log->status === 'ABSENT') { $statusClass = 'bg-red-100 text-red-700'; $icon = 'fa-times-circle'; }
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                <i class="fas {{ $icon }}"></i> {{ str_replace('_', ' ', $log->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-slate-300 hover:text-blue-600 transition-colors"><i class="fas fa-ellipsis-v"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Mock -->
        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Showing 1-5 of 128 results</span>
            <div class="flex gap-2">
                <button class="px-3 py-1 bg-slate-50 rounded hover:bg-slate-100 border border-slate-200">Previous</button>
                <button class="px-3 py-1 bg-slate-50 rounded hover:bg-slate-100 border border-slate-200">Next</button>
            </div>
        </div>
    </div>
</div>
@endsection
