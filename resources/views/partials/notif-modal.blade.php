{{-- Modal Notifikasi Global: sukses hijau, error merah, info biru --}}
@if(session('success') || session('error') || session('info'))
<div class="modal fade" id="notifModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header
                @if(session('success')) bg-success
                @elseif(session('error')) bg-danger
                @else bg-info @endif text-white">
                <h5 class="modal-title">
                    @if(session('success'))
                        <i class="fas fa-check-circle mr-2"></i> Berhasil
                    @elseif(session('error'))
                        <i class="fas fa-exclamation-circle mr-2"></i> Gagal
                    @else
                        <i class="fas fa-info-circle mr-2"></i> Informasi
                    @endif
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="white-space: pre-line;">
                @if(session('success'))
                    {{ session('success') }}
                @elseif(session('error'))
                    {{ session('error') }}
                @else
                    {{ session('info') }}
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endif
