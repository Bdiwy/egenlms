<div class="box-body">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>

    <label class="fw-bolder mt-2"> Select Category Members </label>
    <select id="select2_course_select" class="select2 form-select col-md-12"
                    data-placeholder="Filter Categories" name="member_id[]" multiple="multiple">
                    @foreach ($members as $member)
                        <option
                        @if($category->members!=null)
                            @if(in_array($member->id,json_decode($category->members)))
                            selected
                            @endif
                        @endif
                        value="{{ $member->id }}" >{{ $member->first_name }} {{ $member->last_name }} </option>
                    @endforeach
    </select>


</div>



