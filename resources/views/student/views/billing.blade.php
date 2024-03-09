@extends('student.layouts.app')

@php
    use Carbon\Carbon;
    $Tablecounter = 1;
@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@php
    $is_strip_found = App\Models\Payment_mode::where('payment_method', '2')->first();   
    if (is_null($is_strip_found)) {
        $strip_links = false;
    } else {
        $strip_links = true;
    }
@endphp
@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="card-header">
                <h5>Billing Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>serial no</th>
                                <th>Month-Year</th>
                                <th>Due Date</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($total_invoice as $item)
                                <tr>
                                    <td>{{ $Tablecounter++ }}</td>
                                    <td> {{ $item->serial }} </td>
                                    <td> {{ date('d M, o ', strtotime($item->created_at)) }} </td>
                                    <td>{{ date('d M, o ', strtotime($item->due_date)) }}</td>
                                    <td>
                                        @if (!is_null($item->member_course_id))
                                            @php
                                                $courses = App\Models\MemberCourse::select('id', 'serial')
                                                    ->whereIn('id', $item->member_course_id)
                                                    ->get();
                                            @endphp
                                            @foreach ($courses as $course)
                                                <a class="badge bg-label-info d-block mb-1"
                                                    href="{{ route('student.course_details', $course->id) }}">{{ $course->serial }}</a>
                                            @endforeach
                                        @else
                                            @if (!is_null($item->group_id))
                                                <div class="badge bg-label-info">Group</div>
                                            @else
                                                <div class="badge bg-label-warning">--</div>
                                            @endif
                                        @endif
                                        @php
                                            $counter = 0;
                                            $totalPrice =
                                                $item->price * (1 - $item->discount) * (1 + $item->fees) +
                                                $item->additional;
                                            foreach ($item->manual_invoices as $invoice) {
                                                $counter += 1;
                                                $totalPrice +=
                                                    $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) +
                                                    $invoice->additional;
                                            }
                                        @endphp
                                        @if (count($item->manual_invoices)>0)
                                            +{{ count($item->manual_invoices) }} items
                                        @endif
                                    </td>
                                    <td> {{ $totalPrice . ' ' . $item->currency }} </td>
                                    <td>
                                        {!! $item->status == '1'
                                            ? '<span class="badge bg-success">Paid</span>'
                                            : '<span
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                class="badge bg-danger">UnPaid</span>' !!}
                                    </td>
                                    <td>
                                        @if ($item->status == '1')
                                            <div class="dropdown">
                                                <button class="btn btn-label-primary rounded-pill dropdown-toggle"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Pay Now
                                                </button>
                                                <ul class="dropdown-menu">

                                                    <li>
                                                        @if($strip_links)
                                                        <a class="dropdown-item"
                                                            href="{{ route('student.pay_strip_invoices', base64_encode($item->serial)) }}"><i
                                                                class="fa-regular fa-credit-card me-1"></i>
                                                            Using Card</a></li>
                                                            @endif
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('student.pay_invoices', base64_encode($item->serial)) }}"><i
                                                                class="fa-brands fa-paypal me-3"></i>Using
                                                            Paypal</a></li>

                                                </ul>
                                            </div>
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
            <!--/ Hoverable Table rows -->
        </div>
    </div>
@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script>
        $(function() {

            $('.basicFlatpickr').flatpickr({})
        })
    </script>
@endsection
