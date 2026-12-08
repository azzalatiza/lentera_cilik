{{-- Layout Utama Dashboard (Sidebar, Topbar, Notifikasi, Chart.js) | Dipakai semua halaman setelah login --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lentera Cilik') - Sistem Posyandu & Tumbuh Kembang</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Chart.js for Growth Curve -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8FAF8;
            color: #1E293B;
            -webkit-font-smoothing: antialiased;
        }

        /* Print-Ready Stylesheet */
        @media print {
            aside, header, nav, .no-print, button, form[action*="logout"], [role="navigation"] {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
                font-size: 9.5pt !important;
            }
            main {
                overflow: visible !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .p-6, .p-8 {
                padding: 0.75rem !important;
            }
            .space-y-6 > * + * {
                margin-top: 0.85rem !important;
            }
            .shadow-lg, .shadow-md, .shadow-xs, .shadow-2xl, .shadow-sm, .shadow-2xs {
                box-shadow: none !important;
            }
            .print-only {
                display: block !important;
            }
            .border-2 {
                border-width: 1px !important;
                border-color: #CBD5E1 !important;
            }
            .rounded-3xl, .rounded-2xl {
                border-radius: 8px !important;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            canvas {
                max-width: 100% !important;
                height: auto !important;
            }
            .print-avoid-break {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            @page {
                size: A4 portrait;
                margin: 0.8cm;
            }
        }

        @media screen {
            .print-only {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col md:flex-row antialiased bg-[#F8FAF8]">
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-[#163323] text-white flex-shrink-0 flex flex-col justify-between p-5 md:min-h-screen shadow-lg">
        <div>
            <!-- Brand Logo -->
            <div class="flex items-center gap-3 px-2 py-3 mb-6 border-b-2 border-[#244C36]">
                <div class="w-10 h-10 rounded-xl bg-[#BAF817] text-[#163323] flex items-center justify-center font-black shadow-md flex-shrink-0 border border-[#163323]">
                    <svg class="w-6 h-6 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight block text-white leading-tight">Lentera Cilik</span>
                    <span class="text-[11px] text-[#BAF817] font-semibold">Posyandu & Tumbuh Kembang</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5 text-sm">
                <a href="{{ route('dashboard') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('balita.index') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('balita.*') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('balita.*') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Data Balita</span>
                </a>

                @if(auth()->user()->isKader())
                <a href="{{ route('pemeriksaan.create') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('pemeriksaan.create') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pemeriksaan.create') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Catat Pemeriksaan</span>
                </a>
                @endif

                <a href="{{ route('jadwal.index') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('jadwal.*') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('jadwal.*') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Jadwal Posyandu</span>
                </a>

                <a href="{{ route('imunisasi.index') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('imunisasi.*') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('imunisasi.*') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    <span>Imunisasi</span>
                </a>

                @if(auth()->user()->isAdmin())
                <div class="pt-4 pb-1">
                    <span class="text-[10px] font-bold text-[#BAF817] uppercase tracking-wider px-3">Administrasi</span>
                </div>

                <a href="{{ route('users.index') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('users.*') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('users.*') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Kelola Pengguna</span>
                </a>

                <a href="{{ route('posyandu.index') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('posyandu.*') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('posyandu.*') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Master Posyandu</span>
                </a>

                <a href="{{ route('activity_logs.index') }}" 
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition duration-150 {{ request()->routeIs('activity_logs.*') ? 'bg-[#1E432F] text-white font-bold border-l-4 border-[#BAF817] shadow-sm' : 'text-slate-300 hover:bg-[#1E432F]/70 hover:text-white font-medium border-l-4 border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('activity_logs.*') ? 'text-[#BAF817]' : 'text-slate-400 group-hover:text-[#BAF817]' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Log Aktivitas</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- User Profile Card -->
        <div class="pt-4 border-t-2 border-[#244C36] mt-6">
            <div class="flex items-center gap-3 px-2 py-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-[#BAF817] text-[#163323] font-black flex items-center justify-center text-sm flex-shrink-0 shadow-sm border border-[#163323]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider mt-0.5
                        {{ auth()->user()->isAdmin() ? 'bg-[#BAF817] text-[#163323]' : (auth()->user()->isKader() ? 'bg-[#BAF817]/25 text-[#BAF817] border border-[#BAF817]/40' : 'bg-white/20 text-white') }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-[#1E432F] transition cursor-pointer">
                    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar dari Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Topbar -->
        <header class="bg-white border-b-2 border-[#163323]/20 px-6 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3 shadow-xs sticky top-0 z-10 no-print">
            <div class="min-w-0 pr-2">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-lg md:text-xl font-black text-[#0F2418] tracking-tight">@yield('header_title', 'Lentera Cilik')</h1>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#F8FAF8] border border-[#CBD5E1] text-[11px] font-semibold text-[#64748B] whitespace-nowrap shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
                    </span>
                </div>
                <p class="text-xs text-[#64748B] font-medium mt-0.5 line-clamp-1">@yield('header_subtitle', 'Sistem Pencatatan Posyandu Terintegrasi')</p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0 flex-wrap">
                @yield('topbar_actions')
            </div>
        </header>

        <!-- Page Body -->
        <div class="p-6 flex-1">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-5 p-3.5 px-4 rounded-2xl bg-white border-2 border-[#163323]/20 text-[#0F2418] text-xs font-semibold flex items-center justify-between shadow-xs transition-all">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#EDFBD3] text-[#163323] border border-[#163323]/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.closest('.mb-5').remove()" class="text-[#64748B] hover:text-[#0F2418] p-1 rounded-lg transition cursor-pointer" title="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-3.5 px-4 rounded-2xl bg-white border-2 border-[#DC2626]/25 text-[#991B1B] text-xs font-semibold flex items-center justify-between shadow-xs transition-all">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#FEF2F2] text-[#DC2626] border border-[#DC2626]/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.closest('.mb-5').remove()" class="text-[#64748B] hover:text-[#991B1B] p-1 rounded-lg transition cursor-pointer" title="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-3.5 px-4 rounded-2xl bg-white border-2 border-[#DC2626]/25 text-[#991B1B] text-xs font-semibold flex items-center justify-between shadow-xs transition-all">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#FEF2F2] text-[#DC2626] border border-[#DC2626]/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </span>
                        <div>
                            <span class="font-bold text-[#B91C1C]">Mohon periksa kembali:</span>
                            <ul class="list-disc list-inside mt-0.5 font-medium space-y-0.5 text-[#7F1D1D]">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" onclick="this.closest('.mb-5').remove()" class="text-[#64748B] hover:text-[#991B1B] p-1 rounded-lg transition cursor-pointer" title="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
