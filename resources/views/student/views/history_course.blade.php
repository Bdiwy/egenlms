@extends('student.layouts.app')


@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection



@section('content')
<div class="col-12">
<!-- Hoverable Table rows -->
<div class="card">
    <h5 class="card-header">Course Details</h5>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Class Date & Time</th>
                    {{-- <th>Student Name</th> --}}
                    <th>Teacher Name</th>
                    {{-- <th>Course Name</th> --}}
                    <th>Class Summary</th>
                    <th>Homework</th>
                    <th>Note</th>
                    <th>Files</th>
                    {{-- <th>Status</th> --}}
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($mergedDetails as $item)
                <tr>
                    <td>{{date('M, d o ',strtotime($item->student_date))}}
                        <div>
                            {{date('g:i A',strtotime($item->student_time))}}
                        </div>
                        <span data-status="{{$item->id}}">{!! getStatusBadge($item->status) !!}</span>

                    </td>
                    <td>{{teacher_name($item->teacher_id)}}
                        <div>------------</div>
                       {{course_name($item->active_course_id)}}<p><small>Duration <span class="badge bg-primary">({{$item->duration}} m)</span></small> </p>

                    </td>
                    <td> {{ $item->summary ?? '--' }} </td>
                    <td> {{ $item->homework ?? '--' }} </td>
                    <td>{{ $item->note ?? '--' }}</td>
                    <td>
                        @if (!is_null($item->files))
                            @if ($newfiles = explode(',', $item->files))
                                @php $lastitem = end($newfiles); @endphp
                                @foreach ($newfiles as $key => $file)
                                    <a class="badge mb-1 bg-primary text-white"
                                        href="{{ asset('storage/' . $file) }}" target="_blank">File
                                        ({{ ++$key }})</a>
                                    @if ($lastitem != $file)
                                        <span class="">,</span>
                                    @endif
                                @endforeach
                            @else
                                <a class="" href="{{ asset('storage/homework/' . $file) }}"
                                    target="_blank">File (1)</a>
                            @endif
                        @else
                            --
                        @endif
                    </td>
                  
                </tr>

                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-end mt-3"> {{$data->links()}}</div>
    </div>
</div>
<!--/ Hoverable Table rows -->
</div>

@endsection

@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script>
@endsection
