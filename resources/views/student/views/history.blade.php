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
    <h5 class="card-header ">{{$sname}}'s History</h5>


        <form action="{{ route('student.history_fillter') }}" method="GET">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-4">
                        <label for="form-select">Select Student</label>
                        <select class="form-select col-3" id="filter" name="filter" aria-label="Default select example">
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ request()->has('filter') && request()->filter == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} <!-- Assuming there's a "name" attribute for the student -->
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Class Date & Time</th>

                    <th>Teacher Name</th>
                    <th>Class Summary</th>
                    <th>Homework</th>
                    <th>Note</th>
                    <th>Files</th>

                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($data as $item)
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
                @foreach ($groupsession as $item)
                    <tr>
                        <td>{{date('M, d o ',strtotime($item->student_date))}}
                            <div>
                                {{date('g:i A',strtotime($item->student_time))}}
                            </div>
                            <span data-status="{{$item->id}}">{!! getStatusBadge($item->status) !!}</span>

                        </td>

                        <td>{{teacher_name($item->member_course_session->teacher_id)}}
                            <div></div>

                            {{course_name($item->member_course_session->active_course_id)}}   <span class="badge bg-success">Group</span><p><small>Duration <span class="badge bg-primary">({{$item->duration}} m)</span></small> </p>

                        </td>
                        <td> {{ $item->member_course_session->summary ?? '--' }} </td>
                        <td> {{ $item->member_course_session->homework ?? '--' }} </td>
                        <td>{{ $item->member_course_session->note ?? '--' }}</td>
                        <td>
                            @if (!is_null($item->member_course_session->files))
                                @if ($newfiles = explode(',', $item->member_course_session->files))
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
