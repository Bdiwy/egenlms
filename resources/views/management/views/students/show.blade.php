@php
    use Carbon\Carbon;

    $headers = [
            $resource['header'] => $resource['route'].'.index',
            $resource['action'] => '#',
        ];
        $counter = 1;
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))

@section('content')
    <div class="col-12">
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

                        <div class="col-lg-2 col-md-3 text-center">
                            <img src="{{$data['UserInfo']->image}}" class="rounded-circle" alt="image" width="100%"/>
                        </div>
                        <div class="col-lg-9 col-md-8 ">
                            <div class="text-md-start text-center">
                                <div>
                                    <a href="#" class=" fs-4 fw-bold">
                                        <span class="text-black">{{ $data['UserInfo']->first_name . " " . $data['UserInfo']->last_name }}</span>
                                    </a>
                                    @if ($data['UserInfo']->status == 'Active')
                                        <span class="badge rounded-pill bg-success">{{$data['UserInfo']->status}}</span>
                                    @elseif($data['UserInfo']->status == 'Suspended')
                                        <span class="badge rounded-pill bg-dark">{{$data['UserInfo']->status}}</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning">{{$data['UserInfo']->status}}</span>
                                    @endif

                                </div>
                                <div class="row mb-4">
                                    <div class="col text-muted">
                                        <span class="" >
                                            <i class="text-muted" style="width: 18px;height:18px;margin-top: -5px" data-feather="user-check" ></i> Family Account
                                        </span>

                                        <span class="mx-3 ">
                                            <i class="text-muted" style="width: 18px;height:18px;" data-feather="map-pin" ></i>
                                            {{
                                                $address= App\Models\State::select('name')->where('id',$data['UserInfo']->city)->first()->name .
                                                ", " .
                                                App\Models\Country::select('name')->where('id',$data['UserInfo']->country)->first()->name
                                             }}
                                        </span>
                                        <span class="">
                                            <i class="text-muted" style="width: 18px;height:18px;" data-feather="mail" ></i>
                                            {{$data['UserInfo']->email}}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-2 col-md-3 col-sm-4 col-12 px-4">
                                    <div class="border border-dashed rounded  py-1 px-2 mb-3" style="border-color: #000">
                                        <div class="d-flex align-items-center">
                                            <i data-feather="arrow-up-right" style="width:18px;color:#00ab55"></i>
                                            <div class="fw-bolder" >
                                                @if(isset($data['Trials']))
                                                    {{$data['Trials']->count()}}
                                                @else
                                                    0
                                                @endif
                                            </div>
                                        </div>
                                        <div class="fw-bold fs-6 text-gray-400">Trials</div>
                                    </div>
                                </div>
                                @if(!is_null($data['UserInfo']->total_hour))
                                <div class="col-lg-2 col-md-3 col-sm-4 col-12 px-4">
                                    <div class="border border-gray-300 border-dashed rounded  py-1 px-2  mb-3">
                                        <div class="d-flex align-items-center">
                                            <i data-feather="arrow-up-right" style="width:18px;color:#00ab55"></i>
                                            <div class=" fw-bolder">
                                                0 <small> /{{$data['UserInfo']->total_hour}}</small>
                                            </div>
                                        </div>
                                        <div class="fw-bold fs-6 text-gray-400">Total Hours</div>
                                    </div>
                                </div>
                                @endif
                                <div class="px-4 col-lg-3 col-md-4 col-sm-4 col-12">
                                    <div class="border border-gray-300 border-dashed rounded  py-1 px-2  mb-3">
                                        <div class="d-flex align-items-center">
                                            <i data-feather="arrow-up-right" style="width:18px;color:#00ab55"></i>
                                            <div class="fw-bolder">
                                                @if(isset($data['Children']))
                                                    {{$data['Children']->count()}}
                                                @else
                                                    0
                                                @endif
                                            </div>
                                        </div>
                                        <div class="fw-bold fs-6 text-gray-400">Family Members</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-1 text-end">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" style="">
                                    <li><a href="{{route($resource['route'].'.edit',$data['UserInfo']->id)}}" class="dropdown-item"> Edit profile</a></li>
                                    <li>
                                        <a href="{{ route('management.families.suspend',$data['UserInfo']->id) }}"
                                            class="dropdown-item">
                                            Family Suspend
                                        </a>
                                    </li>
                                    <li><a href="{{route('management.trials.create',$data['UserInfo']->id)}}" class="dropdown-item"> Add trial</a></li>
                                    <li><a href="{{route('management.members.create',$data['UserInfo']->id)}}" class="dropdown-item"> Add child</a></li>

                                </ul>
                            </div>
                        </div>

                        <div class="mt-4 col-12">

                            <h3 class="fw-bolder m-0">Profile Details</h3>

                            <table class="table table-hover mt-4">
                                <tbody class="table-group-divider">
                                    <tr>
                                        <td class="fw-bolder">Family name:</td>
                                        <td>{{ $data['UserInfo']->first_name . " " . $data['UserInfo']->last_name }}</td>

                                        <td class="fw-bolder">Contact Phone:</td>
                                        <td><a target="_blank" href="https://api.whatsapp.com/send?phone={{$data['UserInfo']->phone}}">+{{$data['UserInfo']->phone}}</a></td>

                                        <td class="fw-bolder">Alternative Phone:</td>
                                        <td>
                                            @if(!is_null($data['UserInfo']->alt_phone))
                                            <a target="_blank" href="https://api.whatsapp.com/send?phone={{$data['UserInfo']->alt_phone}}">
                                                +{{ $data['UserInfo']->alt_phone }}
                                            </a>
                                            @else
                                                <span class="badge bg-danger">Not added</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bolder">Email:</td>
                                        <td>{{$data['UserInfo']->email}}</td>

                                        <td class="fw-bolder">User name:</td>
                                        <td>{{ $data['UserInfo']->user_name }}</td>

                                        <td class="fw-bolder">Password:</td>
                                        <td>
                                            <span class="textOfPassword " data-password="{{App\Models\passwordsUpdate::select('password')->where('user_id',$data['UserInfo']->id)->first()->password}}">**********</span>
                                            <span class="showPassword" style="cursor: pointer"><i data-feather="eye" class="text-muted" style="margin-top:-8px;width: 18px;height:18px;"></i></span> </td>

                                    </tr>
                                    <tr>
                                        <td class="fw-bolder">Address:</td>
                                        <td>
                                            {{ $address }}
                                        </td>

                                        <td class="fw-bolder">Age:</td>
                                        <td>{!! $data['UserInfo']->age??'<span class="badge bg-danger">Not added</span>' !!}</td>

                                        <td class="fw-bolder">Gender:</td>
                                        <td>{!! $data['UserInfo']->gender??'<span class="badge bg-danger">Not added</span>' !!}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bolder">Timezone:</td>
                                        <td>{{$data['UserInfo']->timezone}}</td>

                                        <td class="fw-bolder">Time difference <small>(UTC)</small> :</td>
                                        <td>{{$data['UserInfo']->timezone_diff}}</td>

                                        <td class="fw-bolder">Time difference <small>(Localtime)</small>:</td>
                                        <td>
                                            @php
                                                $selectTz= $data['UserInfo']->timezone_diff;
                                                $adminTz = \Auth::guard('admin')->user()->timeZone;
                                                if (strpos($selectTz,'-')){
                                                    $selectTz = str_replace([':', '00'],' ',$selectTz);
                                                    echo abs($selectTz)*-1+($adminTz*-1);
                                                } else {
                                                    $selectTz = str_replace([':', '00'],' ',$selectTz);
                                                    echo (int)$selectTz+($adminTz*-1);
                                                }
                                            @endphp
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bolder">Payment method:</td>
                                        <td>{{App\Models\Payment_mode::select('name')->where('code',$data['UserInfo']->payment_method)->first() ?  App\Models\Payment_mode::select('name')->where('code',$data['UserInfo']->payment_method)->first()->name : "" }} </td>

                                        <td class="fw-bolder">Invoice Type: </td>
                                        <td> {!! ($data['UserInfo']->invoice_type)=='1'?'<span class="badge bg-warning">Non-Recurring</span>':'<span class="badge bg-success">Recurring</span>' !!}</td>
                                        <td class="fw-bolder">Total fees:</td>
                                        <td>
                                            {!! (is_null($data['UserInfo']->hour_rate)?'
                                            <span class="badge bg-danger">Not added</span>
                                            ':$data['UserInfo']->hour_rate*$data['UserInfo']->total_hour.' '.$data['UserInfo']->currency) !!}
                                        </td>

                                    </tr>
                                    <tr>
                                        <td class="fw-bolder">Hour rate:</td>
                                        <td>
                                            {!! (is_null($data['UserInfo']->hour_rate)?'
                                            <span class="badge bg-danger">Not added</span>
                                            ':$data['UserInfo']->hour_rate.' '.$data['UserInfo']->currency) !!}
                                        </td>

                                        <td class="fw-bolder">Total hours: </td>
                                        <td>
                                            {!! (is_null($data['UserInfo']->hour_rate)?'
                                           <span class="badge bg-danger">Not added</span>
                                           ':$data['UserInfo']->total_hour.' Hours/month') !!}

                                        </td>
                                        @if(
                                               is_null($data['UserInfo']->hour_rate) or
                                               is_null($data['UserInfo']->age) or
                                               is_null($data['UserInfo']->alt_phone) or
                                               is_null($data['UserInfo']->gender) or
                                               is_null($data['UserInfo']->total_hour)
                                               )
                                        <td colspan="2">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                Some data is missed Click to add
                                            </button>
                                        </td>
                                        @else
                                        <td></td>
                                        <td></td>
                                        @endif

                                    </tr>


                                </tbody>
                            </table>



                        </div>
                    </div>
                    {{-- ********  Parent and family Basic information  ******* --}}
                </div>
                <div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
                    {{-- ********  Family members list   ******** --}}
                    <div class="row">
                        <div class="col">
                            <h3 class="fw-bolder m-0">Family Members</h3>
                        </div>
                        <div class="col">
                            <div class="text-end">
                                <a href="{{route('management.members.create',$data['UserInfo']->id)}}" class="btn btn-primary align-self-center">Add Family Member</a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-9">
                            @if(count($data['UserInfo']->familyMembers) >= 1)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th class="text-center"> # </th>
                                            <th class="text-center">Student name</th>
                                            <th class="text-center">Parent name</th>
                                            <th class="text-center">Age</th>
                                            <th class="text-center">Gender</th>
                                            <th class="text-center">Language</th>
                                            <th class="text-center">Active course</th>
                                            <th class="text-center">Additional course</th>
                                            <th class="text-center">Settings</th>
                                        </tr>
                                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                        </thead>
                                        <tbody>
                                        @foreach($data['UserInfo']->familyMembers as $item)
                                            <tr>
                                                <td>{{ $counter++}}</td>
                                                <td class="text-center">{{$item->name}}</td>
                                                <td class="text-center">{{$data['UserInfo']->first_name . " " . $data['UserInfo']->last_name}}</td>
                                                <td class="text-center">{{$item->age}} </td>
                                                <td class="text-center">{{$item->gender}}</td>
                                                <td class="text-center">{{App\Models\Language::select('name')->where('id',$item->language)->first()->name}}</td>
                                                <td class="text-center">{{App\Models\Course::select('name')->where('id',$item->active_course_id)->first()->name}}</td>
                                                <td class="text-center">{{App\Models\Course::select('name')->where('id',$item->additional_course_id)->first()->name}}</td>

                                                <td class="text-center" >
                                                    @php
                                                        $resource['route'] = 'management.members';
                                                    @endphp
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end" style="">


                                                            <li>
                                                                <a href="{{ route($resource['route'].'.show',$item->id )}}" class="dropdown-item">
                                                                    Show Details
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route($resource['route'].'.edit',[$data['UserInfo']->id,$item->id] )}}" class="dropdown-item">
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>

                                                                <form  action="{{ route($resource['route'].'.destroy', $item->id ) }}" style="" class="deletForm" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <a href="javascript:;" class="dropdown-item deleteStud">
                                                                        Delete
                                                                    </a>
                                                                </form>
                                                            </li>

                                                        </ul>
                                                    </div>

                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                    {{-- ********  Family members list   ******** --}}
                </div>
                <div class="tab-pane fade" id="navs-pills-justified-messages" role="tabpanel">
                    {{-- ********  Trails List of child in this family  ******* --}}
                    <div class="card">
                        <div class="card-header cursor-pointer">
                            <div class="row">
                                <div class="col">
                                    <h3 class="fw-bolder m-0">Trials</h3>
                                </div>
                                <div class="col">
                                    <div class="text-end">
                                        <a href="{{route('management.trials.create',$data['UserInfo']->id)}}" class="btn btn-primary align-self-center">Add Trials</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-9">
                            @if(isset($data['Trials']))
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th scope="col" width="5%"> # </th>
                                            <th class="ps-0" scope="col">Trial name</th>
                                            <th class="text-center" scope="col">Subject </th>
                                            <th class="text-center" scope="col">Description</th>
                                            <th class="text-center" scope="col">Status</th>
                                            <th class="text-center" scope="col">Date Start</th>
                                            <th class="text-center" scope="col">Date End</th>
                                            <th class="text-center" scope="col">Note</th>
                                            <th class="text-center" scope="col">Teacher name</th>
                                            <th class="text-center" scope="col">Actions</th>
                                        </tr>
                                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                        </thead>
                                        <tbody class="">
                                        @foreach($data['Trials'] as $item)
                                            <tr>
                                                <td>{{ $counter++}}</td>
                                                <td> {{$item->Name}}</td>
                                                <td class="text-center">{{$item->Subject}}</td>
                                                <td class="text-center">{{$item->Description}}</td>
                                                <td class="text-center">{{$item->Status}}</td>
                                                <td class="text-center">
                                                    <span class="badge py-3 px-4 fs-7 badge-light-primary">{{Carbon::parse($item->Date_Time)->format('d M Y - h:i a')}}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge py-3 px-4 fs-7 badge-light-primary">{{Carbon::parse($item->End_Date)->format('d M Y - h:i a')}}</span>
                                                </td>
                                                <td class="text-center" data-order="124">
                                                    <span class="text-dark fw-bolder">{{$item->admin_note }}</span>
                                                </td>
                                                <td class="text-center" data-order="124">
                                                    <span class="text-dark fw-bolder">{{$item->teacher_id['name'] }}</span>
                                                </td>
                                                <td class="text-center" >
                                                    <div class="action-btns">

                                                        <a href="{{ route('management.trials.show',$item->id )}}" class="action-btn btn-view bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="View">
                                                            <i data-feather="eye"></i>
                                                        </a>
                                                        <a href="{{ route('management.trials.edit',[$data['UserInfo']->id,$item->id] )}}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="Edit">
                                                            <i data-feather="edit-2"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    @endif
                                </div>
                        </div>
                    </div>
                    {{-- ********  Trails List of child in this family  ******* --}}
                </div>
            </div>
        </div>
    </div>



{{--   Models   --}}

{{--   Add missing fields Form--}}
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add missing data </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('management.students.addMissingData',$data['UserInfo']->id)}}" method="POST" >
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        @if(is_null($data['UserInfo']->age))
                            <label class="fw-bolder mt-3">Parent age</label>
                            {!!Form::number('age', null, array('id' => 'age', 'placeholder'=>'Age','class'=>'form-control'))!!}
                        @endif

                        @if(is_null($data['UserInfo']->alt_phone))
                            <label class="fw-bolder mt-3">Alt-Phone </label>
                            {!!Form::number('alt_phone', null, array('id' => 'altphone', 'placeholder'=>'Alternative Phone',
                            'class'=>'form-control'))!!}
                        @endif

                        @if(is_null($data['UserInfo']->gender))
                            <label class="fw-bolder mt-3">Parent gender</label>
                            <select name="gender" id="gender" class="form-select" data-mce-placeholder="Select gender" data-control="select2"
                                    data-hide-search="true" data-placeholder="Choose gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        @endif

                        @if(is_null($data['UserInfo']->hour_rate))
                            <label class="fw-bolder mt-3">Hour rate</label>
                            {!!Form::number('hour_rate', null, array('id' => 'hour_rate', 'placeholder'=>'Hour Rate','class'=>'form-control'))!!}
                        @endif

                        @if(is_null($data['UserInfo']->total_hour))
                                <label class="fw-bolder mt-3">Total of hours<b class="text-danger"></b> </label><small> (per month)</small>
                                {!!Form::number('total_hour', null, array('id' => 'total_hour', 'placeholder'=>'Total Hours','class'=>'form-control'))!!}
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
{{--   Add missing fields Form--}}


{{--   Models   --}}

@endsection

@section('scripts')
    <script src="{{asset('storage/assets/js/sweetalert.js')}}"></script>
    <script>
        var check = true;
        $('.showPassword').on('click',function (e) {
            e.preventDefault();
            var password    = $('.textOfPassword').data('password');
            var stars       = '***********';

            if (check) {
                $('.textOfPassword').html(password);
                check = false;
            } else {
                $('.textOfPassword').html(stars);
                check = true;
            }
        });

        $('.deleteStud').on('click', function(e){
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
            }).then((result) =>{
                if(result.isConfirmed){
                    form.submit();
                }
            });

        });
    </script>
@endsection
