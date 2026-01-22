@extends('admin.layout')

@section('title', 'Actions')

@section('content')
@section('title', 'Action Flows')

@section('content')
<div class="max-w-[1600px] mx-auto">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Action Flows</h1>
            <p class="text-sm text-slate-500">Define logic and interactions for your app components.</p>
        </div>
        <a href="{{ route('actions.create') }}" class="flex items-center gap-2 px-4 py-2 bg-amber-500 text-white rounded-xl hover:bg-amber-600 font-bold text-sm shadow-lg shadow-amber-500/20 transition-all active:scale-95">
            <i class="fas fa-plus"></i> New Action
        </a>
    </div>

    <!-- Warning if migration changed structure but controller didn't? -->

    <!-- Cards Layout -->
    <div class="space-y-4">
        @foreach($actions as $action)
            <div class="group bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-6 hover:shadow-md transition-all hover:border-amber-200">
                
                <!-- Icon/Type -->
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl shadow-sm
                    {{ $action->type === 'NAVIGATE' ? 'bg-blue-50 text-blue-600' : '' }}
                    {{ $action->type === 'API_CALL' ? 'bg-purple-50 text-purple-600' : '' }}
                    {{ $action->type === 'OPEN_MODAL' ? 'bg-pink-50 text-pink-600' : '' }}
                    {{ $action->type === 'LOGOUT' ? 'bg-red-50 text-red-600' : '' }}
                    {{ !in_array($action->type, ['NAVIGATE','API_CALL','OPEN_MODAL','LOGOUT']) ? 'bg-slate-50 text-slate-500' : '' }}
                ">
                    @if($action->type === 'NAVIGATE') <i class="fas fa-directions"></i> @endif
                    @if($action->type === 'API_CALL') <i class="fas fa-cloud-download-alt"></i> @endif
                    @if($action->type === 'OPEN_MODAL') <i class="fas fa-window-maximize"></i> @endif
                    @if($action->type === 'LOGOUT') <i class="fas fa-sign-out-alt"></i> @endif
                    @if(!in_array($action->type, ['NAVIGATE','API_CALL','OPEN_MODAL','LOGOUT'])) <i class="fas fa-bolt"></i> @endif
                </div>

                <!-- Main Info -->
                <div class="flex-1 min-w-0 grid grid-cols-12 gap-6 items-center">
                    <div class="col-span-3">
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wilder mb-1">Code</div>
                        <div class="font-mono text-sm font-bold text-slate-700">{{ $action->code }}</div>
                    </div>
                    
                    <div class="col-span-3">
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wilder mb-1">Type</div>
                        <div class="inline-flex items-center px-2 py-1 rounded bg-slate-100 text-xs font-bold text-slate-600">
                            {{ $action->type }}
                        </div>
                    </div>

                    <div class="col-span-4">
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wilder mb-1">Target</div>
                        <div class="font-mono text-sm text-slate-600 truncate bg-slate-50 px-2 py-1 rounded border border-slate-100">
                             {{ $action->target ?? '-' }}
                        </div>
                    </div>

                    <!-- Params Hint -->
                    <div class="col-span-2 text-right">
                        @php 
                            $paramCount = is_array($action->params) ? count($action->params) : 0;
                            if(is_string($action->params)) $paramCount = count(json_decode($action->params, true) ?? []);
                        @endphp
                        @if($paramCount > 0)
                            <span class="text-xs bg-slate-100 text-slate-500 px-2 py-1 rounded-full" title="{{ json_encode($action->params) }}">
                                {{ $paramCount }} Params
                            </span>
                        @else
                            <span class="text-xs text-slate-300">-</span>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="pl-4 border-l border-slate-100">
                    <a href="{{ route('actions.edit', $action->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-amber-50 text-slate-400 hover:text-amber-600 transition-colors">
                        <i class="fas fa-pen"></i>
                    </a>
                </div>

            </div>
        @endforeach

        <!-- Empty State -->
        @if(count($actions) === 0)
            <div class="text-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                <i class="fas fa-wind text-4xl text-slate-300 mb-4"></i>
                <p class="text-slate-500">No defined actions yet.</p>
                <a href="{{ route('actions.create') }}" class="text-amber-600 font-bold hover:underline mt-2 inline-block">Create your first action</a>
            </div>
        @endif
    </div>
</div>
@endsection
