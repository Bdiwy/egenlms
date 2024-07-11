        @php use App\Models\Invoice; @endphp
@php use Carbon\Carbon; @endphp
@extends('management.layouts.app')
@php
    $list_counter = 1;

@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}"/>
@endsection
@permission('view-invoices-list')
@section('content')
    <div class="col-12">

        <div class="page-meta">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style2 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Invoice list</li>
                </ol>
            </nav>
        </div>
        <div class="mt-4 card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="container">
                        <div class="row">

                            <div class="d-flex flex-end ">
                                <div class="d-flex align-items-center col-8 h4">{{ $titleOfTable }}</div>
                                <div class="d-flex align-items-end">
                                    <form id="myForm" action="{{ route('management.invoices.index') }}" method="GET" class="input-group d-flex align-items-center ">
                                        <input type="hidden"  name="status" value="{{ request('status') }}">

                                        <label for="bs-rangepicker-range" class="input-group-text ">Ranges</label>
                                        <input type="text" id="bs-rangepicker-range" name="date_range" class="form-control" value="{{ request('date_range') }}">
                                        <button class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary me-3"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa-solid fa-sort me-2"></i>
                                            <span>
                                                @if(isset($_GET['status']))
                                                    {{$_GET['status']}}  Invoices
                                                @else
                                                    Filter
                                                @endif
                                            </span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a href="invoices?status=All{{$filter}}" class=" dropdown-item">
                                                    <i class='bx bx-money-withdraw'></i> All Invoices
                                                    @if(isset($all))
                                                        ( {{$all}})
                                                    @else
                                                    ({{ Invoice::where('belong_to', null)->count() }})
                                                    @endif

                                                </a>
                                            </li>
                                            <li>
                                                <a href="invoices?status=Unpaid{{$filter}}"
                                                   class=" dropdown-item">
                                                    <i class="fa-solid fa-circle-exclamation"></i> Unpaid Invoices
                                                    @if(isset($Unpaid))
                                                        ( {{$Unpaid}})
                                                    @else
                                                     ({{ Invoice::where([['status', '0'], ['belong_to', null]])->count() }})
                                                    @endif

                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="invoices?status=Paid{{$filter}}">
                                                    <i class='bx bxs-check-circle'></i> Paid Invoices
                                                    @if(isset($Paid))
                                                        ( {{$Paid}})
                                                    @else
                                                    ({{ Invoice::where([['status', '1'], ['belong_to', null]])->count()}})
                                                    @endif

                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="invoices?status=SoftDelete{{$filter}}">
                                                    <i class="fa-regular fa-trash-can"></i> Deleted Invoices
                                                    @if(isset($SoftDelete))
                                                        ( {{$SoftDelete}})
                                                    @else
                                                   ({{ Invoice::onlyTrashed()->count() }})
                                                    @endif

                                                </a>
                                            </li>
                                        </ul>

                                    </form>
                                </div>
{{--                            <div class="col-6 text-end">--}}


                                @role('owner')
                                <a href="{{ route('management.export_invoices') }}" type="button"
                                   class="btn btn-label-primary">
                                    <i class="fa-solid fa-plus me-2"></i> Export Invoices
                                </a>
                                @endrole
{{--                            </div>--}}
                            </div>
                        </div>
                    </div>
                    <table class="table table-striped mt-4">
                        <thead>
                        <tr>
                            <th scope="col" width="5%"> #</th>
                            <th class="" scope="col">Serial No.</th>
                            <th class="" scope="col">Due Date</th>
                            <th class="" scope="col">Parent</th>
                            <th class="" scope="col">Courses</th>

                            <th class="" scope="col">Total price</th>
                            <th class="" scope="col">Status</th>

                            <th class="" scope="col">Actions</th>
                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                        </thead>
                        <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $list_counter++ }}</td>
                                <td>
                                    @if (!is_null($item->serial))
                                        {{ $item->serial }}
                                    @else
                                        {{ $item->belong_to }}
                                    @endif
                                </td>
                                <td>{{ Carbon::parse($item->due_date)->format('d-m-Y') }}</td>
                                <td><a href="{{ route('management.families.showy', $item->parent_id) }}"
                                       title="View Parent Profile">{{ $item->parent ? $item->parent->first_name . ' ' . $item->parent->last_name : ' -- ' }}</a>
                                </td>
                                <td>
                                    @if (!is_null($item->member_course_id) and is_null($item->group_id))
                                        @php
                                            $courses = App\Models\MemberCourse::select('id', 'serial')
                                                ->whereIn('id', $item->member_course_id)
                                                ->get();
                                        @endphp

                                        @if (!$courses->isEmpty())
                                            @foreach ($courses as $course)
                                                <a class="badge bg-label-info d-block mb-2"
                                                   href="{{ route('management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                            @endforeach
                                        @else
                                            <span class="badge bg-label-info d-block mb-2">None</span>
                                        @endif
                                    @elseif(is_null($item->member_course_id) and !is_null($item->group_id))
                                        <a href="{{ route('management.groups.show', $item->group_id) }}">
                                            @php
                                                $group = App\Models\Group::select('name')->find($item->group_id);
                                                if (!is_null($group)) {
                                                    echo $group->name;
                                                } else {
                                                    echo "Deleted Group";
                                                }
                                            @endphp
                                        </a>
                                    @elseif(is_null($item->member_course_id) and is_null($item->group_id))
                                    @endif
                                    @php
                                        $counter = 0;
                                        $totalPrice =
                                            $item->price * (1 - $item->discount) * (1 + $item->fees) +
                                            $item->additional;
                                        foreach ($item->manual_invoices as $invoice) {
                                            $counter += 1;
                                            $totalPrice +=
                                                $invoice->price *
                                                    (1 - $invoice->discount) *
                                                    (1 + $invoice->fees) +
                                                $invoice->additional;
                                        }
                                    @endphp
                                    @if ($counter > 0)
                                        @if (
                                            !is_null($item->member_course_id) and is_null($item->group_id) or
                                                is_null($item->member_course_id) and !is_null($item->group_id))
                                            +
                                        @endif
                                        {{ $counter }}
                                        @if ($counter > 1)
                                            items
                                        @else
                                            item
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    {{ $totalPrice . ' ' . $item->currency }}
                                </td>

                                <td>{!! $item->status_value !!}</td>

                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @if ($titleOfTable == 'Deleted Invoices')
                                                <li>
                                                    <a href="javascript:;" class="dropdown-item">
                                                        <form
                                                            action="{{ route('management.invoices.restore', $item->id) }}"
                                                            class="d-block" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <span class="d-block text-success restoreStud">
                                                                        <i class="fa-solid fa-rotate-right"></i>
                                                                        Restore</span>

                                                        </form>
                                                    </a>
                                                </li>
                                                @permission('delete-invoice')
                                                <li>
                                                    <a href="javascript:" class="dropdown-item">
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
                                                <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                   class="dropdown-item">
                                                    <i class="fa-regular fa-eye"></i> Show
                                                </a>
                                                @if ($item->status != 1)
                                                    <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                       class="dropdown-item">
                                                        <i class="fa-regular fa-pen-to-square"></i> Edit
                                                    </a>

                                                    @permission('add-invoice')
                                                    <a href="javascript:" data-id="{{ $item->id }}"
                                                       data-token="{{ csrf_token() }}"
                                                       class="dropdown-item reSendInvoiceNotifi">
                                                        <i class="fa-regular fa-paper-plane"></i>
                                                        Re-Send
                                                    </a>
                                                    @endpermission


                                                    @permission('paid-invoice')
                                                    <a href="javascript:" data-id="{{ $item->id }}"
                                                       class="dropdown-item invoiceIDbtn" data-bs-toggle="modal"
                                                       data-bs-target="#editUser">
                                                        <i class="fa-solid fa-check"></i>
                                                        Mark as Paid
                                                    </a>
                                                    @endpermission

                                                    @permission('delete-invoice')
                                                    <a href="javascript:" class="dropdown-item">
                                                        <form
                                                            action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                            style="" class="d-block deletForm" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <span class="d-block deleteStud">
                                                                            <i class="fa-regular fa-trash-can"></i> Delete
                                                                        </span>
                                                        </form>
                                                    </a>
                                                    @endpermission
                                                @endif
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
                    {!! $data->links() !!}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3>New Transaction</h3>
                    </div>
                    <form id="editUserForm" action="{{ route('management.accounntanttransaction') }}" method="POST"
                          class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label" for="modalEditUserFirstName">Transaction ID</label>
                            <input type="text" value="" name="transaction_id" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserFirstName">TYPE</label>
                            {{-- <input type="text" id="modalEditUserFirstName" name="modalEditUserFirstName"
                        class="form-control" /> --}}
                            <input type="hidden" value="" name="invoiceID" class="invoiceID">
                            <input type="hidden" value="1" name="type">
                            <select name="head" class="form-control" id="">
                                <option disabled>Select type</option>
                                @php
                                    $head = App\Models\Head::orderBy('id')->get();
                                    $currency = App\Models\Currency::orderBy('id')->get();
                                    $getway = App\Models\Payment_mode::orderBy('id')->get();

                                @endphp
                                @foreach ($head as $ite)
                                    <option value="{{ $ite->name }}">{{ $ite->name }}</option>
                                @endforeach
                            </select>

                            <a href="javascript:" data-bs-toggle="modal" data-bs-target="#addhead">
                                Add new head
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">DESCRIPTION</label>
                            <textarea class="form-control" name="description" rows="1"></textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">BASIC</label>
                            <input type="text" name="basic" value="0" class="form-control" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserEmail">ADDITIONAL</label>
                            <input type="text" name="additional" value="0" class="form-control" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserStatus">TAXES</label>
                            <input type="text" name="taxes" value="0" class="form-control" />

                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditTaxID">TOTAL</label>
                            <input type="text" id="modalEditTaxID" value="0" name="total"
                                   class="form-control modal-edit-tax-id" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserPhone">CURRENCY</label>
                            <select id="modalEditUserStatus" name="currancy" class="form-select">
                                @foreach ($currency as $curre)
                                    <option value='{{ $curre->code }}'>{{ $curre->name }} ({{ $curre->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserStatus">GATEWAY</label>
                            <select id="modalEditUserStatus" name="getway" class="form-select">
                                @foreach ($getway as $pay)
                                    <option value='{{ $pay->name }}'>{{ $pay->name }}</option>
                                @endforeach
                            </select>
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
                            <input type="text" name="name" class="form-control" placeholder="Type name" />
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
        <script src="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/hammer/hammer.js') }}"></script>

        <script src="{{ asset('storage/assets/vendor/js/menu.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/moment/moment.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
        <script src="{{ asset('storage/assets/js/main.js') }}"></script>
        <script src="{{ asset('storage/assets/js/forms-pickers.js') }}"></script>

<script>
    var bsRangePickerRange = $('#bs-rangepicker-range');
    if (bsRangePickerRange.length) {
        bsRangePickerRange.daterangepicker({
            ranges: {
                Today: [moment(), moment()],
                Yesterday: [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            locale: {
                format: 'MM/DD/YYYY'  // Ensure the format matches the backend expectation
            },
            opens: isRtl ? 'left' : 'right'
        });
    }
            // $('.basicFlatpickr').flatpickr({
            //     mode: 'range',
            //
            // })



    $('#bs-rangepicker-range').on('change',function () {
        $('#myForm').submit()
    })

            // const button = document.getElementById('kt_docs_sweetalert_html');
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

            $('.restoreStud').on('click', function(e) {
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

            $('.invoiceIDbtn').on('click', function() {
                var id = $(this).data('id');
                $('.invoiceID').val(id);
            })

            $('.reSendInvoiceNotifi').on('click', function(e) {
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
                            beforeSend: function() {

                            },
                            success: function(data) {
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
