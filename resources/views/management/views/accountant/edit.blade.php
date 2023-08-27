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
        <div class="card">
            <div class="card-body">
                <form id="editUserForm" action="{{route('management.updatetransaction',$data->id)}}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-12">
                            <label class="form-label" for="modalEditUserFirstName">Transaction ID</label>
                            <input type="text" value="{{$data->transaction_id}}" name="transaction_id" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserFirstName">TYPE</label>
                            {{-- <input type="text" id="modalEditUserFirstName" name="modalEditUserFirstName"
                                class="form-control" /> --}}
                                <input type="hidden" value="{{$data->type}}"  name="type">
                            <select name="head" class="form-control" id="">
                                <option disabled>Select type</option>
                                @foreach ($head as $ite)
                                    <option {{($data->head==$ite->name)?'selected':''}} value="{{ $ite->name }}">{{ $ite->name }}</option>
                                @endforeach
                            </select>

                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#addhead">
                                Add new head
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" >DESCRIPTION</label>
                            <textarea class="form-control" name="description" rows="1">{{$data->description}}</textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">BASIC</label>
                            <input type="text" name="basic" value="{{$data->basic}}" class="form-control" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserEmail">ADDITIONAL</label>
                            <input type="text" name="additional" value="{{$data->additional}}" class="form-control" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserStatus">TAXES</label>
                            <input type="text" name="taxes" value="{{$data->taxes}}" class="form-control" />

                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditTaxID">TOTAL</label>
                            <input type="text" id="modalEditTaxID" value="{{$data->total}}" name="total"
                                class="form-control modal-edit-tax-id" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserPhone">CURRENCY</label>
                            <select id="modalEditUserStatus" name="currancy" class="form-select">
                                @foreach ($currency as $curre)
                                    <option {{($data->currancy==$curre->code)?'selected':''}} value='{{ $curre->code }}'>{{ $curre->name }} ({{ $curre->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserStatus">GATEWAY</label>
                            <select id="modalEditUserStatus" name="getway" class="form-select">
                                @foreach ($getway as $pay)
                                    <option {{($data->getway==$pay->name)?'selected':''}} value='{{ $pay->name }}'>{{ $pay->name }}</option>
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



@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>


    {{-- <script src="{{ asset('storage/assets/js/tables-datatables-basic.js') }}"></script> --}}


    <script>
        $(function() {

            $('.basicFlatpickr').flatpickr({})
        })
    </script>
@endsection
