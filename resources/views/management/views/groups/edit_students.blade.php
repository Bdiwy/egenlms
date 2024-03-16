@php use App\Models\FamilyMembers; @endphp
@extends('management.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection

@php
    $counter = 0;
@endphp

@section('content')
    {{-- ----------------------------------------- --}}
    <form action="{{ route('management.groups.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="col-12 mb-4">
            <div class="card mt-4">
                <div class="d-flex justify-content-between">
                    <h5 class="card-header">Group Students</h5>
                    <div class="dropdown">
                        <a href="javascript:"
                           class="btn btn-label-success mt-3 me-3" data-bs-toggle="modal"
                           data-bs-target="#addStudent">
                            <i class="fa-solid fa-plus me-2"></i> Add Student
                        </a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Parent</th>
                                <th>Hour Rate</th>
                                <th>Joined In</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                            @foreach ($data->students as $student_id => $student_data)
                                <tr id="student-{{$student_id}}">
                                    @php $student = App\Models\FamilyMembers::with(['parent' => fn($query) => $query->select('id', 'first_name', 'last_name', 'currency')])->select('name', 'parent_id')->find($student_id); @endphp
                                    <td>{{ ++$counter }}</td>
                                    <td>
                                        <a class="fw-bolder" href="{{ route('management.members.show', $student_id) }}">
                                            {{ ucwords($student->name) }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('management.families.showy', $student->parent_id) }}"
                                           class="fw-bolder">
                                            {{ $student->parent->first_name . ' ' . $student->parent->last_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="col-md-4 d-flex align-items-center">
                                            <input class="form-control" value="{{$student_data['hour_rate']}}"
                                                   type="number" name="hour_rate"> <span
                                                class="ms-2">{{$student->parent->currency}}</span>
                                        </div>
                                    </td>
                                    <td>
                                        {{ date('d M o', strtotime($student_data['joined_in'])) }}
                                        <p>
                                            {{ date('g:i A', strtotime($student_data['joined_in'])) }}
                                        </p>
                                    </td>
                                    <td>
                                        <button
                                            class="btn btn-label-danger rounded-right toggle deleteStud"
                                            id="{{$student_id}}" aria-expanded="false"><i
                                                class="bx bx-trash"></i>Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="modal fade" id="addStudent" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <h4 class="mb-4">Add Student To Group</h4>
                    <form action="{{route('management.groups.students.add', $data->id)}}" method="POST">
                        @csrf
                        <select class="select2 form-control mt-3"
                                name="student_id">
                            @foreach(FamilyMembers::whereNotIn('id', array_keys($data->students))->get() as $student)
                                <option value="{{$student->id}}">{{$student->name}}</option>
                            @endforeach
                        </select>
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <button class="btn btn-label-success" id="resolveBtn">
                                Add
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>


    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>


    <script>
        $(function () {

            $('.basicFlatpickr').flatpickr({})
            $('.time-picker').flatpickr({
                enableTime: true,
                noCalendar: true,
            })
            $('.select2_course_select').select2();
        });
    </script>
    <script>
        $('.deleteStud').on('click', function (e) {
            e.preventDefault()
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Ok!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const studentId = $(this).attr('id');
                    $.ajax({
                        url: link + "/management/group-details/" + {{$data->id}} + "/delete-student/" + studentId,
                        success: function (data) {
                            if (data.status == '1') {
                                Swal.fire(
                                    'Deleted Successfully',
                                    data.msg,
                                    'success'
                                );
                            } else {
                                Swal.fire(
                                    'Error',
                                    data.msg,
                                    'error'
                                )
                            }
                        }
                    })
                }
            });
        });

        $('.restoreStud').on('click', function (e) {
            e.preventDefault()
            Swal.fire({
                html: `Are you sure you want to <strong>Restore</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Ok!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                }
            });
        });
    </script>

@endsection
