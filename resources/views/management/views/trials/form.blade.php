<div class="">
    The number of previous trial sessions
    <span class="badge bg-label-primary fw-bolder">{{ $previousTrial ?? '' }}</span>
</div>
<div class="row mt-3">
    <div class="col-12">
        <div class="row">
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Child name</label>
                <select name="student_id" required
                    class="form-select {{ $errors->has('student_id') ? ' is-invalid' : null }}">
                    @foreach ($familyMembers as $familyMember)
                        <option value="{{ $familyMember->id }}" @if ((isset($item) && $item->student_id == $familyMember->id) || old('student_id') || (isset($student_id) and $familyMember->id == $student_id)) selected @endif>
                            {{ $familyMember->name }} {{ $familyMember->parent->first_name }}
                            {{ $familyMember->parent->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="col-md-6">
                <label class="fw-bolder mt-3">Active course</label>
                <select name="active_course_id"
                    class="form-select {{ $errors->has('active_course_id') ? ' is-invalid' : null }}">
                    <option selected disabled>Choose course</option>
                    @foreach ($courses as $course)
                        <option @if (isset($item) && $item->class_status == 0 && $item->active_course_id == $item->course_material->id) selected @endif
                            @if ((isset($item) && $item->active_course_id == $course->id) || old('active_course') || (isset($course_id) and $course->id == $course_id)) selected @endif value="{{ $course->id }}">
                            {{ $course->name }}</option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-6">
                <label class="fw-bolder mt-3">Teacher</label>
                <select name="teacher_id" class="form-select select2 {{ $errors->has('teacher_id') ? ' is-invalid' : null }}">
                    <option selected disabled>Choose teacher</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @if ((isset($item) && $item->teacher_id == $teacher->id) || old('teacher_id') || (isset($teacher_id) and $teacher->id == $teacher_id)) selected @endif>
                            {{ $teacher->first_name }} {{ $teacher->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">

                <label class="fw-bolder mt-3">Duration (min)</label>
                <select name="duration" class="form-select {{ $errors->has('duration') ? ' is-invalid' : null }}">
                    <option value="15" @if ((isset($item) && $item->duration == '15') || old('duration') == '15' || (isset($request_duration) and 15 == $request_duration)) selected @endif>15</option>
                    <option value="30" @if ((isset($item) && $item->duration == '30') || old('duration') == '30' || (isset($request_duration) and 30 == $request_duration)) selected @endif>30</option>
                    <option value="45" @if ((isset($item) && $item->duration == '45') || old('duration') == '45' || (isset($request_duration) and 45 == $request_duration)) selected @endif>45</option>
                    <option value="60" @if ((isset($item) && $item->duration == '60') || old('duration') == '60' || (isset($request_duration) and 60 == $request_duration)) selected @endif>60</option>
                </select>


            </div>
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Trial statement </label><small> (According to teacher)</small>
                <select name="accounting_statement"
                    class="form-select {{ $errors->has('accounting_statement') ? ' is-invalid' : null }}">
                    <option value="1" @if ((isset($item) && $item->accounting_statement == '1') || old('accounting_statement') == '1' || (isset($accountant_statment) and 1 == $accountant_statment)) selected @endif>Paid</option>
                    <option value="2" @if ((isset($item) && $item->accounting_statement == '2') || old('accounting_statement') == '2' || (isset($accountant_statment) and 2 == $accountant_statment)) selected @endif>Paid if continue</option>
                    <option value="3" @if ((isset($item) && $item->accounting_statement == '3') || old('accounting_statement') == '3' || (isset($accountant_statment) and 3 == $accountant_statment)) selected @endif>Free</option>

                </select>

            </div>
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Date </label><small> (Student date)</small>
                <input class="form-control basicFlatpickr {{ $errors->has('date') ? ' is-invalid' : null }}"
                    name="date" type="date"
                    @if ((isset($item) && $item->class_status == 0) || $resource['action'] == "Edit") value="{{ $item->student_date }}" @elseif (isset($start_date)) value="{{$start_date}}" @else value="{{ old('date') ? old('date') : date('Y-m-d', time()) }}" @endif>

            </div>

            @if(isset($student_id))
                <input type="hidden" name="schedule_request_id" value="{{$request_id}}">
            @endif

            <div class="col-md-6">
                <label class="fw-bolder mt-3">Time </label><small> (Student time)</small>
                <input class="form-control timeFlatpickr {{ $errors->has('time') ? ' is-invalid' : null }}"
                    type="time" name="time"
                    @if ((isset($item) && $item->class_status == 0) || $resource['action'] == "Edit") value="{{ $item->student_time }}" @elseif (isset($time)) value="{{$time}}" @else value="{{ old('time') ? old('time') : date('h:i', time()) }}" @endif>

            </div>
        </div>
    </div>
</div>
