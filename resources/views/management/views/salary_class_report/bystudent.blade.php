<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Attended</th>
                    <th>Student Absent</th>
                    <th>Teacher Absent</th>
                    <th>Student Cancel</th>
                    <th>Teacher Cancel</th>
                    <th>Pending</th>
                    <th>Paid</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse ($data as $report)

                    <tr>
                        <td>{{$counter++}}</td>
                        <td>{{student_name($report->student_id)}}</td>
                    </tr>
                        
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="alert alert-danger">No session today</div>
                            </td>
                        </tr>
                    @endforelse
            </tbody>
        </table>
    </div>
</div>
