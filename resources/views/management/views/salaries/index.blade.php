@extends('management.layouts.app')
@permission('show-salaries')

    @php
        $counter = 1;
    @endphp

    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
        <style>
            .table th {
                font-size: 11px !important
            }
        </style>
    @endsection

    @section('content')
        <!-- Hoverable Table rows -->
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="card-header ">
                            <div class="">
                                <h5>
                                    {{ $titleOfTable }} 
                                    @if (isset($id))
                                        For Month <span class="badge bg-label-primary">{{$id}}</span>
                                    @endif
                                </h5>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between">
                                <div class="me-1">
                                    <button class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-sort me-2"></i> <span> Filtter</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            @forelse ($months as $month)
                                                <a class="dropdown-item" href="{{ route('management.salaries.onscope', $month) }}">
                                                    {{ $month }}
                                                </a>
                                            @empty
                                            @endforelse
                                        </li>
                                    </ul>
                                </div>
                                <button type="button" class="btn btn-label-primary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    <i class="fa-solid fa-diagram-successor me-2"></i>
                                    Generate salary
                                </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="font-size:14px">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th title="Teacher Name">T-Name</th>
                                        <th>Cash Number</th>
                                        <th>Fixed</th>
                                        <th>Attended</th>
                                        <th title="Student Absent">S-Absent</th>
                                        <th title="Teacher Absent">T-Absent</th>
                                        <th>Trials Attended</th>
                                        <th title="Trials Student Absent">T-S-Absent</th>
                                        <th title="Trials Teacher Absent">T-T-Absent</th>
                                        <th>Fine</th>
                                        <th>Gift</th>
                                        <th>TOTAL</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($data as $teacher_salary)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>
                                                <a class="fw-bolder"
                                                    href="{{ route('management.teachers.showy', $teacher_salary->teacher->id) }}">
                                                    {{ $teacher_salary->teacher->first_name }}
                                                    {{ $teacher_salary->teacher->last_name }}
                                                </a>
                                            </td>
                                            <td>{{ $teacher_salary->cash_number }}</td>
                                            <td>{{ $teacher_salary->fixed }}</td>

                                            <td>
                                                ({{ $teacher_salary->attended_number }})
                                                {{ convertFloatToHours($teacher_salary->attended_hours) }}
                                            </td>
                                            <td>
                                                ({{ $teacher_salary->student_absent_number }})
                                                {{ convertFloatToHours($teacher_salary->student_absent_hours) }}
                                            </td>
                                            <td>
                                                ({{ $teacher_salary->teacher_absent_number }})
                                                {{ convertFloatToHours($teacher_salary->teacher_absent_hours) }}
                                            </td>
                                            <td>
                                                ({{ $teacher_salary->attended_number_trial }})
                                                {{ convertFloatToHours($teacher_salary->attended_hours_trial) }}
                                            </td>
                                            <td>
                                                ({{ $teacher_salary->student_absent_number_trial }})
                                                {{ convertFloatToHours($teacher_salary->student_absent_hours_trial) }}
                                            </td>
                                            <td>
                                                ({{ $teacher_salary->teacher_absent_number_trial }})
                                                {{ convertFloatToHours($teacher_salary->teacher_absent_hours_trial) }}
                                            </td>
                                            <td>{{ $teacher_salary->fine }}</td>
                                            <td>{{ $teacher_salary->gift }}</td>

                                            <td class="text-nowrap">

                                                <div>
                                                    ({{ $teacher_salary->total_number_sessions }})
                                                    {{ convertFloatToHours($teacher_salary->total_paied_hours) }}
                                                </div>
                                                <div>
                                                    {{ $teacher_salary->total_paied_hours * $teacher_salary->teacher->hour_rate + $teacher_salary->gift + $teacher_salary->fixed - $teacher_salary->fine }}
                                                    {{ $teacher_salary->teacher->currency }}
                                                </div>
                                            </td>

                                            <td>
                                                @if ($teacher_salary->status == 0)
                                                    <span class="badge bg-label-info" title="Pendding"><i
                                                            class="fa-regular fa-clock"></i></span>
                                                @elseif($teacher_salary->status == 1)
                                                    <span class="badge bg-label-success" title="Paied"><i
                                                            class="fa-regular fa-circle-check"></i></span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        {{-- @permission('send-salaries') --}}
                                                        <li>
                                                            <a href="#" class="dropdown-item disabled"><i
                                                                    class="bx bx-send"></i>
                                                                Send
                                                            </a>
                                                        </li>
                                                        {{-- @endpermission --}}
                                                        {{-- @permission('salaries-status')
                                        <li>
                                            <a href="#" class="dropdown-item"><i class="bx bx-check"></i>
                                                Mark as Paid
                                            </a>
                                        </li>
                                        @endpermission --}}
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', $teacher_salary->id) }}"
                                                                class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                                                Edit
                                                            </a>
                                                        </li>
                                                        @permission('delete-salaries')
                                                            <li>
                                                                <form
                                                                    action="{{ route($resource['route'] . '.destroy', $teacher_salary->id) }}"
                                                                    method="POST">
                                                                    <a href="#" class="deleteStud dropdown-item">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <i class="fa-regular fa-trash-can"></i>
                                                                        Delete
                                                                    </a>
                                                                </form>
                                                            </li>
                                                        @endpermission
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
            </div>

            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    {{ Form::open(['route' => [$resource['route'] . '.store'], 'files' => false, 'class' => 'notifications_form']) }}

                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Generate salaries</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            {{-- Form of add category --}}
                            {{-- <h5>Add new category</h5> --}}
                            <label for="" class="fw-bolder form-label">Salary Month</label>
                            <select class="form-control" name="month">
                                @for ($i = 1; $i <= 12; $i++)
                                    @php
                                        $monthNumber = $i; // Change this to the desired month number
                                        // Use mktime to create a timestamp with the given month number
                                        $timestamp = mktime(0, 0, 0, $monthNumber, 1, date('Y'));
                                        // Use date to format the timestamp and get the month name
                                        $monthName = date('F', $timestamp);
                                    @endphp
                                    <option value="{{ $monthName . '-' . date('Y') }}">{{ $monthName . ' ' . date('Y') }}</option>
                                @endfor
                            </select>

                            <label for="" class="fw-bolder mt-3 form-label">Date Range</label>
                            <input id="inpp" type="date" name="date_range" placeholder="MM-DD-YYYY" autocomplete="off"
                                class="basicFlatpickr form-control">

                                {{--
                                    <label for="" class="fw-bolder mt-3 form-label">Staff Salary</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-text">
                                            <input class="form-check-input mt-0" id="staffsallarry" type="checkbox" value="1"
                                            name="generatestaff">
                                        </div>
                                        <label class="form-control" for="staffsallarry">Generate Staff salary</label>
                                    </div>
                                    --}}

                            <label for="" class="fw-bolder mt-3 form-label">Teacher Salary</label>
                            <div class="input-group mb-2">
                                <div class="input-group-text">
                                    <input class="form-check-input mt-0" id="genrateTeacher" name="generateteacher"
                                        type="checkbox" value="1">
                                </div>
                                <label class="form-control" for="genrateTeacher" aria-label="Text input with checkbox">Generate
                                    teachers salary</label>
                            </div>

                            <div class="card card-teachers mb-3" style="display: none">
                                <div class="card-body pt-1">
                                    <div class=" mb-2">
                                        <input class="select_all_btn form-check-input mt-0" id="allteachers" type="checkbox"
                                            value="1" name="allteachers">
                                        <label class="fw-bolder form-label" for="allteachers">Select All teachers</label>

                                    </div>
                                    @foreach ($teachers as $key => $teacher)
                                        <div class="input-group mb-2">
                                            <div class="input-group-text">
                                                <input class="permision_input form-check-input mt-0"
                                                    id="genrateTeacher{{ $key }}" type="checkbox"
                                                    value="{{ $teacher->id }}" name="teachers[]"
                                                    aria-label="Checkbox for following text input">
                                            </div>
                                            <label class="form-control" for="genrateTeacher{{ $key }}"
                                                aria-label="Text input with checkbox">({{ $key + 1 }})
                                                {{ $teacher->first_name . ' ' . $teacher->last_name }}</label>

                                        </div>
                                    @endforeach
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                    {{ Form::close() }}

                </div>
            </div>
        @endsection
    @endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>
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
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>
    <script>
        $(function() {

            $('.basicFlatpickr').flatpickr({
                mode: 'range',
                allowInput: true,
            })

            $('#genrateTeacher').on('change', function() {
                $('.card-teachers').toggle();
            })

            $('.select_all_btn').on('click', function() {
                var isChecked = $(this).prop('checked'); // Get the state of the "Select All" checkbox

                // Set the state of all permission checkboxes
                $('.permision_input').prop('checked', isChecked);
            });

        })
    </script>
@endsection
