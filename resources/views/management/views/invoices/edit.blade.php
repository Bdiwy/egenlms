@php
    use App\Models\Country;
        $headers = [
                $resource['header'] => $resource['route'].'.index',
                $resource['action'] => '#',
            ];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))
@section('styles')

<link href="{{asset('storage/admin/src/plugins/css/light/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">
<link href="{{asset('storage/admin/src/plugins/css/dark/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">

@endsection
@section('content')
<div class="col-12">
    <form class=" py-sm-3" action="{{ route('management.invoices.update',$item->id) }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-9 col-12 mb-lg-0 mb-4">
                @include('management.components.header')

                <div class="card invoice-preview-card mt-4">
                    <div class="card-body">
                        <div class="row p-sm-3 p-0">
                            <div class="col-md-6 mb-md-0 mb-4">
                                <div class="d-flex svg-illustration mb-4 gap-2">
                                    <span class="app-brand-logo demo">
                                        {{-- <img src="https://eaalim.com/wp-content/uploads/2020/07/logo.jpg" style="width:30px" alt=""> --}}
                                        <img src="{{ asset('storage/' . system_details()->logo) }}" style=""
                                            alt="">
                                        <span
                                            class="app-brand-text demo text-body fw-bold">{{ system_details()->company_name }}</span>
                                    </span>
                                </div>
                                <p class="mb-1"><i class="fa-solid fa-location-dot"></i>
                                    {{ system_details()->address }}</p>
                                <p class="mb-1"><i class="fa-solid fa-phone"></i> {{ system_details()->phone }} </p>
                                <p class="mb-1"><i class="fa-brands fa-whatsapp"></i> {{ system_details()->whatsapp }}
                                </p>
                                <p class="mb-1"><i class="fa-regular fa-envelope"></i>
                                    {{ system_details()->email_info }}</p>

                            </div>
                            <div class="col-md-6">
                                <dl class="row mb-2">
                                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                        <span class="h4 text-capitalize mb-0 text-nowrap">Invoice #</span>
                                    </dt>
                                    <dd class="col-sm-6 d-flex justify-content-md-end">
                                        <div class="w-px-150">

                                            <input type="text" readonly name="serial" class="form-control" placeholder="3905"
                                                value="{{ $item->serial }}"
                                                id="invoiceId" />
                                        </div>
                                    </dd>
                                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                        <span class="fw-normal">Invoice Date:</span>
                                    </dt>
                                    <dd class="col-sm-6 d-flex justify-content-md-end">
                                        <div class="w-px-150">
                                            <input type="text" value="{{ $item->due_date }}"
                                                class="form-control date-picker" placeholder="YYYY-MM-DD" />
                                        </div>
                                    </dd>
                                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                        <span class="fw-normal">Invoice Status:</span>
                                    </dt>
                                    <dd class="col-sm-6 d-flex justify-content-md-end">
                                        <div class="w-px-150">
                                            <td>
                                                {!! $item->status == '1'
                                                    ? '<span
                                                                        class="badge bg-success">Paid</span>'
                                                    : '<span
                                                                        class="badge bg-danger">UnPaid</span>' !!}</td>
                                            <td>
                                            {{-- <input type="text" value="{{ $data->due_date }}"
                                                class="form-control date-picker" disabled placeholder="YYYY-MM-DD" /> --}}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>

                        <hr class="my-4 mx-n4" />

                        <div class="row p-sm-3 p-0">
                            <div class="col-md-6 col-sm-5 col-12 mb-sm-0 mb-4">
                                <h6 class="pb-2">Invoice To:</h6>
                                @if (is_null($students))
                                    <p class="mb-1">{{ $student->first_name }} {{ $student->last_name }}</p>
                                    <p class="mb-1">{{ full_address($student->city, $student->country) }}</p>
                                    <p class="mb-1">{{ $student->phone }}</p>
                                    <p class="mb-0">{{ $student->email }}</p>
                                    <input type="hidden" name="parent_id" value="{{$student->id}}">
                                @else
                                    <select id="parent_id" name="parent_id" class="form-control">
                                        <option value="" disabled selected>Select parent</option>
                                        @foreach ($students as $onestudent)
                                            <option value="{{ $onestudent->id }}">{{ $onestudent->first_name }}
                                                {{ $onestudent->last_name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>

                        <hr class="mx-n4" />


                        <div class="mb-3" data-repeater-list="group-a">
                            @for ($i = 0; $i < $member_courses->count(); $i++)
                                <div class="repeater-wrapper pt-0 pt-md-4" data-repeater-item>
                                    <div class="d-flex border rounded position-relative pe-0">
                                        <div class="row w-100 m-0 p-3">
                                            <div class="col-md-6 col-12 mb-md-0 mb-3 ps-md-0">
                                                <p class="mb-2 repeater-title">Course</p>
                                                <select class="form-select course_id_details mb-2" name="member_course_id[]">
                                                    <option value="{{ $member_courses[$i]->id }}" selected
                                                        data-price='{{ $member_courses[$i]->price }}'>
                                                        {{ course_name($member_courses[$i]->course_id) }}
                                                        ({{ student_name($member_courses[$i]->family_member_id) }})
                                                    </option>

                                                </select>
                                            </div>
                                            <div class="col-md-3 col-12 mb-md-0 mb-3">
                                                <p class="mb-2 repeater-title">Cost</p>
                                                <input type="number" id="cost{{ $i }}"
                                                    class="form-control invoice-item-price mb-2" placeholder="00"
                                                    readonly min="" value="{{ $member_courses[$i]->price }}" />
                                            </div>
                                            <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                <p class="mb-2 repeater-title">Qty</p>
                                                <input type="number" class="form-control invoice-item-qty"
                                                    placeholder="1" min="1" value="1" readonly />
                                            </div>
                                            <div class="col-md-1 col-12 pe-0">
                                                <p class="mb-2 repeater-title">Price</p>
                                                <p class="mb-0 prices">{{ $member_courses[$i]->price }}</p>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex flex-column align-items-center repeater-wrapper-delete justify-content-between border-start p-2">
                                            <i class="bx bx-x fs-4 text-muted cursor-pointer" data-repeater-delete></i>
                                        </div>
                                    </div>
                                </div>


                            @endfor
                            <input type="hidden" name="price" value="{{ $item->price }}">
                        </div>
                        {{--
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary" data-repeater-create>Add Item</button>
                        </div>
                    </div>
                    --}}


                        <hr class="my-4 mx-n4" />

                        <div class="row py-sm-3">
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <label for="note" class="form-label fw-medium">Note:</label>
                                    <textarea class="form-control" name="note" rows="2" id="note" placeholder="Invoice note">{{ $item->note }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex justify-content-end">
                                <div class="invoice-calculations">
                                    <div class="d-flex mb-2">
                                        <span class="w-px-100">Subtotal:</span>
                                        <span class="fw-medium">{{ $item->currency }} {{ $item->price }}</span>
                                    </div>
                                    {{-- <div class="d-flex justify-content-between mb-2">
                            <span class="w-px-100">Discount:</span>
                            <span class="fw-medium">$00.00</span>
                        </div> --}}
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="w-px-100">Tax:</span>
                                        <span class="fw-medium">{{ $item->currency }} 0.0</span>
                                    </div>
                                    <hr />
                                    <div class="d-flex">
                                        <span class="w-px-100">Total:</span>
                                        <span class="fw-medium">{{ $item->currency }} {{ $item->price }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <!-- /Invoice Add-->

            <!-- Invoice Actions -->
            <div class="col-lg-3 col-12 mt-5">
                <div class="card mb-4">
                    <div class="card-body">
                        <button class="btn btn-primary py-2 w-100 mb-3" type="submit">
                            <i class="bx bx-paper-plane bx-xs me-1"></i>Edit Invoice
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
    <script>
        $(function () {
            'use strict';

            $('.students_form').on('submit',function (e) {
                $('.sbmit_btn').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            })

        });
    </script>
@endsection
