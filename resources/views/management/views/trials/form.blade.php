
<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">{{__("dashboard.Name")}}</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the member's name."></i>
    </label>
    {!!Form::text('Name', null, array('required', 'id' => 'Name', 'placeholder'=>__('dashboard.Name'), 'class'=>'form-control form-control-solid'))!!}
</div>

<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">Subject</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
    </label>
    {!!Form::text('Subject', null, array('required', 'id' => 'Subject', 'placeholder'=>'Subject', 'class'=>'form-control form-control-solid'))!!}
</div>

<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">Description</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
    </label>
    {!!Form::textarea('Description', null, array('required', 'id' => 'Description', 'placeholder'=>'Description', 'class'=>'form-control form-control-solid'))!!}
</div>

<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">Note</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
    </label>
    {!!Form::textarea('admin_note', null, array('required', 'id' => 'admin_note', 'placeholder'=>'admin_note', 'class'=>'form-control form-control-solid'))!!}
</div>

<div class="row">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">Date Time</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
    </label>
    <div class="mb-10 fv-row col-6">
            <div class='input-group date' id='datetimepicker6'>
                <input type='datetime-local' id="Date_Time" name="Date_Time" placeholder="Date Time" @if(isset($item)) value="{{$item->Date_Time}}" @endif  class="form-control form-control-lg form-control-solid"   />
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                </span>
        </div>
    </div>
    <div class="mb-10 fv-row col-6">
            <div class='input-group date' id='datetimepicker7'>
                <input type='number' id="duration" name="duration" placeholder="Duration in Minutes like 30 Minutes " @if(isset($item)) value="{{$item->duration}}" @endif class="form-control form-control-lg form-control-solid"  />
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
    </div>
</div>






<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required"> Family Member</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
    </label>
    {!!Form::select('student_id', $familyMembers, null, array('required', 'id' => 'student_id', 'placeholder'=>'Choose Family Member', 'class'=>'form-control form-control-solid'))!!}
</div>


<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required"> Teacher</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
    </label>
    {!!Form::select('teacher_id', $teachers, null, array('required', 'id' => 'teacher_id', 'placeholder'=>'Choose Family Member', 'class'=>'form-control form-control-solid'))!!}
</div>

<script type="text/javascript">
    $(function () {
        $('#datetimepicker6').datetimepicker();
        $('#datetimepicker7').datetimepicker({
            useCurrent: false //Important! See issue #1075
        });
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });
    });
</script>
