<aside 
    :class="sidebarOpen ? 'w-72' : 'w-20'" 
    class="flex flex-col h-screen bg-[#1e1e2d] text-gray-400 transition-all duration-300 ease-in-out z-50 shadow-2xl shrink-0"
>
    <div class="flex items-center justify-between px-6 py-8 border-b border-gray-700/30 text-white">
        <div x-show="sidebarOpen" class="flex items-center space-x-3 overflow-hidden">
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-indigo-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <span class="font-bold text-xl tracking-tight">Sigmaco-<span class="text-indigo-400">HR</span></span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 hover:bg-gray-800 rounded-lg shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto overflow-x-hidden">
        <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-gray-800 text-gray-400' }}">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span x-show="sidebarOpen" class="ml-4 font-medium truncate">Dashboard</span>
        </a>
        <a href="#" class="group flex items-center px-4 py-4 rounded-2xl transition-all hover:bg-gray-800/50 text-gray-400 hover:text-gray-200">
        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <span x-show="sidebarOpen" class="ml-4 font-medium truncate">Manajemen Karyawan</span>
    </a>

    <a href="#" class="group flex items-center px-4 py-4 rounded-2xl transition-all hover:bg-gray-800/50 text-gray-400 hover:text-gray-200">
        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <span x-show="sidebarOpen" class="ml-4 font-medium truncate">Cuti & Izin</span>
    </a>

    <a href="#" class="group flex items-center px-4 py-4 rounded-2xl transition-all hover:bg-gray-800/50 text-gray-400 hover:text-gray-200">
        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span x-show="sidebarOpen" class="ml-4 font-medium truncate">Data Lembur</span>
    </a>
        </nav>

    <div class="p-4 border-t border-gray-700/30">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full flex items-center px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span x-show="sidebarOpen" class="ml-4 font-bold text-xs uppercase tracking-widest">Logout</span>
            </button>
        </form>
    </div>
</aside>