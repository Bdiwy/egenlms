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
                <div class="col-sm-6 col-xl-2">
                    <a class="dropdown-item" href="{{ route('management.members.status', 'Trial') }}">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between">
                                    <div class="content-left">
                                        @permission('show-suspended-student')
                                          On trial
                                        @endpermission
                                        <div class="d-flex align-items-end mt-2">
                                            <h4 class="mb-0 me-2">{{ Student::where('status', 'Trial')->count() }}</h4>
                                        </div>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="fa-regular fa-circle-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <a class="dropdown-item" href="{{ route('management.members.status', 'Incomplete') }}">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between">
                                    <div class="content-left">
                                        @permission('show-suspended-student')
                                        Incomplete
                                        @endpermission
                                        <div class="d-flex align-items-end mt-2">
                                            <h4 class="mb-0 me-2">{{ Student::where('status', 'Incomplete')->count() }}</h4>
                                        </div>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="fa-solid fa-clipboard-list"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @permission('show-active-student')
                    <div class="col-sm-6 col-xl-2">
                        <a class="dropdown-item" href="{{ route('management.members.status', 'Active') }}">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="content-left">
                                        Active
                                            <div class="d-flex align-items-end mt-2">
                                                <h4 class="mb-0 me-2"> {{ Student::where('status', 'Active')->count() }}</h4>

                                            </div>
                                        </div>
                                        <div class="avatar">
                                            <span class="avatar-initial rounded bg-label-success">
                                                <i class="fa-regular fa-circle-check"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endpermission
                @permission('show-suspended-student')
                    <div class="col-sm-6 col-xl-2">
                        <a href="{{ route('management.members.status', 'Suspended') }}" class=" dropdown-item">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="content-left">
                                             Suspended
                                            <div class="d-flex align-items-end mt-2">
                                                <h4 class="mb-0 me-2">{{ Student::where('status', 'Suspended')->count() }}</h4>

                                            </div>
                                        </div>
                                        <div class="avatar">
                                            <span class="avatar-initial rounded bg-label-warning ">
                                                {{-- <i class="bx bx-group bx-sm"></i> --}}
                                                <i class="fa-solid fa-circle-exclamation"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endpermission
                @permission('show-deactivated-student')
                    <div class="col-sm-6 col-xl-2">
                        <a class="dropdown-item" href="{{ route('management.members.status', 'Deactive') }}">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="content-left">
                                            Deactive
                                            <div class="d-flex align-items-end mt-2">
                                                <h4 class="mb-0 me-2">{{ Student::where('status', 'Deactive')->count() }}</h4>
                                        </div>
                                        </div>
                                        <div class="avatar">
                                            <span class="avatar-initial rounded bg-label-danger">
                                                <i class="fa-regular fa-circle-xmark"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endpermission
                @permission('show-deleted-student')
                    <div class="col-sm-6 col-xl-2">
                        <a class="dropdown-item" href="{{ route('management.members.status', 'SoftDelete') }}">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="content-left">
                                            Deleted
                                            <div class="d-flex align-items-end mt-2">
                                                <h4 class="mb-0 me-2">{{ Student::onlyTrashed()->count() }}</h4>
                                            </div>
                                        </div>
                                        <div class="avatar">
                                            <span class="avatar-initial rounded bg-label-danger">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endpermission
            <div class="">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 h5">{{ $titleOfTable }}</div>
                            <div class="col-6 text-end">
                                <button class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-sort me-2"></i> <span> Filter</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('management.members.Hourse','Hourse') }}">
                                            <i class="fa-sharp fa-solid fa-clock"></i> Hours Rate
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('management.members.Hourse','Country') }}">
                                            <i class="fa-sharp fa-solid fa-globe"></i>  Country
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('management.members.Hourse','Sons') }}">
                                            <i class="fa-sharp fa-solid fa-person"></i> Number Of Sons
                                        </a>
                                    </li>

{{--                                    @permission('show-suspended-student')--}}
{{--                                        <li>--}}
{{--                                            <a class="dropdown-item" href="{{ route('management.members.status', 'Trial') }}">--}}
{{--                                                <i class="fa-regular fa-circle-check"></i> On trial--}}
{{--                                                ({{ Student::where('status', 'Trial')->count() }})--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                    @endpermission--}}
{{--                                    @permission('show-active-student')--}}
{{--                                        <li>--}}
{{--                                            <a class="dropdown-item" href="{{ route('management.members.status', 'Active') }}">--}}
{{--                                                <i class="fa-regular fa-circle-check"></i> Active Families--}}
{{--                                                ({{ Student::where('status', 'Active')->count() }})--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                    @endpermission--}}
{{--                                    @permission('show-suspended-student')--}}
{{--                                        <li>--}}
{{--                                            <a href="{{ route('management.members.status', 'Suspended') }}" class=" dropdown-item">--}}
{{--                                                <i class="fa-solid fa-circle-exclamation"></i> Suspended Families--}}
{{--                                                ({{ Student::where('status', 'Suspended')->count() }})--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                    @endpermission--}}
{{--                                    @permission('show-deactivated-student')--}}
{{--                                        <li>--}}
{{--                                            <a class="dropdown-item" href="{{ route('management.members.status', 'Deactive') }}">--}}
{{--                                                <i class="fa-regular fa-circle-xmark"></i> Deactive Families--}}
{{--                                                ({{ Student::where('status', 'Deactive')->count() }})--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                    @endpermission--}}
{{--                                    @permission('show-deleted-student')--}}
{{--                                        <li>--}}
{{--                                            <a class="dropdown-item"--}}
{{--                                                href="{{ route('management.members.status', 'SoftDelete') }}">--}}
{{--                                                <i class="fa-regular fa-trash-can"></i> Deleted Families--}}
{{--                                                ({{ Student::onlyTrashed()->count() }})--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                    @endpermission--}}
                                </ul>
                                @role('owner')
                                    <a href="{{ route('management.export_families') }}" type="button"
                                        class="my-2 btn btn-label-success">
                                        <i class="fa-solid fa-plus me-2"></i> Export data
                                    </a>
                                @endrole

                                <a href="{{ route($resource['route'] . '.create') }}" type="button"
                                    class="my-2 btn btn-label-primary">
                                    <i class="fa-solid fa-plus me-2"></i> Create
                                </a>
                            </div>
                        </div>
                        <div class="table-responsive">

                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col" width="5%"> # </th>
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
                                                                class="rounded-circle" />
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
                                                            {{--

                                            @permission('show-families-invoices')
                                            <li>
                                                <a href="{{ route('management.invoices.ShowParentInvoice', $item->id) }}"
                                                    class="dropdown-item">
                                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                                    Show Invoices
                                                </a>
                                            </li>
                                            @endpermission
                                            @permission('create-families-invoices')
                                            <li>
                                                <a href="{{ route('management.invoices.createParentInvoice', $item->id) }}"
                                                    class="dropdown-item">
                                                    <i class="fa-solid fa-dollar-sign"></i>
                                                    Create Invoice
                                                </a>
                                            </li>
                                            @endpermission
                                            @permission('suspend')
                                            <li>
                                                <a href="{{ route('management.families.suspend', $item->id) }}"
                                                    class="dropdown-item">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    Suspend {{ $item->first_name }}
                                                </a>
                                            </li>
                                            @endpermission
                                             --}}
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
        $('.deleteStud').on('click', function(e) {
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

        $('.restoreStud').on('click', function(e) {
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
