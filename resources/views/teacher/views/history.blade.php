@extends('teacher.layouts.app')

@section('styles')
@endsection

@section('content')
    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">Course details</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th class="text-nowrap">Class Date & Time</th>
                        <th class="text-nowrap">Student Name</th>
                        <th class="text-nowrap">Teacher Name</th>
                        <th class="text-nowrap">Course Name</th>
                        <th class="text-nowrap">Class Summary</th>
                        <th>Homework</th>
                        <th>Note</th>
                        <th>Files</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ date('M, d o ', strtotime($item->teacher_date)) }}
                                <p>
                                    {{ date('g:i A', strtotime($item->teacher_time)) }}
                                </p>
                            </td>
                            <td>{{ student_name($item->student_id) }}</td>
                            @php
                                $user = Auth::guard('teacher')->user();
                            @endphp
                            <td>{{ teacher_name($item->teacher_id) != $user->first_name . " " . $user->last_name ? 'Another Teacher' : teacher_name($item->teacher_id) }}</td>
                            <td>{{ course_name($item->active_course_id) }}<p><small>Duration
                                        ({{ $item->duration }})
                                        m</small></p>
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
                                               href="{{ asset('storage/' . $file) }}"
                                               target="_blank">File ({{ ++$key }})</a>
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
                            <td><span data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->
@endsection
@section('scripts')
    <script>
@endsection
