@extends('layouts.app')

@section('title', $menu['label'])

@section('content')
    <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">{{ $menu['label'] }}</h1>

    <x-kartu>
        @if ($sudahTersedia)
            <p class="text-sm">Fitur ini sudah tersedia.</p>
            <div class="mt-4">
                <x-tombol :href="route($menu['route'])">Buka {{ $menu['label'] }}</x-tombol>
            </div>
        @else
            <p class="text-sm">Fitur ini sedang dikembangkan.</p>
            <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                <dt class="text-slate-500">PBI</dt>
                <dd>{{ $menu['pbi'] }}</dd>
                <dt class="text-slate-500">PIC</dt>
                <dd>{{ $menu['pic'] }}</dd>
                <dt class="text-slate-500">Nama route</dt>
                <dd><code class="rounded-lg bg-slate-100 px-1">{{ $menu['route'] }}</code></dd>
            </dl>
        @endif
    </x-kartu>
@endsection
