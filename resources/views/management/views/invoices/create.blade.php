@php
    use App\Models\Country;
    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
<blade
    section|(%26%2339%3Btitle%26%2339%3B%2C%20__(%26%2339%3Bdashboard.%26%2339%3B.%24resource%5B%26%2339%3Btitle%26%2339%3B%5D))%0D />
@section('styles')

{{-- <link href="{{asset('storage/admin/src/plugins/css/light/loaders/custom-loader.css') }}"
rel="stylesheet" type="text/css">
<link href="{{ asset('storage/admin/src/plugins/css/dark/loaders/custom-loader.css') }}"
    rel="stylesheet" type="text/css"> --}}
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/app-invoice.css') }}" />
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />



@endsection
@section('content')
{{-- <div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
@include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                {{ Form::open(array('route'=>[$resource['route']. '.store'],'files'=>false, 'class' => 'students_form')) }}
<div class="box-body">
    <blade
        include|(%26%2339%3Bmanagement.views.%26%2339%3B%20.%24resource%5B%26%2339%3Bview%26%2339%3B%5D.%20%26%2339%3B.form%26%2339%3B)%0D />
</div>
<div class="col-12">
    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
</div>
{!!Form::close()!!}
</div>
</div>
</div>
</div> --}}

<div class="row invoice-add">
    <!-- Invoice Add-->
    <div class="col-lg-9 col-12 mb-lg-0 mb-4">
        <div class="card invoice-preview-card">
            <div class="card-body">
                <div class="row p-sm-3 p-0">
                    <div class="col-md-6 mb-md-0 mb-4">
                        <div class="d-flex svg-illustration mb-4 gap-2">
                            <span class="app-brand-logo demo">
                                <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <defs>
                                        <path
                                            d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z"
                                            id="path-1"></path>
                                        <path
                                            d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z"
                                            id="path-3"></path>
                                        <path
                                            d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z"
                                            id="path-4"></path>
                                        <path
                                            d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z"
                                            id="path-5"></path>
                                    </defs>
                                    <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                                            <g id="Icon" transform="translate(27.000000, 15.000000)">
                                                <g id="Mask" transform="translate(0.000000, 8.000000)">
                                                    <mask id="mask-2" fill="white">
                                                        <use xlink:href="#path-1"></use>
                                                    </mask>
                                                    <use fill="#696cff" xlink:href="#path-1"></use>
                                                    <g id="Path-3" mask="url(#mask-2)">
                                                        <use fill="#696cff" xlink:href="#path-3"></use>
                                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3">
                                                        </use>
                                                    </g>
                                                    <g id="Path-4" mask="url(#mask-2)">
                                                        <use fill="#696cff" xlink:href="#path-4"></use>
                                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4">
                                                        </use>
                                                    </g>
                                                </g>
                                                <g id="Triangle"
                                                    transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                                                    <use fill="#696cff" xlink:href="#path-5"></use>
                                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </span>
                            <span class="app-brand-text demo text-body fw-bolder">CO-Name</span>
                        </div>
                        <p class="mb-1">Office 149, 450 South Brand Brooklyn</p>
                        <p class="mb-1">San Diego County, CA 91905, USA</p>
                        <p class="mb-0">+1 (123) 456 7891, +44 (876) 543 2198</p>
                    </div>
                    <div class="col-md-6">
                        <dl class="row mb-2">
                            <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                                <span class="h4 text-capitalize mb-0 text-nowrap">Invoice #</span>
                            </dt>
                            <dd class="col-sm-6 d-flex justify-content-md-end">
                                <div class="w-px-150">
                                    <input type="text" class="form-control" disabled placeholder="SR15874" value="SR15874"
                                        id="invoiceId" />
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
                                            <option selected disabled>Select Course</option>
                                            <option value="App Design">Arabic Language Course</option>
                                            <option value="App Customization">Quran Memorization Course</option>
                                        </select>
                                        <textarea class="form-control" rows="2"
                                            placeholder="Item Information"></textarea>
                                    </div>
                                    <div class="col-md-3 col-12 mb-md-0 mb-3">
                                        <p class="mb-2 repeater-title">Cost</p>
                                        <input type="number" class="form-control invoice-item-price mb-2"
                                            placeholder="00" min="12" />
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

                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label for="note" class="form-label fw-semibold">Note:</label>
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
                <button class="btn btn-primary d-grid w-100 mb-3" data-bs-toggle="offcanvas"
                    data-bs-target="#sendInvoiceOffcanvas">
                    <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                            class="bx bx-paper-plane bx-xs me-1"></i>Send Invoice</span>
                </button>
                <a href="./app-invoice-preview.html" class="btn btn-label-secondary d-grid w-100 mb-3">Preview</a>
                <button type="button" class="btn btn-label-secondary d-grid w-100">Save</button>
            </div>
        </div>
    </div>
    <!-- /Invoice Actions -->
</div>


@endsection

@section('scripts')
<script>
    $(function () {
        'use strict';

        $('.students_form').on('submit', function (e) {
            $('.sbmit_btn').html(
                `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
        })

    });

</script>


<script>
    $(document).ready(function () {
        $('.basic-multiple').select2();
    });

</script>

<script>
    $('#selectParent').on('change', function (e) {
        // Do something
        console.log('yes selected ');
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
            success: function (data) {
                $('#currency').empty();
                data.data.forEach((item) => {
                    console.log(item);
                    $('#selectMemberCourses').append(
                        `<option value="${ item.id }">${ item.name}</option>`);
                });
                $('#currency').append(data.currency);

            }



        });


    });

</script>

<script>
    $('#selectMemberCourses').on('change', function (e) {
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
            success: function (data) {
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
<script src="{{ asset('storage/assets/js/offcanvas-send-invoice.js') }}"></script>
<script src="{{ asset('storage/assets/js/app-invoice-add.js') }}"></script>
<script src="{{ asset('storageassets/vendor/libs/flatpickr/flatpickr.js') }}"></script>

@endsection
