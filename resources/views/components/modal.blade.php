<div class="modal fade" id="{{ $modalId ?? '' }}" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered {{ $modalSize ?? '' }}">
        <form class="modal-content" method="{{ $formMethod ?? '' }}" action="{{ $formAction ?? '' }}">
            <div class="modal-header bg-primary mb-3 pb-4">
                <h6 class="modal-title text-white" id="backDropModalTitle">{{ $modalTitle ?? '' }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ $modalBody ?? ''}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Keluar
                </button>
                @if($modalSubmit)
                <button type="submit" class="btn btn-primary">
                    <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                </button>
                @endif
            </div>
        </form>
    </div>
</div>
