<x-app-layout>
    <div class="mb-8 flex justify-between items-center">
    <div class="flex items-center space-x-4">
        <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 transition-transform hover:scale-105">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
        <div>
            <h2 class="text-2xl font-black text-gray-800 tracking-tight">Dashboard</h2>
            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Sigmaco-HR Management</p>
        </div>
    </div>

    <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" @click.outside="open = false" class="flex items-center space-x-3 bg-white p-1.5 pr-4 rounded-2xl shadow-sm border border-gray-100 hover:bg-gray-50 transition-all focus:outline-none">
            <img class="h-9 w-9 rounded-xl object-cover shadow-sm" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=6366f1&color=fff" alt="Admin">
            <div class="text-left hidden md:block">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none mb-1">Admin</p>
                <p class="text-sm font-bold text-gray-700 leading-none">{{ Auth::user()->name }}</p>
            </div>
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             class="absolute right-0 mt-3 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
            
            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                Edit Profil
            </a>

            <div class="border-t border-gray-50 my-1"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    
    <div class="bg-white p-5 rounded-3xl shadow-sm border-l-8 border-blue-500 hover:shadow-md transition-shadow">
        <p class="text-gray-800 text-[10px] font-black uppercase tracking-widest mb-1">Jumlah Karyawan</p>
        <p class="text-2xl font-black text-gray-800">150</p>
    </div>

    <div class="bg-white p-5 rounded-3xl shadow-sm border-l-8 border-green-500 hover:shadow-md transition-shadow">
        <p class="text-gray-800 text-[10px] font-black uppercase tracking-widest mb-1">Sudah Presensi</p>
        <p class="text-2xl font-black text-gray-800">120</p>
    </div>

    <div class="bg-white p-5 rounded-3xl shadow-sm border-l-8 border-red-500 hover:shadow-md transition-shadow">
        <p class="text-gray-800 text-[10px] font-black uppercase tracking-widest mb-1">Belum Presensi</p>
        <p class="text-2xl font-black text-gray-800">15</p>
    </div>

    <div class="bg-white p-5 rounded-3xl shadow-sm border-l-8 border-yellow-500 hover:shadow-md transition-shadow">
        <p class="text-gray-800 text-[10px] font-black uppercase tracking-widest mb-1">Izin / Sakit</p>
        <p class="text-2xl font-black text-gray-800">10</p>
    </div>

    <div class="bg-white p-5 rounded-3xl shadow-sm border-l-8 border-orange-500 hover:shadow-md transition-shadow">
        <p class="text-gray-800 text-[10px] font-black uppercase tracking-widest mb-1">Terlambat</p>
        <p class="text-2xl font-black text-gray-800">5</p>
    </div>

    <div class="bg-white p-5 rounded-3xl shadow-sm border-l-8 border-purple-500 hover:shadow-md transition-shadow">
        <p class="text-gray-800 text-[10px] font-black uppercase tracking-widest mb-1">Lembur</p>
        <p class="text-2xl font-black text-gray-800">8</p>
    </div>

</div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 text-gray-800 font-bold border-b border-gray-50 flex justify-between items-center">
            <span>Monitoring Presensi Hari Ini</span>
            <span class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full">{{ date('d M Y') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-400 uppercase text-[10px] tracking-widest font-black">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">NIK</th>
                        <th class="px-6 py-4">Jam Masuk</th>
                        <th class="px-6 py-4">Jam keluar</th>
                        <th class="px-6 py-4 text-center">akumulasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-700">Muhammad Zhidan</td>
                        <td class="px-6 py-4 text-gray-500">1202213456</td>
                        <td class="px-6 py-4 text-gray-500 font-medium">07:55</td>
                        <td class="px-6 py-4 text-gray-500 font-medium">18:30</td>
                         <td class="px-6 py-4 text-gray-500 font-medium">10:34:21</td>
                            
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>