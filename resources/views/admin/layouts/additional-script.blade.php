@php
    use Illuminate\Support\Facades\Session;
@endphp

@if (Session::has('message'))
   <script>
       toastr.options = { "closeButton": true, "progressBar": true };
       toastr.success(@json(session('message')));
   </script>
@endif

@if (Session::has('success'))
   <script>
       toastr.options = { "closeButton": true, "progressBar": true };
       toastr.success(@json(session('success')));
   </script>
@endif

@if (Session::has('error'))
    <script>
        toastr.options = { "closeButton": true, "progressBar": true };
        toastr.error(@json(session('error')));
    </script>
@endif

@if ($errors->any())
    <script>
        toastr.options = { "closeButton": true, "progressBar": true };
        toastr.error(@json($errors->first()));
    </script>
@endif
