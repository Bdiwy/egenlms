<div class="row">
    <div class="col-12 mb-3">
        <div class="pb-10 pb-lg-15">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>

    </div>





    <div class="col-md-6">

        @if($students!=null)
            
        
        <label class="fw-bolder mt-3">Parents</label>
        <select name="parent_id" required class="form-select" id="selectParent">
            <option selected disabled>Choose Parent</option>
            @foreach($students as $student)

                <option value="{{  $student->id }}"
                    >{{$student->first_name}}  {{$student->last_name}}</option>
            @endforeach
        </select>
        @else
        <input hidden name="parent_id" value="{{ $student->id }}">
        @endif

        <label class="fw-bolder mt-3">
            <span class="required">Invoice Date </span>
            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
        </label>
        <div class="mb-10 fv-row col-12">
                <div class='input-group date' id='datetimepicker6'>
                    <input type='date'  required name="date" required placeholder="Date Time"
                    value="{{ $todayDate }}" readonly
                     class="form-control"   />
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
            </div>
        </div>



    </div>
    <div class="col-md-6">

        <label class="fw-bolder mt-3">Family Member Courses</label>
        <select name="member_course_id" required class="form-select basic-multiple" id="selectMemberCourses" multiple>
            <option  disabled>Choose Family Member Courses</option>
            @foreach($member_courses as $course)

                <option value="{{  $course->id }}" >{{$course->course->name}} ( for student : {{$course->family_member->name}} ) </option>
            @endforeach
        </select>


        <label class="fw-bolder mt-3">
            <span class="required">Invoice Price</span>
            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
        </label>
        <div class="mb-10 fv-row col-8">
                <div class='input-group date' id='datetimepicker6'>
                    <input type='number'  required name="invoice_price" required id="MemberCoursesInvoice"
                    value="0" readonly
                     class="form-control"   />
                    <label class='form-control' id="currency"> {{$currency}} </label>
            </div>
        </div>

    </div>

</div>



