@method('PUT')
<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="username">{{ __('messages.username') }} <span class="text-danger">*</span></label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Username" value="{{ $user->name ?? '' }}" autofocus />
        <span id="username_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="email">{{ __('messages.email') }} <small class="text-danger">*</small></label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Email" value="{{ $user->email ?? '' }}" />
        <span id="email_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="date_of_birth">{{ __('messages.date_of_birth') }} <span class="text-danger">*</span></label>
        <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" placeholder="Date of birth" value="{{ $user->hasProfile->date_of_birth ?? '' }}" />
        <span id="date_of_birth_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="phone_number">{{ __('messages.phone_number') }} <small class="text-danger">*</small></label>
        <input type="number" id="phone_number" name="phone_number" class="form-control" placeholder="Phone Number" value="{{ $user->hasProfile->phone_number ?? '' }}" />
        <span id="phone_number_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="role">{{ __('messages.role') }} <small class="text-danger">*</small></label>
        <select class="form-control form-select select2" name="role" id="role">
            @if (isset($roles) && !blank($roles))
                @foreach ($roles as $role)
                    <option value="{{$role->name}}"> {{ $role->name }} </option>
                @endforeach
            @endif
        </select>
        <span id="role_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="Gender">{{ __('messages.gender') }} <small class="text-danger">*</small></label>
        <select class="form-control form-select select2" name="gender" id="gender">
            <option value="Male" {{ isset($user->hasProfile->gender) && $user->hasProfile->gender == 'Male' ? 'selected' : '' }} > {{ __('messages.male') }} </option>
            <option value="Female" {{ isset($user->hasProfile->gender) && $user->hasProfile->gender == 'Female' ? 'selected' : '' }}> {{ __('messages.female') }} </option>
            <option value="Other" {{ isset($user->hasProfile->gender) && $user->hasProfile->gender == 'Other' ? 'selected' : '' }}> {{ __('messages.other') }} </option>
        </select>
        <span id="gender_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="married_status">{{ __('messages.married_status') }} <small class="text-danger">*</small></label>
        <select class="form-control form-select select2" name="married_status" id="married_status">
            <option value="Married" {{ isset($user->hasProfile->married_status) && $user->hasProfile->married_status == 'Married' ? 'selected' : '' }}> {{ __('messages.married') }} </option>
            <option value="Singal" {{ isset($user->hasProfile->married_status) && $user->hasProfile->married_status == 'Single' ? 'selected' : '' }}> {{ __('messages.singal') }} </option>
        </select>
        <span id="married_status_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="cnic">{{ __('messages.cnic') }} <small class="text-danger">*</small></label>
        <input type="number" id="cnic" name="cnic" class="form-control" placeholder="CNIC" value="{{ $user->hasProfile->cnic ?? '' }}" />
        <span id="cnic_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="cnic_issue">C{{ __('messages.cnic_issue_date') }} <small class="text-danger">*</small></label>
        <input type="date" id="cnic_issue" name="cnic_issue" class="form-control" placeholder="CNIC Issue Date" value="{{ $user->hasProfile->cnic_issue ?? '' }}" />
        <span id="cnic_issue_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="cnic_expiry">{{ __('messages.cnic_expiry_date') }} <small class="text-danger">*</small></label>
        <input type="date" id="cnic_expiry" name="cnic_expiry" class="form-control" placeholder="cnic_expiry" value="{{ $user->hasProfile->cnic_expiry ?? '' }}" />
        <span id="cnic_expiry_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="cnic_front_image">{{ __('messages.cnic_front_image') }} <small class="text-danger">*</small></label>
        <input type="file" id="cnic_front_image" name="cnic_front_image" class="form-control" placeholder="CNIC Front Image" />
        <span id="cnic_front_image_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="cnic_back_image">{{ __('messages.cnic_back_image') }} <small class="text-danger">*</small></label>
        <input type="file" id="cnic_back_image" name="cnic_back_image" class="form-control" placeholder="CNIC Back Image" />
        <span id="cnic_back_image_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="d_linences">{{ __('messages.driver_lience_number') }} <span class="text-danger">*</span></label>
        <input type="number" id="d_linences" name="d_linences" class="form-control" placeholder="Driver Linence Number" value="{{ $user->hasProfile->d_linences ?? '' }}" />
        <span id="d_linences_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="dl_issue">{{ __('messages.driver_issue_date') }} <small class="text-danger">*</small></label>
        <input type="date" id="dl_issue" name="dl_issue" class="form-control" placeholder="Driver Issue Date" value="{{ $user->hasProfile->dl_issue ?? '' }}" />
        <span id="dl_issue_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <label class="form-label" for="dl_expiry">{{ __('messages.driver_expiry_date') }} <small class="text-danger">*</small></label>
        <input type="date" id="dl_expiry" name="dl_expiry" class="form-control" placeholder="Driver Expiry Date" value="{{ $user->hasProfile->dl_expiry ?? '' }}" />
        <span id="dl_expiry_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="dl_front_image">{{ __('messages.driver_front_image') }} <small class="text-danger">*</small></label>
        <input type="file" id="dl_front_image" name="dl_front_image" class="form-control" placeholder="Driver Front Image" />
        <span id="dl_front_image_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="dl_back_image">{{ __('messages.driver_back_image') }} <small class="text-danger">*</small></label>
        <input type="file" id="dl_back_image" name="dl_back_image" class="form-control" placeholder="Driver Back Image" />
        <span id="dl_back_image_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="image">{{ __('messages.images') }}</label>
        <input type="file" id="image" name="image" class="form-control" placeholder="Image" />
        <span id="image_error" class="text-danger error"></span>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <label class="form-label" for="cover_image">{{ __('messages.cover_image') }}</label>
        <input type="file" id="cover_image" name="cover_image" class="form-control" placeholder="Cover Image" />
        <span id="cover_image_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-12 mb-3">
        <label class="form-label" for="about">{{ __('messages.about') }} <span class="text-danger">*</span></label>
        <textarea class="form-control" rows="3" name="about" id="about" placeholder="Enter about">{{ $user->hasProfile->about ?? old('about') }}</textarea>
        <span id="about_error" class="text-danger error"></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
        <label class="form-label" for="status">{{ __('messages.status') }} <small class="text-danger">*</small></label>
        <select class="form-control form-select select2" name="status" id="status">
            <option value="Active" {{ isset($user->status) && $user->status == "Active" ? 'selected' : '' }}> {{ __('messages.active') }} </option>
            <option value="DeActive" {{ isset($user->status) && $user->status == "DeActive" ? 'selected' : '' }}> {{ __('messages.deactive') }} </option>
        </select>
        <span id="status_error" class="text-danger error"></span>
    </div>
</div>

<script>
    $('select').each(function() {
        $(this).select2({
            dropdownParent: $(this).parent(),
        });
    });
</script>
