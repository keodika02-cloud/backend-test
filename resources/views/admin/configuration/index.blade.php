@extends('admin.layout')

@section('title', 'System Configuration')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Configuration</h1>
            <p class="text-sm text-slate-500">Manage global system settings and preferences.</p>
        </div>
        <button type="submit" form="config-form" class="flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold text-sm shadow-lg shadow-blue-500/20 transition-all active:scale-95">
            <i class="fas fa-save"></i> Save Changes
        </button>
    </div>

    <form id="config-form" action="{{ route('admin.configuration.update') }}" method="POST">
        @csrf
        
        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-8">
            
            <!-- Sidebar Navigation -->
            <div class="col-span-3">
                <nav class="space-y-1">
                    <a href="#general" class="block px-4 py-2.5 rounded-lg bg-blue-50 text-blue-700 font-bold text-sm">
                        <i class="fas fa-sliders-h w-6 text-center"></i> General
                    </a>
                    <a href="#security" class="block px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition-colors">
                        <i class="fas fa-shield-alt w-6 text-center"></i> Security
                    </a>
                    <a href="#notifications" class="block px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition-colors">
                        <i class="fas fa-bell w-6 text-center"></i> Notifications
                    </a>
                </nav>
            </div>

            <!-- Content -->
            <div class="col-span-9 space-y-6">
                
                <!-- General Settings -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-sliders-h text-slate-400"></i> General Settings
                    </h3>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Application Name</label>
                            <input type="text" name="app_name" value="{{ $config->app_name }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all text-sm font-medium">
                        </div>

                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <div>
                                <div class="font-bold text-sm text-slate-900">Maintenance Mode</div>
                                <div class="text-xs text-slate-500">Temporarily disable access for non-admins</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="maintenance_mode" class="sr-only peer" {{ $config->maintenance_mode ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Theme Primary Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="theme_color" value="{{ $config->theme_color }}" class="h-10 w-10 p-0 border border-slate-200 rounded cursor-pointer">
                                    <input type="text" value="{{ $config->theme_color }}" class="flex-1 px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-mono uppercase bg-slate-50" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">API Version</label>
                                <select name="api_version" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                                    <option value="v1">Version 1.0 (Stable)</option>
                                    <option value="v2">Version 2.0 (Beta)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Mock -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 opacity-60">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-shield-alt text-slate-400"></i> Security (Coming Soon)
                    </h3>
                    <p class="text-sm text-slate-500">Advanced security settings like 2FA and Session Lifetime will be available in the next No-Code update.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
