<div class="d-flex justify-content-start align-items-center user-name">
    <div class="avatar-wrapper">
        <div class="avatar avatar-md me-3">
            @if(!empty($model->image))
                <img src="{{ $model->profile_picture }}" alt="Avatar" class="rounded-circle img-avatar" style="object-fit: cover">
            @else
                <img src="{{ $model->profile_picture }}" alt="Avatar" class="rounded-circle img-avatar">
            @endif
        </div>
    </div>
    <div class="d-flex flex-column">
        <a href="javascrip:;" class="text-body text-truncate">
            @if(isset($model->name) && !empty($model->name))
                <span class="fw-semibold">{{ $model->name ?? '-' }}</span>
            @else
                <span class="fw-semibold">-</span>
            @endif
        </a>
        <small class="emp_post text-truncate text-muted">
            {{ $model->email ?? '-' }}
        </small>
    </div>
</div>
