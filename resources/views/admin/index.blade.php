@extends('admin.layout')

@section('title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    
    <!-- 1. Header & Welcome -->
    <div class="flex items-end justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Overview</h1>
            <p class="text-slate-500 mt-1">Welcome back, Administrator. Here's what's happening today.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold border border-green-200">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                System Operational
            </span>
            <span class="text-xs text-slate-400 font-mono">{{ now()->format('Y-m-d H:i:s') }}</span>
        </div>
    </div>

    <!-- 2. Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fas fa-users"></i>
                </div>
                <!-- Sparkline mock -->
                <div class="flex gap-0.5 items-end h-8">
                    <div class="w-1 h-3 bg-blue-100 rounded-full"></div>
                    <div class="w-1 h-5 bg-blue-100 rounded-full"></div>
                    <div class="w-1 h-4 bg-blue-100 rounded-full"></div>
                    <div class="w-1 h-7 bg-blue-500 rounded-full"></div>
                </div>
            </div>
            <div class="text-3xl font-bold text-slate-900 mb-1">1,248</div>
            <div class="text-xs text-slate-500 font-medium">Total Employees</div>
            <div class="mt-3 text-xs text-green-600 font-bold flex items-center gap-1">
                <i class="fas fa-arrow-up"></i> +12% this month
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                    <i class="fas fa-fingerprint"></i>
                </div>
                 <div class="flex gap-0.5 items-end h-8">
                    <div class="w-1 h-4 bg-indigo-100 rounded-full"></div>
                    <div class="w-1 h-6 bg-indigo-100 rounded-full"></div>
                    <div class="w-1 h-3 bg-indigo-100 rounded-full"></div>
                    <div class="w-1 h-5 bg-indigo-500 rounded-full"></div>
                </div>
            </div>
            <div class="text-3xl font-bold text-slate-900 mb-1">856</div>
            <div class="text-xs text-slate-500 font-medium">Check-ins Today</div>
             <div class="mt-3 text-xs text-slate-400 font-bold flex items-center gap-1">
                <i class="fas fa-clock"></i> Latest: 2 mins ago
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                    <i class="fas fa-sync"></i>
                </div>
                 <div class="flex gap-0.5 items-end h-8">
                    <div class="w-1 h-2 bg-amber-100 rounded-full"></div>
                    <div class="w-1 h-3 bg-amber-100 rounded-full"></div>
                    <div class="w-1 h-8 bg-amber-500 rounded-full"></div>
                    <div class="w-1 h-4 bg-amber-100 rounded-full"></div>
                </div>
            </div>
            <div class="text-3xl font-bold text-slate-900 mb-1">42</div>
            <div class="text-xs text-slate-500 font-medium">Pending Sync</div>
             <div class="mt-3 text-xs text-amber-600 font-bold flex items-center gap-1">
                <i class="fas fa-exclamation-circle"></i> Action required
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                    <i class="fas fa-server"></i>
                </div>
                <div class="w-8 h-8 rounded-full border-2 border-emerald-500 border-t-transparent animate-spin"></div>
            </div>
            <div class="text-3xl font-bold text-slate-900 mb-1">99.9%</div>
            <div class="text-xs text-slate-500 font-medium">Server Uptime</div>
             <div class="mt-3 text-xs text-emerald-600 font-bold flex items-center gap-1">
                <i class="fas fa-check"></i> All systems nominal
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- 3. Quick Actions -->
        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-rocket text-slate-400"></i> Quick Actions
            </h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Visual Builder Action -->
                <a href="{{ route('builder.index', 1) }}" class="group relative p-6 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-xl shadow-blue-500/20 overflow-hidden hover:scale-[1.02] transition-transform">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-colors"></div>
                    <div class="relative z-10 flex flex-col h-full justify-between gap-4">
                        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center text-2xl">
                            <i class="fas fa-magic"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-xl mb-1">Visual Builder</h3>
                            <p class="text-blue-100 text-sm">Create and edit app screens with drag & drop interface.</p>
                        </div>
                    </div>
                </a>

                <!-- New Style Action -->
                 <a href="{{ route('styles.create') }}" class="group p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-blue-300 hover:shadow-md transition-all">
                    <div class="flex flex-col h-full justify-between gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-swatchbook"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-800 mb-1 group-hover:text-purple-600 transition-colors">Create Style</h3>
                            <p class="text-slate-500 text-sm">Define new UI tokens for components.</p>
                        </div>
                    </div>
                </a>

                <!-- Logs Action -->
                 <a href="#" class="group p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-blue-300 hover:shadow-md transition-all">
                    <div class="flex flex-col h-full justify-between gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-bug"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-800 mb-1 group-hover:text-orange-600 transition-colors">Trace Logs</h3>
                            <p class="text-slate-500 text-sm">Debug system errors and API traces.</p>
                        </div>
                    </div>
                </a>

                 <!-- Manage Screens -->
                 <a href="{{ route('screens.index') }}" class="group p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-blue-300 hover:shadow-md transition-all">
                    <div class="flex flex-col h-full justify-between gap-4">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-800 mb-1 group-hover:text-slate-900 transition-colors">Screens</h3>
                            <p class="text-slate-500 text-sm">View and manage all app screens.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- 4. Recent Activity -->
        <div class="space-y-6">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-history text-slate-400"></i> Recent Activity
            </h2>
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-100">
                    <!-- Item 1 -->
                    <div class="p-4 hover:bg-slate-50 transition-colors flex gap-3">
                        <div class="mt-1 w-2 h-2 rounded-full bg-blue-500"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-slate-800">New screen "Profile V2" created</p>
                            <p class="text-xs text-slate-500 mt-1">by Admin • 10 mins ago</p>
                        </div>
                    </div>
                     <!-- Item 2 -->
                    <div class="p-4 hover:bg-slate-50 transition-colors flex gap-3">
                         <div class="mt-1 w-2 h-2 rounded-full bg-green-500"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-slate-800">Published "Home Dashboard"</p>
                            <p class="text-xs text-slate-500 mt-1">by Admin • 2 hours ago</p>
                        </div>
                    </div>
                     <!-- Item 3 -->
                    <div class="p-4 hover:bg-slate-50 transition-colors flex gap-3">
                         <div class="mt-1 w-2 h-2 rounded-full bg-purple-500"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-slate-800">Updated style "btn_primary"</p>
                            <p class="text-xs text-slate-500 mt-1">by System • 5 hours ago</p>
                        </div>
                    </div>
                     <!-- Item 4 -->
                    <div class="p-4 hover:bg-slate-50 transition-colors flex gap-3">
                         <div class="mt-1 w-2 h-2 rounded-full bg-amber-500"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-slate-800">System Backup Completed</p>
                            <p class="text-xs text-slate-500 mt-1">Automated • 1 day ago</p>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-slate-50 border-t border-slate-100 text-center">
                    <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-700 uppercase tracking-wider">View All Logs</a>
                </div>
            </div>

             <!-- Mini Widget: Server Status -->
             <div class="bg-slate-900 rounded-2xl p-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-2 -mr-2 w-20 h-20 bg-blue-500 blur-[40px] opacity-30"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="text-sm font-bold text-slate-300">Server Load</div>
                    <i class="fas fa-microchip text-slate-500"></i>
                </div>
                <div class="text-2xl font-mono font-bold mb-2">34%</div>
                <div class="h-1.5 w-full bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full bg-green-500 w-1/3"></div>
                </div>
             </div>
        </div>

    </div>
</div>
@endsection
