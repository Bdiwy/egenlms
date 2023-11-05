@php
    use App\Models\Country;
    use App\Models\Invoice;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $total_price = 0;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-invoice.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
@endsection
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
                                    <svg width="25" viewBox="0 0 25 42" version="1.1"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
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
                                        <g id="g-app-brand" stroke="none" stroke-width="1" fill="none"
                                            fill-rule="evenodd">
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
                                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5">
                                                        </use>
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                                <span class="app-brand-text demo text-body fw-bold">Sneat</span>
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
