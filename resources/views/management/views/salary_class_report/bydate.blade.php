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
                    $data = array(8,4,3,6,5);
                @endphp
                @forelse($teachers as $teacher)
                @if (request()->has('teacher_id') && request()->teacher_id==$teacher->id)

                {{-- @foreach ($teachers as $teacher)
                @if (request()->has('student_id') && request()->student_id==student_id)
                families --}}
                @foreach($destination as $keys => $values)

                @php
                    $a =0;$b =0; $c =0; $d =0;$e =0; $f=0; $a1 =0;$b1 =0;$c1 =0;$d1 =0;$e1 =0; $f1=0;
                @endphp
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>{{$keys}}</td>

                            @for ($i=0; $i < $teach_sum[0]['teacher_da'] ; $i++)
                            {{-- {{$values[$i]['status']}} --}}
                           @if ($values[$i]['status'] == 8)
                               @php
                                   $x = $values[$i]['duration']/60;
                                   $a += $x ;
                                   $a1++;
                               @endphp
                               {{-- @else --}}
                              @endif
                              @if ($values[$i]['status'] ==4)
                               @php
                               $y = $values[$i]['duration']/60;
                               $b += $y ;
                               $b1++;
                              @endphp
                              @endif
                              @if ($values[$i]['status'] ==3)
                              @php
                                  $z =$values[$i]['duration']/60;
                                  $c += $z ;
                                  $c1++;
                              @endphp
                             @endif
                             @if ($values[$i]['status'] ==6)
                              @php
                              $q = $values[$i]['duration']/60;
                              $d += $q ;
                              $d1++;
                             @endphp
                             @endif
                             @if ($values[$i]['status'] ==5)
                             @php
                             $r = $values[$i]['duration']/60;
                             $e += $r ;
                             $e1++;
                            @endphp
                            @endif
                            @if ($values[$i]['status'] == 1)
                            @php
                            $h = $values[$i]['duration']/60;
                            $f += $h ;
                            $f1++;
                           @endphp
                           @endif
                           @endfor

                        <td>{{$a}}H({{$a1}})
                        </td>
                        <td>{{$b}}H({{$b1}}) </td>
                        <td>{{$c}}H({{$c1}}) </td>
                        <td>{{$d}}H({{$d1}}) </td>
                        <td>{{$e}}H({{$e1}}) </td>
                        <td>{{$f}}H({{$f1}})</td>
                        <td>
                        @php
                           $w = ( $a+$b ) * $teacher->hour_rate;
                           $o =  $w - ($c)* $teacher->hour_rate
                        @endphp
                        {{$w}}
                             {{ $teacher->currency }} </td>
                        <td> {{$o}}{{ $teacher->currency }} </td>
                            @endforeach
                                         </tr>
                                         @endif
                                         @empty
                                    <tr>
                                        <td colspan="8"><div class="alert alert-danger">No session today</div></td>
                                    </tr>
                                         @endforelse


                                        </tbody>
                                    </table>
                                </div>
                            </div>











{{--


                        @if ($values[0]['status'] ==8 and $values[1]['status'] == 8 )
                        <td>
                            @php
                             $x = ($values[0]['duration']+$values[1]['duration'])/60;
                             $a = $x * $teacher->hour_rate;
                             $co= $count[0]['count(status)'] ;
                            @endphp
                            {{$x}}H({{$co}})
                            </td>
                        @elseif ($values[0]['status'] ==8 || $values[1]['status'] == 8 )
                                @if ($values[0]['status'] ==8)
                            <td>
                             @php
                              $x = $values[0]['duration']/60;
                              $a = $x * $teacher->hour_rate;
                              $co= $count[0]['count(status)'] ;
                             @endphp
                             {{$x}}H({{$co}})
                             </td>
                            @endif
                            @if ($values[1]['status'] ==8)
                            <td>
                           @php
                            $x = $values[1]['duration']/60;
                            $a = $x * $teacher->hour_rate;
                           @endphp
                           {{$x}}H( {{$co}})
                            </td>
                            @endif
                            @else
                            <td> 0 </td>
                            @endif




                            @if ($values[0]['status'] ==4 and $values[1]['status'] == 4 )
                            <td>
                                @php
                                 $x = ($values[0]['duration']+$values[1]['duration'])/60;
                                 $a = $x * $teacher->hour_rate;
                                 $co= $count[0]['count(status)'] ;
                                @endphp
                                {{$x}}H({{$co}})
                                </td>
                            @elseif ($values[0]['status'] == 4 || $values[1]['status'] == 4 )
                            @if ($values[0]['status'] ==4)
                            <td>
                                 @php
                                $y = $values[0]['duration']/60;
                                $b = $y* $teacher->hour_rate;
                               @endphp
                               {{$y}} H( {{1}})
                             </td>
                            @endif
                            @if ($values[1]['status'] ==4)
                            <td>
                                @php
                                 $y = $values[1]['duration']/60;
                                 $b = $y * $teacher->hour_rate;
                                @endphp
                                {{$y}}H( {{1}})
                                 </td>
                            @endif
                            @else
                            <td> 0 </td>
                                @endif
                         @if ($values[0]['status'] ==3 and $values[1]['status'] ==3)
                         <td>
                            @php
                             $x = ($values[0]['duration']+$values[1]['duration'])/60;
                             $a = $x * $teacher->hour_rate;
                             $co= $count[0]['count(status)'] ;
                            @endphp
                            {{$x}}H({{$co}})
                            </td>
                         @elseif ($values[0]['status'] ==3 || $values[1]['status'] ==3)
                         @if ($values[0]['status'] ==3)
                         <td>
                            @php
                             $z = $values[0]['duration']/60;
                             $c = $z * $teacher->fine_per_hour;
                            @endphp
                            {{$z}}H( 1)
                            </td>
                         @endif
                         @if ($values[1]['status'] ==3)
                         <td>
                            @php
                             $z = $values[1]['duration']/60;
                             $c = $z * $teacher->fine_per_hour;
                            @endphp
                            {{$z}}H( 1)
                             </td>
                         @endif
                         @else
                         <td> 0 </td>
                        @endif

                        @if ($values[0]['status'] ==6 and $values[1]['status'] ==6)
                        <td>
                            @php
                             $x = ($values[0]['duration']+$values[1]['duration'])/60;
                             $a = $x * $teacher->hour_rate;
                             $co= $count[0]['count(status)'] ;
                            @endphp
                            {{$x}}H({{$co}})
                            </td>

                        @elseif ($values[0]['status'] ==6 || $values[1]['status'] ==6)
                        @if ($values[0]['status'] ==6)
                        <td>
                            @php
                             $q = $values[0]['duration']/60;
                            @endphp
                            {{$q}}H( 1)
                            </td>
                               @endif
                               @if ($values[1]['status'] ==6)
                               <td>
                                @php
                                 $q = $values[1]['duration']/60;
                                @endphp
                                {{$q}}H( 1)
                                 </td>
                               @endif
                        @else
                        <td> 0 </td>
                        @endif
                        @if ($values[0]['status'] ==5 and $values[1]['status'] ==5)
                        <td>
                            @php
                             $x = ($values[0]['duration']+ $values[1]['duration'])/60;
                             $a = $x * $teacher->hour_rate;
                             $co= $count[0]['count(status)'] ;
                            @endphp
                            {{$x}}H({{$co}})
                            </td>
                       @elseif ($values[0]['status'] ==5 || $values[1]['status'] ==5)
                       @if ($values[0]['status'] ==5)
                       <td>
                        @php
                         $n = $values[0]['duration']/60;
                        @endphp
                        {{$n}}H( 1)
                        </td>
                       @endif
                       @if ($values[1]['status'] ==5)
                       <td>
                        @php
                         $n = $values[1]['duration']/60;
                        @endphp
                        {{$n}}H( 1)
                         </td>
                       @endif
                       @else
                       <td> 0 </td>
                      @endif
                        <td>
                            @php
                                $v= $a+$b
                            @endphp
                          {{$v}}
                          {{ $teacher->currency }}
                        </td>
                        <td>
                            @php
                                $p= $v-$c;
                            @endphp
                          {{$p}}
                          {{ $teacher->currency }}
                        </td>
                    </tr>
                @endforeach
                @endif
                @empty
                <tr>
                    <td colspan="8"><div class="alert alert-danger">No session today</div></td>
                </tr>
                @endforelse
 --}}
