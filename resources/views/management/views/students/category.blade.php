@php
$counter = 1
@endphp
@extends('management.layouts.app')

@section('styles')


@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h5>Students Category</h5>
        <div class="btn-groub" style="display: flex; justify-content: end;">
            <a type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTop" href="#"
                method="POST">Add
                Category</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>Category name</td>
                        <td>(10)</td>

                        <td>
                            <span class="badge bg-label-success">Active</span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="fa-solid fa-plus fa-lg"></i>Add</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i> Edit</a>
                                    <a class="dropdown-item"><i class="bx bx-trash me-1"></i>Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>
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

@endsection