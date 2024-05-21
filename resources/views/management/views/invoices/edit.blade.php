@php
    use App\Models\Country;
    use App\Models\Invoice;
    use App\Models\MemberCourse;
    use App\Models\Payment_mode;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $system_details = system_details();
    $total_price = 0;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-invoice.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@permission('edit-invoice')

    @section('content')
        <form action="{{ route('management.invoices.update', $item->id) }}" method="POST">
            <div class="row invoice-add">
                @csrf
                @method('PUT')
                <!-- Invoice Add-->
                <div class="col-lg-9 col-12 mb-lg-0 mb-4">
                    <div class="card invoice-preview-card">
                        <div class="card-body">
                            <div class="row p-sm-3 p-0">
                                <div class="col-md-6 mb-md-0 mb-4">
                                    <div class="d-flex svg-illustration mb-4 gap-2">
                                        <span class="app-brand-logo demo">
                                            <img src="{{ asset('storage/' . $system_details->logo) }}" width="40px"
                                                alt="">
                                        </span>
                                        <span
                                            class="app-brand-text demo text-body text-capitalize fw-bold">{{ $system_details->company_name }}</span>
                                    </div>
                                    <p class="mb-1">{{ $system_details->address }}</p>
                                    <p class="mb-1">{{ $system_details->city }} , {{ $system_details->country }}</p>
                                    <p class="mb-0">{{ $system_details->phone }} , {{ $system_details->whatsapp }} </p>
                                </div>
                                <div class="col-md-6">
                                    <dl class="row mb-2">
                                        <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                            <span class="h4 text-capitalize mb-0 text-nowrap">Invoice # </span>
                                        </dt>
                                        <dd class="col-sm-6 d-flex justify-content-md-end">
                                            <div class="w-px-150">
                                                <h4>{{ $item->serial }}</h4>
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
                                    <p class="mb-1">{{ $student->first_name }} {{ $student->last_name }}</p>
                                    <p class="mb-1">{{ full_address($student->city, $student->country) }}</p>
                                    <p class="mb-1">{{ $student->phone }}</p>
                                    <p class="mb-0">{{ $student->email }}</p>
                                    <input type="hidden" name="parent_id" value="{{ $student->id }}">
                                </div>
                                <div class="col-md-6 col-sm-7">
                                    <h6 class="pb-2">Bill To:</h6>
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td class="pe-3">Total Due:</td>
                                                <td>{{ $student->currency }} <span class="total_totalPrice">0</span></td>
                                            </tr>
                                            <tr>
                                                <td class="pe-3">Company name:</td>
                                                <td>{{ $system_details->company_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="pe-3">Country:</td>
                                                <td>{{ $system_details->country }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <hr class="mx-n4" />

                            <div class="source-item py-sm-3">
                                <div class="mb-3">
                                    <div class="repeater-wrapper pt-0 pt-md-4">
                                        <div class="d-flex border rounded position-relative pe-0">
                                            <div class="row w-100 m-0 p-3">
                                                <div class="col-md-4 col-12 mb-md-0 mb-3 ps-md-0">
                                                    <p class="mb-2 repeater-title">Item</p>
                                                    <select class="form-select mb-2" multiple name="member_course_id[]"
                                                        id="select2_course_select">
                                                        @foreach ($member_courses as $member_course)
                                                            <option data-price="{{ $member_course->price }}" selected
                                                                value="{{ $member_course->id }}"
                                                                data-price='{{ $member_course->price }}'>
                                                                {{ course_name($member_course->course_id) }}
                                                                ({{ student_name($member_course->family_member_id) }})
                                                                ({{ $member_course->price }} {{ $student->currency }})
                                                            </option>
                                                        @endforeach
                                                        @foreach($all_invoices as $all_invoice )
                                                                <option data-price="{{ $all_invoice->price }}"
                                                                        value="{{ $all_invoice->id }}"
                                                                      >
                                                                    {{ course_name($all_invoice->course_id) }}
                                                                    ({{ student_name($all_invoice->family_member_id) }})
                                                                    ({{ $all_invoice->price }} {{ $student->currency }})
                                                                </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Cost</p>
                                                    <input type="number" name="price"
                                                        class="form-control course-invoice-item-price"
                                                        id="course-invoice-item-price" readonly />
                                                </div>
                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Discount</p>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="course-invoice-item-discount" name="discount"
                                                            step="0.01" class="form-control" placeholder="00"
                                                            value="{{ $discount * 100 }}" min="0" max="100"
                                                            aria-describedby="basic-addon1">
                                                        <span class="input-group-text" id="basic-addon1">%</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Fees</p>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="course-invoice-item-fees" name="fees"
                                                            step="0.01" class="form-control" placeholder="00"
                                                            value="{{ $fees * 100 }}" min="0" max="100"
                                                            aria-describedby="basic-addon1">
                                                        <span class="input-group-text" id="basic-addon1">%</span>
                                                    </div>
                                                </div>

                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Additional</p>
                                                    <input type="number" id="course-invoice-item-additional"
                                                        name="additional" step="0.01" class="form-control"
                                                        value="{{ $additional }}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="mx-n4" />
                            {{-- <span class="app-brand-text demo text-body text-capitalize fw-bold">Custom Invoices</span> --}}
                            <div class="source-item py-sm-3">
                                <div class="mb-3" data-repeater-list="custom_invoices">
                                    @forelse ($item->manual_invoices as $invoice)
                                        <div class="repeater-wrapper pt-0 pt-md-4" data-repeater-item>
                                            <div class="d-flex border rounded position-relative pe-0 custom-invoice-item">
                                                <div class="row w-100 m-0 p-3">
                                                    <input type="text" name="invoice_id" class="form-control"
                                                        value="{{ $invoice->id }}" hidden />
                                                    <div class="col-md-4 col-12 mb-md-0 mb-3 ps-md-0">
                                                        <p class="mb-2 repeater-title">Item</p>
                                                        <input type="text" name="item" class="form-control"
                                                            value="{{ $invoice->member_course_id }}" required />
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Cost</p>
                                                        <input type="number" name="price" value="{{ $invoice->price }}"
                                                            class="form-control custom-invoice-item-price" required />
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Discount</p>
                                                        <div class="input-group mb-3">
                                                            <input type="number" name="discount" step="0.01"
                                                                class="form-control custom-invoice-item-discount"
                                                                placeholder="00" value="{{ $invoice->discount * 100 }}"
                                                                min="0" max="100"
                                                                aria-describedby="basic-addon1">
                                                            <span class="input-group-text" id="basic-addon1">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Fees</p>
                                                        <div class="input-group mb-3">
                                                            <input type="number" name="fee" step="0.01"
                                                                class="form-control custom-invoice-item-fees" placeholder="00"
                                                                value="{{ $invoice->fees * 100 }}" min="0"
                                                                max="100" aria-describedby="basic-addon1">
                                                            <span class="input-group-text" id="basic-addon1">%</span>
                                                        </div>
                                                    </div>


                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Additional</p>
                                                        <input type="number" name="additional" step="0.01"
                                                            class="form-control custom-invoice-item-additional"
                                                            value="{{ $invoice->additional }}" />
                                                    </div>
                                                </div>
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                                                    <i class="bx bx-x fs-4 text-muted cursor-pointer" data-repeater-delete></i>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="repeater-wrapper pt-0 pt-md-4" data-repeater-item>
                                            <div class="d-flex border rounded position-relative pe-0 custom-invoice-item">
                                                <div class="row w-100 m-0 p-3">
                                                    <div class="col-md-4 col-12 mb-md-0 mb-3 ps-md-0">
                                                        <p class="mb-2 repeater-title">Item</p>
                                                        <input type="text" name="item" class="form-control" required />
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Cost</p>
                                                        <input type="number" name="price"
                                                            class="form-control custom-invoice-item-price" required />
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Discount</p>
                                                        <div class="input-group mb-3">
                                                            <input type="number" name="discount" step="0.01"
                                                                class="form-control custom-invoice-item-discount"
                                                                placeholder="00" value="0" min="0"
                                                                max="100" aria-describedby="basic-addon1">
                                                            <span class="input-group-text" id="basic-addon1">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Fees</p>
                                                        <div class="input-group mb-3">
                                                            <input type="number" name="fee" step="0.01"
                                                                class="form-control custom-invoice-item-fees" placeholder="00"
                                                                value="0" min="0" max="100"
                                                                aria-describedby="basic-addon1">
                                                            <span class="input-group-text" id="basic-addon1">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                        <p class="mb-2 repeater-title">Additional</p>
                                                        <input type="number" name="additional" step="0.01"
                                                            class="form-control custom-invoice-item-additional"
                                                            value="0" />
                                                    </div>

                                                    {{-- <div class="col-md-1 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Amount</p>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="amount" name="amount" step="0.01"
                                                            class="form-control" placeholder="00" value="0"
                                                            min="0" aria-describedby="basic-addon1">
                                                    </div>
                                                </div> --}}

                                                </div>
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                                                    <i class="bx bx-x fs-4 text-muted cursor-pointer" data-repeater-delete></i>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="col-md-2 col-12 mb-3">
                                    <p class="mb-0">
                                        <span id="custom-total-price">0</span>
                                        <small>{{ $student->currency }}</small>
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="button" id="add-item" class="btn btn-primary"
                                            data-repeater-create>Add Item</button>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 mx-n4" />

                            <div class="row py-sm-3">
                                <div class="col-md-6 mb-md-0 mb-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <label for="note" class="form-label fw-medium">Note:</label>
                                        <textarea class="form-control" rows="2" id="note" placeholder="Invoice note">{{ $item->note }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-end">
                                    <div class="invoice-calculations">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Net Price:</span>
                                            <span class="net-price"></span>
                                            <span class="fw-medium">{{ $student->currency }}
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Additional:</span>
                                            <span class="adds">0.0</span> <span
                                                class="fw-medium">{{ $student->currency }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Fees:</span>
                                            <span class="fw-medium"> <span class="fees">00.00</span></span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Discount:</span>
                                            <span class="fw-medium"> <span class="discounts">00.00</span></span>
                                        </div>
                                        <hr />
                                        <div class="d-flex justify-content-between">
                                            <span class="w-px-100">Total:</span>
                                            <span class="fw-medium">{{ $student->currency }} <span
                                                    class="total_totalPrice"></span>
                                            </span>
                                        </div>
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
                                <select class="form-select mb-4" name="paymentMethod">
                                    @foreach(Payment_mode::select('id', 'name')->get() as $payment_method)
                                        <option value="{{$payment_method->id}}" @if($payment_method->id == $item->gateway) selected @endif>{{$payment_method->name}}</option>
                                    @endforeach
                                </select>

                            </div>
                            <button type="submit" class="btn btn-primary d-grid w-100 mb-3">
                                <span class="d-flex align-items-center justify-content-center text-nowrap">
                                    <i class='bx-xs me-1 bx bx-edit'></i>Submit</span>
                            </button>
                            <div class="d-flex justify-content-between mb-2">
                                <label for="payment-terms" class="mb-0">Send Notification</label>
                                <label class="switch switch-primary me-0">
                                    <input type="checkbox" class="switch-input" value="1" name="sendMessage"
                                        id="payment-terms" checked="" />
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
        </form>

        <!-- Offcanvas -->

        <!-- /Offcanvas -->
    @endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>
    <script src="{{ asset('assets/custom/app-invoice-add.js') }}"></script>

    <script>
        'use strict';

        var select2_course_select = $('#select2_course_select');

        let totalCoursesPrice = 0;
        let totalCoursesFees = 0;
        let totalCoursesDiscount = 0;
        let totalCoursesAdd = 0;

        let totalCustomPrice = 0;
        let totalCustomFees = 0;
        let totalCustomDiscount = 0;
        let totalCustomAdd = 0;

        let totalPrice = 0;

        function updateValues(totalCoursesPrice, totalCoursesFees, totalCoursesAdditionals, totalCoursesDiscount) {

            // calculate custom items
            let customItems = document.querySelectorAll(".custom-invoice-item");
            let totalDiscountedCustomPrice = 0;

            customItems.forEach((item) => {
                const priceInput = item.querySelector(".custom-invoice-item-price");
                const feesInput = item.querySelector(".custom-invoice-item-fees");
                const additionalInput = item.querySelector(".custom-invoice-item-additional");
                const discountInput = item.querySelector(".custom-invoice-item-discount");

                const price = parseFloat(priceInput.value) || 0;
                const fees = parseFloat(feesInput.value) || 0;
                const additional = parseFloat(additionalInput.value) || 0;
                const discount = parseFloat(discountInput.value) || 0;

                // Calculate the total for each item
                const itemTotal = price * (1 + fees / 100) * (1 - discount / 100) + additional;

                // Add the individual item total to the corresponding total variables
                totalCustomPrice += price;
                totalCustomFees += fees;
                totalCustomAdd += additional;
                totalCustomDiscount += discount;

                // Add the discounted item total to the grand total
                totalDiscountedCustomPrice += itemTotal;
            });

            document.getElementById("custom-total-price").textContent = totalDiscountedCustomPrice.toFixed(2);

            // Calculate total price
            totalPrice = totalDiscountedCustomPrice + (totalCoursesPrice * (1 + totalCoursesFees / 100) * (1 -
                    totalCoursesDiscount / 100)) +
                parseFloat(totalCoursesAdditionals);

            $('.total_totalPrice').html('');
            $('.total_totalPrice').html(totalPrice);

            // Select all elements with the class "total_totalPrice"
            var totalPriceElements = document.querySelectorAll(".total_totalPrice");

            totalPriceElements.forEach(function(element) {
                element.textContent = totalPrice.toFixed(2);
            });

        }

        function calculateTotal() {
            totalCoursesPrice = 0;
            totalCoursesFees = 0;
            totalCoursesDiscount = 0;
            totalCoursesAdd = 0;

            totalCustomPrice = 0;
            totalCustomFees = 0;
            totalCustomDiscount = 0;
            totalCustomAdd = 0;

            totalPrice = 0

            $('#select2_course_select option:selected').each(function() {
                var dataValue = $(this).data("price");
                totalCoursesPrice += dataValue;
            });

            totalCoursesFees = document.getElementById("course-invoice-item-fees").value; // courses fees
            totalCoursesDiscount = document.getElementById("course-invoice-item-discount").value; // courses discount
            totalCoursesAdd = document.getElementById("course-invoice-item-additional").value; // courses additional

            updateValues(totalCoursesPrice, totalCoursesFees, totalCoursesAdd, totalCoursesDiscount);
        }

        // Attach a "change" event listener to each input element
        function attachChangeEventListeners() {
            const customPriceInputs = document.querySelectorAll(
                ".custom-invoice-item-price"
            );
            const customFeesInputs = document.querySelectorAll(
                ".custom-invoice-item-fees"
            );
            const customAddInputs = document.querySelectorAll(
                ".custom-invoice-item-additional"
            );
            const customDiscountInputs = document.querySelectorAll(
                ".custom-invoice-item-discount"
            );

            customPriceInputs.forEach((input) => {
                input.addEventListener("change", function() {
                    calculateTotal();
                    $('.course-invoice-item-price').val('');
                    $('.course-invoice-item-price').val(totalCoursesPrice);
                    $('.net-price').html('');
                    $('.net-price').html(parseFloat(totalCustomPrice) + parseFloat(totalCoursesPrice));
                });

            });
            customFeesInputs.forEach((input) => {
                input.addEventListener("change", function() {
                    calculateTotal();
                    $('.fees').html('(' + parseFloat(totalCoursesFees) + '%)' + '(' + parseFloat(
                            totalCustomFees) +
                        '%)');
                });
            });
            customAddInputs.forEach((input) => {
                input.addEventListener("change", function() {
                    calculateTotal();
                    $('.adds').html(parseFloat(totalCustomAdd) + parseFloat(totalCoursesAdd));
                });
            });
            customDiscountInputs.forEach((input) => {
                input.addEventListener("change", function() {
                    calculateTotal();
                    $('.discounts').html('(' + parseFloat(totalCoursesDiscount) + '%)' + '(' + parseFloat(
                        totalCustomDiscount) + '%)');
                });

            });
        }

        select2_course_select.on('change', function() {
            calculateTotal();
            $('.course-invoice-item-price').val('');
            $('.course-invoice-item-price').val(totalCoursesPrice);
            $('.net-price').html('');
            $('.net-price').html(parseFloat(totalCustomPrice) + parseFloat(totalCoursesPrice));
        });

        $('#course-invoice-item-fees').on('change', function() {
            calculateTotal();
            $('.fees').html('(' + totalCoursesFees + '%)' + '(' + totalCustomFees + '%)');
        });

        $('#course-invoice-item-additional').on('change', function() {
            calculateTotal();
            $('.adds').html(parseFloat(totalCustomAdd) + parseFloat(totalCoursesAdd));
        });

        $('#course-invoice-item-discount').on('change', function() {
            calculateTotal();
            $('.discounts').html('(' + totalCoursesDiscount + '%)' + '(' + totalCustomDiscount + '%)');
        });

        $('.students_form').on('submit', function(e) {
            $('.sbmit_btn').html(
                `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
            );
        })

        select2_course_select.select2({});

        calculateTotal();
        $('.net-price').html('');
        $('.net-price').html(parseFloat(totalCustomPrice) + parseFloat(totalCoursesPrice));
        $('.course-invoice-item-price').val('');
        $('.course-invoice-item-price').val(totalCoursesPrice);
        $('.fees').html('(' + totalCoursesFees + '%)' + '(' + totalCustomFees + '%)');
        $('.adds').html(parseFloat(totalCustomAdd) + parseFloat(totalCoursesAdd));
        $('.discounts').html('(' + totalCoursesDiscount + '%)' + '(' + totalCustomDiscount + '%)');

        attachChangeEventListeners();
    </script>
@endsection
