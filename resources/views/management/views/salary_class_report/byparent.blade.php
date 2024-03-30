<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
            <tr>
                <th>#</th>
                <th>Parent Name</th>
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
            @php
                $total_price = 0;
                $total_duration = 0;
            @endphp
            @forelse ($data as $report)
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td>
                        <a href="{{ route('management.families.showy', $report->parent_id) }}" target="_blank"
                           title="View Child Profile">
                            {{ ucwords(parent_name($report->parent_id)) }}
                        </a>
                    </td>
                    <td>{{ getClassTeacherReport(3, $report->parent_id, 1, $from_date, $to_date) }}</td>
                    <td>{{ getClassTeacherReport(3, $report->parent_id, 8, $from_date, $to_date) }}</td>
                    <td>{{ getClassTeacherReport(3, $report->parent_id, 4, $from_date, $to_date) }}</td>
                    <td>{{ getClassTeacherReport(3, $report->parent_id, 3, $from_date, $to_date) }}</td>
                    <td>{{ getClassTeacherReport(3, $report->parent_id, 6, $from_date, $to_date) }}</td>
                    <td>{{ getClassTeacherReport(3, $report->parent_id, 5, $from_date, $to_date) }}</td>
                    <td>
                        @php
                            $report_data = getPaidTeacherReport (3, $report->parent_id,$from_date, $to_date);
                            $total_price += $report_data[1];
                            $total_duration += $report_data[0];
                        @endphp
                        {{convertFloatToHours($report_data[0])}}

                    </td>
                    <td>{{$report_data[1] .' '.$teacher->currency}}</td>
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
                <td>{{convertFloatToHours($total_duration)}}</td>
                <td>{{$total_price .' '.$teacher->currency}}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
