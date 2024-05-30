@php
    $counter = 1;
    use App\Models\BounsFine;
    $teacher = request()->segment(3);
    $bouns = BounsFine::where('teacher_id', $teacher)->get();
    $hidden = false;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('vacation')
    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Bouns & Fine To <span class="badge  bg-label-primary">{{ teacher_name($teacher) }} </span></h5>
                    <a href="#bouns" class="btn btn-label-primary"><i class="bx bx-plus"></i>
                        Go
                    </a>
                </div>
                <div class="card-body">
                    <div class="card-body" style="font-size:14px">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Descreption</th>
                                        <th>Amount</th>
                                        <th>Type</th>

                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($bouns as $boun)
                                        @php
                                            $hidden = true; // Set flag to true if course is to be hidden
                                        @endphp
                                        <tr>
                                           <td>{{ $boun->month}}</td>
                                            <td> {{ $boun->descreption }}</td>
                                            <td> {{ $boun->amount }}</td>
                                            <td class="">
                                                @if ($boun->type == 1)
                                                    <span class="badge bg-label-success">Bonus</span>
                                                @else
                                                    <span class="badge bg-label-danger">
                                                        Fine
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 10px;">
                                                <a href="{{ route('management.teachers.editbouns', $boun->id) }}"
                                                    class="btn btn-label-primary">Edit</a>
                                                <form
                                                    action="{{ route('management.onebouns', $boun->id) }}"
                                                    style="" class="deletForm" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="javascript:" class="btn btn-label-danger deleteButton">
                                                        Delete
                                                    </a>
                                                </form>
                                                </div>

                                    @endforeach
                                    @unless ($hidden)
                                        <td colspan="8">
                                            <div class="alert alert-danger">No Bonus And Fine</div>
                                        </td>
                                    @endunless
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-12 mt-3" id="bouns">
            <div class="card">
                <div class="card-header">
                    <h5>Add Bouns | Fine To <span class="badge  bg-label-primary">{{ teacher_name($teacher) }} </span></h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('management.teachers.teacher_bouns_fine_store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <input type="hidden" name='teacher_id' value="{{ request()->segment(3) }}">
                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Type</label>
                                        <select class="form-control" name="type">
                                            <option value="1">Bouns</option>
                                            <option value="0">Fine</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Month</label>
                                        <select class="form-control" name="month">
                                            <option value="January-2024">January 2024</option>
                                            <option value="February-2024">February 2024</option>
                                            <option value="March-2024">March 2024</option>
                                            <option value="April-2024">April 2024</option>
                                            <option value="May-2024">May 2024</option>
                                            <option value="June-2024">June 2024</option>
                                            <option value="July-2024">July 2024</option>
                                            <option value="August-2024">August 2024</option>
                                            <option value="September-2024">September 2024</option>
                                            <option value="October-2024">October 2024</option>
                                            <option value="November-2024">November 2024</option>
                                            <option value="December-2024">December 2024</option>
                                        </select>

                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Amount</label>
                                        <input type="number" name="amount" class="form-control" placeholder="price">
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Descreption</label>
                                        <textarea type="text" name="descreption" class="form-control"> </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="button mt-4">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal" id="confirmationModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Action</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteForm" class="d-inline" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="submit" class="btn btn-label-danger" value="Delete">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
@endpermission
@section('scripts')


    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteButton').on('click', function (e) {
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
    });
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        $(function() {
            $('.basicFlatpickr').flatpickr();
        });
    </script>
@endsection
