@if (session('status'))
    <p {{ $attributes->merge(['class' => 'rounded-control bg-positive-soft px-4 py-3 text-meta font-semibold text-positive']) }} role="status">{{ session('status') }}</p>
@endif
