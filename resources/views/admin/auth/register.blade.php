@extends('admin.auth.master')
@push('title', $title ?? 'Login')
@section('content')
    <!-- Content -->
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">
                <!-- Login -->
                    <div class="card">
                        <div class="card-body">
                            <!-- Logo -->
                                <div class="app-brand justify-content-center mb-4 mt-2">
                                    <a href="{{ route('admin.login') }}" class="app-brand-link gap-2">
                                        {{-- <span class="app-brand-logo demo"> --}}
                                            @if(isset(setting()->black_logo) && !empty(setting()->black_logo))
                                                <img width="100" src="{{ asset('admin/assets/settings').'/'.setting()->black_logo }}" class="img-fluid" alt="Logo" />
                                            @else
                                                <img width="100" src="{{ asset('admin/assets/img/branding/logo.png') }}" class="img-fluid " alt="Logo" />
                                            @endif
                                        {{-- </span> --}}
                                    </a>
                                </div>
                            <!-- /Logo -->
                            <h4 class="mb-1 pt-2">Adventure starts here 🚀</h4>
                            <p class="mb-4">Make your app management easy and fun!</p>
                            <div id="errorMessage"></div>
                            <form id="loginForm" class="mb-3" action="{{ route('admin.register') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" autofocus/>
                                    <span class="text-danger errors" id="username_error">{{ $errors->first('username') }}</span>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" />
                                    <span class="text-danger errors" id="email_error">{{ $errors->first('email') }}</span>
                                </div>

                                <div class="mb-3 form-password-toggle">
                                    <label class="form-label" for="password">Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                    </div>
                                    <span class="text-danger errors" id="password_error">{{ $errors->first('password') }}</span>
                                </div>

                                <div class="mb-3 form-confirmed_password-toggle">
                                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="Confirmed password" />
                                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                    </div>
                                    <span class="text-danger errors" id="password_confirmation_error">{{ $errors->first('password_confirmation') }}</span>
                                </div>

                                <div class="col-12 mt-3">
                                    <span id="login-btn" style="display: none;">
                                        <button type="submit" id="loginButton" class="btn btn-primary d-grid w-100">Sign Up </button>
                                    </span>
                                    <div id="loader" style="display: none;">
                                        <button type="button" class="btn btn-primary w-100" disabled><span class="spinner-border me-1" role="status" aria-hidden="true"></span>Loading...</button>
                                    </div>
                                </div>
                            </form>

                            <p class="text-center">
                                <span>Already have an account?</span>
                                <a href="{{ route('login') }}">
                                <span>Sign in instead</span>
                                </a>
                            </p>
                        </div>
                    </div>
                <!-- Login -->
            </div>
        </div>
    <!-- Content -->
@endsection
@push('js')
    <script>
        $(document).ready(function(){
            $('#login-btn').show();
            $('#loginButton').click(function(e){
                e.preventDefault();
                var username = $("#username").val();
                var email = $("#email").val();
                var password = $("#password").val();

                if(email && password && username){
                    $('#login-btn').hide();
                    $("#loader").show();
                    $("#errorMessage").hide();

                    var url = $('#loginForm').attr('action');

                    $.ajax({
                        type : 'POST',
                        url : $('#loginForm').attr('action'),
                        data : $('#loginForm').serialize(),
                        success: function(response){
                            if(response.success == true){
                                window.location.href = response.route;
                            }else{
                                $('#login-btn').show();
                                $("#loader").hide();
                                var message = '<div class="alert alert-danger">' + response.error + '</div>';
                                $("#errorMessage").html(message).show();
                            }
                        },
                        error: function(){
                            console.log(error);
                            $('#login-btn').show();
                            $("#loader").hide();
                            var message = '<div class="alert alert-danger"> Invalid email & password </div>';
                            $("#errorMessage").html(message).show();
                        }
                    });
                }else{
                    var message = '<div class="alert alert-danger">Please insert username, email and password </div>'
                    $('#errorMessage').html(message).show;
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(document).on('click','i[class^="ti ti-eye"]',function(){
            var getType=$(this).parent().parent().find('input').attr('type');
            if(getType!='text'){
                $(this).attr('class','ti ti-eye-off');
                $(this).parent().parent().find('input').attr('type','password');
            }else{
                $(this).attr('class','ti ti-eye');
                $(this).parent().parent().find('input').attr('type','text');
            }
        });
    </script>
@endpush
