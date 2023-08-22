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
@endsection



@section('content')

<div class="col-12">

{{-- START Currency CARD --}}
<div class="card mb-4">
    <div class="card-header">
        <div>
            <h5 class="card-title mb-0">Outcome Currencies</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="report-list">
            <div class="row">
                <div class="col-md-4">

                    <a href="#" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-dollar-sign fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>USD <small>(United State Dollar)</small></span>
                                        <h5 class="mb-0">1000</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-euro-sign fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>EUR <small>(Euro)</small></span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-coins fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>AED <small>(United Arab Emirates Dirham)</small></span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-dollar-sign fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>AUD <small>(Australian Dollar)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-sterling-sign fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>GBP <small>(British Pound)</small></span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-coins fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>QR <small>(Qatari Rial)</small></span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-dollar-sign fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>CAD <small>(Canadian Dollar)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-coins fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>KD <small>(Kuwaiti Dinar)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="click-to-go">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-coins fa-lg"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>EGP <small>(Egyptian Pound)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- /END Currency CARD --}}


{{-- START BUTTONS CARD --}}
<ul class="nav nav-pills flex-column flex-md-row mb-3">
    <li class="nav-item">
        <a class="nav-link" href="{{route('management.agenda.income')}}"><i
                class="menu-icon fa-regular fa-circle-down fa-lg"></i></i>Income Transactions</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{route('management.agenda.foreign')}}"><i
                class="menu-icon fa-regular fa-circle-up fa-lg"></i>Outcome Transactions</a>
    </li>
</ul>
{{-- /END BUTTONS CARD --}}

{{-- START BODY CARD --}}
<div class="card">
    <div class="card-header">
        <div class="nav-bar d-flex justify-content-between">
            <div class="group">
                <div class="input-group mb-4 ">
                    <div class="input-group-text"> From </div>
                    <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input"
                        readonly="readonly">
                    <div class="input-group-text"> To </div>
                    <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input"
                        readonly="readonly">
                </div>
            </div>
            <div class="group">
                <div class="btn-group">
                    <button type="button" class="btn btn-label-primary dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span><i class="bx bx-export me-sm-1"></i></span>
                        Export
                    </button>
                    <ul class="dropdown-menu" style="">
                        <li><a class="dropdown-item" href="javascript:void(0);"> <span><i
                                        class="bx bxs-file-export me-1"></i></span>Excel</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);"> <span><i
                                        class="bx bxs-file-pdf me-1"></i></span>PDF</a></li>
                    </ul>
                </div>
                <button type="button" id="#add-new-record" class="dt-button create-new btn btn-primary" data-bs-toggle="modal" data-bs-target="#editUser">Add
                    Transaction</button>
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
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>Tue, 01/08/2023 - 2:30 PM</td>
                        <td>domain purchase</td>
                        <td>domain purchase for EgenSolve System</td>
                        <td>$100</td>
                        <td>0</td>
                        <td>$20</td>
                        <td>$120</td>
                        <td>USD</td>
                        <td>PayPal</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i>
                                        Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                        Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
{{-- /END BODY CARD --}}




<!-- Edit User Modal -->
<div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3>New Transaction</h3>
                </div>
                <form id="editUserForm" class="row g-3" onsubmit="return false">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserFirstName">TYPE</label>
                        <input type="text" id="modalEditUserFirstName" name="modalEditUserFirstName"
                            class="form-control" />
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserLastName">DESCRIPTION</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="1"></textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserName">BASIC</label>
                        <input type="text" id="modalEditUserName" name="modalEditUserName" class="form-control"/>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserEmail">ADDITIONAL</label>
                        <input type="text" id="modalEditUserEmail" name="modalEditUserEmail" class="form-control"/>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserStatus">TAXES</label>
                        <input type="text" class="form-control"/>

                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditTaxID">TOTAL</label>
                        <input type="text" id="modalEditTaxID" name="modalEditTaxID"
                            class="form-control modal-edit-tax-id"/>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserPhone">CURRENCY</label>
                        <select id="modalEditUserStatus" name="modalEditUserStatus" class="form-select"
                            aria-label="Default select example">
                            <option selected>GBP</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditUserStatus">GATEWAY</label>
                        <select id="modalEditUserStatus" name="modalEditUserStatus" class="form-select"
                            aria-label="Default select example">
                            <option selected>PayPal</option>
                        </select>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">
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




@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>


{{-- <script src="{{ asset('storage/assets/js/tables-datatables-basic.js') }}"></script> --}}


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
    })
})
</script>
@endsection