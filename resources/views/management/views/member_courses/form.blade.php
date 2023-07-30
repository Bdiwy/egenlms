{{-- @include('flatpickr::components.style') --}}
<div class="row">
    <h4 class="fw-bolder text-center"> Schedule for Student : {{ $item->name }} {{ $parent->first_name }}</h4>
    <h5 class="text-center">Available Hours Count <span class="badge bg-primary"> {{ $available_hours_count }}</span></h5>
    <div class="col-md-6">
        @php
            if (isset($resource['action']) && $resource['action'] == 'Edit') {
                $hours_average = $memberCourse->total_hours;
                $available_hours_count += $memberCourse->total_hours;
            } 
        @endphp
        <label class="fw-bolder">Total Hours</label>
        {!! Form::number('suggested_total_hours', $hours_average, [
            'id' => 'age',
            'step' => '0.01',
            'required',
            'min' => '0',
            'max' => $available_hours_count,
            'class' => 'form-control {{ $errors->has("suggested_total_hours") ? "is-invalid" : null }}',
        ]) !!}

        <label class="fw-bolder mt-3">Courses</label>
        <select name="course_id" required class="form-select {{ $errors->has('course_id') ? ' is-invalid' : null }}">
            <option selected disabled>Choose Courses</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                @if (isset($resource['action']) && $resource['action'] == 'Edit') 
                    @if (($memberCourse->course_id == $course->id)) 
                        selected 
                    @endif 
                @endif
                {{ (old('course_id') == $course->id)?'selected':''}}
                >{{ $course->name}}</option>
            @endforeach
        </select>

        <label class="fw-bolder mt-3">Teacher</label>
        <select name="teacher_id" required class="form-select {{ $errors->has('teacher_id') ? ' is-invalid' : null }}">
            <option selected disabled>Choose teacher</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}"
                @if ((isset($resource['action']) && $resource['action'] == 'Edit'))
                    @if (($memberCourse->teacher_id == $teacher->id))
                        selected 
                    @endif
                @else
                {{ (old('teacher_id') == $teacher->id)?'selected':''}}
                @endif
                    > {{ $teacher->first_name }} {{ $teacher->last_name }}</option>
            @endforeach
        </select>

        <label class="fw-bolder mt-3">First session date </label> <small>(Choose the nearest day from the schedule)</small>
        <div class="mb-10 fv-row col-12">
            <div class='input-group date' id='datetimepicker6'>
                <input type='date' class="basicFlatpickr form-control {{ $errors->has('start_date') ? ' is-invalid' : null }}" required name="start_date" placeholder="Date Time"
                    @if (isset($resource['action']) && $resource['action'] == 'Edit') 
                        value="{{ $memberCourse->start_date }}"
                    @else
                        value="{{ old('start_date') }}" 
                    @endif
                    class="form-control" />
            </div>
        </div>

        @if (isset($resource['action']) && $resource['action'] != 'Edit')
            <div class="input-group mt-3">
                <div class="input-group-text">
                    <input class="form-check-input" type="checkbox" name="createInvoice" {{ !is_null(old('createInvoice'))?'checked':''}} value="1"
                        id="flexCreateInvoice">
                    <label class="form-check-label mt-1 ms-2" for="flexCreateInvoice">
                        Create Invoice
                    </label>
                </div>
            </div>
        @endif

        {{--  this form returned when edit course  --}}
        @if (isset($resource['action']) && $resource['action'] == 'Edit')
            @php
                $headers = [
                    $resource['header'] => '#',
                ];
                $counter = 1;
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
                            <tbody>
                                @foreach ($memberCourse->member_course_details as $details_item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td class="text-center">{{ $details_item->day }}</td>
                                        <td class="text-center">
                                            {{ $details_item->date }}
                                        </td>
                                        <td class="text-center">{{ $details_item->time }} </td>
                                        <td class="text-center">{{ $details_item->duration }}</td>
                                        <td class="text-center">{{ $details_item->status }}</td>
                                        <td class="text-center">{{ $details_item->type }}</td>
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
    <div class="col-md-6">
        <label class="fw-bolder">Select Schedule</label>
        @for ($i = 0; $i < 7; $i++)
            <div class="input-group mb-4">
                <div class="input-group-text">
                    <input class="form-check-input" type="checkbox" name="schedule[{{ $i }}][value]"
                        @if (isset($resource['action']) && $resource['action'] == 'Edit') 
                        @php
                            $memberCourseSchedule = json_decode($memberCourse->schedule, true);
                        @endphp
                            @if (isset($memberCourseSchedule[$i]['value']))
                                @if (str_contains(day_code($i), $memberCourseSchedule[$i]['value'])) 
                                    checked 
                                @endif
                            @endif
                        @endif
                    value="{{day_name($i,'short')}}" id="flexCheckDefault{{ $i }}"
                    aria-label="Checkbox for following text input">
                    <label for="flexCheckDefault{{ $i }}" class="mt-1 ms-2"> {{ day_name($i) }} </label>
                </div>
                <input type="time" class="timeFlatpickr form-control" name="schedule[{{ $i }}][time]"
                    @if (isset($memberCourseSchedule[$i]['time']) && $memberCourseSchedule[$i]['time']) value="{{ $memberCourseSchedule[$i]['time'] }}"
                    @else 
                    value="{{ old('schedule[' . $i . '][time]') ? old('schedule[' . $i . '][time]') : date('h:i', time()) }}" 
                    @endif>

                <select name="schedule[{{ $i }}][duration]" required class="form-control">
                    <option 
                    @if ((isset($memberCourseSchedule[$i]['duration']) && $memberCourseSchedule[$i]['duration'] == "15") or (old('schedule[{{ $i}}][duration]')  == "15")) 
                        selected 
                    @endif 
                    value="15"> 15 </option>

                    <option 
                    @if ((isset($memberCourseSchedule[$i]['duration']) && $memberCourseSchedule[$i]['duration'] == "30") or (old('schedule[{{ $i}}][duration]')  == "30")) 
                        selected 
                    @endif 
                    value="30"> 30 </option>

                    <option 
                    @if ((isset($memberCourseSchedule[$i]['duration']) && $memberCourseSchedule[$i]['duration'] == "45") or (old('schedule[{{ $i}}][duration]')  == "45")) 
                        selected 
                    @endif 
                    value="45"> 45 </option>

                    <option 
                    @if ((isset($memberCourseSchedule[$i]['duration']) && $memberCourseSchedule[$i]['duration'] == "60") or (old('schedule[{{ $i}}][duration]')  == "60")) 
                        selected 
                    @endif 
                    value="60"> 60 </option>


                </select>

            </div>
            @endfor
</div>
</div>


{{-- @include('flatpickr::components.script') --}}
