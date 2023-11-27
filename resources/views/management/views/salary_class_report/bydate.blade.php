<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Pending</th>
                    <th>Attended</th>
                    <th>Student Absent</th>
                    <th>Teacher Absent</th>
                    <th>Student Cancel</th>
                    <th>Teacher Cancel</th>
                    <th>Paid</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse ($data as $report)
                    <tr>
                        <td>{{ $counter++ }}</td>
                        <td>
                            {{ $report->teacher_date }}
                        </td>
                        <td>{{ getClassTeacherReport(2, $report->teacher_date, 1, $from_date, $to_date) }}</td>
                        <td>{{ getClassTeacherReport(2, $report->teacher_date, 8, $from_date, $to_date) }}</td>
                        <td>{{ getClassTeacherReport(2, $report->teacher_date, 4, $from_date, $to_date) }}</td>
                        <td>{{ getClassTeacherReport(2, $report->teacher_date, 3, $from_date, $to_date) }}</td>
                        <td>{{ getClassTeacherReport(2, $report->teacher_date, 6, $from_date, $to_date) }}</td>
                        <td>{{ getClassTeacherReport(2, $report->teacher_date, 5, $from_date, $to_date) }}</td>
                        <td>
                            @php 
                                $paid = getPaidTeacherReport (2, $report->teacher_date,$from_date, $to_date); 
                                $totalPaid = $totalPaid+$paid 
                            @endphp
                            {{convertFloatToHours($paid)}} 

                        </td>
                        <td>{{$paid*$teacher->hour_rate .' '.$teacher->currency}}</td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="10">
                            <div class="alert alert-danger">No Data found</div>
                        </td>
                    </tr>
                @endforelse
                <tr>
                    <td colspan="8"></td>
                    <td>{{convertFloatToHours($totalPaid)}}</td>
                    <td>{{$totalPaid*$teacher->hour_rate .' '.$teacher->currency}}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
