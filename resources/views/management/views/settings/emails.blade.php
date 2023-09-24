@extends('management.layouts.app')
@permission('email-settings')
@section('styles')
@endsection

@section('content')
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>Emails Settings</h5>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="form-label">Server</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        aria-describedby="defaultFormControlHelp">
                </div>
                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="form-label">Email</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        aria-describedby="defaultFormControlHelp">
                </div>
                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="form-label">Password</label>
                    <div class="input-group input-group-merge">
                        <input type="password" class="form-control" id="basic-default-password32"
                            aria-describedby="basic-default-password">
                        <span class="input-group-text cursor-pointer" id="toggle-password"><i
                                class="bx bx-hide"></i></span>
                    </div>
                </div>
                <div class="col-md-1">
                    <label for="defaultFormControlInput" class="form-label">Port</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        aria-describedby="defaultFormControlHelp">
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <a href="javascript:void(0)" class="btn btn-outline-primary mt-4">Save Changes</a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const passwordInput = document.getElementById("basic-default-password32");
    const toggleButton = document.getElementById("toggle-password");

    toggleButton.addEventListener("click", function() {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleButton.innerHTML = '<i class="bx bx-show"></i>';
        } else {
            passwordInput.type = "password";
            toggleButton.innerHTML = '<i class="bx bx-hide"></i>';
        }
    });
});
</script>

@endsection
@endpermission