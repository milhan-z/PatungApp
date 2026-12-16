<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi {{ $settlement->receiptNumber() }}</title>
    @include('pdf.styles')
    <style>
        @page { margin: 16mm 18mm; }
        .amount { font-size: 22pt; font-weight: bold; margin: 10pt 0 14pt; }
        .meta td { border: none; padding: 3pt 0; }
        .meta td.label { color: #5F5B55; width: 34%; }
    </style>
</head>
<body>
    <table class="meta">
        <tr>
            <td style="padding: 0"><p class="brand">PATUNGAPP</p><h1>Kuitansi Pembayaran</h1></td>
            <td class="num" style="padding: 0; vertical-align: bottom"><p class="muted">Nomor</p><p class="bold">{{ $settlement->receiptNumber() }}</p></td>
        </tr>
    </table>

    <p class="amount">{{ rupiah($settlement->amount) }}</p>

    <table class="meta">
        <tr><td class="label">Dari</td><td class="bold">{{ $settlement->fromUser->name }}</td></tr>
        <tr><td class="label">Kepada</td><td class="bold">{{ $settlement->toUser->name }}</td></tr>
        <tr><td class="label">Tanggal transfer</td><td>{{ $settlement->paid_at->translatedFormat('j F Y') }}</td></tr>
        <tr><td class="label">Status</td><td>Dikonfirmasi pada {{ $settlement->responded_at->translatedFormat('j F Y, H.i') }} WIB</td></tr>
        <tr><td class="label">Kos</td><td>{{ $settlement->house->name }}</td></tr>
        @if ($settlement->note)
            <tr><td class="label">Catatan</td><td>{{ $settlement->note }}</td></tr>
        @endif
    </table>

    <p class="muted" style="margin-top: 18pt; font-size: 8pt">Kuitansi ini dibuat otomatis oleh PatungApp setelah penerima mengonfirmasi pembayaran.</p>
</body>
</html>
