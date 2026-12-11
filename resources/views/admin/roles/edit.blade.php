
<form id="update-form" data-modal-id="editRoleModal" action="{{route('roles.update',$role->id)}}" class="row g-3">
    @csrf
    @method('PUT')
    <div class="col-12 mb-4">
        <input type="hidden" name="role_id" value="{{ $role->id }}" />
        <input type="hidden" name="oldPermissions" value="{{ $role_permissions ?? '' }}" />
        <input type="hidden" name="route" id="updateUrl" value="{{ route('roles.update',$role->id) }}" />
        <label class="form-label" for="modalRoleName">Role Name</label>
        <input type="text" id="role" name="role" class="form-control" value="{{ $role->name ?? '' }}" placeholder="Enter a role name" tabindex="-1" />
        <span id="role_error" class="text-danger error"></span>
    </div>
    <div class="col-12">
        <h5>{{ __('messages.role_permissions') }}</h5>
        <div class="table-responsive">
            <table class="table table-flush-spacing">
                <tbody>
                    <tr>
                        <td class="text-nowrap fw-semibold">
                            {{ __('messages.administrator_access') }}
                            <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Allows a full access to the system"></i>
                        </td>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAll1" />
                                <label class="form-check-label" for="selectAll1"> {{ __('messages.select_all') }} </label>
                            </div>
                        </td>
                    </tr>
                    @if(isset($permissions) && !blank($permissions))
                        @foreach ($permissions as $permissionKey => $permission)
                            <tr>
                                <td class="text-nowrap fw-semibold text-capitalize">{{$permission->label}} Management</td>
                                <td>
                                    <div class="d-flex">
                                        @if (!empty(getPermissionItems($permission)))
                                            @foreach (getPermissionItems($permission) as $itemKey => $item)
                                                <div class="form-check me-3 me-lg-5">
                                                    <input class="form-check-input" type="checkbox" name="items[]" id="userManagementRead-{{$item->id}}" value="{{$item->id}}"
                                                        {{ selectIds($role_permissions, $item->id) == true ? 'checked' : ''}}
                                                    />
                                                    <label class="form-check-label" for="userManagementRead-{{$item->id}}" >{{getPItemName($item->name)}}</label>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-12 text-center mt-4">
        <button type="submit" class="btn btn-primary me-sm-3 me-1">{{ __('messages.submit') }}</button>
        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">{{ __() }}</button>
    </div>
</form>
<script>
    $("#selectAll1").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
</script>
