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
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@permission('add-invoice')

    @section('content')
        <form action="{{ route('management.invoices.store') }}" method="POST">
            <div class="row invoice-add">
                @csrf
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
                                            <span class="h4 text-capitalize mb-0 text-nowrap">Invoice #</span>
                                        </dt>
                                        <dd class="col-sm-6 d-flex justify-content-md-end">
                                            <div class="w-px-150">
                                                @php
                                                    $prfix = substr(system_details()->company_name, 0, 2);
                                                    $serialNumber = $prfix . random_int(10000, 99999);
                                                    while (Invoice::where('serial', $serialNumber)->exists()) {
                                                        $serialNumber = $prfix . random_int(10000, 99999);
                                                    }
                                                @endphp
                                                <input type="text" readonly name="serial" class="form-control"
                                                    placeholder="3905" value="{{ $serialNumber }}" id="invoiceId" />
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
                                                <td>{{ $student->currency }} <span class="totalPrice">0</span></td>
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
                                <div class="mb-3" data-repeater-list="group-a">
                                    <div class="repeater-wrapper pt-0 pt-md-4" data-repeater-item>
                                        <div class="d-flex border rounded position-relative pe-0">
                                            <div class="row w-100 m-0 p-3">
                                                <div class="col-md-4 col-12 mb-md-0 mb-3 ps-md-0">
                                                    <p class="mb-2 repeater-title">Item</p>
                                                    <select class="form-select item-details mb-2" multiple
                                                        name="member_course_id[]" id="select2_course_select">
                                                        @foreach ($member_courses as $member_course)
                                                            <option data-price="{{ $member_course->price }}" selected
                                                                value="{{ $member_course->id }}"
                                                                data-price='{{ $member_course->price }}'>
                                                                {{ course_name($member_course->course_id) }}
                                                                ({{ student_name($member_course->family_member_id) }})
                                                                ({{ $member_course->price }} {{ $student->currency }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Cost</p>
                                                    <input type="number" name="price"
                                                        class="form-control invoice-item-price mb-2"
                                                        @if ($student->course_type != '0') readonly @endif />
                                                    {{-- <div>
                                                        <span>Discount:</span>
                                                        <span class="discount me-2">0%</span>
                                                        <span class="tax-1 me-2" data-bs-toggle="tooltip"
                                                            data-bs-placement="top" title="Tax 1">0%</span>
                                                        <span class="tax-2" data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Tax 2">0%</span>
                                                    </div> --}}
                                                </div>

                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Fees</p>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="paymentFees" name="fees" step="0.01"
                                                            class="form-control" placeholder="00" aria-label="Username"
                                                            value="0" min="0" aria-describedby="basic-addon1">
                                                        <span class="input-group-text" id="basic-addon1">%</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Additional</p>
                                                    <input type="number" id="addFees" name="additional" step="0.01"
                                                        class="form-control invoice-item-qty" value="0" />
                                                </div>
                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Disscount</p>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="percentage" name="percentage"
                                                            step="0.01" class="form-control" placeholder="00"
                                                            aria-label="Username" value="0" min="0"
                                                            aria-describedby="basic-addon1">
                                                        <span class="input-group-text" id="basic-addon1">%</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                    <p class="mb-2 repeater-title">Amount</p>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="amount" name="amount" step="0.01"
                                                            class="form-control" placeholder="00" aria-label="Username"
                                                            value="0" min="0" aria-describedby="basic-addon1">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                    {{-- <p class="mb-2 repeater-title">Price</p> --}}
                                    <p class="mb-0"><span class="totalPrice">00</span>
                                        <small>{{ $student->currency }}</small>
                                    </p>
                                </div>
                            </div>

                            <hr class="my-4 mx-n4" />

                            <div class="row py-sm-3">
                                <div class="col-md-6 mb-md-0 mb-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <label for="note" class="form-label fw-medium">Note:</label>
                                        <textarea class="form-control" rows="2" id="note" placeholder="Invoice note"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-end">
                                    <div class="invoice-calculations">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Subtotal:</span>
                                            <span class="fw-medium">{{ $student->currency }} <span class="subTotal"></span>
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Additional:</span>
                                            <span class="fw-medium">{{ $student->currency }} <span
                                                    class="Addes">0.0</span></span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Fees:</span>
                                            <span class="fw-medium"> <span class="feess">00.00</span></span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="w-px-100">Disscount:</span>
                                            <span class="fw-medium"> <span class="percentage">00.00</span></span>
                                        </div>
                                        <hr />
                                        <div class="d-flex justify-content-between">
                                            <span class="w-px-100">Total:</span>
                                            <span class="fw-medium">{{ $student->currency }} <span class="totalPrice"></span>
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
                                    <option value="1">Paypal</option>
                                    <option value="2">Stripe</option>
                                    <option value="3">Credit/Debit Card</option>
                                </select>

                            </div>
                            <button type="submit" class="btn btn-primary d-grid w-100 mb-3">
                                <span class="d-flex align-items-center justify-content-center text-nowrap">
                                    <i class="bx bx-paper-plane bx-xs me-1"></i>Submit Invoice</span>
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
    <script src="{{ asset('storage/assets/js/app-invoice-add.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>


    <script>
        $(function() {
            'use strict';

            $('.students_form').on('submit', function(e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })

            var select2_course_select = $('#select2_course_select');
            select2_course_select.select2({
                tags: true,
                maximumSelectionLength: 1,
                createTag: function(params) {
                    return {
                        id: params.term,
                        text: params.term,
                        newOption: true
                    };
                },
                templateResult: function(data) {
                    var $result = $("<span></span>");

                    $result.text(data.text);

                    if (data.newOption) {
                        $result.append(" <em>(New)</em>");
                    }

                    return $result;
                }
            });

            var totalPrice = 0;
            $('#select2_course_select option:selected').each(function() {
                var dataValue = $(this).data("price");
                totalPrice += dataValue;
            });

            $('.invoice-item-price').val(totalPrice);
            $('.totalPrice,.subTotal').html(totalPrice);

            select2_course_select.on('change', function() {
                totalPrice = 0;
                $('#select2_course_select option:selected').each(function() {
                    var dataValue = $(this).data("price");
                    totalPrice += dataValue;
                });

                $('.invoice-item-price').val('');
                $('.invoice-item-price').val(totalPrice);
                $('.totalPrice').html('');
                $('.totalPrice').html(totalPrice);

                var valueaddi = parseFloat($('#addFees').val());

                var percentage = parseFloat($('#paymentFees').val());

                var oldValueTotal = parseFloat($('.invoice-item-price').val());

                var percenPlus = oldValueTotal + (oldValueTotal * (percentage / 100));

                $('.totalPrice').html();
                $('.totalPrice').html(valueaddi + parseFloat(percenPlus));

                $('.feess').html('(' + percentage + '%)' + parseFloat((oldValueTotal * (percentage /
                    100))));
                $('.Addes').html(valueaddi);
                $('.subTotal').html(oldValueTotal)




            });

            $('#addFees').on('change', function() {
                // Additional Fees
                var inputValue = $(this).val();

                if (inputValue === "") {
                    // Set the input value to "0"
                    $(this).val("0");
                }
                var valueaddi = parseFloat($(this).val());

                var percentage = parseFloat($('#paymentFees').val());

                var oldValueTotal = parseFloat($('.invoice-item-price').val());

                var percenPlus = oldValueTotal + (oldValueTotal * (percentage / 100));

                $('.totalPrice').html();
                $('.totalPrice').html(valueaddi + parseFloat(percenPlus));

                $('.feess').html('(' + percentage + '%)' + parseFloat((oldValueTotal * (percentage /
                    100))));
                $('.Addes').html(valueaddi);

            });
            $('#paymentFees').on('change', function() {
                var inputValue = $(this).val();

                if (inputValue === "") {
                    // Set the input value to "0"
                    $(this).val("0");
                }
                var percentage = parseFloat($(this).val());
                var valueaddi = parseFloat($('#addFees').val());

                var oldValueTotal = parseFloat($('.invoice-item-price').val());

                var percenPlus = oldValueTotal + (oldValueTotal * (percentage / 100));

                $('.totalPrice').html();
                $('.totalPrice').html(valueaddi + parseFloat(percenPlus));

                $('.feess').html('(' + percentage + '%)' + parseFloat((oldValueTotal * (percentage /
                    100))));
                $('.Addes').html(valueaddi);
            });



            $('#percentage, #amount', ).on('change', function() {

                calculateTotal();
            });


            function calculateTotal() {
                // حساب إجمالي الفاتورة بناءً على القيم
                var additionalFees = parseFloat($('#addFees').val()) || 0;
                var feesPercentage = parseFloat($('#paymentFees').val()) || 0;
                var feesValue = (totalPrice * feesPercentage) / 100;

                var subTotal = totalPrice;
                var additional = additionalFees;
                var fees = feesValue;

                var percentage = parseFloat($('#percentage').val()) || 0;
                var totalBeforeDiscount = subTotal + additional + fees;
                // خصم قيمة percentage
                var discountAmount = (totalBeforeDiscount * percentage) / 100;
                var totalAfterDiscount = totalBeforeDiscount - discountAmount;

                // عرض القيم في العناصر المناسبة
                $('.subTotal').text(subTotal.toFixed(2));
                $('.Addes').text(additional.toFixed(2));
                $('.feess').text('(' + feesPercentage + '%) ' + fees.toFixed(2));
                $('.percentage').text('(' + percentage + '%) ' + discountAmount.toFixed(2));
                $('.totalPrice').text(totalAfterDiscount.toFixed(2));
                $('#amount').val(discountAmount);
            }

            calculateTotal();

        });
    </script>
@endsection
