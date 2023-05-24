@php
    use App\Models\Admin;
        $headers = [
                $resource['header'] => $resource['route'].'.index',
                $resource['action'] => '#',
            ];
@endphp
@extends('management.layouts.app')
@section('content')
    @include('management.components.header')

    <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
        <div class="content flex-row-fluid" id="kt_content">
            <div class="row g-7">
                <div class="col-lg-6 col-xl-3">
                    <div class="card card-flush">
                        <div class="card-header pt-7" id="kt_chat_contacts_header">
                            <div class="card-title">
                                <h2>Roles of members</h2>
                            </div>
                        </div>
                        <div class="card-body pt-5">
                            <div class="d-flex flex-column gap-5">
                                <div class="d-flex flex-stack">
                                    <a href="#" class="fs-6 fw-bolder text-gray-800 text-hover-primary text-active-primary active">All Members</a>
                                    <div class="badge badge-light-primary">{{$date}}</div>
                                </div>
                                <div class="d-flex flex-stack">
                                    <a href="#" class="fs-6 fw-bolder text-gray-800 text-hover-primary">Superadmin</a>
                                    <div class="badge badge-light-primary">{{Admin::where('role','SuperAdmin')->count()}}</div>
                                </div>
                                <div class="d-flex flex-stack">
                                    <a href="#" class="fs-6 fw-bolder text-gray-800 text-hover-primary">Manager</a>
                                    <div class="badge badge-light-primary">{{Admin::where('role','Manager')->count()}}</div>
                                </div>
                                <div class="d-flex flex-stack">
                                    <a href="#" class="fs-6 fw-bolder text-gray-800 text-hover-primary">Accountant</a>
                                    <div class="badge badge-light-primary">{{Admin::where('role','Accountant')->count()}}</div>
                                </div>
                                <div class="d-flex flex-stack">
                                    <a href="#" class="fs-6 fw-bolder text-gray-800 text-hover-primary">Support</a>
                                    <div class="badge badge-light-primary">{{Admin::where('role','Support')->count()}}</div>
                                </div>
                            </div>

                            <div class="separator my-7"></div>
                            <a href="{{route('management.admins.index')}}" class="btn btn-primary w-100">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M20 14H18V10H20C20.6 10 21 10.4 21 11V13C21 13.6 20.6 14 20 14ZM21 19V17C21 16.4 20.6 16 20 16H18V20H20C20.6 20 21 19.6 21 19ZM21 7V5C21 4.4 20.6 4 20 4H18V8H20C20.6 8 21 7.6 21 7Z" fill="currentColor" />
                                        <path opacity="0.3" d="M17 22H3C2.4 22 2 21.6 2 21V3C2 2.4 2.4 2 3 2H17C17.6 2 18 2.4 18 3V21C18 21.6 17.6 22 17 22ZM10 7C8.9 7 8 7.9 8 9C8 10.1 8.9 11 10 11C11.1 11 12 10.1 12 9C12 7.9 11.1 7 10 7ZM13.3 16C14 16 14.5 15.3 14.3 14.7C13.7 13.2 12 12 10.1 12C8.10001 12 6.49999 13.1 5.89999 14.7C5.59999 15.3 6.19999 16 7.39999 16H13.3Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Show all members</a>
                        </div>
                    </div>
                </div>
                <!--begin::Content-->
                <div class="col-xl-6">
                    <div class="card card-flush h-lg-100" id="kt_contacts_main">
                        <div class="card-header pt-7" id="kt_chat_contacts_header">
                            <div class="card-title">
                                <span class="svg-icon svg-icon-1 me-2">
                                    <i class="fa fa-fw fa-{{$resource['icon']}}"></i>
                                </span>
                                <h2>{{__('dashboard.'.$resource['header'])}}</h2>
                            </div>
                        </div>
                        <div class="card-body pt-5">
                            {{ Form::model($item, array('method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'class' => 'form-horizontal', 'files' => true)) }}

                            @include('management.views.' .$resource['view']. '.form')

                            <div class="separator mb-6"></div>
                            <div class="d-flex justify-content-end">
                                <button type="reset" data-kt-contacts-type="cancel" class="btn btn-light me-3">{{__('dashboard.Cancel')}}</button>
                                <button type="submit" data-kt-contacts-type="submit" class="btn btn-primary">
                                    <span class="indicator-label">{{__('dashboard.Update')}}</span>
                                    <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            {!!Form::close()!!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
