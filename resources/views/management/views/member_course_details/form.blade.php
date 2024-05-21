
<div class="row"  >
    <h4 style="    text-align: center;font-weight: bold;">One Session from Schedule for Student : {{ $item->name }} {{ $parent->first_name }}</h4>
    <h5 style="    text-align: center;">Available Hours Count  <span style="background-color: #f0ad4e;border-radius: 10px;padding: 3px 7px;"> {{ $available_hours_count }} </span></h5>
    <div class="col-md-12">


        <div class="form-check mb-3">

            <label class="form-check-label" for="flexCheckDefault">
                {{ $memberCourseDetails->day  }}
            </label>

            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                from time
            </label>
            <input type="time" name="time"
                @if(isset($memberCourseDetails->time))
                    @if($memberCourseDetails->time)
                        value="{{ $memberCourseDetails->time }}"
                    @else

                    @endif
                @else

                @endif
            >
            {{-- @dd($memberCourseDetails->duration) --}}

            <label class="fw-bolder " style="margin-left: 5%">Duration (min)</label>
            <select name="duration" required class="form-select w-auto d-inline" style="margin-right: 5%">

                <option
                    @if(isset($memberCourseDetails->duration))
                        @if($memberCourseDetails->duration==30)
                        selected
                        @endif
                    @endif
                value="30" >30</option>
                <option
                    @if(isset($memberCourseDetails->duration))
                        @if($memberCourseDetails->duration==15)
                            selected
                    @endif
                    @endif
                    value="15">15</option>
                <option
                    @if(isset($memberCourseDetails->duration))
                        @if($memberCourseDetails->duration==40)
                            selected
                    @endif
                    @endif
                    value="40">40</option>
                <option
                    @if(isset($memberCourseDetails->duration))
                        @if($memberCourseDetails->duration==45)
                        selected
                        @endif
                    @endif
                value="45">45</option>

                <option
                    @if(isset($memberCourseDetails->duration))
                        @if($memberCourseDetails->duration==60)
                        selected
                        @endif
                    @endif
                value="60">60</option>

            </select>


            <label class="fw-bolder mt-3">
                <span class="required">Session Date </span>
                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the Subject."></i>
            </label>
            <div class="mb-10 fv-row col-2" style="display: inline-block;">
                    <div class='input-group date' id='datetimepicker6'>
                        <input type='date' id="Date_Time" required name="date" required placeholder="Date"

                        @if(isset($resource['action']) && $resource['action']=='Edit')
                            value="{{$memberCourseDetails->date}}"
                        @else
                              value="{{ old('start_date')  }}"
                        @endif

                        class="form-control  "   />
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                </div>
            </div>

        </div>

    </div>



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
