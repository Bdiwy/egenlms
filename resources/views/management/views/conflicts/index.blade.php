@php use App\Models\Invoice; @endphp
@php use Carbon\Carbon; @endphp
@php use App\Models\Conflicts; @endphp
@extends('management.layouts.app')
@php
    $counter = 1;

@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('view-invoices-list')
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
                                        <a href="{{ route('management.conflicts.index', '3') }}"
                                           class=" dropdown-item">
                                            <i class='bx bx-money-withdraw'></i> All Conflicts
                                            ({{ Conflicts::all()->count() }}
                                            )
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('management.conflicts.index', '0') }}"
                                           class=" dropdown-item">
                                            <i class="fa-solid fa-circle-exclamation"></i> Unresolved Conflicts
                                            ({{ Conflicts::where('status', 0)->count() }}
                                            )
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
                                            <a href="javascript:" data-course_data="{{ $item }}"
                                               class="dropdown-item invoiceIDbtn" data-bs-toggle="modal"
                                               data-bs-target="#showDetails">
                                                <i class="fa-regular fa-eye"></i>
                                                Show Details
                                            </a>
                                            @if ($item->status != 1)
                                                <a href="javascript:" data-id="{{ $item->id }}"
                                                   class="dropdown-item invoiceIDbtn" data-bs-toggle="modal"
                                                   data-bs-target="#editUser">
                                                    <i class="fa-solid fa-check"></i>
                                                    Mark as Paid
                                                </a>

                                                <a href="javascript:" class="dropdown-item">
                                                    <form
                                                        action="#"
                                                        style="" class="d-block deletForm" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <span class="d-block deleteStud">
                                                                 <i class="fa-regular fa-trash-can"></i> Delete
                                                            </span>
                                                    </form>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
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
        <div>
            <div class="d-flex">
                <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                        </div>
                    </div>
                </div>
                <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Edit User Modal -->
    <div class="modal fade" id="addhead" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3>New Type</h3>
                    </div>
                    <form id="addheadForm" action="{{ route('management.head.storehead') }}" method="POST"
                          class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label" for="modaladdheadFirstName">TYPE</label>
                            <input type="text" name="name" class="form-control" placeholder="Type name"/>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@else
    @section('content')
        @include('management.components.header')
        <div class="middle-content container-xxl p-0 d-flex justify-content-center">
            <div class="badge bg-label-warning mt-2 mb-2 ms-2 me-2">
                <span class="mt-2 mb-2">You Don't Have Permission To View This Page<br><br>Contact Your Owner For
                    More Info</span>
            </div>
        </div>
    @endsection
    @endpermission
    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>


        <script>
            // const button = document.getElementById('kt_docs_sweetalert_html');
            $('.deleteStud').on('click', function (e) {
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

            $('.invoiceIDbtn').on('click', function () {
                var id = $(this).data('id');
                $('.invoiceID').val(id);
            })

            $('.reSendInvoiceNotifi').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var token = $(this).data('token');
                Swal.fire({
                    html: `Are you sure you want to <strong>Resend notification</strong> ?`,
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
                        $.ajax({
                            url: link + "/management/invoices-resend",
                            type: 'post',
                            data: {
                                id: id,
                                _token: token
                            },
                            beforeSend: function () {

                            },
                            success: function (data) {
                                if (data.status == '1') {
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
                            }
                        })
                    }
                });

            });
        </script>
    @endsection
