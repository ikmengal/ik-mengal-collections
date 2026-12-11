@extends('admin.layouts.master')
@push('title', $title.' | '. AppName() ?? '')
@section('content')
    <div class="card mb-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card-header">
                    <h4 class="fw-bold mb-0"><span class="text-muted fw-light">User /</span> {{ $title ?? '' }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- User Sidebar -->
            <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
                <div class="card mb-4 h-100">
                    <div class="card-body">
                        <div class="user-avatar-section" >
                            <div class="d-flex align-items-center flex-column">
                                @if (isset($user->image) && !empty($user->image))
                                    <img class="object-fit-cover rounded mb-3 pt-1 mt-4" src="{{ $user->profile_picture }}" height="100" width="100" alt="User avatar" />
                                @else
                                    <img class="object-fit-cover rounded mb-3 pt-1 mt-4" src="{{ $user->profile_picture }}" height="100" width="100" alt="User avatar" />
                                @endif
                                <div class="user-info text-center">
                                    <h4>{{ $user->name }}
                                        <span data-toggle="tooltip" data-placement="top" title="Employment ID">
                                            ( {{ $user->id ?? '-' }} )
                                        </span>
                                    </h4>
                                    <span class="badge bg-label-secondary mt-1">
                                        @if (isset($user['hasJob']->title) && !empty($user['hasJob']->title))
                                            {{ $user['hasJob']->title }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-around flex-wrap mt-3 pt-3 pb-4 border-bottom">
                            <div class="d-flex align-items-start me-4 mt-3 gap-2">
                                <span class="badge bg-label-primary p-2 rounded"><i class="ti ti-calendar ti-sm"></i></span>
                                <div>
                                    <p class="mb-0 fw-semibold">
                                        {{ date('d F Y', strtotime($user->created_at ?? '-')) }}
                                    </p>
                                    <small>Joining Date</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mt-3 gap-2">
                                <span class="badge bg-label-primary p-2 rounded"><i class="ti ti-id ti-sm"></i></span>
                                <div>
                                    <p class="mb-0 fw-semibold">
                                        {{ $user->id ?? '-' }}
                                    </p>
                                    <small>ID</small>
                                </div>
                            </div>
                        </div>
                        <p class="mt-4 small text-uppercase text-muted">Details</p>
                        <div class="info-container">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <span class="fw-semibold me-1">Employee:</span>
                                    <span>
                                        {{ $user->name }}
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <span class="fw-semibold me-1">CNIC:</span>
                                    <span>
                                        @if(!empty($user->hasProfile->cnic))
                                            {{ $user->hasProfile->cnic ?? 'N/A' }}
                                        @else
                                            {{ '-' }}
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2 pt-1">
                                    <span class="fw-semibold me-1">Email:</span>
                                    <span>{{ $user->email ?? '-' }}</span>
                                </li>
                                <li class="mb-2">
                                    <span class="fw-semibold me-1">Driver Linance NO:</span>
                                    <span>
                                        @if (isset($user->hasProfile->d_linences) && !empty($user->hasProfile->d_linences))
                                            {{ $user->hasProfile->d_linences }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <span class="fw-semibold me-1">Married Status:</span>
                                    @if (isset($user->hasProfile) && !empty($user->hasProfile->married_status))
                                        <span class="badge bg-label-{{ $user->hasProfile->married_status == 'Married' ? 'success' : 'danger' }}">
                                            {{ $user->hasProfile->married_status ?? '' }}
                                        </span>
                                    @else
                                        <span class="badge bg-label-danger">
                                            {{ $user->hasProfile->married_status ?? '' }}
                                        </span>
                                    @endif
                                </li>
                                <li class="mb-2">
                                    <span class="fw-semibold me-1">Employment Status:</span>
                                    <span>
                                        @if (isset($user->status) && !empty($user->status == "Active"))
                                            <span class="badge bg-label-success">
                                                {{ $user->status }}
                                            </span>
                                        @else
                                            <span class="badge bg-label-danger">
                                                {{ $user->status }}
                                            </span>
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2 pt-1">
                                    <span class="fw-semibold me-1">Phone Number:</span>
                                    <span>
                                        @if (isset($user->hasProfile->phone_number) && !empty($user->hasProfile->phone_number))
                                            {{ $user->hasProfile->phone_number }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2 pt-1">
                                    <span class="fw-semibold me-1">Gender:</span>
                                    <span>
                                        @if (isset($user) && !empty($user->hasProfile->gender))
                                            {{ $user->hasProfile->gender }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2 pt-1">
                                    <span class="fw-semibold me-1">Birth Day:</span>
                                    <span>
                                        @if (isset($user) && !empty($user->hasProfile->date_of_birth))
                                            {{ date('d M Y', strtotime($user->hasProfile->date_of_birth)) }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <!-- User Sidebar -->

        <!-- User Content -->
            <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
                <!-- User Pills -->
                    <ul class="nav nav-pills flex-column flex-md-row mb-4 profile-tabs">
                        <li class="nav-item"></li>
                        <li class="nav-item">
                            <button type="button" class="nav-link active " role="tab" data-bs-toggle="tab" data-bs-target="#navs-edit-account" aria-controls="navs-edit-account" aria-selected="true">
                                <i class="ti ti-user-check me-1 ti-xs"></i>Edit Account
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-password" aria-controls="navs-password" aria-selected="true"><i class="ti ti-lock me-1 ti-xs"></i>Password</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-address" aria-controls="navs-address" aria-selected="true"><i class="ti ti-building me-1 ti-xs"></i>Address</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-emergency-contact" aria-controls="navs-emergency-contact" aria-selected="true">
                                <i class="ti ti-cell me-1 ti-xs"></i>Emergency Contact
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-job-history" aria-controls="navs-job-history" aria-selected="true"><i class="ti ti-tag me-1 ti-xs"></i>Job History</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link " role="tab" data-bs-toggle="tab" data-bs-target="#user-documents" aria-controls="user-documents" aria-selected="true">
                                <i class="ti ti-file me-1 ti-xs"></i>Documents</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link " role="tab" data-bs-toggle="tab" data-bs-target="#user-assets" aria-controls="user-assets" aria-selected="true">
                                <i class="ti ti-asset me-1 ti-xs"></i>Assets</button>
                        </li>
                        @can('my_profile-pf-history')
                            <input type="hidden" class="pf_deduction_history_table_route" value="{{ route('profile.myPfDeductionHistory') }}">
                            <li class="nav-item">
                                <button type="button" class="nav-link " role="tab" data-bs-toggle="tab" data-bs-target="#pf-deduction-history" aria-controls="pf-deduction-history" aria-selected="true">
                                    <i class="ti ti-asset me-1 ti-xs"></i>PF History</button>
                            </li>
                        @endcan
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="navs-edit-account" role="tabpanel">
                            <div class="card-body">
                                <form id="edit-profile" class="pt-0 fv-plugins-bootstrap5 fv-plugins-framework" action="{{ route('users.profile_update', $user->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf {{ method_field('PATCH') }}
                                    <div class="row">
                                        <div class="col-xl-6 order-1 order-xl-0">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="name">Full Name</label>
                                                <input type="text" class="form-control" id="name" placeholder="Enter full name" value="{{ $user->name }}" name="name" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="name_error" class="text-danger error"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label class="d-block form-label">Gender</label>
                                                <div class="form-check form-check-inline mt-3">
                                                    <input type="radio" id="gender-male" name="gender" class="form-check-input" @if (isset($user->hasProfile) && !empty($user->hasProfile->gender) && $user->hasProfile->gender == 'Male') checked @endif
                                                    value="Male" />
                                                    <label class="form-check-label" for="gender-male">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline mt-3">
                                                    <input type="radio" id="gender-female" name="gender" class="form-check-input" @if (isset($user->hasProfile) && !empty($user->hasProfile->gender) && $user->hasProfile->gender == 'Female') checked @endif
                                                    value="Female" />
                                                    <label class="form-check-label" for="gender-female">Female</label>
                                                </div>
                                                <div class="form-check form-check-inline mt-3">
                                                    <input type="radio" id="gender-other" name="gender" class="form-check-input" @if (isset($user->hasProfile) && !empty($user->hasProfile->gender) && $user->hasProfile->gender == 'Other') checked @endif
                                                    value="Other" />
                                                    <label class="form-check-label" for="gender-other">Other</label>
                                                </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="gender_error" class="text-danger error"></span>
                                            </div>

                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="phone_number">Mobile </label>
                                                <input type="text" class="form-control mobileNumber" id="phone_number" placeholder="Enter your phone number" value="{{ $user->hasProfile->phone_number ?? '' }}" name="phone_number" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="phone_number_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 order-0 order-xl-0">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="email">Email</label>
                                                <input type="text" class="form-control" id="email" placeholder="Enter last name" value="{{ $user->email }}" name="email" disabled />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="email_error" class="text-danger error"></span>
                                            </div>
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="date_of_birth">Date of birth </label>
                                                <input type="date" class="form-control" id="date_of_birth" placeholder="Enter your contact number" value="{{ $user->hasProfile->date_of_birth ?? '' }}" name="date_of_birth" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="date_of_birth_error" class="text-danger error"></span>
                                            </div>
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="married_status">Marital Status </label>
                                                <select name="married_status" id="married_status" class="form-control">
                                                    <option value="" selected>Select marital status</option>
                                                    <option value="Married" {{ isset($user->hasProfile->married_status) && $user->hasProfile->married_status == "Married" ? 'selected' : '' }}>
                                                        Married</option>
                                                    <option value="Single" {{ isset($user->hasProfile->married_status) && $user->hasProfile->married_status == "Single" ? 'selected' : '' }}>
                                                        Single</option>
                                                </select>
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="married_status_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="profile">Upload Profile Image</label>
                                                <input type="file" class="form-control" accept="image/*" id="profile" placeholder="Enter first name" name="profile" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="profile_error" class="text-danger error"></span>
                                                @if (isset($user->image) && !empty($user->image))
                                                    <span id="profile-preview">
                                                        <img style="max-width: 85px !important; max-height: 85px !important;" src="{{ $user->profile_picture }}" alt="" />
                                                    </span>
                                                @else
                                                    <span id="profile-preview"></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="cnic">CNIC <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control cnic_number" value="{{ $user->hasProfile->cnic ?? '' }}" id="cnic_number" placeholder="Enter cnic number" name="cnic_number" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="cnic_number_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="cnic">Licence Number</label>
                                                <input type="text" class="form-control licence_number" value="{{ $user->hasProfile->d_linences ?? '' }}" id="licence_number" placeholder="Enter licence number" name="licence" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="licence_number_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="cnic_front_image">Upload CNIC Front</label>
                                                <input type="file" class="form-control" accept="image/*" id="cnic_front_image" placeholder="Enter first name" name="cnic_front_image" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="cnic_front_image_error" class="text-danger error"></span>

                                                @if (isset($user->hasProfile) && !empty($user->hasProfile->cnic_front_image))
                                                <span id="cnic_front-preview">
                                                    <img style="width:150px; height:80px" src="{{ asset('admin/assets/profile/'.$user->hasProfile->cnic_front_image) }}" alt="CNIC-Front" />
                                                </span>
                                                @else
                                                <span id="cnic_front-preview"></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="cnic_back_image">Upload CNIC Back</label>
                                                <input type="file" class="form-control" accept="image/*" id="cnic_back_image" placeholder="Enter first name" name="cnic_back_image" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="cnic_back_image_error" class="text-danger error"></span>

                                                @if (isset($user->hasProfile) && !empty($user->hasProfile->cnic_back_image))
                                                <span id="cnic_back-preview">
                                                    <img style="width:150px; height:80px" src="{{ asset('admin/assets/profile/'.$user->hasProfile->cnic_back_image) }}" alt="CNIC-Back" />
                                                </span>
                                                @else
                                                <span id="cnic_back-preview"></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="issue_date">CNIC Issue Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="issue_date" value="{{ $user->hasProfile->cnic_issue ?? '' }}" placeholder="Enter Issue Date" name="cnic_issue">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="cnic_issue_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="expiry_date">CNIC Expiry Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="expiry_date" value="{{ $user->hasProfile->cnic_expiry ?? '' }}" placeholder="Enter Expiry Date" name="cnic_expiry">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="cnic_expiry_date_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="licence_front">Upload Licence Front</label>
                                                <input type="file" class="form-control" accept="image/*" id="licence_front" name="licence_front" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="licence_front_error" class="text-danger error"></span>

                                                @if (isset($user->hasProfile) && !empty($user->hasProfile->dl_front_image))
                                                <span id="licence_front-preview">
                                                    <img style="width:150px; height:80px" src="{{ asset('admin/assets/profile/'.$user->hasProfile->dl_front_image) }}" alt="CNIC-Front" />
                                                </span>
                                                @else
                                                <span id="licence_front-preview"></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="licence_back">Upload Licence Back</label>
                                                <input type="file" class="form-control" accept="image/*" id="licence_back" name="licence_back" />
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="licence_back_error" class="text-danger error"></span>

                                                @if (isset($user->hasProfile) && !empty($user->hasProfile->dl_back_image))
                                                <span id="licence_back-preview">
                                                    <img style="width:150px; height:80px" src="{{ asset('admin/assets/profile/'.$user->hasProfile->dl_back_image) }}" alt="CNIC-Back" />
                                                </span>
                                                @else
                                                <span id="licence_back-preview"></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="dl_issue">CNIC Issue Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="dl_issue" value="{{ $user->hasProfile->dl_issue ?? '' }}" placeholder="Enter Driver Liecence issue" name="dl_issue">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="dl_issue_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="dl_expiry">CNIC Expiry Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="dl_expiry" value="{{ $user->hasProfile->dl_expiry ?? '' }}" placeholder="Enter Driver Lienence Expiry Date" name="dl_expiry">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="dl_expiry_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 order-0 order-xl-0">
                                            <div class="mb-3 fv-plugins-icon-container">
                                                <label class="form-label" for="about">About </label>
                                                <textarea name="about" id="about" cols="30" rows="5" class="form-control" placeholder="Enter about you.">{{ $user->hasProfile->about ?? '' }}</textarea>
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                                <span id="about_error" class="text-danger error"></span>
                                            </div>
                                        </div>
                                        <div class="col-12 order-2 order-xl-0">
                                            <button type="button" class="btn btn-primary me-2 d-none" id="editButton">Edit</button>
                                            <button id="updateButton" type="submit" class="btn btn-primary me-2">
                                                Update
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-password" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-10 pl-md-2 pt-md-0 pt-sm-4 pt-4">
                                        <div class="tab-content px-primary">
                                            <div id="Change Password-1" class="tab-pane fade active show">
                                                <div class="d-flex justify-content-between">
                                                    <h5 class="d-flex align-items-center text-capitalize mb-0 title tab-content-header">
                                                        Change Password
                                                    </h5>
                                                    <div class="d-flex align-items-center mb-0"></div>
                                                </div>
                                                <hr />
                                                <div class="content py-primary" id="change-password">
                                                    <div class="content" id="Change Password-1">
                                                        <form id="create-form" data-modal-id="change-password" action="{{ route('users.profile_change_password') }}" data-method="POST">
                                                            @csrf                                                            <div class="form-group" placeholder="Enter old password" show-password="true">
                                                                <div class="row align-items-center">
                                                                    <div class="col-lg-3 col-xl-3 col-md-3 col-sm-12">
                                                                        <label class="text-left d-block mb-lg-0">
                                                                            Old password <span class="text-danger">*</span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="col-lg-8 col-xl-8 col-md-8 col-sm-12">
                                                                        <div class="form-password-toggle">
                                                                            <div class="input-group">
                                                                                <input type="password" class="form-control" id="old_password" name="old_password" placeholder="············" aria-describedby="basic-default-password2" />
                                                                                <span id="old_password" class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                                                                <div class="fv-plugins-message-container invalid-feedback">
                                                                                </div>
                                                                                <span id="old_password_error" class="text-danger error"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group mt-2">
                                                                    <div class="row">
                                                                        <div class="col-lg-3 col-xl-3">
                                                                            <label for="input-text-new-password" class="text-left d-block mb-2 mb-lg-0">
                                                                                New password <span class="text-danger">*</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-lg-8 col-xl-8">
                                                                            <div class="form-password-toggle">
                                                                                <div class="input-group">
                                                                                    <input type="password" class="form-control" id="password" name="password" placeholder="············" aria-describedby="basic-default-password2" />
                                                                                    <span id="password" class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                                                                    <div class="fv-plugins-message-container invalid-feedback">
                                                                                    </div>
                                                                                    <span id="password_error" class="text-danger error"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group mt-2">
                                                                <div class="row align-items-center">
                                                                    <div class="col-lg-3 col-xl-3 col-md-3 col-sm-12">
                                                                        <label class="text-left d-block mb-lg-0">
                                                                            Confirm password <span class="text-danger">*</span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="col-lg-8 col-xl-8 col-md-8 col-sm-12">
                                                                        <div class="form-password-toggle">
                                                                            <div class="input-group">
                                                                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="············" aria-describedby="basic-default-password2" />
                                                                                <span id="password_confirmation" class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                                                                <div class="fv-plugins-message-container invalid-feedback">
                                                                                </div>
                                                                                <span id="password_confirmation_error" class="text-danger error"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group mt-5 mb-0">
                                                                <button data-v-27baa82a="" type="submit" class="btn text-center btn-primary applyDiscrepancyLeaveBtn">
                                                                    <span data-v-27baa82a="" class="w-100">
                                                                        Save
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-address" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12 order-1 order-xl-0">
                                        <h4>Address Details</h4>
                                        <hr />
                                        <div class="content py-primary">
                                            @if (isset($user_permanent_address) && !empty($user_permanent_address))
                                            @php $permanent_address = json_decode($user_permanent_address['value']); @endphp

                                            <div class="col-12" id="id-{{ $user_permanent_address->id }}">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <h4 class="mb-2">Permanent Address</h4>
                                                            <dl class="row mt-4 mb-0">
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Address:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $permanent_address->details ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">City:
                                                                </dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $permanent_address->city ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">Area:
                                                                </dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $permanent_address->area ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    State:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $permanent_address->state ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">Zip
                                                                    Code:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $permanent_address->zip_code ?? '' }}
                                                                </dd>
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Country:</dt>
                                                                <dd class="col-sm-8">
                                                                    <span class="text-capitalize">{{ $permanent_address->country ?? '' }}</span>
                                                                </dd>
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Mobile Number:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $permanent_address->phone_number ?? '' }}
                                                                </dd>
                                                            </dl>
                                                        </div>
                                                        <div class="d-flex flex-column text-start text-lg-end data-{{ $user_permanent_address->id }}">
                                                            <div class="d-flex order-sm-0 order-1">
                                                                <button class="btn btn-label-primary me-3 waves-effect edit-btn" data-toggle="tooltip" data-placement="top" data-edit-url="{{ route('user_contacts.edit', $user_permanent_address->id) }}" data-url="{{ route('user_contacts.update', $user_permanent_address->id) }}" title="Edit Permanent Address" data-type="permanent_address" type="button" data-bs-toggle="modal" data-bs-target="#addNewAddress">
                                                                    Edit
                                                                </button>
                                                                <button class="btn btn-label-secondary waves-effect delete-address" data-toggle="tooltip" data-placement="top" title="Delete" data-type="permanent_address" data-slug="{{ $user_permanent_address->id }}" data-del-url="{{ route('user_contacts.destroy', $user_permanent_address->id) }}">
                                                                    Delete
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                            <div class="col-12">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <h4 class="mb-2">Permanent Address</h4>
                                                        </div>
                                                        <div class="d-flex flex-column text-start text-lg-end">
                                                            <div class="d-flex order-sm-0 order-1">
                                                                <button title="Add Permanent Address" data-type="permanent_address" data-url="{{ route('users.contacts') }}" class="btn btn-primary btn-sm add-btn waves-effect waves-light custom-btn" type="button" data-bs-toggle="modal" data-bs-target="#addNewAddress">
                                                                    Add Address
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            @if (isset($user_current_address) && !empty($user_current_address))
                                            @php $current_address = json_decode($user_current_address['value']); @endphp
                                            <div class="col-12" id="id-{{ $user_current_address->id }}">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <h4 class="mb-2">Current Address</h4>
                                                            <dl class="row mt-4 mb-0">
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Address:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $current_address->details ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">City:
                                                                </dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $current_address->city ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">Area:
                                                                </dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $current_address->area ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    State:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $current_address->state ?? '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">Zip
                                                                    Code:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $current_address->zip_code ?? '' }}
                                                                </dd>
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Country:</dt>
                                                                <dd class="col-sm-8">
                                                                    <span class="text-capitalize">{{ $current_address->country ?? '' }}</span>
                                                                </dd>
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Mobile Number:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ $current_address->phone_number ?? '' }}
                                                                </dd>
                                                            </dl>
                                                        </div>
                                                        <div class="d-flex flex-column text-start text-lg-end">
                                                            <div class="d-flex order-sm-0 order-1">
                                                                <button class="btn btn-label-primary me-3 waves-effect edit-btn" data-toggle="tooltip" data-placement="top" title="Edit Current Address" data-edit-url="{{ route('user_contacts.edit', $user_current_address->id) }}" data-url="{{ route('user_contacts.update', $user_current_address->id) }}" type="button" data-bs-toggle="modal" data-bs-target="#addNewAddress">
                                                                    Edit
                                                                </button>
                                                                <button class="btn btn-label-secondary waves-effect delete-address" data-toggle="tooltip" data-placement="top" title="Delete" data-type="current-address" data-slug="{{ $user_current_address->id }}" data-del-url="{{ route('user_contacts.destroy', $user_current_address->id) }}">
                                                                    Delete
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                            <div class="col-12">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <h4 class="mb-2">Current Address</h4>
                                                        </div>
                                                        <div class="d-flex flex-column text-start text-lg-end">
                                                            <div class="d-flex order-sm-0 order-1">
                                                                <button title="Add Current Address" data-type="current_address" data-url="{{ route('users.contacts') }}" class="btn btn-primary btn-sm add-btn waves-effect waves-light custom-btn" type="button" data-bs-toggle="modal" data-bs-target="#addNewAddress">
                                                                    Add Address
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-emergency-contact" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12 order-1 order-xl-0">
                                        <h4>Emergency Contact</h4>
                                        <hr />
                                        <div class="content py-primary">
                                            @if (isset($user_emergency_contacts) && !empty($user_emergency_contacts))
                                            @foreach ($user_emergency_contacts as $user_emergency_contact)
                                            @php $contact_details = json_decode($user_emergency_contact->value); @endphp
                                            <div class="col-12" id="id-{{ $user_emergency_contact->id }}">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <dl class="row mb-0">
                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Name:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ isset($contact_details->name) ? $contact_details->name : '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Relation:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ isset($contact_details->relationship) ? $contact_details->relationship : '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Mobile Number:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ isset($contact_details->phone_number) ? $contact_details->phone_number : '' }}
                                                                </dd>

                                                                <dt class="col-sm-4 mb-2 fw-semibold text-nowrap">
                                                                    Address:</dt>
                                                                <dd class="col-sm-8">
                                                                    {{ isset($contact_details->address_details) ? $contact_details->address_details : '' }}
                                                                </dd>
                                                            </dl>
                                                        </div>
                                                        <div class="d-flex flex-column text-start text-lg-end">
                                                            <div class="d-flex order-sm-0 order-1">
                                                                <button data-toggle="tooltip" data-placement="top" title="Edit Emergency Contact" type="button" data-bs-toggle="modal" data-bs-target="#addEmergencyContact" data-edit-url="{{ route('user_contacts.edit', $user_emergency_contact->id) }}" data-url="{{ route('user_contacts.update', $user_emergency_contact->id) }}" class="btn edit-btn btn-primary btn-sm add-btn waves-effect waves-light me-2">
                                                                    Edit
                                                                </button>

                                                                <button data-toggle="tooltip" data-placement="top" title="Delete" data-slug="{{ $user_emergency_contact->id }}" class="btn delete-address btn-label-secondary waves-effect" data-type="emergency_contact" data-del-url="{{ route('user_contacts.destroy', $user_emergency_contact->id) }}">
                                                                    Delete
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                            @endif
                                            <div class="col-12">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <h6 class="mb-2 pt-1">Emergency Contact</h6>
                                                            <p class="mb-0">You can add multiple contacts</p>
                                                        </div>
                                                        <div class="d-flex flex-column text-start text-lg-end">
                                                            <div class="d-flex order-sm-0 order-1">
                                                                <button title="Add Emergency Contact" data-type="emergency_contact" data-url="{{ route('users.contacts') }}" class="btn btn-primary btn-sm add-btn waves-effect waves-light custom-btn" type="button" data-bs-toggle="modal" data-bs-target="#addEmergencyContact">
                                                                    Add Contact
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-notification" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12 order-1 order-xl-0">
                                        <h4>All Notifications</h4>
                                        <hr />
                                        <div class="content py-primary">
                                            <div class="col-12">
                                                <div class="cardMaster border p-3 rounded mb-3">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column">
                                                        <div class="card-information">
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col">User</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Timing</th>
                                                                        <th scope="col">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="body">
                                                                    {{-- @php $counter = 1; @endphp
                                                                    @foreach (auth()->user()->notifications as $notification)
                                                                    <tr class="odd" id="id-{{ $notification->data['id'] }}">
                                                                        <td class="sorting_1">
                                                                            <div class="d-flex justify-content-start align-items-center user-name">
                                                                                <div class="avatar-wrapper">
                                                                                    <div class="avatar avatar-sm me-3">
                                                                                        @if (isset($notification->data['profile']) && !empty($notification->data['profile']))
                                                                                        <img src="{{ resize(asset('public/admin/assets/img/avatars').'/'.$notification->data['profile'], null) }}" alt="Avatar" class="rounded-circle">
                                                                                        @else
                                                                                        <img src="{{ asset('public/admin/default.png') }}" alt="Avatar" class="rounded-circle">
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="d-flex flex-column">
                                                                                    <a href="#" class="text-body text-truncate">
                                                                                        <span class="fw-semibold">{{ Str::ucfirst($notification->data['name']) }}</span>
                                                                                    </a>
                                                                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <span class="text-truncate d-flex align-items-center">
                                                                                {!! $notification->data['title'] !!}
                                                                            </span>
                                                                        </td>
                                                                        <td>{{ date('d M Y h:i A', strtotime($notification->created_at)) }}
                                                                        </td>
                                                                        <td>
                                                                            <button class="btn btn-primary btn-sm waves-effect waves-light me-2 show" tabindex="0" aria-controls="DataTables_Table_0" type="button" data-bs-toggle="modal" data-bs-target="#notification-details-modal" data-toggle="tooltip" data-placement="top" title="Show Notification Details" data-show-url="{{ route('notifications.show', $notification->id) }}">
                                                                                <i class="fa fa-eye"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach --}}
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-job-history" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <!-- Timeline Advanced-->
                                    <div class="col-xl-12">
                                        <h4>Job History</h4>
                                        <hr />
                                        <div class="content py-primary">
                                            <div class="card-body pb-0">
                                                <ul class="timeline mt-5 mb-0">
                                                    @if (isset($SalaryHistories) && !empty($SalaryHistories) && count($SalaryHistories) > 0)
                                                        @foreach ($SalaryHistories as $history)
                                                            <li class="timeline-item timeline-item-secondary pb-4 border-left-dashed">
                                                                <span class="timeline-indicator timeline-indicator-primary">
                                                                    <i class="ti ti-user-circle"></i>
                                                                </span>
                                                                <div class="timeline-event">
                                                                    <div class="timeline-header border-bottom mb-3">
                                                                        <h6 class="mb-0">
                                                                            <span>
                                                                                @if (Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Department Manager'))
                                                                                    @if (isset($history->hasUser->hasManagerDepartment) && !empty($history->hasUser->hasManagerDepartment))
                                                                                    {{ $history->hasUser->hasManagerDepartment->name }}
                                                                                    @endif
                                                                                @else
                                                                                    @if (isset($history->hasUser->departmentBridge->department) && !empty($history->hasUser->departmentBridge->department))
                                                                                        {{ $history->hasUser->departmentBridge->department->name }}
                                                                                    @endif
                                                                                @endif
                                                                            </span>
                                                                            <i class="ti ti-arrow-right scaleX-n1-rtl mx-3"></i>
                                                                            @if (isset($history->jobHistory->designation) && !empty($history->jobHistory->designation->title))
                                                                                {{ $history->jobHistory->designation->title }}
                                                                            @endif
                                                                        </h6>
                                                                        <span class="text-muted">
                                                                            @if (!empty($history->effective_date))
                                                                            {{ date('d M Y', strtotime($history->effective_date)) }}
                                                                            @else
                                                                            -
                                                                            @endif

                                                                            @if (isset($history->end_date) && !empty($history->end_date))
                                                                            -
                                                                            {{ date('d M Y', strtotime($history->end_date)) }}
                                                                            @endif
                                                                        </span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between flex-wrap mb-2">
                                                                        <div>
                                                                            <h6 class="mb-0">
                                                                                Net Salary:
                                                                                <b>{{ getCurrencyCodeForSalary($user) }} {{ number_format($history->salary) }}</b>
                                                                            </h6>

                                                                            @if(getEmployeeVehicle(config("project.company_id"), $user, $history->effective_date, $history->end_date))
                                                                                <h6 class="mb-0">
                                                                                    Vehicle:
                                                                                    <b>{{ getEmployeeVehicle(config("project.company_id"), $user, $history->effective_date, $history->end_date) }}</b>
                                                                                </h6>
                                                                            @endif
                                                                            @if(getEmployeeVehicleAllowance($user, $history->effective_date, $history->end_date))
                                                                                <h6 class="mb-0">
                                                                                    Allowance:
                                                                                    <b>{{ getCurrencyCodeForSalary($user) }} {{ number_format(getEmployeeVehicleAllowance($user, $history->effective_date, $history->end_date)) }}</b>
                                                                                </h6>
                                                                                <h6 class="mb-0">
                                                                                    Total Package:
                                                                                    <b>{{ getCurrencyCodeForSalary($user) }} {{ number_format(getEmployeeVehicleAllowance($user, $history->effective_date, $history->end_date) + $history->salary) }}</b>
                                                                                </h6>
                                                                            @endif
                                                                            @php $employmentStatus = ''; @endphp
                                                                            @if(getEmployeeEmploymentStatus($user, $history->jobHistory->joining_date))
                                                                                @php $employmentStatus = getEmployeeEmploymentStatus($user, $history->jobHistory->joining_date); @endphp
                                                                            @endif
                                                                            <h6 class="mb-0">
                                                                                Employment Status:
                                                                                <b>
                                                                                    @if(!empty($employmentStatus))
                                                                                        <span class="badge bg-label-{{ $employmentStatus->class }}">
                                                                                            {{ $employmentStatus->name }}
                                                                                        </span>
                                                                                    @else
                                                                                    -
                                                                                    @endif
                                                                                </b>
                                                                            </h6>
                                                                        </div>
                                                                        <div>
                                                                            @if (!empty($SalaryHistory->salary->effective_date))
                                                                            {{ date('d M Y', strtotime($SalaryHistory->salary->effective_date)) }}
                                                                            @endif

                                                                            @if (isset($SalaryHistory->salary->end_date) && !empty($SalaryHistory->salary->end_date))
                                                                            -
                                                                            {{ date('d M Y', strtotime($SalaryHistory->salary->end_date)) }}
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Timeline Advanced-->
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade  " id="user-documents" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12" style="text-align: right">
                                        <button data-toggle="tooltip" data-placement="top" title="Add Attachments" type="button" class="btn btn-secondary add-new btn-primary mx-3" id="add-document-btn" tabindex="0" aria-controls="DataTables_Table_0" type="button" data-bs-toggle="modal" data-bs-target="#documentUploadModal">
                                            <span>
                                                <i class="ti ti-plus me-0 me-sm-1 ti-xs"></i>
                                                <span class="d-none d-sm-inline-block">Add New</span>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 pl-md-2 pt-md-0 pt-sm-4 pt-4">
                                        {{-- documents list --}}
                                        <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="container">
                                                <table class="dt-row-grouping table dataTable dtr-column border-top table-border data_table table-responsive table-hover table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Attachments</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="body"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        {{-- documents list --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade  " id="user-assets" role="tabpanel">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 pl-md-2 pt-md-0 pt-sm-4 pt-4">
                                        {{-- assets assigned to this user  --}}
                                        <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="container">
                                                <table class="dt-row-grouping table dataTable dtr-column border-top table-border assets_data_table table-responsive table-hover table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">UID</th>
                                                            <th scope="col">Category</th>
                                                            <th scope="col">Name</th>
                                                            <th scope="col">Assigned Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="body"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        {{-- assets assigned to this user  --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- @can('my_profile-pf-history') --}}
                            <div class="tab-pane fade  " id="pf-deduction-history" role="tabpanel">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 pl-md-2 pt-md-0 pt-sm-4 pt-4">
                                            <h4 style="float: right;">PF Amount Total : <span class="pf_amount_all_total"> 0 </span></h4>
                                        </div>
                                        <div class="col-md-12 pl-md-2 pt-md-0 pt-sm-4 pt-4">
                                            {{-- assets assigned to this user  --}}
                                            <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                                <div class="container">
                                                    <table class="dt-row-grouping table dataTable dtr-column border-top table-border pf_deduction_history_table table-responsive table-hover table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">#</th>
                                                                <th scope="col">Month Year</th>
                                                                <th scope="col">PF Percentage</th>
                                                                <th scope="col">PF Amount From Employee</th>
                                                                <th scope="col">PF Amount From Company</th>
                                                                <th scope="col">PF Amount Total</th>
                                                                <th scope="col">Created At</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="body"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            {{-- assets assigned to this user  --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        {{-- @endcan --}}
                    </div>
                <!-- User Pills -->
            </div>
        <!-- User Content -->
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            // When the file input changes
            $("#cover_image_id").change(function() {
                var file = this.files[0];
                var reader = new FileReader();

                reader.onload = function(e) {
                    // Create an image element
                    var img = $('<img style="width:10%; height:5%">').attr("src", e.target.result);

                    // Display the image preview
                    $("#cover_image_id-preview").html(img);
                };

                // Read the image file as a data URL
                reader.readAsDataURL(file);
            });

            $("#profile").change(function() {
                var file = this.files[0];
                var reader = new FileReader();

                reader.onload = function(e) {
                    // Create an image element
                    var img = $('<img width="85"/>').attr("src", e.target.result);

                    // Display the image preview
                    $("#profile-preview").html(img);
                };

                // Read the image file as a data URL
                reader.readAsDataURL(file);
            });

            $("#cnic_front_image").change(function() {
                var file = this.files[0];
                if (!file) return;

                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = $('<img style="width:150px; height:80px">')
                        .attr("src", e.target.result);
                    $("#cnic_front-preview").html(img);
                };
                reader.readAsDataURL(file);
            });

            $("#cnic_back_image").change(function() {
                var file = this.files[0];
                if (!file) return;

                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = $('<img style="width:150px; height:80px">')
                        .attr("src", e.target.result);
                    $("#cnic_back-preview").html(img);
                };
                reader.readAsDataURL(file);
            });

            $("#licence_front").change(function() {
                var file = this.files[0];
                var reader = new FileReader();

                reader.onload = function(e) {
                    var img = $('<img style="width:150px; height:80px">').attr("src", e.target.result);
                    $("#licence_front-preview").html(img);
                };

                // Read the image file as a data URL
                reader.readAsDataURL(file);
            });

            $("#licence_back").change(function() {
                var file = this.files[0];
                var reader = new FileReader();

                reader.onload = function(e) {
                    var img = $('<img style="width:150px; height:80px">').attr("src", e.target.result);
                    $("#licence_back-preview").html(img);
                };

                // Read the image file as a data URL
                reader.readAsDataURL(file);
            });
        });
    </script>
@endpush
