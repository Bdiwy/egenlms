@php
    use App\Models\Country;
    use App\Models\Invoice;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $total_price = 0;
    $system_details = system_details();
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-invoice.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
@endsection
@permission('add-invoice')

@section('content')
    {{--
    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            <div class="card mt-4">
                <div class="card-body">
                    {{ Form::open(['route' => [$resource['route'] . '.store'], 'files' => false, 'class' => 'students_form']) }}
                    {{-- @include('management.views.invoices.form')
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
     --}}
    {{-- 
    <div class="col-12">
        <form class=" py-sm-3" action="{{ route('management.invoices.store') }}" method="POST">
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
                                            <span
                                                class="app-brand-text demo text-body fw-bold" style="text-transform: capitalize">{{ system_details()->company_name }}</span>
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
                                                @php
                                                $prfix = substr(system_details()->company_name, 0, 2);
                                                $serialNumber = $prfix .  random_int(10000,99999);
                                                while (Invoice::where('serial', $serialNumber)->exists()) {
                                                    $serialNumber = $prfix .  random_int(10000,99999);
                                                }
                                                @endphp
                                                <input type="text" readonly name="serial" class="form-control" placeholder="3905"
                                                    value="{{ $serialNumber }}"
                                                    id="invoiceId" />
                                            </div>
                                        </dd>
                                        <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                            <span class="fw-normal">Date:</span>
                                        </dt>
                                        <dd class="col-sm-6 d-flex justify-content-md-end">
                                            <div class="w-px-150">
                                                <input type="text" value="{{ $todayDate }}"
                                                    class="form-control date-picker" placeholder="YYYY-MM-DD" />
                                            </div>
                                        </dd>
                                        <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                            <span class="fw-normal">Due Date:</span>
                                        </dt>
                                        <dd class="col-sm-6 d-flex justify-content-md-end">
                                            <div class="w-px-150">
                                                <input type="text" name="due_date" value="{{ $todayDate }}"
                                                    class="form-control date-picker" placeholder="YYYY-MM-DD" />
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
                                    @php
                                        $total_price += $member_courses[$i]->price;
                                    @endphp

                                @endfor
                                <input type="hidden" name="price" value="{{$total_price}}">
                            </div>


                            <hr class="my-4 mx-n4" />

                            <div class="row py-sm-3">
                                <div class="col-md-9">
                                    <div class="mb-3">
                                        <label for="note" class="form-label fw-medium">Note:</label>
                                        <textarea class="form-control" name="note" rows="2" id="note" placeholder="Invoice note"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-3 d-flex justify-content-end">
                                    <div class="invoice-calculations">
                                        <div class="d-flex mb-2">
                                            <span class="w-px-100">Subtotal:</span>
                                            <span class="fw-medium">{{ $total_price }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Tax:</span>
                                            <span class="fw-medium">$0.0</span>
                                        </div>
                                        <hr />
                                        <div class="d-flex">
                                            <span class="w-px-100">Total:</span>
                                            <span class="fw-medium">{{ $total_price }}</span>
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
                                <i class="bx bx-paper-plane bx-xs me-1"></i>Send Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- /Invoice Actions -->
    --}}
    <div class="row invoice-add">
        <!-- Invoice Add-->
        <div class="col-lg-9 col-12 mb-lg-0 mb-4">
            <div class="card invoice-preview-card">
                <div class="card-body">
                    <div class="row p-sm-3 p-0">
                        <div class="col-md-6 mb-md-0 mb-4">
                            <div class="d-flex svg-illustration mb-4 gap-2">
                                <span class="app-brand-logo demo">
                                    <img src="{{asset('storage/'.$system_details->logo)}}" width="30px" alt="">
                                </span>
                                <span class="app-brand-text demo text-body text-capitalize fw-bold">{{$system_details->company_name}}</span>
                            </div>
                            <p class="mb-1">{{$system_details->address}},</p>
                            <p class="mb-1">{{$system_details->city}} , {{$system_details->country}}</p>
                            <p class="mb-0">{{$system_details->phone}} , {{$system_details->whatsapp}} </p>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-2">
                                <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                    <span class="h4 text-capitalize mb-0 text-nowrap">Invoice #</span>
                                </dt>
                                <dd class="col-sm-6 d-flex justify-content-md-end">
                                    <div class="w-px-150">
                                        <input type="text" class="form-control" disabled placeholder="3905"
                                            value="3905" id="invoiceId" />
                                    </div>
                                </dd>
                                <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                    <span class="fw-normal">Date:</span>
                                </dt>
                                <dd class="col-sm-6 d-flex justify-content-md-end">
                                    <div class="w-px-150">
                                        <input type="text" class="form-control date-picker" placeholder="YYYY-MM-DD" />
                                    </div>
                                </dd>
                                <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                    <span class="fw-normal">Due Date:</span>
                                </dt>
                                <dd class="col-sm-6 d-flex justify-content-md-end">
                                    <div class="w-px-150">
                                        <input type="text" class="form-control date-picker" placeholder="YYYY-MM-DD" />
                                    </div>
                                </dd>
                            </dl>
                        </div>
                    </div>

                    <hr class="my-4 mx-n4" />

                    <div class="row p-sm-3 p-0">
                        <div class="col-md-6 col-sm-5 col-12 mb-sm-0 mb-4">
                            <h6 class="pb-2">Invoice To:</h6>
                            <p class="mb-1">Thomas shelby</p>
                            <p class="mb-1">Shelby Company Limited</p>
                            <p class="mb-1">Small Heath, B10 0HF, UK</p>
                            <p class="mb-1">718-986-6062</p>
                            <p class="mb-0">peakyFBlinders@gmail.com</p>
                        </div>
                        <div class="col-md-6 col-sm-7">
                            <h6 class="pb-2">Bill To:</h6>
                            <table>
                                <tbody>
                                    <tr>
                                        <td class="pe-3">Total Due:</td>
                                        <td>$12,110.55</td>
                                    </tr>
                                    <tr>
                                        <td class="pe-3">Bank name:</td>
                                        <td>American Bank</td>
                                    </tr>
                                    <tr>
                                        <td class="pe-3">Country:</td>
                                        <td>United States</td>
                                    </tr>
                                    <tr>
                                        <td class="pe-3">IBAN:</td>
                                        <td>ETD95476213874685</td>
                                    </tr>
                                    <tr>
                                        <td class="pe-3">SWIFT code:</td>
                                        <td>BR91905</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="mx-n4" />

                    <form class="source-item py-sm-3">
                        <div class="mb-3" data-repeater-list="group-a">
                            <div class="repeater-wrapper pt-0 pt-md-4" data-repeater-item>
                                <div class="d-flex border rounded position-relative pe-0">
                                    <div class="row w-100 m-0 p-3">
                                        <div class="col-md-6 col-12 mb-md-0 mb-3 ps-md-0">
                                            <p class="mb-2 repeater-title">Item</p>
                                            <select class="form-select item-details mb-2">
                                                <option selected disabled>Select Item</option>
                                                <option value="App Design">App Design</option>
                                                <option value="App Customization">App Customization</option>
                                                <option value="ABC Template">ABC Template</option>
                                                <option value="App Development">App Development</option>
                                            </select>
                                            <textarea class="form-control" rows="2" placeholder="Item Information"></textarea>
                                        </div>
                                        <div class="col-md-3 col-12 mb-md-0 mb-3">
                                            <p class="mb-2 repeater-title">Cost</p>
                                            <input type="number" class="form-control invoice-item-price mb-2"
                                                placeholder="00" min="12" />
                                            <div>
                                                <span>Discount:</span>
                                                <span class="discount me-2">0%</span>
                                                <span class="tax-1 me-2" data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="Tax 1">0%</span>
                                                <span class="tax-2" data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="Tax 2">0%</span>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-12 mb-md-0 mb-3">
                                            <p class="mb-2 repeater-title">Qty</p>
                                            <input type="number" class="form-control invoice-item-qty" placeholder="1"
                                                min="1" max="50" />
                                        </div>
                                        <div class="col-md-1 col-12 pe-0">
                                            <p class="mb-2 repeater-title">Price</p>
                                            <p class="mb-0">$24.00</p>
                                        </div>
                                    </div>
                                    <div
                                        class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                                        <i class="bx bx-x fs-4 text-muted cursor-pointer" data-repeater-delete></i>
                                        <div class="dropdown">
                                            <i class="bx bx-cog bx-xs text-muted cursor-pointer more-options-dropdown"
                                                role="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                data-bs-auto-close="outside" aria-expanded="false">
                                            </i>
                                            <div class="dropdown-menu dropdown-menu-end w-px-300 p-3"
                                                aria-labelledby="dropdownMenuButton">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label for="discountInput" class="form-label">Discount(%)</label>
                                                        <input type="number" class="form-control" id="discountInput"
                                                            min="0" max="100" />
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="taxInput1" class="form-label">Tax 1</label>
                                                        <select name="tax-1-input" id="taxInput1"
                                                            class="form-select tax-select">
                                                            <option value="0%" selected>0%</option>
                                                            <option value="1%">1%</option>
                                                            <option value="10%">10%</option>
                                                            <option value="18%">18%</option>
                                                            <option value="40%">40%</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="taxInput2" class="form-label">Tax 2</label>
                                                        <select name="tax-2-input" id="taxInput2"
                                                            class="form-select tax-select">
                                                            <option value="0%" selected>0%</option>
                                                            <option value="1%">1%</option>
                                                            <option value="10%">10%</option>
                                                            <option value="18%">18%</option>
                                                            <option value="40%">40%</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider my-3"></div>
                                                <button type="button"
                                                    class="btn btn-label-primary btn-apply-changes">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-primary" data-repeater-create>Add Item</button>
                            </div>
                        </div>
                    </form>

                    <hr class="my-4 mx-n4" />

                    <div class="row py-sm-3">
                        <div class="col-md-6 mb-md-0 mb-3">
                            <div class="d-flex align-items-center mb-3">
                                <label for="salesperson" class="form-label me-5 fw-medium">Salesperson:</label>
                                <input type="text" class="form-control" id="salesperson"
                                    placeholder="Edward Crowley" />
                            </div>
                            <input type="text" class="form-control" id="invoiceMsg"
                                placeholder="Thanks for your business" />
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            <div class="invoice-calculations">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="w-px-100">Subtotal:</span>
                                    <span class="fw-medium">$00.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="w-px-100">Discount:</span>
                                    <span class="fw-medium">$00.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="w-px-100">Tax:</span>
                                    <span class="fw-medium">$00.00</span>
                                </div>
                                <hr />
                                <div class="d-flex justify-content-between">
                                    <span class="w-px-100">Total:</span>
                                    <span class="fw-medium">$00.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4" />

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="note" class="form-label fw-medium">Note:</label>
                                <textarea class="form-control" rows="2" id="note" placeholder="Invoice note"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Invoice Add-->

        <!-- Invoice Actions -->
        <div class="col-lg-3 col-12 invoice-actions">
            <div class="card mb-4">
                <div class="card-body">
                    
                    <div>
                        <p class="mb-2">Accept payments via</p>
                        <select class="form-select mb-4">
                            <option value="Paypal" selected>Paypal</option>
                            <option value="Stripe" disabled>Stripe</option>
                            <option value="Card" disabled>Credit/Debit Card</option>
                        </select>

                    </div>
                    <button class="btn btn-primary d-grid w-100 mb-3" data-bs-toggle="offcanvas"
                        data-bs-target="#sendInvoiceOffcanvas">
                        <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                                class="bx bx-paper-plane bx-xs me-1"></i>Submit Invoice</span>
                    </button>
                    <div class="d-flex justify-content-between mb-2">
                        <label for="payment-terms" class="mb-0">Send Notification</label>
                        <label class="switch switch-primary me-0">
                            <input type="checkbox" class="switch-input" id="payment-terms" checked="" />
                            <span class="switch-toggle-slider">
                                <span class="switch-on">
                                    <i class="bx bx-check"></i>
                                </span>
                                <span class="switch-off">
                                    <i class="bx bx-x"></i>
                                </span>
                            </span>
                            <span class="switch-label"></span>
                        </label>
                    </div>
                </div>
            </div>

        </div>
        <!-- /Invoice Actions -->
    </div>

    <!-- Offcanvas -->

    <!-- /Offcanvas -->
@endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    {{-- <script src="{{ asset('storage/assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script> --}}
    <script src="{{ asset('storage/assets/vendor/libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/js/offcanvas-send-invoice.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-invoice-add.js') }}"></script>

    <script>
        $('.course_id_details').on('change', function(e) {
            // Do something
            var selectedOption = $(this).find(":selected");
            var dataValue = selectedOption.data("price");
            var id = selectedOption.data("count");
            $('#cost' + $id).val(dataValue);
            $('#price' + $id).html(dataValue);
        });
    </script>

    <script>
        $(function() {
            'use strict';

            $('.students_form').on('submit', function(e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })

            $('.repeater-wrapper-delete').on('click', function(e) {
                $(this).parents('.repeater-wrapper').remove();
            })

        });
    </script>

    {{--
    <script>
        $(document).ready(function() {
            $('.basic-multiple').select2();
        });
    </script>

    <script>
        $('#selectParent').on('change', function(e) {
            // Do something

              var value = event.target.value;
              var value = event.target.value;
              console.log(value);
            const options = e.target.options;
            const selectedOptions = [];
            const selectedValues = [];

            for (let i = 0; i < options.length; i++) {
                if (options[i].selected) {
                    selectedOptions.push(options[i]);
                    selectedValues.push(options[i].value);
                }
            }

            // console.log(selectedOptions);
            // console.log(selectedValues);


            var url = ("{{ url('management/get-member-courses-by-parent') }}");
            // console.log(val)
            $('#MemberCoursesInvoice').val(0);
            $('#selectMemberCourses').empty();
            $.ajax({
                url: url,
                type: 'post',
                data: {
                    student_id: selectedValues,
                    _token: "{{ csrf_token() }}",
                },
                success: function(data) {
                    $('#currency').empty();
                    data.data.forEach((item) => {
                        // console.log(item);
                        $('#selectMemberCourses').append(
                            `<option value="${ item.id }">${ item.name}</option>`);
                    });
                    $('#currency').append(data.currency);

                }



            });


        });
    </script>

    <script>
        $('#selectMemberCourses').on('change', function(e) {
            // Do something
            console.log('yes member course selected ');
            //   var value = event.target.value;
            //   console.log(value);
            const options = e.target.options;
            const selectedOptions = [];
            const selectedValues = [];

            for (let i = 0; i < options.length; i++) {
                if (options[i].selected) {
                    selectedOptions.push(options[i]);
                    selectedValues.push(options[i].value);
                }
            }

            console.log(selectedOptions);
            console.log(selectedValues);


            var url = ("{{ url('management/calculate-member-courses-total-price') }}");
            // console.log(val)
            $('#MemberCoursesInvoice').val(0);
            $.ajax({
                url: url,
                type: 'post',
                data: {
                    member_courses_id: selectedValues,
                    _token: "{{ csrf_token() }}",
                },
                success: function(data) {
                    console.log('data = ' + data);
                    $('#MemberCoursesInvoice').val(data);
                    //   $('#MemberCoursesInvoice').empty();
                    //     data.forEach((item)=> {
                    //
                    //     $('#MemberCoursesInvoice').append(`<option value="${ item.id }">${ item.name}</option>`);
                    //   });

                }



            });


        });
    </script>

    {{-- <script src="{{ asset('storage/assets/js/offcanvas-send-invoice.js') }}"></script> --}}
@endsection
