{{--
    Tampilan saat data kosong.
    @include('partials.empty-state', ['icon' => 'bi-inbox', 'title' => 'Belum ada data', 'text' => 'Keterangan singkat.'])
--}}
<div class="empty-state">
    <div class="empty-state-icon"><i class="bi {{ $icon ?? 'bi-inbox' }}"></i></div>
    <h6 class="mb-1">{{ $title ?? 'Belum ada data' }}</h6>
    @if (!empty($text))
        <p class="text-muted mb-0">{{ $text }}</p>
    @endif
</div>
