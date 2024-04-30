@php use App\Models\Invoice;
    use App\Models\MemberCourse;
@endphp
@php use Carbon\Carbon; @endphp
@php use App\Models\Conflicts; @endphp
@extends('management.layouts.app')
@php
    $counter = 1;

@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@section('content')
    <div class="col-12">

        <div class="page-meta">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style2 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Conflicts list</li>
                </ol>
            </nav>

        </div>
        <div class="mt-4 card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="container">
                        <div class="row">
                            <div class="col-6 h5">{{ $titleOfTable }}</div>
                            <div class="col-6 text-end">
                                <button
                                    class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-sort me-2"></i> <span> Filter</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="{{ route('management.conflicts.index') }}"
                                           class=" dropdown-item">
                                            <i class='bx bx-money-withdraw'></i> All Conflicts
                                            ({{ Conflicts::all()->count() }})
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('management.conflicts.index', '0') }}"
                                           class=" dropdown-item">
                                            <i class="fa-solid fa-circle-exclamation"></i> Unresolved Conflicts
                                            ({{ Conflicts::where('status', 0)->count() }})
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('management.conflicts.index', '1') }}">
                                            <i class='bx bxs-check-circle'></i> Resolved Conflicts
                                            ({{ Conflicts::where('status', 1)->count() }})
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('management.conflicts.index', '2') }}">
                                            <i class="fa-regular fa-face-meh"></i> Ignored Conflicts
                                            ({{ Conflicts::where('status', 2)->count() }})
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col" width="5%"> #</th>
                            <th class="" scope="col">Courses</th>
                            <th class="" scope="col">Conflict Date</th>
                            <th class="" scope="col">Status</th>
                            <th class="" scope="col">Actions</th>
                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                        </thead>
                        <tbody>
                        @foreach ($conflicts as $item)
                            @if (!is_null($item->conflicting_member_course) and !is_null($item->existing_member_course))
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>
                                        <a class="badge bg-label-info d-block mb-2"
                                           href="{{ route('management.CourseHistory', $item->conflicting_member_course_id) }}">{{ $item->conflicting_member_course->serial }}</a>
                                        <a class="badge bg-label-info d-block mb-2"
                                           href="{{ route('management.CourseHistory', $item->existing_member_course_id) }}">{{ $item->existing_member_course->serial }}</a>
                                    </td>
                                    <td>{{ Carbon::parse($item->conflict_date)->format('Y-m-d') }}</td>
                                    <td>
                                        @php
                                            switch ($item->status) {
                                                case 0:
                                                    $badge = "danger";
                                                    $status = "Unresolved";
                                                    break;
                                                case 1:
                                                    $badge = "success";
                                                    $status = "Resolved";
                                                    break;
                                                case 2:
                                                    $badge = "secondary";
                                                    $status = "Ignored";
                                                    break;
                                                default:
                                                    $badge = "";
                                            }
                                        @endphp
                                        <div class="badge bg-label-{{$badge}}">
                                            {{$status}}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button"
                                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="javascript:"
                                                   data-token="{{csrf_token()}}"
                                                   data-item="{{$item}}"
                                                   data-time="{{Carbon::parse($item->teacher_time)->format('H:i')}}"
                                                   class="dropdown-item conflictbtn" data-bs-toggle="modal"
                                                   data-bs-target="#showDetails">
                                                    <i class="fa-regular fa-eye"></i>
                                                    Show Details
                                                </a>
                                                <a href="javascript:" class="dropdown-item"
                                                   style="pointer-events: none">
                                                    <form
                                                        style="" class="d-block deletForm" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <span class="d-block ignoreStud">
                                                                 <i class="fa-regular fa-trash-can"></i> Ignore
                                                            </span>
                                                    </form>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="pagination-no_spacing mt-4">
                    {!! $conflicts->links() !!}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="showDetails" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <span
                    class="badge bg-warning">Teacher Timezone</span>
                <div class="modal-body">
                    <form action="{{route('management.conflicts.resolve')}}" method="POST">
                        @csrf
                        <input type="hidden" name="conflict_id" id="conflict_id">
                        <table class="table table-striped" id="showDetailsTable">
                            <thead>
                            <tr>
                                <th scope="col" width="5%"> #</th>
                                <th class="" scope="col">Day</th>
                                <th class="" scope="col">Time</th>
                                <th class="" scope="col">Serial</th>
                            </tr>
                            <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>1st Course <span class="badge bg-warning">Conflicting</span></td>
                                <td>
                                    <select class="basicFlatpickr form-control course_day"
                                            name="conflicting_course_day">
                                        @for($i=0; $i<7; $i++)
                                            <option value="{{$i}}">{{day_name($i)}}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td>
                                    <div class='input-group date' id='datetimepicker6'>
                                        <input
                                            class="basicFlatpickr form-control course_time"
                                            name="conflicting_course_time"
                                            required placeholder="Date Time"/>
                                    </div>
                                </td>
                                <td>
                                    <a class="badge bg-label-info d-block mb-2"
                                       id="conflictingCourse"></a>
                                </td>
                            </tr>
                            <tr>
                                <td>2nd Course <span class="badge bg-secondary">Existing</span></td>
                                <td>
                                    <select class="basicFlatpickr form-control course_day" name="existing_course_day">
                                        @for($i=0; $i<7; $i++)
                                            <option value="{{$i}}">{{day_name($i)}}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td>
                                    <div class='input-group date' id='datetimepicker6'>
                                        <input
                                            class="basicFlatpickr form-control course_time" name="existing_course_time"
                                            required placeholder="Time"/>
                                    </div>
                                </td>
                                <td>
                                    <a class="badge bg-label-info d-block mb-2"
                                       id="existingCourse"></a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <div style="margin-top: 5%; margin-bottom: 5%;">
                            <span class="text-uppercase">Choose Start Date</span>
                            <div class="d-grid gap-1 mt-3 d-flex">
                                <div class="form-check form-check-success me-3">
                                    <input name="resolve_type" class="form-check-input" type="radio" checked value="0"/>
                                    <label class="form-check-label" for="monthly">Immediately</label>
                                </div>
                                <div class="form-check form-check-warning me-3">
                                    <input name="resolve_type" class="form-check-input" type="radio" value="1"/>
                                    <label class="form-check-label" for="hpc">From Conflict Date<small
                                            id="conflict_date"></small></label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-center">
                            <button class="btn btn-label-success" id="resolveBtn">
                                Resolve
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
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>

    <script>
        $('.basicFlatpickr').flatpickr({
            enableTime: true,
            noCalendar: true,
        });

        $('.conflictbtn').on('click', function () {
            // console.log($(this).data());
            const item = $(this).data()['item'];

            $('#conflict_id').val(item['id']);
            $('.course_time').val(formatTime(item['teacher_time']));
            // Loop over each option and check if its value matches the day
            $('.course_day option').each(function () {
                if ($(this).val() == item['day']) {
                    $(this).prop('selected', true); // Set the selected attribute
                } else {
                    $(this).prop('selected', false); // Remove the selected attribute if not matched
                }
            });

            $('#conflict_date').html(' (' + formatDate(item['conflict_date']) + ')');

            $('#conflictingCourse').attr('href', link + '/management/member-course-details/' + item['conflicting_member_course_id']);
            $('#conflictingCourse').html(item['conflicting_member_course']['serial']);
            $('#existingCourse').attr('href', link + '/management/member-course-details/' + item['existing_member_course_id']);
            $('#existingCourse').html(item['existing_member_course']['serial']);
        });

        function formatTime(dateString) {
            // Create a new Date object from the input string
            const date = new Date(dateString);

            // Get hours and minutes from the date object
            const hours = date.getHours();
            const minutes = date.getMinutes();

            // Format hours and minutes with leading zeros if necessary
            const formattedHours = hours < 10 ? "0" + hours : hours;
            const formattedMinutes = minutes < 10 ? "0" + minutes : minutes;

            // Formatted time in H:I format
            return `${formattedHours}:${formattedMinutes}`;
        }

        function formatDate(dateString) {
            // Create a new Date object from the input string
            const date = new Date(dateString);

            // Extract year, month, and day components
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0'); // Month is zero-based
            const day = String(date.getDate()).padStart(2, '0');

            // Construct the formatted date string in Y-m-d format
            return `${year}-${month}-${day}`;
        }

        $('#resolveBtn').on('click', function (e) {
            e.preventDefault();
            Swal.fire({
                html: `Are you sure you want to <strong>Resolve</strong> the editted course?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes !",
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $(this).parents('form');
                    form.submit();
                }
            });
        })

        $('.ignoreStud').on('click', function (e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Ignore</strong> ?`,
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

        $('.restoreStud').on('click', function (e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Restore</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Restore!",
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
