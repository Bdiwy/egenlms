<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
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
                @php
                    $data = [8, 4, 3, 6, 5];
                @endphp
                @forelse($teachers as $teacher)
                    @if (request()->has('teacher_id') && request()->teacher_id == $teacher->id)
                        {{-- @foreach ($teachers as $teacher)
                @if (request()->has('student_id') && request()->student_id == student_id)
                families --}}
                        @foreach ($destination as $keys => $values)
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
                            @endphp
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $keys }}</td>

                                @for ($i = 0; $i < $teach_sum[0]['teacher_da']; $i++)
                                    {{-- {{$values[$i]['status']}} --}}
                                    @if ($values[$i]['status'] == 8)
                                        @php$x = $values[$i]['duration'] / 60;
                                            $a += $x;
                                            $a1++;
                                        @endphp
                                        {{-- @else --}}
                                    @endif
                                    @if ($values[$i]['status'] == 4)
                                        @php$y = $values[$i]['duration'] / 60;
                                            $b += $y;
                                            $b1++;
                                        @endphp
                                    @endif
                                    @if ($values[$i]['status'] == 3)
                                        @php$z = $values[$i]['duration'] / 60;
                                            $c += $z;
                                            $c1++;
                                        @endphp
                                    @endif
                                    @if ($values[$i]['status'] == 6)
                                        @php
                                            $q = $values[$i]['duration'] / 60;
                                            $d += $q;
                                            $d1++;
                                        @endphp
                                    @endif
                                    @if ($values[$i]['status'] == 5)
                                        @php$r = $values[$i]['duration'] / 60;
                                            $e += $r;
                                            $e1++;
                                        @endphp
                                    @endif
                                    @if ($values[$i]['status'] == 1)
                                        @php$h = $values[$i]['duration'] / 60;
                                            $f += $h;
                                            $f1++;
                                        @endphp
                                    @endif
                                @endfor
                                <td>{{ $a }}H({{ $a1 }})</td>
                                <td>{{ $b }}H({{ $b1 }}) </td>
                                <td>{{ $c }}H({{ $c1 }}) </td>
                                <td>{{ $d }}H({{ $d1 }}) </td>
                                <td>{{ $e }}H({{ $e1 }}) </td>
                                <td>{{ $f }}H({{ $f1 }})</td>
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
                        <td colspan="10">
                            <div class="alert alert-danger">No reports yet</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
