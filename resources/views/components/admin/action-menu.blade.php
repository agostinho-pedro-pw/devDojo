<div {{ $attributes->class(['dropdown admin-action-menu']) }}>
    <button type="button" class="btn btn-sm btn-light admin-action-menu__toggle" data-bs-toggle="dropdown"
        data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-label="Ações">
        <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        {{ $slot }}
    </ul>
</div>
