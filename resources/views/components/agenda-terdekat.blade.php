{{--
    Daftar kegiatan posyandu terdekat untuk dashboard.
    Pemakaian: <x-agenda-terdekat :agenda="$ringkasan['jadwal_terdekat']" :tampilkan-posyandu="true" />
    Setiap item berisi kegiatan, tanggal, jam, lokasi, posyandu, dan jumlah_hadir (RSVP hadir).
--}}
@props(['agenda', 'tampilkanPosyandu' => false])

@if ($agenda === [])
    <p class="text-sm text-slate-500">Belum ada jadwal kegiatan mendatang.</p>
@else
    <ul class="space-y-3 text-sm">
        @foreach ($agenda as $item)
            <li class="flex items-start gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <x-ikon nama="kalender" class="size-[18px]" />
                </span>
                <div class="min-w-0">
                    <p class="truncate font-semibold text-slate-900">{{ $item->kegiatan }}</p>
                    <p class="text-xs text-slate-500">
                        {{ \Illuminate\Support\Carbon::parse($item->tanggal)->translatedFormat('D, j M') }}
                        · {{ substr($item->jam, 0, 5) }}
                        · {{ $item->jumlah_hadir }} balita hadir
                    </p>
                    <p class="truncate text-xs text-slate-500">
                        {{ $item->lokasi }}@if ($tampilkanPosyandu) · {{ $item->posyandu }}@endif
                    </p>
                </div>
            </li>
        @endforeach
    </ul>
@endif
