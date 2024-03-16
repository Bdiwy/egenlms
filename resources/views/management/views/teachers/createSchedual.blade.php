<div class="row">
    <h4 class="fw-bolder text-center"> Add new Course </h4>

    <div class="available_hours_count">

    </div>

    <div class="col-md-6">

        <label class="fw-bolder">Select Parent</label>
        <select name="parent_id" data-token="{{ csrf_token() }}" id="parent_id"
                class="form-control {{ $errors->has('parent_id') ? 'is-invalid' : null }}">
            <option disabled selected> Select Parent</option>
            @php
                $parents = App\Models\Student::select('id', 'first_name', 'last_name')->get();
            @endphp
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}">{{ $parent->first_name . ' ' . $parent->last_name }}</option>
            @endforeach
        </select>

        <label class="fw-bolder mt-3">Select Child</label>
        <select name="student_id" id="student_id"
                class="form-control {{ $errors->has('student_id') ? 'is-invalid' : null }}">
            <option disabled selected> Select child</option>

        </select>
        {{--
        <div class="d-none" id="Hours_Coures">

                 <label class="fw-bolder mt-3 ">Total Hours</label>
            {!! Form::number('suggested_total_hours', '0', [
                'step' => '0.01',
                'id' =>'available_hours_count',
                'required',
                'min' => '0',
                // 'max' => '1',
                'class' => "form-control". ($errors->has('suggested_total_hours') ? 'is-invalid' : null),
                ]) !!}
                </div> --}}

        <label class="fw-bolder mt-3">Courses</label>
        <select name="course_id" required class="form-select {{ $errors->has('course_id') ? ' is-invalid' : null }}">
            <option selected disabled>Choose Courses</option>
            @php
                $courses = App\Models\Course::select('id', 'name')->get();
            @endphp
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">{{ $course->name }}</option>
            @endforeach
        </select>


        <label class="fw-bolder mt-3">First session date </label> <small>(Choose the nearest day from the
            schedule)</small>
        <div class="mb-10 fv-row col-12">
            <div class='input-group date' id='datetimepicker6'>
                <input type='date'
                       class="basicFlatpickr form-control {{ $errors->has('start_date') ? ' is-invalid' : null }}"
                       required
                       name="start_date" placeholder="Date Time" class="form-control"/>
            </div>
        </div>
        <div class="d-none">
            <label class="fw-bolder mt-3" for="s_hour_rate">Student Hour Rate</label>
            <div class="my-2">
                <div class="d-grid gap-1 mt-2 d-flex">
                    <div class="form-check form-check-primary me-3">
                        <input name="s_hour_rate_type" class="form-check-input" type="radio" value="0"
                               id="hour_rate_as_parent" checked/>
                        <label class="form-check-label" for="hour_rate_as_parent">As Parent Profile</label>
                    </div>
                    <div class="form-check form-check-primary me-3">
                        <input name="s_hour_rate_type" class="form-check-input" type="radio" value="1"
                               id="hour_rate_custom"/>
                        <label class="form-check-label" for="hour_rate_custom">Custom</label>
                    </div>
                </div>
            </div>
            <div class="mb-10 fv-row col-12">
                <div class='input-group'>
                    <input
                        class="form-control {{ $errors->has('student_hour_rate') ? ' is-invalid' : null }}"
                        id="s_hour_rate" type="number" required name="student_hour_rate" step=".001"
                        value="0" disabled
                    />
                </div>
            </div>

            <label class="fw-bolder mt-3" for="t_hour_rate">Teacher Hour Rate</label>
            <div class="my-2">
                <div class="d-grid gap-1 mt-2 d-flex">
                    <div class="form-check form-check-primary me-3">
                        <input name="t_hour_rate_type" class="form-check-input" type="radio" value="0"
                               id="hour_rate_as_teacher" checked/>
                        <label class="form-check-label" for="hour_rate_as_teacher">As Teacher Profile</label>
                    </div>
                    <div class="form-check form-check-primary me-3">
                        <input name="t_hour_rate_type" class="form-check-input" type="radio" value="1"
                               id="t_hour_rate_custom"/>
                        <label class="form-check-label" for="t_hour_rate_custom">Custom</label>
                    </div>
                </div>
            </div>
            <div class="mb-10 fv-row col-12">
                <div class='input-group'>
                    <input
                        class="form-control {{ $errors->has('student_hour_rate') ? ' is-invalid' : null }}"
                        id="t_hour_rate" type="number" required name="teacher_hour_rate" step=".001"
                        value="{{$data->hour_rate}}" disabled
                    />
                </div>
            </div>
        </div>


        <div class="input-group mt-3">
            <div class="input-group-text">
                <input class="form-check-input" type="checkbox" name="createInvoice" value="1"
                       id="flexCreateInvoice">
                <label class="form-check-label mt-1 ms-2" for="flexCreateInvoice">
                    Create Invoice
                </label>
            </div>
        </div>
        <small>(use it when separated invoice)</small>

    </div>

    <div class="col-md-6">
        <label class="fw-bolder">Select Schedule</label> <span class="badge bg-warning ms-1 mb-1">
            Timezone</span>
        @for ($i = 0; $i < 7; $i++)
            <div class="input-group mb-4">
                <div class="input-group-text">
                    <input class="form-check-input" type="checkbox" name="schedule[{{ $i }}][value]"
                           value="{{ day_name($i, 'short') }}" id="flexCheckDefault{{ $i }}">

                    <label for="flexCheckDefault{{ $i }}" class="mt-1 ms-2"> {{ day_name($i) }} </label>
                </div>
                <input type="time" class="timeFlatpickr form-control" name="schedule[{{ $i }}][time]"
                       value="{{ date('h:i', strtotime('12:00')) }}">

                <select name="schedule[{{ $i }}][duration]" required class="form-control">
                    <option value="15"> 15
                    </option>
                    <option value="30"> 30
                    </option>
                    <option value="45"> 45
                    </option>
                    <option value="60"> 60
                    </option>
                    <option value="75"> 75
                    </option>
                    <option value="90"> 90
                    </option>
                    <option f value="120"> 120
                    </option>
                    <option f value="150"> 150
                    </option>
                </select>

            </div>
        @endfor
    </div>
</div>


{{-- @include('flatpickr::components.script') --}}
