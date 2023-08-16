@php
$counter = 1
@endphp
@extends('management.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">


<!-- Vendors CSS -->
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/animate-css/animate.css') }}" />

@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h6>Teachers Category</h6>
        <div class="btn-groub" style="display: flex; justify-content: space-between;">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"
                aria-expanded="false">
                Filter By
            </button>
            <ul class="dropdown-menu">
                @foreach ($data as $item)
                <li><a class="dropdown-item" href="javascript:void(0);">{{$item->name}}</a></li>

                @endforeach
            </ul>

            <a type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTop"
                href="#">Add
                Category</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($data as $item)
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>{{$item->name}}</td>
                        <td>Members (20)</td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="fa-solid fa-plus fa-lg"></i>
                                        Add</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i> Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <a class="dropdown-item"
                                        href="{{route('management.category.destroy', $item->id)}}"><i
                                            class="bx bx-trash me-1" id="delete-category" data-id="1" method="POST"></i>
                                        Delete</a>
                                        <div id="response-message"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>




<!-- Modal -->
<div class="modal modal-top fade" id="modalTop" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTopTitle">New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col mb-3">
                        <label for="nameSlideTop" class="form-label">Category Name</label>
                        <input type="text" id="nameSlideTop" class="form-control" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>



@endsection

@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/popper/popper.js')}}"></script>
<script src="{{ asset('storage/assets/js/ui-modals.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
<script src="{{ asset('storage/assets/js/config.js') }}"></script>

<script>
$(document).ready(function() {
    $("#delete-category").on("click", function() {
        var categoryId = $(this).data("id");
        
        $.ajax({
            url: "/categories/" + categoryId, // Replace with your actual endpoint URL
            type: "DELETE",
            success: function(response) {
                // Update the UI with the success message
                $("#response-message").text(response.message).addClass("success").removeClass("error");
            },
            error: function(error) {
                // Update the UI with the error message
                $("#response-message").text(error.responseJSON.message).addClass("error").removeClass("success");
            }
        });
    });
});

</script>
@endsection