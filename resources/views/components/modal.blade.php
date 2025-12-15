@props(['id' => ''])

<div class="modal fade" tabindex="-1" aria-hidden="true" id="{{ $id }}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body vstack gap-3">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>