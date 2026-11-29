@php
    // Pesan flash session -> tipe toast Bootstrap
    $toastTypes = ['success' => 'success', 'status' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
    $toasts = [];
    foreach ($toastTypes as $key => $type) {
        if (session()->has($key)) {
            $toasts[] = ['type' => $type, 'message' => session($key)];
        }
    }
@endphp

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    @foreach ($toasts as $toast)
        <div class="toast align-items-center text-bg-{{ $toast['type'] }} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-autoshow>
            <div class="d-flex">
                <div class="toast-body">{{ $toast['message'] }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endforeach
</div>
