<div class="d-flex align-items-center">
    <a href="javascript:;" class="text-body dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
        <i class="ti ti-dots-vertical ti-xs mx-1"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-end m-0">
        @can('admin_generate-password')
            <a href="javascript:;"
                class="dropdown-item mx-2 change-password-btn"
                data-toggle="tooltip"
                data-placement="top"
                title="{{ __('messages.change_password') }}"
                data-user-id="{{ $model->id }}"
                >
                {{ __('messages.change_password') }}
            </a>
        @endcan
        @can('users-view')
            <a href="#"
                class="dropdown-item show"
                tabindex="0" aria-controls="DataTables_Table_0"
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#details-modal"
                data-toggle="tooltip"
                data-placement="top"
                title="{{ __('messages.view_details') }}"
                data-show-url="{{ route('users.show', $model->id) }}"
                >
                {{ __('messages.view_details') }}
            </a>
        @endcan
        @can('users-edit')
            <a href="#"
                class="dropdown-item edit-btn"
                data-toggle="tooltip"
                data-placement="top"
                title="{{ __('messages.edit_user') }}"
                data-edit-url="{{ route('users.edit', $model->id) }}"
                data-url="{{ route('users.update', $model->id) }}"
                type="button"
                tabindex="0" aria-controls="DataTables_Table_0"
                type="button" data-bs-toggle="modal"
                data-bs-target="#addUserModal"
                >
                {{ __('messages.edit') }}
            </a>
        @endcan
        @can('users-delete')
            <a href="javascript:;"
                class="dropdown-item delete"
                data-del-url="{{ route('users.destroy', $model->id) }}">
                {{ __('messages.delete') }}
            </a>
        @endcan
    </div>
</div>
