@extends('management.layouts.app')
@php
$counter = 1;

@endphp

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h6>New Book</h6>
    </div>
    <div class="crad-body mb-4">
        <div class="row">

            <div class="col-md-6">
                <label>Title:</label>
                <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                <label>Upload:</label>
                <div class="input-group">
                    <input type="file" class="form-control" id="inputGroupFile02">
                  </div>
            </div>

            <div class="col-md-6">
                <label>Category</label>
                <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                <label>Description:</label>
                <textarea class="form-control " id="exampleFormControlTextarea1"></textarea>

            </div>
        </div>
        <button type="button" class="btn btn-primary">Submit</button>

    </div>
</div>


<div class="card">
    <div class="card-header">
        <h6>New Category</h6>
    </div>
    <div class="crad-body mb-4">
        <div class="row">

            <div class="col-md-6">
                <label>Title:</label>
                <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                <label>Upload:</label>
                <div class="input-group">
                    <input type="file" class="form-control" id="inputGroupFile02">
                  </div>
            </div>

            <div class="col-md-6">
                <label>Category</label>
                <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                <label>Description:</label>
                <textarea class="form-control " id="exampleFormControlTextarea1"></textarea>

            </div>
        </div>
        <button type="button" class="btn btn-primary">Submit</button>

    </div>
</div>

{{-- <form action="/submit-form" method="post">
</form> --}}
@endsection

@section('scripts')
<script src="{{ asset('storage/assets/js/sweetalert.js') }}"></script>

<script>
// const button = document.getElementById('kt_docs_sweetalert_html');
$('.deleteStud').on('click', function(e) {
    e.preventDefault();
    var form = $(this).parents('form');
    Swal.fire({
        html: `Are you sure you want to <strong>Delete</strong> ?`,
        icon: "question",
        buttonsStyling: false,
        showCancelButton: true,
        confirmButtonText: "Yes, Delete!",
        cancelButtonText: 'Nope, cancel it',
        customClass: {
            confirmButton: "btn btn-primary mr-2",
            cancelButton: "btn btn-danger ml-3"
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

});
</script>




@endsection