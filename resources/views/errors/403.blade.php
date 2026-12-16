@include('errors.page', [
    'code' => '403',
    'heading' => $exception->getMessage() ?: 'Kamu tidak punya akses ke halaman ini.',
    'text' => 'Kalau menurutmu ini keliru, minta kode undangan ke bendahara kos.',
])
