
<!-- Mobile overlay -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-slate-900 bg-opacity-50 transition-opacity md:hidden backdrop-blur-sm" style="display: none;"></div>

<aside 
    :class="{
        'translate-x-0': sidebarOpen,
        '-translate-x-full': !sidebarOpen,
        'w-[280px]': !sidebarCollapsed,
        'w-[88px]': sidebarCollapsed
    }"
    class="absolute z-30 flex flex-col h-screen px-4 py-8 overflow-y-auto bg-slate-900 border-r border-slate-800 transition-all duration-300 ease-in-out md:static md:translate-x-0 shadow-2xl md:shadow-none scrollbar-hide">
    
    <div class="flex items-center justify-between px-2 mb-4 h-12">
        <a href="/dashboard" class="flex items-center gap-3 font-bold text-white tracking-tight overflow-hidden whitespace-nowrap" title="Monitoring Cuti">
            <div class="bg-gradient-to-br from-indigo-500 to-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-500/30 shrink-0">
                <i class="fa-solid fa-calendar-check text-white text-lg"></i>
            </div>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-x-2" x-transition:enter-end="opacity-100 translate-x-0" class="text-lg">Monitoring Cuti</span>
        </a>

        <!-- Collapse Toggle Desktop -->
        <button @click="toggleSidebar()" class="hidden md:flex items-center justify-center text-slate-500 hover:text-white transition-colors p-2 text-sm bg-slate-800/50 rounded-lg hover:bg-slate-800 shrink-0 ml-2">
            <i class="fa-solid fa-chevron-left transition-transform duration-300" :class="sidebarCollapsed ? 'rotate-180' : ''"></i>
        </button>

        <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white transition-colors p-2 text-xl">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>
    </div>

    <div class="flex flex-col justify-between flex-1 mt-8">
        <nav class="space-y-2.5 font-medium text-[15px]">
            <p x-show="!sidebarCollapsed" class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-4 opacity-100 transition-opacity duration-300" :class="sidebarCollapsed ? 'opacity-0' : 'opacity-100'">Main Menu</p>
            
            <!-- Dashboard -->
            <a class="flex items-center px-4 py-3 {{ request()->is('dashboard') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/dashboard" title="Dashboard">
                <i class="fa-solid fa-chart-pie w-6 text-lg {{ request()->is('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                <span x-show="!sidebarCollapsed" x-transition class="mx-2">Dashboard</span>
            </a>

            <!-- Pengajuan Cuti -->
            <a class="flex items-center px-4 py-3 {{ request()->is('pengajuan') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/pengajuan" title="Pengajuan Cuti">
                <i class="fa-solid fa-file-signature w-6 text-lg {{ request()->is('pengajuan') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                <span x-show="!sidebarCollapsed" x-transition class="mx-2">Pengajuan Cuti</span>
            </a>

            <!-- Riwayat Cuti -->
            <a class="flex items-center px-4 py-3 {{ request()->is('riwayat') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/riwayat" title="Riwayat Cuti">
                <i class="fa-solid fa-clock-rotate-left w-6 text-lg {{ request()->is('riwayat') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                <span x-show="!sidebarCollapsed" x-transition class="mx-2">Riwayat Cuti</span>
            </a>

            <!-- Admin Area -->
            @if (Auth::user()->role === 'admin')
            <div :class="sidebarCollapsed ? 'pt-4' : 'pt-8'">
                <p x-show="!sidebarCollapsed" class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-4 transition-all duration-300">Admin Area</p>
                <div class="space-y-2.5">
                    <!-- Approval Cuti -->
                    <a class="flex items-center px-4 py-3 {{ request()->is('approval') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/approval" title="Approval Cuti">
                        <i class="fa-solid fa-clipboard-check w-6 text-lg {{ request()->is('approval') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                        <span x-show="!sidebarCollapsed" x-transition class="mx-2">Approval Cuti</span>
                        @php $pendingCount = \App\Models\Leave::where('status', 'pending')->count(); @endphp
                        @if($pendingCount > 0)
                        <span x-show="!sidebarCollapsed" class="ml-auto bg-rose-500 text-white py-0.5 px-2.5 rounded-full text-xs font-bold shadow-sm ring-1 ring-rose-400">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    
                    <!-- Kelola Data Staff -->
                    <a class="flex items-center px-4 py-3 {{ request()->is('staff*') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/staff" title="Kelola Staff">
                        <i class="fa-solid fa-users-gear w-6 text-lg {{ request()->is('staff*') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                        <span x-show="!sidebarCollapsed" x-transition class="mx-2">Kelola Staff</span>
                    </a>

                    <!-- Pemotongan Cuti -->
                    <a class="flex items-center px-4 py-3 {{ request()->is('pemotongan') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/pemotongan" title="Potong Cuti">
                        <i class="fa-solid fa-scissors w-6 text-lg {{ request()->is('pemotongan') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                        <span x-show="!sidebarCollapsed" x-transition class="mx-2">Potong Cuti</span>
                    </a>

                    <!-- Jadwal Bulanan -->
                    <a class="flex items-center px-4 py-3 {{ request()->is('schedules') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/schedules" title="Jadwal Bulanan">
                        <i class="fa-solid fa-calendar-days w-6 text-lg {{ request()->is('schedules') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                        <span x-show="!sidebarCollapsed" x-transition class="mx-2">Jadwal Bulanan</span>
                    </a>

                    <!-- Pengaturan Formulir -->
                    <a class="flex items-center px-4 py-3 {{ request()->is('form-settings') ? 'text-white bg-indigo-600/90 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-100' }} rounded-xl transition-all duration-300 group overflow-hidden whitespace-nowrap" href="/form-settings" title="Pengaturan Form">
                        <i class="fa-solid fa-gear w-6 text-lg {{ request()->is('form-settings') ? 'text-white' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"></i>
                        <span x-show="!sidebarCollapsed" x-transition class="mx-2">Pengaturan Form</span>
                    </a>
                </div>
            </div>
            @endif
    </nav>
</div>
</aside>
