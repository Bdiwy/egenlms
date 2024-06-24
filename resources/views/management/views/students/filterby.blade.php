@extends('management.layouts.app')
@section('title', $resource['title'])

@php
    $counter = 1;
    use App\Models\Student;
@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('families-list')
@section('content')
    <div class="col-12">
        <div class="row">
            <div class="col-12">
                <div class="page-meta">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-style2 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Families list</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="row g-4 mt-2">
            <div class="">
                <div class="card">
                    <div class="card-body">
                        <div class="h5">{{ $titleOfTable }}</div>
                        <div class="row">
                            <div class="col-8 d-flex">
                                @if(!is_null($name))
                                    @if($name == "Country")
                                        <div class="col-6">
                                            <form action="" method="GET" class="me-2" id="fillter_form">
                                                <div class="col-4">
                                                    <select name="country" id="filter_select" class="form-control">
                                                        <option value="all">All</option>
                                                        @foreach($datas['Active'] as $country)
                                                            <option @if ($country->country == $code) selected
                                                                    @endif value="{{ $country->country }}">
                                                                {{ App\Models\Country::find($country->country)->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                    @if($name =="Hourse")
                                        <div class="col-6">
                                            <form action="" method="GET" class="me-2" id="fillter_form">
                                                <div class="col-4 ">
                                                    <select name="hours" id="filter_select" class="form-control">
                                                        <option @if (isset($_GET['hours']) == $Hour) selected
                                                                @endif  value="all">All
                                                        </option>
                                                        @foreach($datase['Active'] as $country)
                                                            <option @if ($country->hour_rate == $Hour) selected
                                                                    @endif value="{{ $country->hour_rate }}">
                                                                {{ $country->hour_rate}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-8">
                                            <form action="" method="GET" class="me-2">
                                                <div class="input-group col-6">
                                                    <div class="dropdown ">
                                                        <button class="btn btn-secondary dropdown-toggle" type="button"
                                                                id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                            @if(isset($_GET['comparison']))
                                                                {{$_GET['comparison']}}
                                                            @else
                                                                Comparison Options
                                                            @endif

                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                            aria-labelledby="dropdownMenuButton">
                                                            <li>
                                                                <div class="dropdown-item">
                                                                    <div class="form-check d-flex align-items-center">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="comparison" id="lessThan"
                                                                               value="lessThan"
                                                                               @if(isset($_GET['comparison']) && $_GET['comparison'] == 'lessThan') checked @endif>
                                                                        <label class="form-check-label" for="lessThan">lessThan</label>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="dropdown-item">
                                                                    <div class="form-check d-flex align-items-center">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="comparison" id="greaterThan"
                                                                               value="greaterThan"
                                                                               @if(isset($_GET['comparison']) && $_GET['comparison'] == 'greaterThan') checked @endif>
                                                                        <label class="form-check-label"
                                                                               for="greaterThan">greaterThan</label>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="dropdown-item">
                                                                    <div class="form-check d-flex align-items-center">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="comparison" id="equalTo"
                                                                               value="equalTo"
                                                                               @if(isset($_GET['comparison']) && $_GET['comparison'] == 'equalTo') checked @endif>
                                                                        <label class="form-check-label" for="equalTo">equalTo</label>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <input type="number" id="number" placeholder="Enter Number"
                                                           name="number" class="form-control"
                                                           @if(isset($_GET['number'])) value="{{ $_GET['number'] }}" @endif>
                                                    <br>
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                    @if($name =="Sons")

                                        <div class="col-6">
                                            <form action="" method="GET" class="me-2" id="fillter_form">
                                                <div class="col-4">
                                                    <select name="sons" id="filter_select" class="form-control">
                                                        <option
                                                            @if (!isset($_GET['sons']) || $_GET['sons'] == 'all') selected
                                                            @endif value="all">All
                                                        </option>
                                                        @foreach($familyMembersCounts as $item)
                                                            <option
                                                                @if (isset($_GET['sons']) && $_GET['sons'] == $item) selected
                                                                @endif value="{{ $item }}">{{ $item }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-8">
                                            <form action="" method="GET" class="me-2">
                                                <div class="input-group col-6">
                                                    <div class="dropdown ">
                                                        <button class="btn btn-secondary dropdown-toggle" type="button"
                                                                id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                            @if(isset($_GET['comparison_son']))
                                                                {{$_GET['comparison_son']}}
                                                            @else
                                                                Comparison Options
                                                            @endif

                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                            aria-labelledby="dropdownMenuButton">
                                                            <li>
                                                                <div class="dropdown-item">
                                                                    <div class="form-check d-flex align-items-center">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="comparison_son" id="lessThan"
                                                                               value="lessThan"
                                                                               @if(isset($_GET['comparison_son']) && $_GET['comparison_son'] == 'lessThan') checked @endif>
                                                                        <label class="form-check-label" for="lessThan">lessThan</label>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="dropdown-item">
                                                                    <div class="form-check d-flex align-items-center">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="comparison_son" id="greaterThan"
                                                                               value="greaterThan"
                                                                               @if(isset($_GET['comparison_son']) && $_GET['comparison_son'] == 'greaterThan') checked @endif>
                                                                        <label class="form-check-label"
                                                                               for="greaterThan">greaterThan</label>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="dropdown-item">
                                                                    <div class="form-check d-flex align-items-center">
                                                                        <input class="form-check-input" type="radio"
                                                                               name="comparison_son" id="equalTo"
                                                                               value="equalTo"
                                                                               @if(isset($_GET['comparison_son']) && $_GET['comparison_son'] == 'equalTo') checked @endif>
                                                                        <label class="form-check-label" for="equalTo">equalTo</label>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <input type="number" id="number" placeholder="Enter Number"
                                                           name="number_son" class="form-control"
                                                           @if(isset($_GET['number_son'])) value="{{ $_GET['number_son'] }}" @endif>
                                                    <br>
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                </div>
                                            </form>
                                        </div>

                                    @endif
                                @endif
                            </div>
                            <div class="col-4 text-end">
                                <button
                                    class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-sort me-2"></i> <span> Filter</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('management.members.Hourse','Hourse') }}">
                                            <i class="fa-sharp fa-solid fa-clock"></i> Hours Rate
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('management.members.Hourse','Country') }}">
                                            <i class="fa-sharp fa-solid fa-globe"></i> Country
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('management.members.Hourse','Sons') }}">
                                            <i class="fa-sharp fa-solid fa-person"></i> Number Of Sons
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="table-responsive mt-5">

                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th scope="col" width="5%"> #</th>
                                    <th class="ps-0" scope="col">Family name</th>
                                    @permission('parent-phone')
                                    <th scope="col">Phone</th>
                                    @endpermission
                                    <th class="text-center" scope="col">Username</th>
                                    <th class="text-center" scope="col">No. Children</th>
                                    <th class="text-center" scope="col">Country</th>
                                    <th class="text-center" scope="col">Hour rate</th>
                                    <th class="text-center" scope="col">Total hours</th>
                                    <th class="text-center" scope="col">Settings</th>
                                    <th class="text-center" scope="col"></th>
                                </tr>
                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                </thead>
                                <tbody>
                                @foreach ($data['Active'] as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td class="ps-0">
                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}">

                                                <div class="d-flex">
                                                    <div class="avatar me-2">
                                                        <img alt="avatar" src="{{ $item->image }}"
                                                             class="rounded-circle"/>
                                                    </div>
                                                    <div class="media-body align-self-center">
                                                        <h6 class="mb-0">
                                                            {{ $item->first_name . ' ' . $item->last_name }}
                                                        </h6>
                                                        @permission('parent-email')
                                                        <span>{{ $item->email }} </span>
                                                        @endpermission
                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                        @permission('parent-phone')
                                        <td>
                                            <span class="table-inner-text">+{{ $item->phone }}</span>
                                        </td>
                                        @endpermission

                                        <td class="text-center">{{ $item->user_name }}</td>
                                        <td class="text-center">{{ $item->familyMembers->count() }}</td>
                                        <td class="text-center">
                                            {{ App\Models\Country::find($item->country)->name }}</td>
                                        <td class="text-center">
                                            {!! is_null($item->hour_rate)
                                                ? '
                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="badge bg-danger">Not added</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                '
                                                : $item->hour_rate . ' ' . $item->currency !!}
                                        </td>
                                        <td class="text-center">
                                            {!! is_null($item->total_hour)
                                                ? '
                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="badge bg-danger">Not added</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                '
                                                : $item->total_hour . ' hours' !!}
                                        </td>

                                        <td class="text-center" colspan="2">

                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" style="">

                                                    @if ($titleOfTable == 'Deleted Families')
                                                        @permission('restore-families')
                                                        <li>
                                                            <a href="javascript:;" class="dropdown-item">
                                                                <form
                                                                    action="{{ route('management.members.restore', $item->id) }}"
                                                                    class="d-block" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <span class="text-success d-block restoreStud">
                                   <i class="fa-solid fa-rotate-right"></i>
                                   Restore</span>
                                                                </form>
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('force-delete-families')
                                                        <li>
                                                            <a href="javascript:;" class="dropdown-item">
                                                                <form
                                                                    action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                    class="d-block" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <span class="d-block text-danger deleteStud">
                                   <i class="fa-regular fa-trash-can"></i>
                                   Force Delete</span>
                                                                </form>
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                    @else
                                                        <li>

                                                            <a class="dropdown-item sendParentLogin"
                                                               data-csrf_token="{{ csrf_token() }}"
                                                               data-user_id="{{ $item->id }}"
                                                               href="javascript:void(0);"><i class='bx bxs-send'></i>
                                                                Send Student Login</a>
                                                        </li>
                                                        @permission('show-families-details')
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                               class="dropdown-item">
                                                                <i class="fa-regular fa-eye"></i>
                                                                Show Details
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('edit-families-details')
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                               class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                Edit {{ $item->first_name }}
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('delete-families')
                                                        <li>

                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Delete {{ $item->first_name }}
                                                                </a>
                                                            </form>
                                                        </li>
                                                        @endpermission
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-no_spacing mt-4">
                            {!! $data['Active']->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectElement = document.getElementById('filter_select');
            const formElement = document.getElementById('fillter_form');

// Listen for the change event on the select element
            selectElement.addEventListener('change', function () {
// Submit the form when the select value changes
                formElement.submit();
            });
        });
    </script>
    <script>

        $(".sendParentLogin").on('click', function name(e) {
            e.preventDefault();
            var user_id__to_send = $(this).data('user_id');
            var csrf_token = $(this).data('csrf_token');
            Swal.fire({
                html: `Are you sure ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var routey = "/management/send-login-data";

                    $.ajax({
                        url: link + routey,
                        type: 'post',
                        data: {
                            type: 'parent',
                            id: user_id__to_send,
                            _token: csrf_token,
                        },
                        success: function (data) {

                            if (data.status == 1) {
                                Swal.fire(
                                    'Successfully',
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
                        },
                    });
                }
            });


        });

        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function (e) {
            e.preventDefault();
            var form = $(this).parents('form');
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
                confirmButtonText: "Ok!",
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
