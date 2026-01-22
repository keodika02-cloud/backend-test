@extends('admin.layout')

@section('title', 'Styles')

@section('content')
@section('title', 'Styles Library')

@section('content')
<div class="max-w-[1600px] mx-auto">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Styles Library</h1>
            <p class="text-sm text-slate-500">Manage your design tokens and component styles visualy.</p>
        </div>
        <a href="{{ route('styles.create') }}" class="flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 font-bold text-sm shadow-lg shadow-purple-500/20 transition-all active:scale-95">
            <i class="fas fa-plus"></i> New Style
        </a>
    </div>

    <!-- Grid Layout -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach($styles as $style)
            @php
                // Parse properties safely
                $props = is_string($style->properties) ? json_decode($style->properties, true) : $style->properties;
                $props = $props ?? [];
                
                // Extract visual cues
                $bgColor = $props['backgroundColor'] ?? '#f1f5f9';
                $textColor = $props['color'] ?? '#0f172a';
                $borderRadius = isset($props['borderRadius']) ? $props['borderRadius'] . 'px' : '8px';
                $fontSize = isset($props['fontSize']) ? $props['fontSize'] . 'px' : '14px';
                $fontWeight = $props['fontWeight'] ?? 'normal';
            @endphp

            <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all hover:-translate-y-1 overflow-hidden flex flex-col">
                <!-- Visual Preview Area -->
                <div class="h-32 bg-slate-50 border-b border-slate-100 flex items-center justify-center p-4 relative pattern-dots">
                    <div class="px-4 py-2 shadow-sm transition-transform group-hover:scale-105" 
                         style="background-color: {{ $bgColor }}; color: {{ $textColor }}; border-radius: {{ $borderRadius }}; font-size: {{ $fontSize }}; font-weight: {{ $fontWeight }}; border: 1px solid rgba(0,0,0,0.1);">
                        Aa
                    </div>
                    <div class="absolute bottom-2 right-2 flex gap-1">
                        @if(isset($props['backgroundColor'])) <div class="w-4 h-4 rounded-full border border-slate-200 shadow-sm" style="background-color: {{ $props['backgroundColor'] }}" title="Bg: {{ $props['backgroundColor'] }}"></div> @endif
                        @if(isset($props['color'])) <div class="w-4 h-4 rounded-full border border-slate-200 shadow-sm" style="background-color: {{ $props['color'] }}" title="Text: {{ $props['color'] }}"></div> @endif
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $style->code }}</span>
                    </div>
                    
                    <div class="mt-auto pt-4 flex items-center justify-between">
                         <span class="text-[10px] text-slate-400">Last edited {{ $style->updated_at->diffForHumans() }}</span>
                        <a href="{{ route('styles.edit', $style->id) }}" class="text-slate-400 hover:text-purple-600 transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Add New Card (Empty State or Last Item) -->
        <a href="{{ route('styles.create') }}" class="group border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center min-h-[200px] text-slate-400 hover:border-purple-400 hover:text-purple-600 hover:bg-purple-50 transition-all cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-slate-100 group-hover:bg-purple-100 flex items-center justify-center mb-3 transition-colors">
                <i class="fas fa-plus text-xl"></i>
            </div>
            <span class="font-bold text-sm">Create New Style</span>
        </a>
    </div>

</div>

<style>
    .pattern-dots { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 10px 10px; }
</style>
@endsection
