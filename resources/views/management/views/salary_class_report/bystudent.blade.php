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
                @forelse ($teachers as $teacher)

                    @if (request()->has('teacher_id') && request()->teacher_id == $teacher->id)
                        @foreach ($destination_st as $keys => $values)
                            @php
                                $a = 0;
                                $b = 0;
                                $c = 0;
                                $d = 0;
                                $e = 0;
                                $f = 0;
                                $a1 = 0;
                                $b1 = 0;
                                $c1 = 0;
                                $d1 = 0;
                                $e1 = 0;
                                $f1 = 0;
                                // $counter=1;
                                $student = $student_members[0]['id'];
                            @endphp
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>
                                    {{-- <a href="{{route('management.one.student', $student_members[0]['id'] )}} "> --}}
                                    {{ $student_members[0]['name'] }}
                                    </a></td>
                                @for ($i = 0; $i < $date_sum[0]['student_sum']; $i++)
                                    @if ($values[$i]['status'] == 8)
                                        @php
                                            $x = $values[$i]['duration'] / 60;
                                            $a += $x;
                                        $a1++; @endphp {{-- @else --}}
                                        @endif @if ($values[$i]['status'] == 4)
                                            @php
                                                $y = $values[$i]['duration'] / 60;
                                                $b += $y;
                                                $b1++;
                                            @endphp
                                        @endif
                                        @if ($values[$i]['status'] == 3)
                                            @php
                                                $z = $values[$i]['duration'] / 60;
                                                $c += $z;
                                                $c1++;
                                            @endphp
                                            @endif @if ($values[$i]['status'] == 6)
                                                @php$q = $values[$i]['duration'] / 60;
                                                    $d += $q;
                                                    $d1++;
                                                @endphp
                                                @endif @if ($values[$i]['status'] == 5)
                                                    @php$r = $values[$i]['duration'] / 60;
                                                        $e += $r;
                                                    $e1++; @endphp
                                                    @endif @if ($values[$i]['status'] == 1)
                                                        @php$h = $values[$i]['duration'] / 60;
                                                            $f += $h;
                                                        $f1++; @endphp
                                                    @endif
                                                @endfor <br>
                                                <td>{{ $a }}H({{ $a1 }})
                                                </td>
                                                <td>{{ $b }}H({{ $b1 }}) </td>
                                                <td>{{ $c }}H({{ $c1 }}) </td>
                                                <td>{{ $d }}H({{ $d1 }}) </td>
                                                <td>{{ $e }}H({{ $e1 }}) </td>
                                                <td>{{ $f }}H({{ $f1 }}) </td>
                                                <td>
                                                    @php
                                                        $w = ($a + $b) * $teacher->hour_rate;
                                                        $o = $w - $c * $teacher->hour_rate;
                                                    @endphp
                                                    {{ $w }}
                                                    {{ $teacher->currency }} </td>
                                                <td> {{ $o }}{{ $teacher->currency }} </td>
                                            @endforeach
                            </tr>
                        @endif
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
