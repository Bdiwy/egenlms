@php
    use Carbon\Carbon;
    
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $counter = 1;
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.' . $resource['title']))

@section('content')
    <div class="col-12 mb-4">
        @include('management.components.header')
    </div>

    <div class="col-12">

        <div class="nav-align-top my-4">
            <ul class="nav nav-pills mb-3 nav-fill" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-home" aria-controls="navs-pills-justified-home" aria-selected="true">
                        <i class="tf-icons bx bx-home"></i> Basic information
{{--                        <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger">3</span>--}}
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-profile" aria-controls="navs-pills-justified-profile" aria-selected="false">
                        <i class="tf-icons bx bx-user"></i> Family members
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-messages" aria-controls="navs-pills-justified-messages" aria-selected="false">
                        <i class="tf-icons bx bx-message-square"></i> Trails
                    </button>
                </li>
            </ul>
            <div class="tab-content">

                <div class="col-12 ">
                    <div class="text-end page-meta">
                        {{-- <a href="{{route('management.members.status','Active')}}" type="button" class=" btn btn-success" >
                            <i data-feather="activity"></i> Active Families \
                        </a> --}}
                        <a  type="button" class=" btn btn-dark" style="color: white;"
                            data-bs-toggle="dropdown" aria-expanded="false" >
                            Invoice For Every Childern
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="">
                            @foreach ($data['UserInfo']->familyMembers as $familyMember)
                                <li> <box-icon name='file'></box-icon> <a href="{{route('management.families.invoice.detailed',[$data['UserInfo']->id , $familyMember->id])}}" target="_blank" class="dropdown-item"> {{ $familyMember->name }}</a></li>
                            @endforeach
                        </ul>

                        <a href="{{route('management.families.invoice.combiend',$data['UserInfo']->id)}}" type="button" target="_blank" class=" btn btn-warning" >
                            <box-icon name='file'></box-icon> Combined Invoice
                        </a>
                        {{-- <a href="{{route('management.members.status','SoftDelete')}}" type="button" class=" btn btn-danger" >
                            <i data-feather="x"></i> Deleted Families
                        </a> --}}

                        <a href="{{ route('management.invoices.createParentInvoice',$data['UserInfo']->id ) }}" type="button"class="my-2 btn btn-primary">
                            <i data-feather="plus"></i>
                            Create Invoice
                        </a>

                    </div>
                </div>


                <div class="tab-pane fade active show" id="navs-pills-justified-home" role="tabpanel">
                    {{-- ********  Parent and family Basic information  ******* --}}
                    <div class="row">


    <!-- User Sidebar -->
    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
        <!-- User Card -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="user-avatar-section">
                    <div class="d-flex align-items-center flex-column">
                        <img class="img-fluid rounded my-4" src="{{$data->image}}" height="110" width="110"
                            alt="User avatar" />
                        <div class="user-info text-center">
                            <h4 class="mb-2">{{ $data->first_name . " " . $data->last_name }}</h4>
                            {{-- <span class="badge bg-label-secondary">Author</span> --}}
                            @if ($data->status == 'Active')
                                <span class="badge bg-label-success">{{$data->status}}</span>
                            @elseif($data->status == 'Suspended')
                                <span class="badge bg-label-dark">{{$data->status}}</span>
                            @else
                                <span class="badge bg-label-warning">{{$data->status}}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-around flex-wrap my-4 py-3">
                    <div class="d-flex align-items-start me-4 mt-3 gap-3">
                        <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-check bx-sm"></i></span>
                        <div>
                            <h5 class="mb-0">{{is_null($data->total_hour)?'0':$data->total_hour}}</h5>
                            <span>Total hours</span>
                        </div>

                    </div>
                    <div class="d-flex align-items-start mt-3 gap-3">
                        <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-customize bx-sm"></i></span>
                        <div>
                            <h5 class="mb-0">{{$data->familyMembers->count()}}</h5>
                            <span>Family members</span>
                        </div>
                    </div>
                </div>
                <h5 class="pb-2 border-bottom mb-4">Details</h5>
                <div class="info-container">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <span class="fw-bold me-2">Contact:</span>
                            <span>
                                <a target="_blank" class="btn btn-small bg-label-primary" href="https://api.whatsapp.com/send?phone={{$data->phone}}">{{$data->phone}}</a> 
                                @if(!is_null($data->alt_phone))
                                <a target="_blank" href="https://api.whatsapp.com/send?phone={{$data->alt_phone}}">
                                    / {{ $data->alt_phone }}
                                </a>
                                @endif
                            </span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Username:</span>
                            <span>{{ $data->user_name }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Email:</span>
                            <span>{{ $data->email }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Password:</span>
                            <span>
                                    <span class="textOfPassword " data-password="{{App\Models\passwordsUpdate::select('password')->where('user_id',$data->id)->first()->password}}">**********</span>
                                    <span class="showPassword" style="cursor: pointer">
                                        <i data-feather="eye" class="text-muted" style="margin-top:-8px;width: 18px;height:18px;"></i>
                                    </span> 
                            </span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Address:</span>
                            <span>
                                {{$address= App\Models\State::select('name')->where('id',$data->city)->first()->name .
                                                ", " .
                                                App\Models\Country::select('name')->where('id',$data->country)->first()->name}}
                            </span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Age</span>
                            <span>{!! $data->age??'<span class="badge bg-danger">Not added</span>' !!}</span>
                        </li>
                        
                        <li class="mb-3">
                            <span class="fw-bold me-2">Gender:</span>
                            <span>{!! $data->gender??'<span class="badge bg-danger">Not added</span>' !!}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Timezone:</span>
                            <span>{{$data->timezone}}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Time difference <small>(UTC)</small> :</span>
                            <span>{{$data->timezone_diff}}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Time difference <small>(Localtime)</small>:</span>
                            <span>
                                @php
                                    $selectTz= $data->timezone_diff;
                                    $adminTz = \Auth::guard('admin')->user()->timeZone;
                                    if (strpos($selectTz,'-')){
                                        $selectTz = str_replace([':', '00'],' ',$selectTz);
                                        echo abs($selectTz)*-1+($adminTz*-1);
                                    } else {
                                        $selectTz = str_replace([':', '00'],' ',$selectTz);
                                        echo (int)$selectTz+($adminTz*-1);
                                    }
                                @endphp
                            </span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Payment method</span>
                            <span>{!! App\Models\Payment_mode::select('name')->where('code',$data->payment_method)->first() ?  App\Models\Payment_mode::select('name')->where('code',$data->payment_method)->first()->name : ' <span class="badge bg-danger">Not added</span> ' !!}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Invoice Type</span>
                            <span>{!! ($data->invoice_type)=='1'?'<span class="badge bg-warning">Non-Recurring</span>':'<span class="badge bg-success">Recurring</span>' !!}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Total fees</span>
                            <span>{!! (is_null($data->hour_rate)?'

                                            <span class="badge bg-danger">Not added</span>
                                            ':$data->hour_rate*$data->total_hour.' '.$data->currency) !!}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Hour rate</span>
                            <span>{!! (is_null($data->hour_rate)?'
                                            <span class="badge bg-danger">Not added</span>
                                            ':$data->hour_rate.' '.$data->currency) !!}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Total hours</span>
                            <span>{!! (is_null($data->hour_rate)?'
                                           <span class="badge bg-danger">Not added</span>
                                           ':$data->total_hour.' Hours/month') !!}</span>
                        </li>
                    </ul>
                    <div class="d-flex justify-content-center pt-3">
                        @if(
                            is_null($data->hour_rate) or
                            is_null($data->age) or
                            is_null($data->alt_phone) or
                            is_null($data->gender) or
                            is_null($data->total_hour) or
                            is_null($data->payment_method)
                            )
                        <a href="javascript:;" class="btn btn-primary me-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Complete profile</a>
                        @endif
                        <a href="javascript:;" class="btn btn-primary me-3" data-bs-target="#editUser" data-bs-toggle="modal">Edit</a>
                        <a href="javascript:;" class="btn btn-label-danger suspend-user">Suspended</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- /User Card -->
        <!-- Plan Card -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="badge bg-label-primary">Standard</span>
                    <div class="d-flex justify-content-center">
                        <sup class="h5 pricing-currency mt-3 mb-0 me-1 text-primary">$</sup>
                        <h1 class="display-5 mb-0 text-primary">99</h1>
                        <sub class="fs-6 pricing-duration mt-auto mb-3">/month</sub>
                    </div>
                </div>
                <ul class="ps-3 g-2 my-4">
                    <li class="mb-2">10 Users</li>
                    <li class="mb-2">Up to 10 GB storage</li>
                    <li>Basic Support</li>
                </ul>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span>Days</span>
                    <span>65% Completed</span>
                </div>
                <div class="progress mb-1" style="height: 8px">
                    <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <span>4 days remaining</span>
                <div class="d-grid w-100 mt-4 pt-2">
                </div>
            </div>
        </div>
        <!-- /Plan Card -->
    </div>
    <!--/ User Sidebar -->

    <!-- User Content -->
    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
        <!-- User Pills -->
        <ul class="nav nav-pills flex-column flex-md-row mb-3">
            <li class="nav-item">
                <a class="nav-link active" href="javascript:void(0);"><i class="bx bx-user me-1"></i>Account</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="app-user-view-security.html"><i class="bx bx-lock-alt me-1"></i>Security</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="app-user-view-billing.html"><i class="bx bx-detail me-1"></i>Billing & Plans</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="app-user-view-notifications.html"><i class="bx bx-bell me-1"></i>Notifications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="app-user-view-connections.html"><i class="bx bx-link-alt me-1"></i>Connections</a>
            </li>
        </ul>
        <!--/ User Pills -->

        <!-- Project table -->
        <div class="card mb-4">
            <h5 class="card-header">User's Projects List</h5>
            <div class="table-responsive mb-3">
                <table class="table datatable-project border-top">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Project</th>
                            <th class="text-nowrap">Total Task</th>
                            <th>Progress</th>
                            <th>Hours</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <!-- /Project table -->

        <!-- Activity Timeline -->
        <div class="card mb-4">
            <h5 class="card-header">User Activity Timeline</h5>
            <div class="card-body">
                <ul class="timeline">
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-primary"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">12 Invoices have been paid</h6>
                                <small class="text-muted">12 min ago</small>
                            </div>
                            <p class="mb-2">Invoices have been paid to the company</p>
                            <div class="d-flex">
                                <a href="javascript:void(0)" class="me-3">
                                    <img src="../../assets/img/icons/misc/pdf.png" alt="PDF image" width="15"
                                        class="me-2" />
                                    <span class="fw-bold text-body">invoices.pdf</span>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-warning"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Client Meeting</h6>
                                <small class="text-muted">45 min ago</small>
                            </div>
                            <p class="mb-2">Project meeting with john @10:15am</p>
                            <div class="d-flex flex-wrap">
                                <div class="avatar me-3">
                                    <img src="../../assets/img/avatars/3.png" alt="Avatar" class="rounded-circle" />
                                </div>
                                <div>
                                    <h6 class="mb-0">Lester McCarthy (Client)</h6>
                                    <span class="text-muted">CEO of ThemeSelection</span>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-info"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Create a new project for client</h6>
                                <small class="text-muted">2 Day Ago</small>
                            </div>
                            <p class="mb-2">5 team members in a project</p>
                            <div class="d-flex align-items-center avatar-group">
                                <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                                    data-bs-placement="top" title="Vinnie Mostowy">
                                    <img src="../../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle" />
                                </div>
                                <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                                    data-bs-placement="top" title="Marrie Patty">
                                    <img src="../../assets/img/avatars/12.png" alt="Avatar" class="rounded-circle" />
                                </div>
                                <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                                    data-bs-placement="top" title="Jimmy Jackson">
                                    <img src="../../assets/img/avatars/9.png" alt="Avatar" class="rounded-circle" />
                                </div>
                                <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                                    data-bs-placement="top" title="Kristine Gill">
                                    <img src="../../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle" />
                                </div>
                                <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                                    data-bs-placement="top" title="Nelson Wilson">
                                    <img src="../../assets/img/avatars/14.png" alt="Avatar" class="rounded-circle" />
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-success"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Design Review</h6>
                                <small class="text-muted">5 days Ago</small>
                            </div>
                            <p class="mb-0">Weekly review of freshly prepared design for our new app.</p>
                        </div>
                    </li>
                    <li class="timeline-end-indicator">
                        <i class="bx bx-check-circle"></i>
                    </li>
                </ul>
            </div>
        </div>
        <!-- /Activity Timeline -->

        <!-- Invoice table -->
        <div class="card mb-4">
            <div class="table-responsive mb-3">
                <table class="table datatable-invoice border-top">
                    <thead>
                        <tr>
                            <th></th>
                            <th>ID</th>
                            <th><i class="bx bx-trending-up"></i></th>
                            <th>Total</th>
                            <th>Issued Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <!-- /Invoice table -->
    </div>
    <!--/ User Content -->


    {{--   Models   --}}

    {{--   Add missing fields Form --}}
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
                            <select name="payment_method"  class="form-select form-select-solid" data-control="select2">
                            @foreach($payment_mode as $mode)
                                <option value="{{$mode->code}}">{{$mode->name}}</option>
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
    {{--   Add missing fields Form --}}


    {{--   Models   --}}

@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/js/sweetalert.js') }}"></script>
    <script>
        var check = true;
        $('.showPassword').on('click', function(e) {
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
    </script>
@endsection
