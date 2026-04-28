{{--
    Security Info Modal (reusable partial)

    Digunakan oleh: resources/views/tickets/show.blade.php
    Trigger: button dengan data-bs-target="#securityModal"
--}}

<div class="modal fade" id="securityModal" tabindex="-1" aria-labelledby="securityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="securityModalLabel">
                    <i class="bi bi-shield-check"></i> Security Info
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="mb-2"><i class="bi bi-key"></i> CSRF Protection</h6>
                            <p class="small text-muted mb-0">
                                Semua form menggunakan <code>@csrf</code> untuk mencegah CSRF (Cross-Site Request Forgery).
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="mb-2"><i class="bi bi-shield-lock"></i> Authorization</h6>
                            <p class="small text-muted mb-0">
                                Akses edit/hapus dibatasi oleh policy & role agar user hanya bisa mengelola resource yang berhak.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="mb-2"><i class="bi bi-bug"></i> XSS Prevention</h6>
                            <p class="small text-muted mb-0">
                                Output Blade di-escape otomatis. Input komentar disanitasi agar tag HTML berbahaya tidak tersimpan.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="mb-2"><i class="bi bi-speedometer2"></i> Rate Limiting</h6>
                            <p class="small text-muted mb-0">
                                Login dibatasi percobaannya untuk mencegah brute force dan membantu audit keamanan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
