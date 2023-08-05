@extends('management.layouts.app')
@php
$counter = 1;

@endphp

{{-- TODO >>Add View Acces to in the library books to be bale to slect who can view the books<< --}}

@section('content')
<div class="card">
    <div class="card-header">
        <div class="nav-bar d-flex justify-content-between">
            <div class="group">
                <button type="button" class="btn btn-primary">Add Category</button>
                <button type="button" class="btn btn-primary">Add Book</button>
            </div>
            <div class="group">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    Filter By Category
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">Arabic Language</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Quran Memorization Course</a></li>
                </ul>
            </div>
        </div>

    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book Name</th>
                        <th>Category</th>
                        <th>Published at</th>
                        <th>Views</th>
                        <th>Downloads</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>Nour Al-Bayan</td>
                        <td>Arabic Language</td>
                        <td>2023/07/14</td>
                        <td>100</td>
                        <td>150</td>
                        <td><span class="badge bg-primary">Public</span></td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i> Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                        Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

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