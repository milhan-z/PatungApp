@props(['id', 'labels', 'values', 'colors' => null, 'horizontal' => false, 'label', 'currency' => true])

@php
    $height = $horizontal ? max(120, count($labels) * 36 + 24) : 240;
@endphp

<div {{ $attributes->merge(['class' => 'relative']) }} style="height: {{ $height }}px">
    <canvas id="{{ $id }}" role="img" aria-label="{{ $label }}"></canvas>
</div>
<div class="sr-only">
<table>
    <caption>{{ $label }}</caption>
    @foreach ($labels as $i => $text)
        <tr><th scope="row">{{ $text }}</th><td>{{ $currency ? rupiah($values[$i]) : $values[$i] }}</td></tr>
    @endforeach
</table>
</div>

@once
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js" defer></script>
    @endpush
@endonce

@push('scripts')
    <script>
        // Tunggu webfont selesai dimuat supaya lebar label sumbu diukur dengan font yang benar.
        window.addEventListener('DOMContentLoaded', () => document.fonts.ready.then(() => {
            if (!window.Chart) return;
            const currency = @js($currency);
            const format = (value) => currency ? 'Rp' + Number(value).toLocaleString('id-ID') : Number(value).toLocaleString('id-ID');
            const horizontal = @js($horizontal);
            const valueAxis = {
                beginAtZero: true,
                grid: { color: '#EEECE6' },
                border: { display: false },
                ticks: {
                    color: '#5F5B55',
                    font: { family: 'Plus Jakarta Sans', size: 12 },
                    precision: 0,
                    maxRotation: 0,
                    autoSkip: true,
                    maxTicksLimit: horizontal ? 4 : 6,
                    callback: (value) => currency
                        ? (value >= 1000000000 ? 'Rp' + (value / 1000000000).toLocaleString('id-ID') + ' M' : value >= 1000000 ? 'Rp' + (value / 1000000).toLocaleString('id-ID') + ' jt' : value >= 1000 ? 'Rp' + (value / 1000) + 'rb' : 'Rp' + value)
                        : value,
                },
            };
            const labelAxis = {
                grid: { display: false },
                border: { color: '#E4E2DD' },
                ticks: { color: '#1C1B19', font: { family: 'Plus Jakarta Sans', size: 12 }, maxRotation: 0, autoSkip: true },
            };
            new Chart(document.getElementById(@js($id)), {
                type: 'bar',
                data: {
                    labels: @js(array_values($labels)),
                    datasets: [{
                        data: @js(array_values($values)),
                        backgroundColor: @js($colors ? array_values($colors) : '#1F3A32'),
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: horizontal ? 22 : 40,
                    }],
                },
                options: {
                    indexAxis: horizontal ? 'y' : 'x',
                    maintainAspectRatio: false,
                    animation: { duration: 300 },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1C1B19',
                            padding: 10,
                            displayColors: false,
                            callbacks: { label: (ctx) => format(ctx.raw) },
                        },
                    },
                    scales: horizontal ? { x: valueAxis, y: labelAxis } : { x: labelAxis, y: valueAxis },
                },
            });
        }));
    </script>
@endpush
