@php
    $authUser = auth()->user();

    // [label, ikon, nama route, pola route aktif]
    if ($authUser->isAdmin()) {
        $menu = [
            ['Dashboard', 'bi-grid-1x2', 'admin.dashboard', 'admin.dashboard'],
            ['Pelanggan', 'bi-people', 'admin.customers.index', 'admin.customers.*'],
            ['Layanan', 'bi-basket', 'admin.services.index', 'admin.services.*'],
            ['Pesanan', 'bi-receipt', 'admin.orders.index', 'admin.orders.*'],
            ['Pembayaran', 'bi-credit-card', 'admin.payments.index', 'admin.payments.*'],
            ['Laporan', 'bi-bar-chart-line', 'admin.reports.index', 'admin.reports.*'],
            ['Monitoring User', 'bi-person-lines-fill', 'admin.user-monitoring.index', 'admin.user-monitoring.*'],
            ['Profil', 'bi-person-gear', 'admin.profile', 'admin.profile*'],
        ];
    } elseif ($authUser->isCashier()) {
        $menu = [
            ['Dashboard', 'bi-grid-1x2', 'cashier.dashboard', 'cashier.dashboard'],
        ];
    } else {
        $menu = [
            ['Dashboard', 'bi-grid-1x2', 'customer.dashboard', 'customer.dashboard'],
            ['Pesanan Saya', 'bi-bag', 'customer.orders.index', 'customer.orders.*'],
            ['Riwayat Transaksi', 'bi-clock-history', 'customer.transactions.index', 'customer.transactions.*'],
            ['Daftar Layanan', 'bi-basket', 'services', 'services'],
            ['Profil', 'bi-person-gear', 'customer.profile', 'customer.profile*'],
        ];
    }
@endphp

<div class="sidebar-brand">
    <a href="{{ route('landing') }}" class="brand brand-light">
        <span class="brand-icon"><i class="bi bi-droplet-half"></i></span>
        <span class="brand-name">Tugas Akhir Web Laundry</span>
    </a>
</div>

<nav class="sidebar-nav">
    <div class="sidebar-label">Menu</div>
    @foreach ($menu as [$label, $icon, $routeName, $activePattern])
        @if (Route::has($routeName))
            <a href="{{ route($routeName) }}" class="sidebar-link {{ request()->routeIs($activePattern) ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i><span>{{ $label }}</span>
            </a>
        @else
            <span class="sidebar-link disabled" title="Tersedia di tahap pengembangan berikutnya">
                <i class="bi {{ $icon }}"></i><span>{{ $label }}</span><small class="soon">Segera</small>
            </span>
        @endif
    @endforeach

    <div class="sidebar-label mt-3">Lainnya</div>
    <a href="{{ route('landing') }}" class="sidebar-link"><i class="bi bi-house-door"></i><span>Beranda Situs</span></a>
</nav>

<div class="sidebar-user">
    <span class="avatar">{{ strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
    <div class="min-w-0">
        <div class="sidebar-user-name text-truncate">{{ $authUser->name }}</div>
        <small class="text-white-50">{{ $authUser->isAdmin() ? 'Administrator' : ($authUser->isCashier() ? 'Kasir' : 'Pelanggan') }}</small>
    </div>
</div>
