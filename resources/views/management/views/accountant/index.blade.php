@extends('management.layouts.app')

@php
    $counter = 1;
@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet"
        href="{{ asset('storage/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}">
    <link rel="stylesheet"
        href="{{ asset('storage/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('agenda')
    @section('content')
        <div class="col-12">

            <div class="card mb-4">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Income Currencies</h5>
                    </div>
                </div>
                @include('management.views.accountant.header')
            </div>

            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('management.agenda.income') }}"><i
                            class="menu-icon fa-regular fa-circle-down fa-lg"></i></i>Income Transactions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('management.agenda.foreign') }}"><i
                            class="menu-icon fa-regular fa-circle-up fa-lg"></i>Outcome Transactions</a>
                </li>
            </ul>


            <div class="card">
                <div class="card-header">
                    <div class="nav-bar d-flex justify-content-between">
                        <div class="group">
                            <form action="" method="GET">
                                <div class="input-group mb-4 ">
                                    <div class="input-group-text"> Rang </div>
                                    <input type="text" name="date" placeholder="MM-DD-YYYY"
                                        class="basicFlatpickr form-control flatpickr-input">
                                    <button class="btn btn-label-primary">Search</button>
                                </div>
                            </form>
                        </div>
                        <div class="group">
                            @role('owner')
                                <a href="{{ route('management.export_transaction') }}" class="btn me-1 btn-label-primary">
                                    <span><i class="bx bx-export me-1"></i></span>
                                    Export
                                </a>
                            @endrole
                            @permission('add-transaction')
                                <button type="button" class="dt-button create-new btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#editUser">
                                    <i class="bx bx-plus"></i> Add Transaction
                                </button>
                            @endpermission
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-datatable table-responsive">
                        <table class="datatables-basic table border-top">
                            <thead>
                                <tr>
                                    {{-- <th></th> --}}
                                    {{-- <th></th> --}}
                                    <th>#</th>
                                    <th>Reference</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Basic</th>
                                    <th>Additional</th>
                                    <th>Taxes</th>
                                    <th>Total</th>
                                    <th>Currency</th>
                                    <th>GateWay</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            {{-- <a href="{{$item->invoice_id}}"></a> --}}
                                            {{ !is_null($item->invoice_id) ? invoice_serial($item->invoice_id) : '--' }}</td>
                                        <td>
                                            {{ Carbon\Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A') }}
                                        </td>
                                        <td>{{ $item->head }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->basic }}</td>
                                        <td>{{ $item->additional }}</td>
                                        <td>{{ $item->taxes }}</td>
                                        <td>{{ $item->total }}</td>
                                        <td>{{ $item->currancy }}</td>
                                        <td>{{ $item->getway }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('management.edittransaction', $item->id) }}"><i
                                                            class="bx bx-edit-alt me-1"></i>
                                                        Edit</a>

                                                    @permission('delete-transaction')
                                                        <form action="{{ route('management.deletetransaction', $item->id) }}"
                                                            style="" class="deletForm" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a href="javascript:;" class="dropdown-item deleteStud">
                                                                <i class="fa-regular fa-trash-can me-1"></i>
                                                                Delete
                                                            </a>
                                                        </form>
                                                    @endpermission
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12">
                                            <div class="alert alert-danger">No data found</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <!-- Edit User Modal -->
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
                                <input type="hidden" value="1" name="type">
                                <select name="head" class="form-control" id="">
                                    <option disabled>Select type</option>
                                    @foreach ($head as $ite)
                                        <option value="{{ $ite->name }}">{{ $ite->name }}</option>
                                    @endforeach
                                </select>

                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#addhead">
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


        <!-- Edit User Modal -->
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
        <!--/ Edit User Modal -->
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
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>



{{-- <script src="{{ asset('storage/assets/js/tables-datatables-basic.js') }}"></script> --}}
<script>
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
</script>

<script>
    $(function() {

        $('.basicFlatpickr').flatpickr({
            mode: 'range',
            defaultDate: {!! $today !!}
        })
    })
</script>
@endsection
