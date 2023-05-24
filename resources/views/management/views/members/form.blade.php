<div class="pb-10 pb-lg-15">
    <h2 class="fw-bolder text-dark">Student information</h2>
</div>

<label class="fw-bolder mt-3">Student name</label>

{!!Form::text('name', null, array('id' => 'f_name', 'placeholder'=>'Student name', 'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}


<label class="fw-bolder mt-3">Language</label>

<select name="language" class="form-control {{ ($errors->has('language') ? ' is-invalid' : null)}}">
    <option value="" disabled>Select language</option>
    @foreach($languages as $language)
    <option value="{{$language->id}}">{{$language->name}} ({{$language->name_native}})</option>
    @endforeach
</select>

<div class="row">
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Student Gender</label>
        <select name="gender" id="gender" class="form-select {{ ($errors->has('gender') ? ' is-invalid' : null)}}" data-mce-placeholder="Select gender" data-control="select2"
                data-hide-search="true" data-placeholder="Choose gender">
            <option disabled>Choose gender</option>
            <option @if(isset($item) && $item->gender=='male') selected @endif value="male">Male</option>
            <option @if(isset($item) && $item->gender=='male') selected @endif value="female">Female</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Student Age</label>
        {!!Form::number('age', null, array( 'id' => 'age', 'placeholder'=>'Age', 'class'=>'form-control'. ($errors->has('age') ? ' is-invalid' : null)))!!}
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Teacher Notes </label><small> [optional]</small>
        <textarea name="teacher_note" placeholder="Teacher Notes"  class="form-control" rows="3"></textarea>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Admin Notes </label><small> [optional]</small>
        <textarea name="admin_note" placeholder="Admin Notes" class="form-control" rows="3"></textarea>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Active course</label>
        <select name="active_course" class="form-select {{ ($errors->has('active_course') ? ' is-invalid' : null)}}">
            <option selected disabled>Choose course</option>
            @foreach($courses as $course)
                <option @if(isset($item) && $item->active_course_id== $course->id) selected @endif value="{{$course->id}}">{{$course->name}}</option>
            @endforeach

        </select>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Additional course</label>
        <select name="additional_course" class="form-select {{ ($errors->has('additional_course') ? ' is-invalid' : null)}}">
            <option disabled>Choose course</option>
            @foreach($courses as $course)
                <option @if(isset($item) && $item->additional_course_id== $course->id) selected @endif value="{{$course->id}}">{{$course->name}}</option>
            @endforeach
        </select>
    </div>
</div>





