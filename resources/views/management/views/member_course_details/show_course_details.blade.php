@section('styles')
@endsection
@extends('management.layouts.app')

@section('content')

    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">Course History</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Class Date & Time <small class="badge bg-primary">Student</small></th>
                            <th>Student Name</th>
                            <th>Teacher Name</th>
                            <th>Course Name</th>
                            <th>Class Summary</th>
                            <th>Homework</th>
                            <th>Note</th>
                            <th>Files</th>

                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ date('M, d o ', strtotime($item->student_date)) }}
                                    <p>
                                        {{ date('g:i A', strtotime($item->student_time)) }}
                                    </p>
                                </td>
                                <td><a href="{{ route('management.members.show', $item->student_id) }}">{{ student_name($item->student_id) }}</a></td>
                                <td>
                                    <a href="{{ route('management.teachers.show', $item->teacher_id) }}">
                                    {{ teacher_name($item->teacher_id) }}
                                    </a>
                                </td>
                                <td>{{ course_name($item->active_course_id) }}<p><small>Duration
                                            ({{ $item->duration }})m</small> </p>
                                </td>
                                <td> {{ $item->summary??'--' }} </td>
                                <td> {{ $item->homework??'--' }} </td>
                                <td>{{ $item->note??'--' }}</td>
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
                                            <a class="" href="{{ asset('storage/' . $file) }}" target="_blank">File
                                                (1)</a>
                                        @endif
                                    @else
                                        --
                                    @endif
                                </td>
                                <td><span data-status="{{ $item->id }}">
                                        {!! getStatusBadge($item->status) !!}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end mt-3"> {{ $data->links() }}</div>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->
@endsection


@section('script')
@endsection
