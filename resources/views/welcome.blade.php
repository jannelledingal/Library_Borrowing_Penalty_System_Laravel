<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LibrarianHub | Professional Library Management</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-950 text-slate-200 font-sans selection:bg-indigo-500 selection:text-white">
    <div class="fixed inset-0 overflow-hidden -z-10">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-indigo-900/20 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-blue-900/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="min-h-screen flex flex-col">
        <header class="w-full max-w-7xl mx-auto px-6 py-8 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-indigo-600 p-2 rounded-xl shadow-lg shadow-indigo-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="text-2xl font-bold tracking-tight text-white">Librarian<span class="text-indigo-400">Hub</span></span>
            </div>

            @if (Route::has('login'))
                <nav class="flex space-x-4">
                    @auth
                        <a href="{{ url('/books') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition-all shadow-lg shadow-indigo-500/25">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-slate-300 hover:text-white font-medium transition-colors">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl border border-slate-700 hover:border-slate-500 text-white font-medium transition-all bg-slate-900/50 backdrop-blur-sm">Get Started</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="flex-grow flex items-center px-6 py-12">
            <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center w-full">
                <div class="space-y-8">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-bold uppercase tracking-widest">
                        <span>v2.0 is now live</span>
                        <span class="w-1 h-1 rounded-full bg-indigo-400"></span>
                        <span class="animate-pulse">New UI</span>
                    </div>
                    
                    <h1 class="text-6xl lg:text-7xl font-extrabold text-white leading-[1.1] tracking-tight">
                        Organize your <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-400">knowledge.</span>
                    </h1>
                    
                    <p class="text-xl text-slate-400 leading-relaxed max-w-lg">
                        The ultimate administrative suite for modern libraries. Manage books, track members, and handle borrowings with surgical precision.
                    </p>

                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-6">
                        @auth
                            <a href="{{ url('/books') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white text-lg font-bold transition-all transform hover:-translate-y-1 shadow-2xl shadow-indigo-500/40">
                                Enter Dashboard
                                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white text-lg font-bold transition-all transform hover:-translate-y-1 shadow-2xl shadow-indigo-500/40">
                                Start Your Library
                                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 relative">
                    <div class="absolute inset-0 bg-indigo-500/20 blur-[100px] -z-10"></div>
                    <div class="space-y-4">
                        <div class="p-6 rounded-3xl bg-slate-900/50 border border-slate-800 backdrop-blur-md">
                            <div class="text-indigo-400 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            </div>
                            <h3 class="text-white font-bold mb-2">Inventory Control</h3>
                            <p class="text-sm text-slate-500">Track thousands of books across multiple categories effortlessly.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-indigo-900/20 border border-indigo-500/30 backdrop-blur-md translate-x-4">
                            <div class="text-indigo-400 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <h3 class="text-white font-bold mb-2">Member Tracking</h3>
                            <p class="text-sm text-slate-500">Keep detailed records of all your readers and their borrowing habits.</p>
                        </div>
                    </div>
                    <div class="space-y-4 pt-12">
                        <div class="p-6 rounded-3xl bg-slate-900/50 border border-slate-800 backdrop-blur-md">
                            <div class="text-indigo-400 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            </div>
                            <h3 class="text-white font-bold mb-2">Smart Borrowing</h3>
                            <p class="text-sm text-slate-500">Automated tracking for due dates and library circulation.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-slate-900/50 border border-slate-800 backdrop-blur-md translate-x-4">
                            <div class="text-indigo-400 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <h3 class="text-white font-bold mb-2">Penalty System</h3>
                            <p class="text-sm text-slate-500">Manage late returns and penalties with automated calculations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="w-full max-w-7xl mx-auto px-6 py-12 border-t border-slate-900 text-center">
            <p class="text-slate-500 text-sm">
                &copy; {{ date('Y') }} LibrarianHub. Built for administrative excellence. Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </p>
        </footer>
    </div>
</body>
</html>