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
                                    <a href="{{ route('home') }}" class="app-brand-link gap-2">
                                        @php
                                            $lightLogo = setting('logo') ?: setting('logo_light') ?: null;
                                            $darkLogo = setting('logo_dark') ?: setting('dark_logo') ?: $lightLogo;
                                            $logoUrl = function ($path) {
                                                if (!$path) return null;
                                                return str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/') ? $path : asset($path);
                                            };
                                        @endphp
                                        @if($lightLogo || $darkLogo)
                                            <img width="120" src="{{ $logoUrl($lightLogo ?: $darkLogo) }}" class="img-fluid light-logo" alt="{{ appName() }}" style="background:transparent;" />
                                            <img width="120" src="{{ $logoUrl($darkLogo ?: $lightLogo) }}" class="img-fluid dark-logo" alt="{{ appName() }}" style="background:transparent;" />
                                        @else
                                            <img width="100" src="{{ asset('admin/assets/img/branding/logo.png') }}" class="img-fluid light-logo" alt="{{ appName() }}" style="background:transparent;" />
                                            <img width="100" src="{{ asset('admin/assets/img/branding/logo.png') }}" class="img-fluid dark-logo" alt="{{ appName() }}" style="background:transparent;" />
                                        @endif
                                    </a>
                                </div>
                            <!-- /Logo -->
                            <h4 class="mb-1 pt-2">Welcome to {{ appName() }}! 👋</h4>
                            <p class="mb-4">Please sign in to your admin account.</p>
                            <div id="errorMessage">
                                @if($errors->any())
                                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                                @endif
                            </div>
                            <form id="loginForm" class="mb-3" action="{{ route('admin.login.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="email" @if(isset($_COOKIE["email"])) value="{{ $_COOKIE["email"] }}" @endif name="email" value="{{ old('email') }}" placeholder="Enter your email" autofocus />
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                </div>

                                <div class="mb-3 form-password-toggle">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" @if(isset($_COOKIE["password"])) value="{{ $_COOKIE["password"] }}" @endif name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" @if(isset($_COOKIE["email"])) checked @endif />
                                        <label class="form-check-label" for="remember"> Remember Me </label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <span id="login-btn" style="display: none;">
                                        <button type="submit" id="loginButton" class="btn btn-primary d-grid w-100">Sign in </button>
                                    </span>
                                    <div id="loader" style="display: none;">
                                        <button type="button" class="btn btn-primary w-100" disabled><span class="spinner-border me-1" role="status" aria-hidden="true"></span>Loading...</button>
                                    </div>
                                </div>
                            </form>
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
            var email = $("#email").val();
            var password = $("#password").val();

            if(email && password){
              $('#login-btn').hide();
              $("#loader").show();
              $("#errorMessage").hide();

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
                    var message = '<div class="alert alert-danger">' + (response.error || 'Invalid credentials.') + '</div>';
                    $("#errorMessage").html(message).show();
                  }
                },
                error: function(xhr){
                  $('#login-btn').show();
                  $("#loader").hide();
                  var msg = 'Invalid email or password.';
                  if(xhr.responseJSON && xhr.responseJSON.error) msg = xhr.responseJSON.error;
                  if(xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                  var message = '<div class="alert alert-danger">' + msg + '</div>';
                  $("#errorMessage").html(message).show();
                }
              });
            }else{
              var message = '<div class="alert alert-danger">Please insert email and password</div>';
              $('#errorMessage').html(message).show();
            }
          });
      });
    </script>
@endpush
