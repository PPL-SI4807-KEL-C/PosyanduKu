<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan SKDN {{ $laporan->posyandu->nama }} — {{ $laporan->periode }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .angka { text-align: center; }
        .catatan { margin-top: 16px; padding: 8px; border: 1px solid #fcd34d; background: #fffbeb; }
        .kaki { margin-top: 32px; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Laporan SKDN Posyandu</h1>
    <p class="muted">PosyanduKu · {{ $laporan->posyandu->nama }} · Periode {{ $laporan->periode }}</p>

    <table>
        <tr><th>Posyandu</th><td>{{ $laporan->posyandu->nama }}</td></tr>
        <tr><th>Periode</th><td>{{ $laporan->periode }}</td></tr>
        <tr><th>Dibuat oleh</th><td>{{ $laporan->kader->user->name ?? '-' }}</td></tr>
        <tr><th>Diverifikasi oleh</th><td>{{ $laporan->verifikator->name ?? '-' }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst($laporan->status) }}</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th class="angka">S (Sasaran)</th>
                <th class="angka">K (Punya KMS)</th>
                <th class="angka">D (Ditimbang)</th>
                <th class="angka">N (Berat Naik)</th>
                <th class="angka">D/S</th>
                <th class="angka">N/D</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="angka">{{ $laporan->s }}</td>
                <td class="angka">{{ $laporan->k }}</td>
                <td class="angka">{{ $laporan->d }}</td>
                <td class="angka">{{ $laporan->n }}</td>
                <td class="angka">{{ $laporan->persenDS() !== null ? $laporan->persenDS().'%' : '-' }}</td>
                <td class="angka">{{ $laporan->persenND() !== null ? $laporan->persenND().'%' : '-' }}</td>
            </tr>
        </tbody>
    </table>

    @if ($laporan->catatan_admin)
        <div class="catatan">
            <strong>Catatan admin:</strong> {{ $laporan->catatan_admin }}
        </div>
    @endif

    <p class="kaki muted">Dicetak dari PosyanduKu pada {{ now()->isoFormat('D MMMM YYYY HH:mm') }}.</p>
</body>
</html>
