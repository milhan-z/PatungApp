@php
    $house = $settlement->house;
    $logo = 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('icons/icon-192.png')));
    $words = ucfirst(terbilang($settlement->amount)).' rupiah';
    $purpose = 'Pelunasan patungan '.$house->name.($settlement->note ? ' ('.$settlement->note.')' : '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi {{ $settlement->receiptNumber() }}</title>
    @include('pdf.styles')
    <style>
        @page { margin: 10mm 12mm; }
        body { font-size: 9.5pt; }
        .frame { border: 1.2pt solid #1F3A32; padding: 10pt 14pt 10pt; }
        .head td { border: none; padding: 0; vertical-align: middle; }
        .head .title { font-size: 20pt; font-weight: bold; letter-spacing: 3pt; color: #1F3A32; text-align: right; }
        .rule { border-top: 0.8pt solid #1F3A32; margin: 8pt 0 6pt; }
        .rows td { border: none; padding: 5pt 0; vertical-align: top; }
        .rows td.label { width: 27%; color: #5F5B55; }
        .rows td.colon { width: 3%; color: #5F5B55; }
        .rows td.value { border-bottom: 0.6pt dotted #8A867F; }
        .words { background: #F1F4F2; font-style: italic; font-weight: bold; padding: 4pt 6pt !important; }
        .foot td { border: none; padding: 0; vertical-align: bottom; }
        .amount { display: inline-block; border: 1.2pt solid #1F3A32; border-left-width: 5pt; padding: 6pt 12pt; font-size: 16pt; font-weight: bold; }
        .stamp { display: inline-block; border: 1.6pt solid #2F6340; color: #2F6340; font-weight: bold; font-size: 11pt; letter-spacing: 2pt; padding: 2pt 8pt; transform: rotate(-8deg); }
        .sign { text-align: center; width: 42%; }
        .signname { font-weight: bold; border-top: 0.6pt solid #1C1B19; padding-top: 2pt; margin-top: 2pt; }
        .small { font-size: 7.5pt; color: #5F5B55; }
    </style>
</head>
<body>
    <div class="frame">
        <table class="head">
            <tr>
                <td style="width: 40pt"><img src="{{ $logo }}" width="34" height="34" alt=""></td>
                <td>
                    <p class="bold" style="font-size: 11pt">{{ $house->name }}</p>
                    <p class="small">{{ $house->address ?: 'Dicatat dengan PatungApp' }}</p>
                </td>
                <td style="width: 45%">
                    <p class="title">KUITANSI</p>
                    <p class="num small">No. <span class="bold" style="color: #1C1B19">{{ $settlement->receiptNumber() }}</span></p>
                </td>
            </tr>
        </table>

        <div class="rule"></div>

        <table class="rows">
            <tr><td class="label">Sudah terima dari</td><td class="colon">:</td><td class="value bold">{{ $settlement->fromUser->name }}</td></tr>
            <tr><td class="label">Uang sejumlah</td><td class="colon">:</td><td class="value words">{{ $words }}</td></tr>
            <tr><td class="label">Untuk pembayaran</td><td class="colon">:</td><td class="value">{{ $purpose }}</td></tr>
            <tr><td class="label">Tanggal transfer</td><td class="colon">:</td><td class="value">{{ $settlement->paid_at->translatedFormat('j F Y') }}</td></tr>
        </table>

        <table class="foot" style="margin-top: 12pt">
            <tr>
                <td>
                    <span class="amount">{{ rupiah($settlement->amount) }}</span>
                    <p class="small" style="margin-top: 8pt">Dikonfirmasi penerima di PatungApp<br>{{ $settlement->responded_at->translatedFormat('j F Y, H.i') }} WIB</p>
                </td>
                <td class="sign">
                    <p>{{ $settlement->responded_at->translatedFormat('j F Y') }}</p>
                    <p>Penerima,</p>
                    <div style="height: 34pt; padding-top: 8pt"><span class="stamp">LUNAS</span></div>
                    <p class="signname">{{ $settlement->toUser->name }}</p>
                </td>
            </tr>
        </table>
    </div>

    <p class="small" style="margin-top: 5pt">Kuitansi ini dibuat otomatis oleh PatungApp setelah penerima mengonfirmasi pembayaran.</p>
</body>
</html>
