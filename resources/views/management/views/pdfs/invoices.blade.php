@php
    use App\Models\Country;
    use App\Models\Invoice;
    $system_details = system_details();

@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/core.css') }}" />
    <style>
        .cord .td {
            border: 1px solid #cbcbcb;
            padding: 10px;
        }
    </style>
</head>

<body>

    <div class="col-12">
        <div class="invoice-preview">
            <div class="row">
                <!-- Invoice -->
                <div class="col-12 mb-md-0 mb-4">
                    <div class="card invoice-preview-card">
                        <div class="card-body mb-4">
                            <table class="w-100">
                                <tr>
                                    <td style="width: 25%;">
                                        <div class="d-flex svg-illustration mb-3 gap-2">
                                            <span class="app-brand-logo demo">
                                                <img src="{{ asset('storage/' . $system_details->logo) }}"
                                                    width="40px" alt="">
                                            </span>
                                            <span
                                                class="h4 app-brand-text demo text-body fw-bold">{{ $system_details->company_name }}</span>
                                        </div>
                                        <p class="mb-1">{{ $system_details->address }}</p>
                                        <p class="mb-1">{{ $system_details->city }} , {{ $system_details->country }}
                                        </p>
                                        <p class="mb-0">{{ $system_details->phone }} , {{ $system_details->whatsapp }}
                                        </p>
                                    </td>
                                    <td style="width: 50%;"></td>
                                    <td style="width: 25%;" class="align-end">
                                        <h4>Invoice #{{ $data->serial }}</h4>
                                        <div class="mb-2">
                                            <span class="me-1">Date :</span>
                                            <span class="fw-medium">{{ $data->due_date }}</span>
                                        </div>
                                        <div>
                                            <span class="me-1">Date Due:</span>
                                            <span class="fw-medium">{{ $data->due_date }}</span>
                                            <p class="mb-0">{!! $data->status_value !!}</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <hr class="my-0" />
                        <div class="card-body">
                            <div class="p-sm-3 p-0">
                                <table class="w-100">
                                    <tr>
                                        <td style="width: 50%;" class="mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                                            <h6 class="pb-2">Invoice To:</h6>
                                            <p class="mb-1">{{ $data->parent->first_name }}
                                                {{ $data->parent->last_name }}</p>
                                            <p class="mb-1">
                                                {{ full_address($data->parent->city, $data->parent->country) }}</p>
                                            <p class="mb-1">{{ $data->parent->phone }}</p>
                                            <p class="mb-1">{{ $data->parent->email }}</p>
                                        </td>
                                        <td style="width: 50%;">
                                            <table class="w-100">
                                                <tbody>
                                                    <tr><td class="h6 pb-2">Bill To:</td></tr>
                                                    <tr>
                                                        <td class="pe-3">Total Due:</td>
                                                        <td>{{ $data->currency }}
                                                            @php
                                                                $persinta = $data->price * ($data->fees / 100);
                                                                echo $totalPrice = $data->price + $persinta + $data->additional;
                                                            @endphp
                                                        </td>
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
                                        </td>
                                    </tr>
                                </table>

                            </div>
                        </div>
                        <hr/>

                        <div class="">
                            <table class="w-100 cord">
                                <thead>
                                    <tr>
                                        <th class="td">Course/s</th>
                                        <th class="td">Qty</th>
                                        <th class="td">Cost</th>
                                        <th class="td">Fees</th>
                                        <th class="td">Additional</th>
                                        <th class="td">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td" style="width:25%">
                                            @php
                                                $courses = App\Models\MemberCourse::select('id', 'serial')
                                                    ->whereIn('id', $data->member_course_id)
                                                    ->get();
                                            @endphp
                                            @foreach ($courses as $course)
                                                <a class="badge bg-label-info d-block mb-2"
                                                    href="{{ route('management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                            @endforeach
                                        </td>
                                        <td class="td" style="width:10%">1</td>
                                        <td class="td" style="width:15%">{{ $data->price }}</td>
                                        <td class="td" style="width:15%">{{ $persinta = $data->price * ($data->fees / 100) . ' (' . $data->fees . ' %)' }}
                                        </td>
                                        <td class="td" style="width:15%">{{ $data->additional }}</td>
                                        <td class="td" style="width:20%">{{ $totalPrice }}</td>
                                    </tr>
                                    <tr class="" style="margin-top:10px ">
                                        <td colspan="4" class="align-top ">
                                            <p class="mb-2">
                                                <span class="me-1 fw-medium">Note:</span>
                                                <span>{{ $data->note ?? '--' }}</span>
                                            </p>
                                        </td>
                                        <td class="text-end ">
                                            <p class="mb-2">Subtotal:</p>
                                            <p class="mb-2">Additional:</p>
                                            <p class="mb-2">Fees:</p>
                                            <p class="mb-0">Total:</p>
                                        </td>
                                        <td class="">
                                            <p class="fw-medium mb-2">{{ $data->currency }} {{ $data->price }}</p>
                                            <p class="fw-medium mb-2">{{ $data->currency }} {{ $data->additional }}
                                            </p>
                                            <p class="fw-medium mb-2">{{ $data->currency }} {{ $persinta }}</p>
                                            <p class="fw-medium mb-0">{{ $data->currency }} {{ $data->price+($data->price * ($data->fees / 100))+$data->additional }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-body border-top" style="margin-top:10px ">
                            <div class="row">
                                <div class="col-12 text-center">
                                    {{-- <span class="fw-medium">Note:</span> --}}
                                    <span>Thank you for your trust in us and our business</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Invoice -->
            </div>
        </div>
    </div>

</body>

</html>
