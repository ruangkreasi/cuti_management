<header class="bg-white/80 backdrop-blur-md border-b border-slate-200/60 sticky top-0 z-40 w-full shadow-sm">
    <div class="flex items-center justify-between px-4 sm:px-8 lg:px-10 h-20">
        <!-- Mobile menu button -->
        <button @click="sidebarOpen = true" class="text-slate-500 hover:text-slate-800 focus:outline-none md:hidden bg-slate-50 hover:bg-slate-100 p-2.5 rounded-xl transition-colors">
            <i class="fa-solid fa-bars-staggered text-xl"></i>
        </button>

        <div class="hidden md:flex flex-1 items-center space-x-4">
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center gap-3">
                <?= $title ?? 'Dashboard' ?>
            </h1>
        </div>

        <div class="flex items-center gap-5 lg:gap-6">
            <!-- Notifications -->
            <button class="relative p-2.5 text-slate-400 hover:text-indigo-600 transition-colors hover:bg-indigo-50 rounded-full">
                <span class="absolute top-1 right-1.5 h-2.5 w-2.5 rounded-full bg-rose-500 ring-4 ring-white"></span>
                <i class="fa-regular fa-bell text-xl"></i>
            </button>

            <!-- Profile Dropdown -->
            <div class="relative" x-data="{ profileOpen: false }" @click.away="profileOpen = false">
                <button @click="profileOpen = !profileOpen" class="flex items-center space-x-3 relative focus:outline-none p-1.5 rounded-full hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                    <img class="w-10 h-10 rounded-full object-cover border-2 border-indigo-100 shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff&font-size=0.4" alt="User avatar">
                    <div class="hidden sm:flex flex-col items-start pr-2">
                        <span class="text-sm font-bold text-slate-800 leading-none">{{ Auth::user()->name }}</span>
                        @if (Auth::user()->role !== 'admin')
                        <span class="text-[11px] text-emerald-600 font-semibold mt-1 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100/50">Sisa Cuti: @if(isset($balance)) {{ $balance->remaining }} @else ? @endif Hari</span>
                        @else
                        <span class="text-[11px] text-slate-500 font-medium mt-1">Super Administrator</span>
                        @endif
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs text-slate-400 hidden sm:block pr-1 transition-transform duration-300" :class="profileOpen ? 'rotate-180' : ''"></i>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="profileOpen" 
                     x-transition:enter="transition ease-out duration-200" 
                     x-transition:enter-start="transform opacity-0 scale-95 translate-y-2" 
                     x-transition:enter-end="transform opacity-100 scale-100 translate-y-0" 
                     x-transition:leave="transition ease-in duration-150" 
                     x-transition:leave-start="transform opacity-100 scale-100 translate-y-0" 
                     x-transition:leave-end="transform opacity-0 scale-95 translate-y-2" 
                     class="absolute right-0 mt-4 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 ring-1 ring-slate-900/5 focus:outline-none z-50 overflow-hidden" style="display: none;">
                    
                    <div class="px-5 py-4 border-b border-slate-50 sm:hidden bg-slate-50/50">
                        <p class="text-base text-slate-900 font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 font-medium truncate mt-1">{{ Auth::user()->email }}</p>
                        @if (Auth::user()->role !== 'admin')
                        <div class="mt-3 inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
                            Sisa Cuti: @if(isset($balance)) {{ $balance->remaining }} @else ? @endif Hari
                        </div>
                        @endif
                    </div>
                    
                    <a href="/profile" class="block px-5 py-2.5 mt-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors flex items-center group">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center mr-3 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors text-slate-500">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        Profil Saya
                    </a>
                    <a href="/profile/password" class="block px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors flex items-center group">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center mr-3 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors text-slate-500">
                            <i class="fa-solid fa-gear"></i>
                        </div>
                        Pengaturan
                    </a>
                    <div class="border-t border-slate-100 my-2"></div>
                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="block w-full text-left px-5 py-2.5 text-sm text-rose-600 hover:bg-rose-50 transition-colors flex items-center font-bold group">
                            <div class="w-8 h-8 rounded-full bg-rose-50 flex items-center justify-center mr-3 group-hover:bg-rose-500 group-hover:text-white transition-colors text-rose-500">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </div>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
