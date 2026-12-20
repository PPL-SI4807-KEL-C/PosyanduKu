{{--
    Banner sambutan di bagian atas dashboard.
    Pemakaian: <x-sapaan judul="Dashboard Admin" :nama="$user->name" />
--}}
@props(['judul', 'nama'])

<div {{ $attributes->class('relative mb-6 overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-900 px-6 py-7 text-white shadow-md sm:px-8') }}>
    <div class="pointer-events-none absolute -right-10 -top-16 size-56 rounded-full bg-white/10"></div>
    <div class="pointer-events-none absolute -bottom-20 right-24 size-44 rounded-full bg-amber-300/15"></div>
    <h1 class="relative text-2xl font-extrabold tracking-tight">{{ $judul }}</h1>
    <p class="relative mt-1 text-emerald-100">Selamat datang, {{ $nama }}.</p>
</div>
