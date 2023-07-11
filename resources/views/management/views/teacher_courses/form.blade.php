
{{-- @include('flatpickr::components.style') --}}
<div class="row"  >
    <h4 style="    text-align: center;font-weight: bold;"> (here) Schedule for Teacher : {{ $item->first_name }} {{ $item->last_name }}</h4>
    {{-- <h5 style="    text-align: center;">Available Hours Count  <span style="background-color: #f0ad4e;border-radius: 10px;padding: 3px 7px;"> {{ $available_hours_count }} </span></h5> --}}
    <div class="col-md-6">


        <label class="fw-bolder mt-3">Courses</label>
        <select name="course_id" required class="form-select">
            <option selected disabled>Choose Courses</option>
            @foreach($courses as $course)
            
                <option value="{{  $course->id }}"
                    @if(isset($resource['action']) && $resource['action']=='Edit')
                        @if($teacherCourse->course_id==$course->id) selected @endif
                    @else
                        @if(old('course_id')==$course->id) selected @endif
                    @endif
                    {{-- @if(old('course_id')==$course->id) selected @endif --}}
                    >{{$course->name}} </option>
            @endforeach
        </select>


        <div class="col-md-12">            
            <label class="fw-bolder mt-3">Suggested Total Hours</label><small> </small>
            {!!Form::number('suggested_total_hours', 0 , array('id' => 'age', 'step' => '0.1', 'required' ,'min'=>'0',
            'class'=>'form-control'))!!}
        </div>
        

        <label class="fw-bolder mt-3">Schedule</label>
        {{-- @dd($teacherCourse->member_course_details) --}}
        
        
            @php
                $days_array = [
                    0=>"Sat  ",
                    1=>"Sun  ",
                    2=>"Mon  ",
                    3=>"Tue  ",
                    4=>"Wed  ",
                    5=>"Thu  ",
                    6=>"Fri  "
                ]

            
            @endphp

            @for ($i=0 ; $i<7 ; $i++)
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="schedule[{{ $i }}][value]" 
                    @if(isset($resource['action']) && $resource['action']=='Edit')
                        @php
                            $teacherCourseSchedule = json_decode($teacherCourse->schedule, true);
                        //  dd($teacherCourseSchedule);
                        @endphp 
                        @if(isset($teacherCourseSchedule[$i]['value']))
                                @if(str_contains( $days_array[$i] ,$teacherCourseSchedule[$i]['value']))
                                    checked
                                @endif
                        @endif
                    @endif
                    value="{{ $days_array[$i] }} " id="flexCheckDefault">
                    <label class="form-check-label" for="flexCheckDefault">
                        {{ $days_array[$i]  }}
                    </label>

                    <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                        from time  
                    </label>
                    <input type="time" name="schedule[{{ $i }}][time]"
                        @if(isset($teacherCourseSchedule[$i]['time']))
                            @if($teacherCourseSchedule[$i]['time'])
                                value="{{ $teacherCourseSchedule[$i]['time'] }}"
                            @else
                                value="{{ old('schedule['.$i.'][time]') }}"
                            @endif
                        @else
                            value="{{ old('schedule['.$i.'][time]') }}"
                        @endif 
                    > 
                    {{-- @dd($teacherCourseSchedule[$i]['duration']) --}}

                    <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                    <select name="schedule[{{ $i }}][duration]" required class="form-select w-25 d-inline">
                        <option @if( old('schedule[{{ $i}}][duration]')  == 15 ) selected @endif
                            @if(isset($teacherCourseSchedule[$i]['duration']))
                                @if($teacherCourseSchedule[$i]['duration']==15)
                                selected
                                @endif
                            @endif
                        value="15">15</option>
                        <option @if( old('schedule[{{ $i}}][duration]')  == 30 ) selected @endif
                            @if(isset($teacherCourseSchedule[$i]['duration']))
                                @if($teacherCourseSchedule[$i]['duration']==30)
                                selected
                                @endif
                            @endif
                        value="30" >30</option>
                        <option @if( old('schedule[{{ $i}}][duration]')  == 45 ) selected @endif 
                            @if(isset($teacherCourseSchedule[$i]['duration']))
                                @if($teacherCourseSchedule[$i]['duration']==45)
                                selected
                                @endif
                            @endif
                        value="45">45</option>
                        <option @if( old('schedule[{{ $i}}][duration]')  == 60 ) selected @endif 
                            @if(isset($teacherCourseSchedule[$i]['duration']))
                                @if($teacherCourseSchedule[$i]['duration']==60)
                                selected
                                @endif
                            @endif
                        value="60">60</option>

                    </select>

                </div>
            @endfor
        



    </div>
    <div class="col-md-6">

        <label class="fw-bolder mt-3">Parent</label>
        <select name="parent_id" required class="form-select">
            <option selected disabled>Choose Parent</option>
            @foreach($parents as $parent)
                <option value="{{$parent->id}}" 
                    @if(isset($resource['action']) && $resource['action']=='Edit')
                        @if($teacherCourse->parent_id==$parent->id) selected @endif
                    @else
                        @if(old('parent_id')==$parent->id) selected @endif
                    @endif
                    >
                    {{$parent->first_name}} {{$parent->last_name}}</option>
            @endforeach
        </select>


        <label class="fw-bolder mt-3">Family Member</label>
        <select name="family_member_id" required class="form-select">
            <option selected disabled>Choose Parent</option>
            @foreach($family_members as $family_member)
                <option value="{{$family_member->id}}" 
                    @if(isset($resource['action']) && $resource['action']=='Edit')
                        @if($teacherCourse->family_member_id==$family_member->id) selected @endif
                    @else
                        @if(old('family_member_id')==$family_member->id) selected @endif
                    @endif
                    >
                    {{$family_member->name}} {{$family_member->parent->first_name}}</option>
            @endforeach
        </select>



            {{-- <label class="fw-bolder mt-3">
                <span class="required">Date Time</span>
                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
            </label>
            <div class="mb-10 fv-row col-12">
                    <div class='input-group date' id='datetimepicker6'>
                        <input type='datetime-local' id="Date_Time" required name="Date_Time" required placeholder="Date Time" @if(isset($item)) value="{{$item->Date_Time}}" @endif  class="form-control  "   />
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                </div>
            </div> --}}

            

            <label class="fw-bolder mt-3">
                <span class="required">start Date (here)</span>
                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
            </label>
            <div class="mb-10 fv-row col-12">
                    <div class='input-group date' id='datetimepicker6'>
                        <input type='date'  required name="start_date" required placeholder="Date Time" 
                        @if(isset($resource['action']) && $resource['action']=='Edit')
                            value="{{$teacherCourse->start_date}}"
                        @else
                                
                        id="Date_Time"
                        value="{{ old('start_date')  }}"
                        @endif
                        {{-- @if(isset($item)) value="{{$item->start_date}}" @else value="{{ old('start_date')  }}" @endif  --}}
                         class="form-control  "   />
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                </div>
            </div>



            @if(isset($resource['action']) && $resource['action']!='Edit')
            <input  class="form-check-input mt-3" type="checkbox" name="createInvoice"
                    value="1" id="flexCreateInvoice">
                    <label class="form-check-label mt-3" for="flexCheckDefault">
                        create Invoice
                    </label>
            @endif

            
            {{-- <x-flatpickr multiple /> --}}
            {{-- <x-flatpickr id="laravel-flatpickr" multiple /> --}}

            

            @if(isset($resource['action']) && $resource['action']=='Edit')
        @php
            $headers = [
                $resource['header'] => '#'
                ];
                $counter =1;
        @endphp
            <div class="card mt-4" style="width: fit-content;">
                <div class="card-body">
                    <div class="widget-content widget-content-area br-8">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th scope="col" width="5%"> # </th>
                                <th class="text-center">Day</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Time </th>
                                <th class="text-center">Duration</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Type</th>
                                {{-- <th class="text-center">Additional course</th> --}}
                                {{-- <th class="text-center">Settings</th> --}}
                            </tr>
                            <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody >
                            @foreach($teacherCourse->member_course_details as $details_item)

                                <tr>
                                    <td>{{ $counter++}}</td>
                                    <td class="text-center">{{$details_item->day}}</td>
                                    <td class="text-center">
                                        {{ $details_item->date }}
                                    </td>
                                    <td class="text-center">{{$details_item->time}} </td>
                                    <td class="text-center">{{$details_item->duration}}</td>
                                    <td class="text-center">{{$details_item->status}}</td>
                                    <td class="text-center">{{$details_item->type}}</td>
                                    {{-- <td class="text-center">{{App\Models\Course::select('name')->where('id',$details_item->additional_course_id)->first()->name}}</td> --}}

                                    {{-- <td class="text-center" >
                                        @php
                                            $resource['route'] = 'management.members.member_course_details';
                                        @endphp
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" style="">


                                                <li>
                                                    <a href="{{ route($resource['route'].'.edit',[$parent->id,$item->id,$details_item->id] )}}" class="dropdown-item">
                                                        Edit
                                                    </a>
                                                </li>
                                                <li>

                                                    <form  action="" style="" class="deletForm" method="">
                                                        @csrf
                                                        
                                                        <a href="" class="dropdown-item deleteStud">
                                                            Delete
                                                        </a>
                                                    </form>
                                                </li>

                                            </ul>
                                        </div>

                                    </td> --}}
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif




    </div>

    


</div>



<script type="text/javascript">
var today = new Date();
var dd = String(today.getDate()).padStart(2, '0');
var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
var yyyy = today.getFullYear();

// today = mm + '/' + dd + '/' + yyyy;
today = yyyy + '-' + mm + '-' + dd;
    $(function () {
        $('#datetimepicker6').datetimepicker();
        $('#datetimepicker7').datetimepicker({
            useCurrent: false //Important! See issue #1075
        });
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(today);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });
    });
    
</script>
<script type="text/javascript">
var today = new Date();
var dd = String(today.getDate()).padStart(2, '0');
var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
var yyyy = today.getFullYear();

// today = mm + '/' + dd + '/' + yyyy;
today = yyyy + '-' + mm + '-' + dd;

    document.getElementById("Date_Time").min = today;
</script>
{{-- @include('flatpickr::components.script') --}}