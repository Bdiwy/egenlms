@php
    use Carbon\Carbon;

    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $counter = 1;
@endphp

@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
        <link rel="stylesheet"
              href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection


@section('content')
    <div class="col-12 mb-4">
        @include('management.components.header')
    </div>

    <!-- User Sidebar -->
    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
        <!-- User Card -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="user-avatar-section">
                    <div class="d-flex align-items-center flex-column">
                        <img class="img-fluid rounded my-4" src="{{ $data->image }}" height="110" width="110"
                            alt="User avatar" />
                        <div class="user-info text-center">

                            <h4 class="mb-2 ms-2">
                                {{ $data->first_name . ' ' . $data->last_name }}</h4>

                            {{-- <span class="badge bg-label-secondary">Author</span> --}}
                            @if ($data->status == 'Active')
                                <span class="badge bg-label-success">{{ $data->status }}</span>
                            @elseif($data->status == 'Suspended')
                                <span class="badge bg-label-dark">{{ $data->status }}</span>
                            @else
                                <span class="badge bg-label-warning">{{ $data->status }}</span>
                            @endif
                        </div>
                        <button class="btn btn-label-primary mt-4" id="login_as">Login as
                            {{ $data->first_name . ' ' . $data->last_name }}</button>
                    </div>
                </div>

                <div class="d-flex justify-content-around flex-wrap  py-3">

                    <div class="d-flex align-items-start me-4 mt-3 gap-3">
                        <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-check bx-sm"></i></span>
                        <div>
                            <h5 class="mb-0">
                                @if ($data->course_type == 2)
                                    {{ is_null($total_hours) ? '0' : $total_hours }}
                                @else
                                    {{ is_null($data->total_hour) ? '0' : $data->total_hour }}
                                @endif
                            </h5>
                            <span>Total hours</span>
                        </div>

                    </div>
                    <div class="d-flex align-items-start mt-3 gap-3">
                        <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-customize bx-sm"></i></span>
                        <div>
                            <h5 class="mb-0">{{ $data->familyMembers->count() }}</h5>
                            <span>Family members</span>
                        </div>
                    </div>
                </div>
                <h5 class="pb-2 border-bottom mb-4">Details</h5>
                <div class="info-container">
                    <ul class="list-unstyled">
                        @permission('parent-phone')
                            <li class="mb-3">
                                <i class="bx bx-phone"></i> <span class="fw-bold "> Phone:</span>
                                <span>
                                    <a target="_blank" class="btn btn-small bg-label-primary"
                                        href="https://web.whatsapp.com/send/?phone={{ $data->phone }}&type=phone_number&app_absent=0">{{ $data->phone }}</a>

                                    @foreach (explode(',', $data->alt_phone) as $alt_phone)
                                        <a target="_blank"
                                            href="https://web.whatsapp.com/send/?phone={{ $data->alt_phone }}&type=phone_number&app_absent=0">
                                            {{ $alt_phone }}/
                                        </a>
                                    @endforeach
                                    @if (!is_null($data->alt_phone))
                                    @endif
                                </span>
                            </li>
                        @endpermission
                        <li class="mb-3">
                            <i class="bx bx-user"></i> <span class="fw-bold  "> User Name:</span>
                            <span>{{ $data->user_name }}</span>
                        </li>
                        @permission('parent-email')
                            <li class="mb-3">
                                <i class="bx bx-envelope"></i><span class="fw-bold  "> Email:</span>
                                <span>{{ $data->email }}</span> /
                                @foreach (explode(',', $data->emails) as $email)
                                    <span>{{ $email }} /</span>
                                @endforeach
                            </li>
                        @endpermission
                        <li class="mb-3">
                            <i class='bx bx-lock-alt'></i><span class="fw-bold"> Password:</span>
                            <span>

                                <span class="textOfPassword "
                                    data-password="{{ App\Models\passwordsUpdate::select('password')->where([['user_type', '1'], ['user_id', $data->id]])->first()? App\Models\passwordsUpdate::select('password')->where([['user_type', '1'], ['user_id', $data->id]])->first()->password: '123456' }}">**********</span>
                                <span class="showPassword" style="cursor: pointer">

                                    {{-- <i class="fa-regular fa-eye"></i> --}}

                                    <i class="text-muted fa-regular fa-eye"
                                        style="margin-top:-8px;width: 18px;height:18px;"></i>

                                </span>
                                </button>
                        </li>
                        <li class="mb-3">
                            <i class='bx bxl-whatsapp'></i><span class="fw-bold  "> Whatsapp Group: </span>
                            <span>{!! is_null($data->group_name) ? '<span class="badge bg-danger">Not added</span>' : $data->group_name !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class='bx bx-location-plus'></i><span class="fw-bold  "> Address:</span>
                            <span>
                                {{ full_address($data->city, $data->country) }}
                            </span>
                        </li>
                        <li class="mb-3">
                            <i class="bx bx-star"></i><span class="fw-bold  "> Age</span>
                            <span>{!! $data->age ?? '<span class="badge bg-danger">Not added</span>' !!}</span>
                        </li>

                        <li class="mb-3">
                            <i class="bx bx-star"></i><span class="fw-bold  "> Gender:</span>
                            <span>{!! $data->gender ?? '<span class="badge bg-danger">Not added</span>' !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class="bx bx-flag"></i><span class="fw-bold  "> Timezone:</span>
                            <span>{{ $data->timezone }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="bx bx-flag"></i><span class="fw-bold  "> Time Difference <small>(UTC)</small> :</span>
                            <span>{{ $data->timezone_diff }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="bx bx-flag"></i><span class="fw-bold  "> Time Difference <small>(Localtime)</small>:
                            </span>
                            <span>
                                @php
                                    $datetime1 = Carbon::now($data->timezone);
                                    $datetime2 = Carbon::now(system_tz());

                                    // Calculate timezone offsets
                                    $offset1 = $datetime1->offset / 3600; // Convert seconds to hours
                                    $offset2 = $datetime2->offset / 3600; // Convert seconds to hours

                                    // Calculate the difference in hours, considering the timezone offsets
                                    $diff = ($datetime1->timestamp - $datetime2->timestamp) / 3600;

                                    // Add the timezone offsets to the difference
                                    $diff += $offset1 - $offset2;

                                    // Output the difference
                                    echo $diff;
                                @endphp
                            </span>
                        </li>
                        <li class="mb-3">
                            <i class='bx bxl-paypal'></i><span class="fw-bold  "> Payment Method:</span>
                            <span>{!! App\Models\Payment_mode::select('name')->where('id', $data->payment_method)->first()
                                ? App\Models\Payment_mode::select('name')->where('id', $data->payment_method)->first()->name
                                : ' <span class="badge bg-danger">Not added</span> ' !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class='bx bx-money-withdraw'></i><span class="fw-bold  "> Courses Renew: </span>
                            <span>{!! $data->invoice_type == '1'
                                ? '<span
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                class="badge bg-warning">Non-Recurring</span>'
                                : '<span
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                class="badge bg-success">Recurring</span>' !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class='bx bx-coin-stack'></i><span class="fw-bold  "> Total Fees: </span>
                            <span>{!! is_null($data->hour_rate)
                                ? '

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="badge bg-danger">Not added</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            '
                                : $data->hour_rate * $data->total_hour . ' ' . $data->currency !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class='bx bx-coin-stack'></i><span class="fw-bold  "> Hour Rate: </span>
                            <span>{!! is_null($data->hour_rate)
                                ? '
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="badge bg-danger">Not added</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            '
                                : $data->hour_rate . ' ' . $data->currency !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class='bx bx-hourglass'></i><span class="fw-bold  "> Total Hours: </span>
                            <span>{!! is_null($data->hour_rate)
                                ? '<span class="badge bg-danger">Not
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                added</span>'
                                : $data->total_hour . ' Hours/month' !!}</span>
                        </li>
                        <li class="mb-3">
                            <i class="fa-solid fa-chalkboard-user"></i><span class="fw-bold  "> Course Type: </span>
                            <span>
                                @if (is_null($data->course_type))
                                    <span class="badge bg-danger">Not added</span>
                                @else
                                    <span class="badge bg-secondary">
                                        @if ($data->course_type == 0)
                                            Monthly
                                        @elseif($data->course_type == 1)
                                            Hourse per Course
                                        @else
                                            Subscription
                                        @endif
                                    </span>
                                @endif
                            </span>
                        </li>
                    </ul>
                    <div class="d-flex justify-content-center pt-3">
                        @if (is_null($data->hour_rate) or
                                is_null($data->age) or
                                is_null($data->alt_phone) or
                                is_null($data->gender) or
                                is_null($data->total_hour) or
                                is_null($data->payment_method))
                            <a href="javascript:" class="btn btn-primary me-3" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Complete profile</a>
                        @endif
                        @if ($data->status == 'Temporarily')
                            <form action="{{ route('management.members.deactivate', $data->id) }}" style=""
                                class="" method="GET">
                                @csrf
                                @method('GET')
                                <a href="javascript:" class=" deactivateStud btn btn-danger me-3">
                                    Confirmed
                                </a>
                            </form>
                        @else
                            <a href="{{ route($resource['route'] . '.edit', $data->id) }}" class="btn btn-primary me-3"
                                data-bs-target="#editUser">Edit</a>
                        @endif
                        @if ($data->status == 'Active')
                            {{-- @permission('suspend') --}}
                            <a href="javascript:" class="btn btn-label-danger suspend-user" data-bs-toggle="modal"
                                data-bs-target="#SuspendedModal">Suspended</a>
                            {{-- <a href="{{ route('management.families.suspend', $data->id) }}" class="btn btn-label-danger suspend-user">Suspended</a> --}}
                            {{-- @endpermission --}}
                        @endif
                        @if ($data->status == 'Suspended' or $data->status == 'Trial')
                            <form action="{{ route('management.family.student.activate', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <a href="javascript:" class="btn btn-label-success activateStud">Activate</a>
                            </form>
                            {{-- <a href="{{ route('management.families.suspend', $data->id) }}" class="btn btn-label-danger suspend-user">Suspended</a> --}}
                        @endif

                        @if ($data->status == 'Deactive')
                            <form action="{{ route('management.family.student.activate', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <a href="javascript:" class="btn btn-label-success activateStud">Activate</a>
                            </form>
                            {{-- <a href="{{ route('management.families.suspend', $data->id) }}" class="btn btn-label-danger suspend-user">Suspended</a> --}}
                        @endif
                        @if ($data->status == 'Temporarily')
                            <form action="{{ route('management.family.student.activate', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <a href="javascript:" class="btn btn-label-success activateStud">Cancel</a>
                            </form>
                            {{-- <a href="{{ route('management.families.suspend', $data->id) }}" class="btn btn-label-danger suspend-user">Suspended</a> --}}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ User Sidebar -->

    <!-- User Content -->
    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
        <!-- User Pills -->
        <ul class="nav nav-pills flex-column flex-md-row mb-3">
            <li class="nav-item">
                <a class="nav-link {{ active_route('basic-information') }}"
                    href="{{ route('management.families.showy', $data->id) }}"><i class='bx bx-home-alt me-2'></i>
                    Children
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ active_route('show-billing') }}"
                    href="{{ route('management.families.show_billing', $data->id) }}"><i class="bx bx-lock-alt me-1"></i>
                    Billing & Plans
                    @php $invovvy = App\Models\Invoice::where([['parent_id',$data->id],['status','0'], ['belong_to', null]])->count(); @endphp
                    {!! $invovvy > 0 ? "<span class='badge bg-danger ms-1'>$invovvy</span>" : '' !!}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ active_route('show-task-notes') }}"
                    href="{{ route('management.families.show_task_notes', $data->id) }}"><i
                        class="bx bx-detail me-1"></i>Task & notes</a>
            </li>
            <li class="nav-item me-3">
                <a class="nav-link {{ active_route('show-notifications') }}"
                    href="{{ route('management.families.show_notifications', $data->id) }}"><i
                        class="bx bx-bell me-1"></i>Notifications</a>
            </li>
            <li class="nav-item me-3">
                <a class="nav-link {{ active_route('edit-timezone') }}"
                    href="{{ route('management.editTimeZoneParent', $data->id) }}"><i
                        class="bx bxs-cog me-1"></i>Settings</a>
            </li>
            <li class="nav-item d-flex">
                {{-- <a class="nav-link {{active_route('show-settings')}}" href="{{route('management.families.show_settings',$data->id)}}"><i class="bx bx-link-alt me-1"></i>Settings</a> --}}

                <div class="btn-group">
                    <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                        data-bs-toggle="dropdown" aria-expanded="false"><i
                            class="bx bx-dots-vertical-rounded"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end" style="">
                        @permission('edit-families-details')
                            <li>
                                <a href="{{ route($resource['route'] . '.edit', $data->id) }}" class="dropdown-item"><i
                                        class="fa-regular fa-pen-to-square"></i> Edit Profile</a>
                            </li>
                        @endpermission
                        @if ($data->status == 'Active')
                            @permission('family-status')
                                <li>
                                    <form action="{{ route('management.members.deactivate', $data->id) }}" style=""
                                        class="" method="GET">
                                        @csrf
                                        @method('GET')
                                        <a href="javascript:" class="dropdown-item deactivateStud">
                                            <i class="fa-regular fa-trash-can"></i> Deactivate
                                        </a>
                                    </form>
                                    {{-- <a href="{{ route('management.members.deactivate',$data->id) }}"
                            class="dropdown-item deactivateStud"><i class='bx bx-user-x' ></i> Deactivate</a> --}}
                                </li>
                            @elseif($data->status == 'Deactive')
                                <li>
                                    <form action="{{ route('management.members.activate', $data->id) }}" style=""
                                        class="" method="GET">
                                        @csrf
                                        @method('GET')
                                        <a href="javascript:" class="dropdown-item activateStud">
                                            <i class="fa-regular fa-trash-can"></i> Activate
                                        </a>
                                    </form>
                                </li>
                            @elseif($data->status == null)
                                <li>
                                    <form action="{{ route('management.members.activate', $data->id) }}" style=""
                                        class="" method="GET">
                                        @csrf
                                        @method('GET')
                                        <a href="javascript:" class="dropdown-item activateStud">
                                            <i class="fa-regular fa-trash-can"></i> Activate
                                        </a>
                                    </form>
                                </li>
                            @endpermission
                        @endif
                        @permission('create-families-invoices')
                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('management.invoices.createParentInvoice', $data->id) }}">
                                    <i class="fa-solid fa-dollar-sign "></i> Create Invoice
                                </a>
                            </li>
                        @endpermission
                    </ul>
                </div>
            </li>
        </ul>

        @yield('show_parent_content')

    </div>


    {{-- Models --}}

    {{-- Add missing fields Form --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add missing data </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('management.students.addMissingData', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        @if (is_null($data->age))
                            <label class="fw-bolder mt-3">Parent age</label>
                            {!! Form::number('age', null, ['id' => 'age', 'placeholder' => 'Age', 'class' => 'form-control']) !!}
                        @endif

                        @if (is_null($data->alt_phone))
                            <label class="fw-bolder mt-3">Alt-Phone </label>
                            {!! Form::number('alt_phone', null, [
                                'id' => 'altphone',
                                'placeholder' => 'Alternative Phone',
                                'class' => 'form-control',
                            ]) !!}
                        @endif

                        @if (is_null($data->gender))
                            <label class="fw-bolder mt-3">Parent gender</label>
                            <select name="gender" id="gender" class="form-select"
                                data-mce-placeholder="Select gender" data-control="select2" data-hide-search="true"
                                data-placeholder="Choose gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        @endif

                        @if (is_null($data->hour_rate))
                            <label class="fw-bolder mt-3">Hour rate</label>
                            {!! Form::number('hour_rate', null, [
                                'id' => 'hour_rate',
                                'placeholder' => 'Hour Rate',
                                'class' => 'form-control',
                            ]) !!}
                        @endif

                        @if (is_null($data->total_hour))
                            <label class="fw-bolder mt-3">Total of hours<b class="text-danger"></b> </label><small> (per
                                month)</small>
                            {!! Form::number('total_hour', null, [
                                'id' => 'total_hour',
                                'placeholder' => 'Total Hours',
                                'class' => 'form-control',
                            ]) !!}
                        @endif
                        @if (is_null($data->payment_method))
                            <label class="fw-bolder mt-3">Payment method<b class="text-danger"></b> </label>
                            <select name="payment_method" class="form-select form-select-solid" data-control="select2">
                                @foreach ($payment_mode as $mode)
                                    <option value="{{ $mode->id }}">{{ $mode->name }}</option>
                                @endforeach
                            </select>
                        @endif


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- Add missing fields Form --}}

    {{-- suspended Form --}}
    <div class="modal fade" id="SuspendedModal" tabindex="-1" aria-labelledby="SuspendedModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('management.family.stop.store', $data->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id=""><span class="badge bg-primary">Suspended Family</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger">*Please note that upon suspending any account, all associated courses
                            will
                            be <b>Suspended</b>
                            in cases where there are no outstanding invoices.
                            If there are outstanding invoices, the account will be <b>suspended with accrued debt</b>.
                        </p>
                        <label for=""> Returned date <small>(student time)</small></label>
                        <input type="date" class="form-control basicFlatpickr" required name="date">
                        <label for="" class="mt-2"> Note<b class="text-danger">*</b></label>
                        <textarea name="note" rows="3" class="form-control" required placeholder="Write notes: date,notes and etc"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-label-success">
                            Submit
                        </button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- suspended Form --}}


    {{-- Models --}}

@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>

    <script>
        $('.select2').select2({});

    </script>
    <script>
        $(function() {
            var check = true;
            $('.showPassword').on('click', function(e) {
                alert();
                e.preventDefault();
                var password = $('.textOfPassword').data('password');
                var stars = '***********';

                if (check) {
                    $('.textOfPassword').html(password);
                    check = false;
                } else {
                    $('.textOfPassword').html(stars);
                    check = true;
                }
            });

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


            $('.deactivateStud').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to <strong>Deactivate</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes, Deactivate!",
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


            $('.activateStud').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to <strong>Activate</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes, Activate!",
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

        });
    </script>



    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');

        $('.edit_note_btn').on('click', function(e) {
            e.preventDefault();
            var description = $(this).data('description');
            var toWhom = $(this).data('to_whom');
            var noteId = $(this).data('note_id');
            $('#note_form').attr('action', link + "/management/families/show-task-notes/" +
                "{{ $data->id }}/" + noteId);
            $('#note_form').find('input[name="_method"]').val('PATCH');
            $('#note_description').val(description);
            if (toWhom == "Teacher only") {
                $('#note_to_whom').val(1);
            } else if (toWhom == "Management only") {
                $('#note_to_whom').val(2);
            } else if (toWhom == "Teacher & Management") {
                $('#note_to_whom').val(3);
            }
        });

        $('.changeStatusStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Change Status</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Change!",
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
