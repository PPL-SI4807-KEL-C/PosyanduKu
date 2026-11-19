<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PosyanduKu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    {{-- Navigation Bar --}}
    <nav class="bg-emerald-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-white font-bold text-xl tracking-wide">
                        🏥 PosyanduKu
                    </a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('vaksin.index') }}"
                           class="text-emerald-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">
                            Jenis Vaksin
                        </a>
                        <a href="{{ route('imunisasi.index') }}"
                           class="text-emerald-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">
                            Catatan Imunisasi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div class="md:hidden border-t border-emerald-500 px-4 pb-3 pt-2 space-y-1">
            <a href="{{ route('vaksin.index') }}"
               class="block text-emerald-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                Jenis Vaksin
            </a>
            <a href="{{ route('imunisasi.index') }}"
               class="block text-emerald-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                Catatan Imunisasi
            </a>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-100 border-t mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-4 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} PosyanduKu — Sistem Informasi Posyandu
        </div>
    </footer>
</body>
</html>
