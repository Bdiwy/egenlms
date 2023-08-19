@extends('management.layouts.app')
@php
    $counter = 1;
    
@endphp

{{-- TODO >>Add View Acces to in the library books to be bale to slect who can view the books<< --}}

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="nav-bar d-flex justify-content-between">
                    <form action="" method="GET" id="fillter_form">
                        <div class="group">
                            <div class="input-group">
                                <label for="filter_select" class="input-group-text">
                                    <i class="fa-solid fa-arrow-down-short-wide"></i>
                                </label>
                                <select name="filter" id="filter_select" class="form-control">
                                    <option disabled selected><i class="fa-solid fa-book"></i> Filter Media</option>
                                    <option {{($category=='1')?'selected':''}} value="1">Files</option>
                                    <option {{($category=='2')?'selected':''}} value="2">Video</option>
                                    <option {{($category=='3')?'selected':''}} value="3">Images</option>
                                    <option {{($category=='4')?'selected':''}} value="4">Audio</option>
                                    <option {{($category=='5')?'selected':''}} value="5">Links</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="group">
                        <button type="button" class="btn btn-outline-primary me-2" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            <i class="fa-solid fa-diagram-successor me-2"></i>
                            Add Category
                        </button>
                        <button type="button" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i> Add
                            Book</button>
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
                            @forelse ($posts as $item)
                                <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{$posts->name}}</td>
                                <td>{{category_library($post->category_id)}}</td>
                                <td>{{date('Y-m-d',strtotime($post->created_at))}}</td>
                                <td>{{$post->downloads}}</td>
                                <td>{{$post->views}}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        @if ($post->status == '1')
                                            Public
                                        @elseif($post->status == '2')
                                            Only students
                                        @else
                                            Only me
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="bx bx-trash me-1"></i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="8"><div class="alert alert-danger">No Material Added</div></td>
                                </tr>
                            @endforelse
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('management.library.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Form of add category --}}


                        {{-- Table of categories --}}
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Total of matiral</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </form>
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
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('filter_select');
            const formElement = document.getElementById('fillter_form');

            // Listen for the change event on the select element
            selectElement.addEventListener('change', function() {
                // Submit the form when the select value changes
                formElement.submit();
            });
        });
    </script>
@endsection
