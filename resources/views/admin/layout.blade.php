<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SuperApp Admin') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#0f172a', // Slate 900
                        secondary: '#64748b', // Slate 500
                        accent: '#3b82f6', // Blue 500
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-item { transition: all 0.2s; }
        .nav-item:hover { background-color: #f1f5f9; color: #0f172a; }
        .nav-item.active { background-color: #eff6ff; color: #2563eb; font-weight: 600; }
        .nav-icon { width: 20px; text-align: center; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 h-screen flex overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-72 bg-white border-r border-slate-200 flex flex-col shadow-sm z-20 hidden md:flex">
        <!-- Brand -->
        <div class="h-20 flex items-center px-8 border-b border-slate-50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                    <i class="fas fa-cube text-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-slate-900 tracking-tight leading-tight">SuperApp</h1>
                    <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Control Panel</p>
                </div>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            
            <div class="px-4 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie nav-icon"></i>
                <span>Dashboard</span>
            </a>

            <div class="px-4 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 mt-8">App Interface</div>
            <a href="{{ route('screens.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('screens.*') ? 'active' : '' }}">
                <i class="fas fa-mobile-alt nav-icon"></i>
                <span>Screens & Layouts</span>
            </a>
            <a href="{{ route('styles.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('styles.*') ? 'active' : '' }}">
                <i class="fas fa-paint-brush nav-icon"></i>
                <span>Styles Library</span>
            </a>
            <a href="{{ route('actions.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('actions.*') ? 'active' : '' }}">
                <i class="fas fa-bolt nav-icon"></i>
                <span>Actions</span>
            </a>
                <i class="fas fa-cubes nav-icon"></i>
                <span>Components</span>
            </a>
            <a href="{{ route('lists.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('lists.*') ? 'active' : '' }}">
                <i class="fas fa-database nav-icon"></i>
                <span>Data Sources</span>
            </a>

            <div class="px-4 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 mt-8">System</div>
            <a href="{{ route('attendances.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check nav-icon"></i>
                <span>Attendance Logs</span>
            </a>
            <a href="{{ route('admin.configuration') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 {{ request()->routeIs('admin.configuration*') ? 'active' : '' }}">
                <i class="fas fa-cog nav-icon"></i>
                <span>Configuration</span>
            </a>
        </nav>
        
        <!-- Footer Profile -->
        <div class="p-4 border-t border-slate-50">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=0f172a&color=fff" class="w-10 h-10 rounded-lg">
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-sm text-slate-900 truncate">Administrator</div>
                    <div class="text-xs text-slate-500 truncate">admin@superapp.com</div>
                </div>
                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white text-slate-400 hover:text-red-500 transition-colors" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header Mobile -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 md:hidden">
            <div class="font-bold text-lg text-slate-900">SuperApp</div>
            <button class="text-slate-500"><i class="fas fa-bars text-xl"></i></button>
        </header>

        <!-- Dynamic Content -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-[1600px] mx-auto">
                @if(session('success'))
                    <div class="mb-6 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3 shadow-sm">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

</body>
</html>
