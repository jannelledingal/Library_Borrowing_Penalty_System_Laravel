<nav x-data="{ open: false }" class="bg-slate-900 border-b border-slate-700 shadow-2xl sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <div class="shrink-0 flex items-center group">
                    <a href="{{ route('books.index') }}" class="flex items-center space-x-3">
                        <div class="bg-indigo-600 p-2 rounded-xl group-hover:rotate-6 transition-transform duration-300 shadow-lg shadow-indigo-500/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-white hidden md:block">
                            Librarian<span class="text-indigo-400">Hub</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex">
                    @php
                        $navStyle = "px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 ease-in-out ";
                        $active = "bg-indigo-600 text-white shadow-md shadow-indigo-500/20";
                        $inactive = "text-slate-400 hover:text-white hover:bg-slate-800";
                    @endphp

                    <a href="{{ route('books.index') }}" class="{{ $navStyle }} {{ request()->routeIs('books.*') ? $active : $inactive }}">
                        {{ __('Books') }}
                    </a>
                    <a href="{{ route('members.index') }}" class="{{ $navStyle }} {{ request()->routeIs('members.*') ? $active : $inactive }}">
                        {{ __('Members') }}
                    </a>
                    <a href="{{ route('borrowings.index') }}" class="{{ $navStyle }} {{ request()->routeIs('borrowings.*') ? $active : $inactive }}">
                        {{ __('Borrowings') }}
                    </a>
                    <a href="{{ route('penalties.index') }}" class="{{ $navStyle }} {{ request()->routeIs('penalties.*') ? $active : $inactive }}">
                        {{ __('Penalties') }}
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <div class="flex flex-col items-end">
                    <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Administrator</span>
                    <span class="text-sm font-medium text-slate-200">{{ Auth::user()->name }}</span>
                </div>
                
                <div class="h-8 w-px bg-slate-700 mx-2"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-slate-800 hover:bg-red-900/40 text-slate-300 hover:text-red-400 px-4 py-2 rounded-lg text-sm font-bold border border-slate-700 hover:border-red-800/50 transition-all">
                        {{ __('Sign Out') }}
                    </button>
                </form>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-900 border-t border-slate-800">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')" class="rounded-lg text-slate-300">Books</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('members.index')" :active="request()->routeIs('members.*')" class="rounded-lg text-slate-300">Members</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('borrowings.index')" :active="request()->routeIs('borrowings.*')" class="rounded-lg text-slate-300">Borrowings</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('penalties.index')" :active="request()->routeIs('penalties.*')" class="rounded-lg text-slate-300">Penalties</x-responsive-nav-link>
        </div>
        
        <div class="pt-4 pb-1 border-t border-slate-800">
            <div class="px-4 flex justify-between items-center">
                <div>
                    <div class="font-bold text-white uppercase text-xs tracking-widest">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-red-500 uppercase">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>