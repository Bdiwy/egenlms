<div class="pb-10 pb-lg-15">
    <h2 class="fw-bolder">Student information</h2>
</div>

<label class="fw-bolder mt-3">Student name</label>

{!!Form::text('name', null, array('id' => 'f_name', 'placeholder'=>'Student name', 'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}

<label class="fw-bolder mt-3">اسم الطالب </label>

{!!Form::text('name_ar', null, array('id' => 'f_name_ar', 'placeholder'=>'اسم الطالب ', 'class'=>'form-control'. ($errors->has('name_ar') ? ' is-invalid' : null)))!!}



<label class="fw-bolder mt-3">Language</label>

<select name="language" class="form-control {{ ($errors->has('language') ? ' is-invalid' : null)}}">
    <option value="" disabled>Select language</option>
    @foreach($languages as $language)
    <option value="{{$language->id}}" @if(isset($item) && $item->language==$language->id) selected @endif >{{$language->name}} ({{$language->name_native}})</option>
    @endforeach
</select>

<div class="row">
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Student Gender</label>
        <select name="gender" id="gender" class="form-select {{ ($errors->has('gender') ? ' is-invalid' : null)}}" data-mce-placeholder="Select gender" data-control="select2"
                data-hide-search="true" data-placeholder="Choose gender">
            <option disabled>Choose gender</option>
            <option @if(isset($item) && $item->gender=='male') selected @endif value="male">Male</option>
            <option @if(isset($item) && $item->gender=='female') selected @endif value="female">Female</option>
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
        <textarea name="teacher_note" placeholder="Teacher Notes"  class="form-control" rows="3">@if(isset($item)) {{$item->teacher_note}} @endif</textarea>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Admin Notes </label><small> [optional]</small>
        <textarea name="admin_note" placeholder="Admin Notes" class="form-control" rows="3">@if(isset($item)) {{$item->admin_note}} @endif</textarea>
    </div>
</div>






