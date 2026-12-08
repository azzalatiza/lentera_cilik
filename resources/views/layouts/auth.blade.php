<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lentera Cilik') - Posyandu & Tumbuh Kembang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-[#F8FAF8]">
    <div class="w-full @yield('card_width', 'max-w-md')">
        <!-- Brand Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-[#163323] text-white shadow-md mb-3 border border-[#244C36]">
                <svg class="w-9 h-9 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h1 class="text-2xl font-black text-[#0F2418] tracking-tight">Lentera Cilik</h1>
            <p class="text-xs sm:text-sm text-[#475569] font-medium mt-1">Sistem Informasi Posyandu & Pemantauan Tumbuh Kembang Anak</p>
        </div>

        <!-- Card Container -->
        <div class="bg-white rounded-3xl p-8 shadow-md border-2 border-[#163323]/25">
            @if (session('success'))
                <div class="mb-5 p-4 rounded-2xl bg-[#EDFBD3] border border-[#BAF817] text-[#163323] text-sm flex items-center gap-2.5 font-medium shadow-xs">
                    <svg class="w-5 h-5 text-[#163323] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 p-4 rounded-2xl bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-sm flex items-center gap-2.5 font-medium shadow-xs">
                    <svg class="w-5 h-5 text-[#DC2626] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-sm shadow-xs font-medium">
                    <div class="font-bold flex items-center gap-2 mb-1.5 text-[#B91C1C]">
                        <svg class="w-4 h-4 text-[#DC2626]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Perhatian:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-xs text-[#7F1D1D]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <div class="text-center mt-6 text-xs text-[#64748B] font-medium">
            &copy; {{ date('Y') }} Lentera Cilik — Menjaga Tumbuh Kembang Generasi Bangsa
        </div>
    </div>

    <!-- CSRF Token Keep-Alive & Auto-Refresh Script -->
    <script>
        (function() {
            function refreshCsrfToken() {
                fetch('{{ route("csrf.refresh") }}', {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data && data.token) {
                        document.querySelectorAll('input[name="_token"]').forEach(function(input) {
                            input.value = data.token;
                        });
                        var meta = document.querySelector('meta[name="csrf-token"]');
                        if (meta) meta.setAttribute('content', data.token);
                    }
                })
                .catch(function() {});
            }

            setInterval(refreshCsrfToken, 5 * 60 * 1000);

            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    refreshCsrfToken();
                }
            });
        })();
    </script>
</body>
</html>
