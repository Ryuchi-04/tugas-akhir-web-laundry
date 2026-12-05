@extends('layouts.base')

@section('body_class', 'app-body')

@section('content')
@php
    $authUser = auth()->user();
    $profileRoute = $authUser->isAdmin()
        ? 'admin.profile'
        : ($authUser->isCustomer() ? 'customer.profile' : null);
@endphp

<div class="app-shell">
    {{-- Sidebar desktop --}}
    <aside class="sidebar sidebar-fixed d-none d-lg-flex">
        @include('partials.sidebar')
    </aside>

    {{-- Sidebar mobile (offcanvas) --}}
    <div class="offcanvas offcanvas-start sidebar-offcanvas d-lg-none" tabindex="-1" id="mobileSidebar" aria-label="Menu navigasi">
        <div class="sidebar h-100">
            @include('partials.sidebar')
        </div>
    </div>

    <div class="app-main">
        <header class="topbar">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="topbar-title">@yield('page_title', 'Dashboard')</div>

            <div class="dropdown ms-auto">
                <button class="btn btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar avatar-sm">{{ strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
                    <span class="d-none d-sm-inline">{{ $authUser->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><h6 class="dropdown-header">{{ $authUser->email }}</h6></li>
                    @if ($profileRoute && Route::has($profileRoute))
                        <li><a class="dropdown-item" href="{{ route($profileRoute) }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                    @endif
                    <li><a class="dropdown-item" href="{{ route('landing') }}"><i class="bi bi-house-door me-2"></i>Beranda Situs</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}"
                              data-confirm="Anda akan keluar dari akun ini." data-confirm-title="Keluar dari Tugas Akhir Web Laundry?" data-confirm-ok="Ya, keluar">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="app-content">
            @yield('main')
        </main>
    </div>
</div>

@include('partials.toast')
@include('partials.confirm-modal')
@endsection
