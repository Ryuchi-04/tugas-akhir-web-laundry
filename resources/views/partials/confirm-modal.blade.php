{{--
    Modal konfirmasi global. Pakai pada form apa pun:
    <form method="POST" action="..." data-confirm="Hapus pelanggan ini?" data-confirm-title="Hapus data" data-confirm-ok="Ya, hapus">
--}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body p-4 text-center">
                <div class="confirm-icon mx-auto mb-3"><i class="bi bi-question-lg"></i></div>
                <h5 class="mb-2" id="confirmModalTitle" data-confirm-title>Konfirmasi</h5>
                <p class="text-muted mb-4" data-confirm-message>Apakah Anda yakin?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-washify px-4" data-confirm-ok>Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>
