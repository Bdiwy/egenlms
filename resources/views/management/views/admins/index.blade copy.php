@php
    $headers = [
       $resource['header'] => '#'
            ];
    $tableCols = [
         __('dashboard.Name'),
         __('dashboard.Email'),
         __('dashboard.Country'),
         __('dashboard.City'),
         __('dashboard.TimeZone'),
         __('dashboard.Role'),
       ];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))

@section('content')
<<<<<<< HEAD
    <div class="toolbar d-flex flex-stack mb-0 mb-lg-n4 pt-5" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-xxl d-flex flex-stack flex-wrap">
            <div class="page-title d-flex flex-column me-3">
                <h1 class="d-flex text-dark fw-bolder my-1 fs-3">Staff members List</h1>
                <ul class="breadcrumb breadcrumb-dot fw-bold text-gray-600 fs-7 my-1">
                    <li class="breadcrumb-item text-gray-600">
                        <a href="{{route('management.home')}}" class="text-gray-600 text-hover-primary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item text-gray-600">Staff members List</li>
                </ul>
            </div>
        </div>
    </div>
=======
    @include('management.components.header')
>>>>>>> baec8a8c70d3ae968a3608ee661bc1c390dc62ec

    <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
        <div class="content flex-row-fluid" id="kt_content">
            <div class="card">
                <div class="card-header border-0 pt-6">
<<<<<<< HEAD
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
            <span class="svg-icon svg-icon-1 position-absolute ms-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
              </svg>
            </span>
                            <input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Search user" />
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <a href="{{route('management.admins.create')}}" type="button" class="btn btn-primary" >
              <span class="svg-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"></rect>
                <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"></rect>
                </svg>
              </span>
                                Add new member
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body py-4">
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
                        <thead>
                        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_table_users .form-check-input" value="1" />
                                </div>
                            </th>
                            <th class="min-w-125px">Name</th>
                            <th class="min-w-125px">Email</th>
                            <th class="min-w-125px">Country</th>
                            <th class="min-w-125px">City</th>
                            <th class="min-w-125px">Timezone</th>
                            <th class="min-w-125px">Role</th>
                            <th class="text-end min-w-100px">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-bold">
                        @foreach($data as $item)
                            <tr class="tr-{{ $item->id }}">
                                <td>
                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="{{ $item->id }}" />
                                    </div>
                                </td>

                                <td class="d-flex align-items-center">
                                    <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                        <a href="#">
                                            <div class="symbol-label  ">
                                                <img src="{{$item->image}}" alt="Francis Mitcham" class="w-100" />
                                            </div>
                                        </a>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <a href="#" class="text-gray-800 text-hover-primary mb-1">{{ $item->name}}</a>

                                    </div>
                                </td>

                                <td>{{$item->email}}</td>



                                <td>{{$item->country}}</td>
                                <td>{{$item->city}}</td>

                                <td>{{$item->timeZone}}</td>

                                <td><span class="badge badge-light-success">{{ $item->role }}</span></td>

                                <td class="text-end">
                                    <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                        <span class="svg-icon svg-icon-5 m-0">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                  </svg>
                </span>
                                    </a>
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-175px py-4" data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="{{route('management.admins.show',$item->id)}}" class="menu-link px-3">Show details</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            {{-- {{route('')}} --}}
                                            <a href="{{route('management.admins.edit',$item->id)}}" class="menu-link px-3">Edit {{strtok($item->name,' ')}}</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <form  action="{{ route($resource['route'].'.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <a href="" type="submit" id="kt_docs_sweetalert_html" class="menu-link px-3 deleteStud">Delete</a>
                                            </form>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @endforeach

                        </tbody>
                    </table>
=======

                    <div class="card-title">
                        <form class="input-group input-group-sm"  action="{{route($resource['route'].'.search')}}" method="post">
                            @csrf
                            <div class="d-flex align-items-center position-relative my-1">
                                <span class="svg-icon svg-icon-1 position-absolute ms-6"><i class="fa fa-search"></i></span>
                                <input type="text" name="text" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Search user" />
                            </div>
                        </form>
                    </div>

                    <div class="card-toolbar">
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <a href="{{route($resource['route'].'.create')}}" type="button" class="btn btn-primary" >
                                <span class="svg-icon svg-icon-2"><i class="fa fa-plus"></i></span>
                                Add new member
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body py-4">
                    @if(count($data) == 0)
                        <div class="col-xs-12">
                            <h4> {{ __('dashboard.No Data') }}</h4>
                            <p>{{ __('dashboard.Add Link') }}  <b><a href="{{route($resource['route'].'.create')}}">{{ __('dashboard.here') }}</a></b>.</p>
                        </div>
                    @else
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                <th class="w-10px pe-2">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_table_users .form-check-input" value="1" />
                                    </div>
                                </th>
                                @foreach($tableCols as $col)
                                    <th class="min-w-125px">{{ $col }}</th>
                                @endforeach
                                <th class="text-end min-w-100px">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-bold">
                            @foreach($data as $item)
                                <tr class="tr-{{ $item->id }}">
                                    <td>
                                        <div class="form-check form-check-sm form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" value="{{ $item->id }}" />
                                        </div>
                                    </td>

                                    <td class="d-flex align-items-center">
                                        <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                            <a href="#">
                                                <div class="symbol-label  ">
                                                    <img src="{{$item->image}}" alt="Francis Mitcham" class="w-100" />
                                                </div>
                                            </a>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a href="#" class="text-gray-800 text-hover-primary mb-1">{{ $item->name}}</a>
                                        </div>
                                    </td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->country}}</td>
                                    <td>{{$item->city}}</td>
                                    <td>{{$item->timeZone}}</td>
                                    <td><span class="badge badge-light-success">{{ $item->role }}</span></td>

                                    <td class="text-end">
                                        <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                            <span class="svg-icon svg-icon-5 m-0"><i class="fa fa-fw fa-angle-down"></i></span>
                                        </a>
                                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-175px py-4" data-kt-menu="true">
                                            <div class="menu-item px-3">
                                                <a href="{{route($resource['route'].'.show',$item->id)}}" class="menu-link px-3">Show details</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                {{-- {{route('')}} --}}
                                                <a href="{{route($resource['route'].'.edit',$item->id)}}" class="menu-link px-3">Edit {{strtok($item->name,' ')}}</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <form  action="{{ route($resource['route'].'.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="" type="submit" id="kt_docs_sweetalert_html" class="menu-link px-3 deleteStud">Delete</a>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
>>>>>>> baec8a8c70d3ae968a3608ee661bc1c390dc62ec
                </div>
            </div>
        </div>
    </div>




    <div class="d-flex justify-content-center">
        {!! $data->links() !!}
    </div>
@endsection

@section('scripts')

    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function(e){
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `are you sure you want to <strong>Delete</strong> ?`,
                icon: "info",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: 'btn btn-danger'
                }
            }).then((result) =>{
                if(result.isConfirmed){
                    form.submit();
                }
            });
        });
    </script>
@endsection
