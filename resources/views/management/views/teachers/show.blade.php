@php
    use Carbon\Carbon;

            $headers = [
                    $resource['header'] => $resource['route'].'.index',
                    $resource['action'] => '#',
                ];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))
@section('content')

    @include('management.components.header')

    <!--begin::Container-->
    <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
        <!--begin::Post-->
        <div class="content flex-row-fluid" id="kt_content">
            <!--begin::Navbar-->
            <div class="card mb-5 mb-xl-10">
                <div class="card-body pt-9 pb-0">
                    <!--begin::Details-->
                    <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                        <!--begin: Pic-->
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                <img src="{{$data->image}}" alt="image" />
                                <div class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-white h-20px w-20px"></div>
                            </div>
                        </div>
                        <!--end::Pic-->
                        <!--begin::Info-->
                        <div class="flex-grow-1">
                            <!--begin::Title-->
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <!--begin::User-->
                                <div class="d-flex flex-column">
                                    <!--begin::Name-->
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">{{ $data->f_name . " " . $data->l_name }}</a>
                                        <a href="#">
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen026.svg-->
                                            <span class="svg-icon svg-icon-1 svg-icon-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                    <path d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z" fill="#00A3FF" />
                                                    <path class="permanent" d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z" fill="white" />
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->
                                        </a>
                                    </div>
                                    <!--end::Name-->
                                    <!--begin::Info-->
                                    <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                                        <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                            <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                            <span class="svg-icon svg-icon-4 me-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z" fill="currentColor" />
                                                    <path d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.09999 16.9 5.29999 19.4C6.99999 21 9.4 22 12 22Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->{{$resource['header']}} Account</a>
                                        <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen018.svg-->
                                            <span class="svg-icon svg-icon-4 me-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z" fill="currentColor" />
                                                    <path d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->{{$data->city . ", " . $data->country}}</a>
                                        <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
                                            <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                            <span class="svg-icon svg-icon-4 me-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor" />
                                                    <path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->{{$data->email}}</a>
                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::User-->
                            </div>
                            <!--end::Title-->
                            <!--begin::Stats-->
                            <div class="d-flex flex-wrap flex-stack">
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-column flex-grow-1 pe-8">
                                    <!--begin::Stats-->
                                    <div class="d-flex flex-wrap">
                                        <!--begin::Stat-->
                                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                        <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                @if(isset($data['Trials']))
                                                    <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{$data['Trials']->count()}}">0</div>
                                                @else
                                                    <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="0">0</div>
                                                @endif
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">trial course</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                        <!--begin::Stat-->
                                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr065.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-danger me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor" />
                                                        <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="75">0</div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">Courses</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                        <!--begin::Stat-->
                                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                        <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                @if(isset($data['Children']))
                                                    <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{$data['Children']->count()}}" >0</div>
                                                @else
                                                    <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="0" >0</div>
                                                @endif
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">Family Members</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                    </div>
                                    <!--end::Stats-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Stats-->
                        </div>
                        <!--end::Info-->
                    </div>
                    <!--end::Details-->
                    <!--begin::Navs-->
                    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bolder">
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">

                            <a class="nav-link text-active-primary ms-0 me-10 py-5 active"  data-bs-toggle="tab" href="#kt_general_widget_1_1">Overview</a>
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#kt_general_widget_1_2">Trials</a>

                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5"  data-bs-toggle="tab" href="#kt_general_widget_1_3">Courses</a>
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" href="#">Billing</a>
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" href="#">Statements</a>
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" href="#">Referrals</a>
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" href="#">API Keys</a>
                        </li>
                        <!--end::Nav item-->
                        <!--begin::Nav item-->
                        <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" href="#">Logs</a>
                        </li>
                        <!--end::Nav item-->
                    </ul>
                    <!--begin::Navs-->
                </div>
            </div>
            <!--end::Navbar-->
            <!--begin::details View-->

            <div class="tab-content">
                <div class="tab-pane fade show active" id="kt_general_widget_1_1">
                    <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header cursor-pointer">
                        <!--begin::Card title-->
                        <div class="card-title m-0">
                            <h3 class="fw-bolder m-0">Profile Details</h3>
                        </div>
                        <!--end::Card title-->
                        <!--begin::Action-->
                        <a href="{{route($resource['route'].'.edit',$data->id)}}" class="btn btn-primary align-self-center">Edit Profile</a>
                        <!--end::Action-->
                    </div>
                    <!--begin::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body p-9">
                        <!--begin::Row-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Teacher name</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8">
                                <span class="fw-bolder fs-6 text-gray-800">{{ $data->f_name . " " . $data->l_name }}</span>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Row-->
                        <!--begin::Row-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Teacher Mail</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8">
                                <span class="fw-bolder fs-6 text-gray-800">{{ $data->email }}</span>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Row-->
                        <!--begin::Row-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Zoom Mail</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8">
                                <span class="fw-bolder fs-6 text-gray-800">{{ $data->zoom_email }}</span>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Row-->
                        <!--begin::Input group-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Contact Phone
                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Phone number must be active"></i></label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8 d-flex align-items-center">
                                <span class="fw-bolder fs-6 text-gray-800 me-2">{{$data->phone}}</span>
                                <span class="badge badge-success">Verified</span>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Gender</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8 fv-row">
                                <span class="fw-bold text-gray-800 fs-6">{{$data->gender}}</span>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Country
                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Country of origination"></i></label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8">
                                <a href="#" class="fw-bold fs-6 text-gray-800 text-hover-primary">{{$data->country}}</a>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="row mb-7">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">Timezone</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8">
                                <span class="fw-bolder fs-6 text-gray-800">{{$data->timeZone}}</span>
                            </div>
                            <!--end::Col-->
                        </div>
                                    <!--end::Input group-->
                    </div>
                    <!--end::Card body-->
                    </div>
                </div>
                <!--end::details View-->
                <!--begin::details View-->
                <div class="tab-pane fade" id="kt_general_widget_1_2">
                    <div class="card">
                        <div class="card-header cursor-pointer">
                            <div class="card-title m-0">
                                <h3 class="fw-bolder m-0">Trials</h3>
                            </div>
                            <!--end::Card title-->
                            <!--begin::Action-->
                            <a href="{{route('management.trials.create',$data->id)}}" class="btn btn-primary align-self-center">Add Trials</a>
                            <!--end::Action-->
                        </div>
                        <div class="card-body p-9">
                        @if(isset($data['Trials']))
                            <!--begin::Row-->
                                <div class="row gy-5 g-xl-10">
                                    <!--begin::Table-->
                                    <table class="table align-middle table-row-dashed fs-6 gy-3" >
                                        <!--begin::Table head-->
                                        <thead>
                                        <!--begin::Table row-->
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                            <th class="min-w-100px">Student name</th>
                                            {{-- <th class="text-end pe-3 min-w-50px">Trial name</th>
                                            <th class="text-end pe-3 min-w-100px">Subject </th>
                                            <th class="text-end pe-3 min-w-150px">Description</th>
                                            <th class="text-end pe-3 min-w-150px">Status</th>
                                            <th class="text-end pe-3 min-w-150px">Note</th> --}}
                                            <th class="text-end pe-3 min-w-100px">Date</th>
                                            <th class="text-end pe-3 min-w-100px">Time</th>
                                            <th class="text-end pe-3 min-w-100px">Duration</th>

                                        </tr>
                                        <!--end::Table row-->
                                        </thead>
                                        <!--end::Table head-->
                                        <!--begin::Table body-->
                                        <tbody class="fw-bolder text-gray-600">
                                        @foreach($data['Trials'] as $item)
                                            <tr>
                                                <!--begin::Qty-->
                                                <td data-order="124">
                                                    <span class="text-dark fw-bolder">{{$item->student['name'] }}</span>
                                                </td>
                                                <!--end::Qty-->
                                                <!--begin::Item-->
                                                {{-- <td class="text-end"> {{$item->Name}}</td>
                                                <!--end::Item-->
                                                <!--begin::Product ID-->
                                                <td class="text-end">{{$item->Subject}}</td>
                                                <!--end::Product ID-->
                                                <!--begin::Date added-->
                                                <td class="text-end">{{$item->Description}}</td> --}}
                                                <!--end::Date added-->
                                                <!--begin::Price-->
                                                {{-- <td class="text-end">{{$item->Status}}</td> --}}
                                                <!--end::Price-->
                                                <!--begin::Price-->
                                                <td class="text-end">{{$item->date}}</td>
                                                <!--end::Price-->
                                                <!--begin::Status-->
                                                <td class="text-end">
                                                    {{$item->time}}
                                                </td>
                                                <td class="text-end">
                                                    {{$item->duration}} Minutes
                                                </td>
                                                <!--end::Status-->
                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <!--end::Table body-->
                                    </table>
                                    <!--end::Table-->
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                            @endif
                        </div>
                    </div>
                </div>
                <!--end::details View-->

                <div class="tab-pane fade" id="kt_general_widget_1_3">
                    <div class="card">
                        <div class="card-header cursor-pointer">
                            <div class="card-title m-0">
                                <h3 class="fw-bolder m-0">Courses</h3>
                            </div>
                            <!--end::Card title-->
                            <!--begin::Action-->
                            <a href="{{route('management.teacher_courses.create',$data->id)}}" class="btn btn-primary align-self-center">Add Course</a>
                            <!--end::Action-->
                        </div>
                        <div class="card-body p-9">
                        @if(isset($data['Courses']))
                            <!--begin::Row-->
                                <div class="row gy-5 g-xl-10">
                                    <!--begin::Table-->
                                    <table class="table align-middle table-row-dashed fs-6 gy-3" >
                                        <!--begin::Table head-->
                                        <thead>
                                        <!--begin::Table row-->
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                            <th class="min-w-100px">Student name</th>
                                            <th class="text-end pe-3 min-w-50px">Course name</th>
                                            {{-- <th class="text-end pe-3 min-w-100px">Subject </th> --}}
                                            {{-- <th class="text-end pe-3 min-w-150px">Description</th> --}}
                                            <th class="text-end pe-3 min-w-150px">Status</th>
                                            {{-- <th class="text-end pe-3 min-w-150px">Note</th> --}}
                                            <th class="text-end pe-3 min-w-100px">Start Date</th>
                                            <th class="text-end pe-3 min-w-100px">Total Hours</th>
                                            <th class="text-end pe-3 min-w-100px">Price</th>

                                        </tr>
                                        <!--end::Table row-->
                                        </thead>
                                        <!--end::Table head-->
                                        <!--begin::Table body-->
                                        <tbody class="fw-bolder text-gray-600">
                                        @foreach($data['Courses'] as $course_item)
                                            <tr>
                                                <!--begin::Qty-->
                                                <td data-order="124">
                                                    <span class="text-dark fw-bolder">{{$course_item->family_member['name'] }}</span>
                                                </td>
                                                <!--end::Qty-->
                                                <!--begin::Item-->
                                                <td class="text-end"> {{$course_item->course->name}}</td>
                                                <!--end::Item-->
                                                <!--begin::Product ID-->
                                                <td class="text-end">{{$course_item->status_value}}</td>
                                                <!--end::Product ID-->
                                                <!--begin::Date added-->
                                                <td class="text-end">{{$course_item->start_date}}</td>
                                                <!--end::Date added-->
                                                <!--begin::Price-->
                                                <td class="text-end">{{$course_item->total_hours}}</td>
                                                <!--end::Price-->
                                                <!--begin::Price-->
                                                <td class="text-end">{{$course_item->price}}</td>
                                                <!--end::Price-->
                                                <!--begin::Status-->
                                                <td class="text-end">
                                                    <span class="badge py-3 px-4 fs-7 badge-light-primary">{{Carbon::parse($course_item->Date_Time)->format('d M Y')}}</span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="badge py-3 px-4 fs-7 badge-light-primary">{{Carbon::parse($course_item->Date_Time)->format('h:i a')}}</span>
                                                </td>
                                                <!--end::Status-->
                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <!--end::Table body-->
                                    </table>
                                    <!--end::Table-->
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                            @endif
                        </div>
                    </div>
                </div>

               {{-- <div class="tab-pane fade" id="kt_general_widget_1_3">
                   <div class="card">
                       <div class="card-header cursor-pointer">
                           <div class="card-title m-0">
                               <h3 class="fw-bolder m-0">Family Members</h3>
                           </div>
                           <!--end::Card title-->
                           <!--begin::Action-->
                           <a href="{{route('management.members.create',$data->id)}}" class="btn btn-primary align-self-center">Add Family Member</a>
                           <!--end::Action-->
                       </div>
                       <div class="card-body p-9">
                       @if(isset($data['Children']))
                           <!--begin::Row-->
                               <div class="col-xl-12 mb-xl-10">
                                   <!--begin::Col-->
                                   <div class="col-xl-12">
                                       <!--begin::Table Widget 5-->
                                       <!--begin::Table-->
                                       <table class="table align-middle table-row-dashed fs-6 gy-3" >
                                           <!--begin::Table head-->
                                           <thead>
                                           <!--begin::Table row-->
                                           <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                               <th class="min-w-100px">Student name</th>
                                               <th class="text-end pe-3 min-w-100px">Age </th>
                                               <th class="text-end pe-3 min-w-150px">Gender</th>
                                               <th class="text-end pe-3 min-w-150px">Parent name</th>
                                               <th class="text-end pe-3 min-w-100px">relationShip</th>
                                               <th class="text-end pe-3 min-w-100px">Actions</th>
                                           </tr>
                                           <!--end::Table row-->
                                           </thead>
                                           <!--end::Table head-->
                                           <!--begin::Table body-->
                                           <tbody class="fw-bolder text-gray-600">
                                           @if(isset($data['Children']))
                                               @foreach($data['Children'] as $item)
                                                   <tr>
                                                       <!--begin::Item-->
                                                       <td>
                                                           {{$item->f_name . " " . $item->l_name}}
                                                       </td>
                                                       <!--end::Item-->
                                                       <!--begin::Product ID-->
                                                       <td class="text-end">{{$item->age}}</td>
                                                       <!--end::Product ID-->
                                                       <!--begin::Date added-->
                                                       <td class="text-end">{{$item->gender}}</td>
                                                       <!--end::Date added-->
                                                       <!--begin::Price-->
                                                       <td class="text-end">{{$item->student->f_name . " " . $item->student->l_name}}</td>
                                                       <!--end::Price-->
                                                       <!--begin::Status-->
                                                       <td class="text-end">
                                                           <span class="badge py-3 px-4 fs-7 badge-light-primary">{{$item->relationShip}}</span>
                                                       </td>
                                                       <td class="text-end">
                                                           <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                                               <span class="svg-icon svg-icon-5 m-0">
                                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                               <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                           </svg>
                                       </span>
                                                           </a>
                                                           <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">
                                                               <div class="menu-item px-3">
                                                                   <a href="{{route('management.members.show',$item->id)}}" class="menu-link px-3">Show details</a>
                                                               </div>
                                                               <div class="menu-item px-3">
                                                                   <a href="{{route('management.members.edit',[$data['UserInfo']->id,$item->id])}}" class="menu-link px-3">Edit {{$item->f_name}}</a>
                                                               </div>
                                                               <div class="menu-item px-3">
                                                                   <form  action="{{ route('management.member.destroy', $item->id) }}" method="POST">
                                                                       @csrf
                                                                       @method('DELETE')
                                                                       <a href="" type="submit" id="kt_docs_sweetalert_html" class="menu-link px-3 deleteStud">Delete</a>
                                                                   </form>
                                                               </div>
                                                           </div>
                                                       </td>

                                                   </tr>
                                                   <!--end::Status-->


                                               @endforeach
                                           @endif
                                           </tbody>
                                           <!--end::Table body-->
                                       </table>
                                       <!--end::Table-->
                                   </div>
                                   <!--end::Col-->
                               </div>
                               <!--end::Row-->
                           @endif
                       </div>
                   </div>
               </div> --}}
            </div>



        </div>
        <!--end::Post-->
    </div>
    <!--end::Container-->

@endsection
