@extends('management.layouts.app')
@php
    $counter = 1;
    
@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

@endsection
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
                                    <option {{ $category == '1' ? 'selected' : '' }} value="1">Files</option>
                                    <option {{ $category == '2' ? 'selected' : '' }} value="2">Video</option>
                                    <option {{ $category == '3' ? 'selected' : '' }} value="3">Images</option>
                                    <option {{ $category == '4' ? 'selected' : '' }} value="4">Audio</option>
                                    <option {{ $category == '5' ? 'selected' : '' }} value="5">Links</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="group">
                        <button type="button" class="btn btn-outline-primary me-2" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            <i class="fa-solid fa-diagram-successor me-2"></i>
                            Categories
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#materialexample"><i class="fa-solid fa-plus me-2"></i> Add
                            Material</button>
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
                            @forelse ($posts as $post)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $post->name }}</td>
                                    <td>{{ category_library($post->category_id) }}</td>
                                    <td>{{ date('Y-m-d', strtotime($post->created_at)) }}</td>
                                    <td>{{ $post->downloads }}</td>
                                    <td>{{ $post->views }}</td>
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
                                        <form action="{{route('management.library.destroy',$post->id)}}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            {{-- <input type="hidden" value="{{$post->id}}">  --}}
                                            <a class="deleteStud text-danger" href="#"><i
                                                class="bx bx-trash me-1 "></i>
                                                Delete</a>
                                        </form>
                                        {{-- <div class="dropdown">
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
                                        </div> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="alert alert-danger">No Material Added</div>
                                    </td>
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Category Details</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Form of add category --}}
                        <h5>Add new category</h5>
                        <label for="" class="mt-2">Category name</label>
                        <input type="text" class="mb-4 form-control" name="name" placeholder="Category name">
                        <input type="hidden" vlaue="1" name="type_id">

                        <hr>
                        {{-- Table of categories --}}
                        <h5 class="pt-3">
                            All category
                        </h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Total of matiral</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $one_cat)
                                    <tr>
                                        <td>{{ $one_cat->name }}</td>
                                        <td>{{ App\Models\Libirary::where('category_id', $one_cat->id)->count() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2">
                                            <div class="alert alert-danger">No category added</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="materialexample" tabindex="-1" aria-labelledby="materialexampleLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('management.library.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="materialexampleLabel">Add Material</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Form of add category --}}
                        <label for="" class="mt-2">Material name</label>
                        <input type="text" class="mb-2 form-control" name="name" placeholder="Material name">
                        <input type="hidden" value="2" name="type_id">
                        <label for="" class="">Type of material</label>

                        <select name="type" class="form-control" id="">
                            <option {{ $category == '1' ? 'selected' : '' }} value="1">Files</option>
                            <option {{ $category == '2' ? 'selected' : '' }} value="2">Video</option>
                            <option {{ $category == '3' ? 'selected' : '' }} value="3">Images</option>
                            <option {{ $category == '4' ? 'selected' : '' }} value="4">Audio</option>
                            <option {{ $category == '5' ? 'selected' : '' }} value="5">Links</option>
                        </select>
                        <label for="" class="mt-2">Category</label>
                        <select name="category_id" class="form-control" id="">
                            @foreach ($categories as $one_cat)
                            <option value="{{$one_cat->id}}">{{ $one_cat->name}}</option>
                            @endforeach
                        </select>
                        <label for="" class="mt-2">Material</label>
                        <input type="file" class="form-control" name="file">
                        <label for="" class="mt-2">Thumbnail</label>
                        <input type="file" class="form-control" name="thumbnail">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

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
