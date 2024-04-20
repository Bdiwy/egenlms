@php
    use App\Models\Support;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    // echo   $headers;
@endphp

@extends('management.layouts.app')
@permission('add-members')
@section('content')
<div class="col-12">
    @include('management.components.header')
    <div class="card mt-4">
        <div class="card-body">
            {{ Form::open(['url' => 'http://127.0.0.1:8000/api/form_req', 'files' => true, 'class' => 'create'])}}

            <div class="box-body">
                @include('management.views.' . $resource['view'] . '.form')
            </div>
            <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    // $(function() {
        // 'use strict';
        $('.select_all_btn').on('click',function(){
            // Get the current state of the checkboxes
            var keyrole = $(this).data('role_key');
            var isChecked = $('[data-permission_role_key="' + keyrole + '"]').prop('checked');

            // Toggle the checked state for all checkboxes
            $('[data-permission_role_key="' + keyrole + '"]').prop('checked', !isChecked);
        });

    // });
</script>
@endsection
@endpermission
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the form element
        var form = document.querySelector('.create');

        // Add event listener for form submission
        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission

            // Serialize form data
            var formData = new FormData(form);

            // Send AJAX request
            fetch('http://127.0.0.1:8000/api/form_req', {
                method: 'POST',
                body: formData
            })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json(); // Parse response body as JSON
            })
            .then(function(data) {
                // Handle successful response
                console.log(data);
                // Optionally, perform any additional actions after successful submission
            })
            .catch(function(error) {
                // Handle error
                console.error('There was a problem with the request:', error);
            });
        });
    });
</script>
