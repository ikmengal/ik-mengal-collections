<table class="table table-bordered table-striped">
    @if (isset($user) && !empty($user))
        <tr>
            <th>{{ __('messages.username') }}</th>
            <td>
                <div class="d-flex justify-content-start align-items-center user-name">
                    <div class="avatar-wrapper">
                        <div class="avatar avatar-sm me-3">
                            @if(!empty($user->image))
                                <img src="{{ $user->profile_picture }}" alt="Avatar" class="rounded-circle img-avatar" style="object-fit: cover">
                            @else
                                <img src="{{ $user->profile_picture }}" alt="Avatar" class="rounded-circle img-avatar">
                            @endif
                        </div>
                    </div>
                    <div class="d-flex flex-column">
                        <a href="javascrip:; {{-- route('users-profile.show', $user->slug) --}}" class="text-body text-truncate">
                            <span class="fw-semibold">{{ $user->name ?? '-' }}</span>
                        </a>
                        <small class="emp_post text-truncate text-muted">
                            {{ $user->email ?? '-' }}
                        </small>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <th>{{ __('messages.role') }}</th>
            <td>
                <span class="badge bg-label-success">{{getRole($user->id) ?? ''}}</span>
            </td>
        </tr>
        <tr>
            <th>{{ __('messages.phone_number') }}</th>
            <td>{{ $user->hasProfile->phone_number ?? '' }}</td>
        </tr>
        <tr>
            <th>{{ __('messages.date_of_birth') }}</th>
            <td>{{ $user->hasProfile->date_of_birth ?? '' }}</td>
        </tr>
        <tr>
            <th>{{ __('messages.cnic') }}</th>
            <td>{{ $user->hasProfile->cnic ?? '' }}</td>
        </tr>
        <tr>
            <th>{{ __('messages.gender') }}</th>
            <td>{{ $user->hasProfile->gender ?? '' }}</td>
        </tr>
        <tr>
            <th>{{ __('messages.married_status') }}</th>
            <td>{{ $user->hasProfile->married_status ?? '' }}</td>
        </tr>
        <tr>
            <th>{{ __('messages.about') }}</th>
            <td>{{ $user->hasProfile->about ?? '' }}</td>
        </tr>
        <tr>
            <th>{{ __('messages.created_at') }}</th>
            <td>{{ newDateFormat($user->created_at) ?? '' }}</td>
        </tr>
    @else
        <h5 class="text-danger text-center">Record not found</h5>
    @endif
</table>
