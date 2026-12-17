<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Patungan {{ $house->name }} {{ $month->translatedFormat('F Y') }}</title>
    @include('pdf.styles')
</head>
<body>
    <div class="header">
        <p class="brand">PATUNGAPP</p>
    </div>
    <div class="footer">Dicetak {{ now()->translatedFormat('j F Y, H.i') }} WIB oleh {{ $printedBy }}</div>

    <h1>Laporan Patungan Bulanan</h1>
    <p class="bold">{{ $house->name }}</p>
    @if ($house->address)
        <p class="muted">{{ $house->address }}</p>
    @endif
    <p class="muted">Periode {{ $periodLabel }}</p>

    <h2>Ringkasan</h2>
    <table class="summary">
        <tr>
            <td><p class="label">Total pengeluaran</p><p class="value">{{ rupiah($total) }}</p></td>
            <td><p class="label">Jumlah transaksi</p><p class="value">{{ $count }}</p></td>
            <td><p class="label">Jumlah anggota</p><p class="value">{{ $memberCount }}</p></td>
            <td><p class="label">Rata-rata per orang</p><p class="value">{{ rupiah($average) }}</p></td>
        </tr>
    </table>

    <h2>Per kategori</h2>
    @if ($byCategory->isEmpty())
        <p class="muted">Tidak ada pengeluaran di periode ini.</p>
    @else
        <table>
            <thead>
                <tr><th>Kategori</th><th class="num">Jumlah transaksi</th><th class="num">Total</th><th class="num">Persentase</th></tr>
            </thead>
            <tbody>
                @foreach ($byCategory as $row)
                    <tr>
                        <td><span class="swatch" style="background-color: {{ $row['color'] }}"></span>{{ $row['name'] }}</td>
                        <td class="num">{{ $row['count'] }}</td>
                        <td class="num">{{ rupiah($row['total']) }}</td>
                        <td class="num">{{ number_format($row['percent'], 1, ',', '.') }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Rincian pengeluaran</h2>
    @if ($expenses->isEmpty())
        <p class="muted">Tidak ada pengeluaran di periode ini.</p>
    @else
        <table>
            <thead>
                <tr><th style="width: 18pt">No</th><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Dibayar oleh</th><th class="num">Jumlah</th></tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="white-space: nowrap">{{ $expense->expense_date->translatedFormat('j M Y') }}</td>
                        <td>{{ $expense->title }}</td>
                        <td>{{ $expense->category->name }}</td>
                        <td>{{ $expense->payer->name }}</td>
                        <td class="num">{{ rupiah($expense->amount) }}</td>
                    </tr>
                @endforeach
                <tr class="total">
                    <td colspan="5">Total Pengeluaran</td>
                    <td class="num">{{ rupiah($total) }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    <h2>Per anggota</h2>
    <table>
        <thead>
            <tr><th>Nama</th><th class="num">Saldo awal</th><th class="num">Menalangi</th><th class="num">Bagian</th><th class="num">Bayar/terima</th><th class="num">Saldo akhir</th></tr>
        </thead>
        <tbody>
            @foreach ($memberRows as $row)
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td class="num">{{ rupiah($row['opening'], true) }}</td>
                    <td class="num">{{ rupiah($row['paid']) }}</td>
                    <td class="num">{{ rupiah($row['share']) }}</td>
                    <td class="num">{{ rupiah($row['settled'], true) }}</td>
                    <td class="num bold">{{ rupiah($row['balance'], true) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="muted" style="margin-top: 4pt; font-size: 8pt">Saldo akhir = saldo awal + menalangi &minus; bagian + bayar/terima. Saldo awal adalah saldo sampai akhir bulan sebelumnya. Bayar/terima hanya menghitung pembayaran yang sudah dikonfirmasi. Saldo akhir positif berarti anggota lain berutang kepadanya, negatif berarti ia perlu membayar.</p>

    <h2>Saran pelunasan per akhir periode</h2>
    @if ($suggestions->isEmpty())
        <p>Semua anggota sudah lunas.</p>
    @else
        <table>
            <thead><tr><th>Dari</th><th>Kepada</th><th class="num">Jumlah</th></tr></thead>
            <tbody>
                @foreach ($suggestions as $s)
                    <tr><td>{{ $s['from'] }}</td><td>{{ $s['to'] }}</td><td class="num">{{ rupiah($s['amount']) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
