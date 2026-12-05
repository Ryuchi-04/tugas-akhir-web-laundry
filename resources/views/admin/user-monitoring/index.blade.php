@extends('layouts.app')

@section('title', 'Monitoring User')
@section('page_title', 'Monitoring User')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Monitoring User</h1>
            <p class="text-muted mb-0">Pantau status aktivitas dan riwayat autentikasi pengguna.</p>
        </div>
        <span class="small text-muted"><i class="bi bi-arrow-clockwise me-1"></i>Diperbarui otomatis setiap 30 detik</span>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xxl-4 g-3 mb-4">
        @foreach ([
            ['label' => 'Total User', 'value' => $totalUsers, 'icon' => 'bi-people', 'color' => 'primary'],
            ['label' => 'User Online', 'value' => $onlineUsersCount, 'icon' => 'bi-person-check', 'color' => 'success'],
            ['label' => 'Total Login', 'value' => $totalLogins, 'icon' => 'bi-box-arrow-in-right', 'color' => 'success'],
            ['label' => 'Total Logout', 'value' => $totalLogouts, 'icon' => 'bi-box-arrow-right', 'color' => 'danger'],
        ] as $stat)
            <div class="col">
                <div class="card card-washify p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-{{ $stat['color'] }}-subtle text-{{ $stat['color'] }} flex-shrink-0" style="width: 2.75rem; height: 2.75rem;">
                            <i class="bi {{ $stat['icon'] }}"></i>
                        </span>
                        <div>
                            <div class="small text-muted">{{ $stat['label'] }}</div>
                            <div class="h5 mb-0">{{ number_format($stat['value'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <section class="card card-washify overflow-hidden mb-4" aria-labelledby="users-title">
        <div class="p-3 p-lg-4 pb-3">
            <h2 class="h5 mb-1" id="users-title">Status pengguna</h2>
            <p class="small text-muted mb-0">Status online berlaku jika aktivitas tercatat dalam 5 menit terakhir.</p>
        </div>

        @if ($users->isEmpty())
            @include('partials.empty-state', ['icon' => 'bi-people', 'title' => 'User tidak ditemukan', 'text' => 'Coba ubah pencarian atau filter yang digunakan.'])
        @else
            <div class="table-responsive">
                <table class="table table-washify align-middle">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                            <th scope="col">Terakhir Aktif</th>
                            <th scope="col">IP Address</th>
                            <th scope="col">Browser / Perangkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @php($isOnline = $user->is_online && $user->last_seen_at && $user->last_seen_at->greaterThanOrEqualTo($onlineSince))
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->isAdmin() ? 'Admin' : ($user->isCashier() ? 'Kasir' : 'Pelanggan') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $isOnline ? 'success' : 'secondary' }}">
                                        {{ $isOnline ? 'Online' : 'Offline' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">{{ $user->last_seen_at?->format('d/m/Y H:i:s') ?? 'Belum pernah aktif' }}</td>
                                <td class="text-nowrap">{{ $user->last_ip_address ?? '—' }}</td>
                                <td>
                                    <span>{{ \App\Support\ClientDetails::browser($user->last_user_agent) }}</span>
                                    <span class="text-muted">· {{ \App\Support\ClientDetails::device($user->last_user_agent) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-3 px-lg-4 pb-3">{{ $users->links() }}</div>
        @endif
    </section>

    <section class="card card-washify overflow-hidden" aria-labelledby="history-title">
        <div class="p-3 p-lg-4 pb-3">
            <h2 class="h5 mb-1" id="history-title">Riwayat Login / Logout</h2>
            <p class="small text-muted mb-0">Riwayat tersimpan sebagai snapshot dan tetap ada setelah akun dihapus.</p>
        </div>

        <form method="GET" action="{{ route('admin.user-monitoring.index') }}" class="px-3 px-lg-4 pb-3">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label small">Cari nama atau email</label>
                    <input type="search" id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" maxlength="100" placeholder="Nama atau email">
                </div>
                <div class="col-6 col-md-2">
                    <label for="role" class="form-label small">Role</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">Semua role</option>
                        <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                        <option value="customer" @selected(($filters['role'] ?? '') === 'customer')>Pelanggan</option>
                        <option value="kasir" @selected(($filters['role'] ?? '') === 'kasir')>Kasir</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="activity" class="form-label small">Aktivitas</label>
                    <select id="activity" name="activity" class="form-select">
                        <option value="">Semua aktivitas</option>
                        <option value="login" @selected(($filters['activity'] ?? '') === 'login')>Login</option>
                        <option value="logout" @selected(($filters['activity'] ?? '') === 'logout')>Logout</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="date_from" class="form-label small">Dari tanggal</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-md-2">
                    <label for="date_to" class="form-label small">Sampai tanggal</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-washify"><i class="bi bi-search me-1"></i>Filter</button>
                    <a href="{{ route('admin.user-monitoring.index') }}" class="btn btn-outline-washify">Reset</a>
                </div>
            </div>
        </form>

        @if ($histories->isEmpty())
            @include('partials.empty-state', ['icon' => 'bi-clock-history', 'title' => 'Belum ada riwayat', 'text' => 'Aktivitas login dan logout yang sesuai filter akan muncul di sini.'])
        @else
            <div class="table-responsive">
                <table class="table table-washify align-middle">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama User</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Aktivitas</th>
                            <th scope="col">IP Address</th>
                            <th scope="col">Browser / Perangkat</th>
                            <th scope="col">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($histories as $history)
                            <tr>
                                <td>{{ $histories->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $history->user_name }}</td>
                                <td>{{ $history->user_email }}</td>
                                <td>{{ $history->user_role === \App\Models\User::ROLE_ADMIN ? 'Admin' : ($history->user_role === \App\Models\User::ROLE_CASHIER ? 'Kasir' : 'Pelanggan') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $history->activity === \App\Models\LoginHistory::ACTIVITY_LOGIN ? 'success' : 'danger' }}">
                                        {{ $history->activity === \App\Models\LoginHistory::ACTIVITY_LOGIN ? 'Login' : 'Logout' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">{{ $history->ip_address ?? '—' }}</td>
                                <td>
                                    <span>{{ $history->browser }}</span>
                                    <span class="text-muted">· {{ $history->device }}</span>
                                </td>
                                <td class="text-nowrap">{{ $history->occurred_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-3 px-lg-4 pb-3">{{ $histories->links() }}</div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        window.setTimeout(() => window.location.reload(), 30000);
    </script>
@endpush
