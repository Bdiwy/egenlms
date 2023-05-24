@php
    use App\Models\Country;
        $headers = [
                $resource['header'] => $resource['route'].'.index',
                $resource['action'] => '#',
            ];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))
@section('styles')

<link href="{{asset('storage/admin/src/plugins/css/light/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">
<link href="{{asset('storage/admin/src/plugins/css/dark/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">

@endsection
@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                {{ Form::open(array('route'=>[$resource['route']. '.store'],'files'=>false, 'class' => 'students_form')) }}
                <div class="box-body">
                    @include('management.views.' .$resource['view']. '.form')
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                </div>
                {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script>
        $(function () {
            'use strict';

            $('.students_form').on('submit',function (e) {
                $('.sbmit_btn').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            })

        });
    </script>


<script>
    $(document).ready(function() {
        $('.basic-multiple').select2();
    });
</script>

<script>
    $('#selectParent').on('change', function (e) {
    // Do something
    console.log('yes selected ');
  //   var value = event.target.value;
  //   console.log(value);
    const options = e.target.options;
    const selectedOptions = [];
    const selectedValues = [];
  
    for (let i = 0; i < options.length; i++) {
      if (options[i].selected) {
        selectedOptions.push(options[i]);
        selectedValues.push(options[i].value);
      }
    }
  
    console.log(selectedOptions);
    console.log(selectedValues);
  
  
      var url = ("{{ url('management/get-member-courses-by-parent') }}");
      // console.log(val)
      $('#MemberCoursesInvoice').val(0);
      $('#selectMemberCourses').empty();
      $.ajax({
          url: url,
          type: 'post',
          data: {
                student_id: selectedValues,
                _token: "{{ csrf_token() }}",
              },
          success: function(data) {
                $('#currency').empty();
                data.data.forEach((item)=> {
                    console.log(item);
                $('#selectMemberCourses').append(`<option value="${ item.id }">${ item.name}</option>`);
              });
              $('#currency').append(data.currency);
  
          }
  
  
  
      });
    
  
  });
  </script>

<script>
    $('#selectMemberCourses').on('change', function (e) {
    // Do something
    console.log('yes member course selected ');
  //   var value = event.target.value;
  //   console.log(value);
    const options = e.target.options;
    const selectedOptions = [];
    const selectedValues = [];
  
    for (let i = 0; i < options.length; i++) {
      if (options[i].selected) {
        selectedOptions.push(options[i]);
        selectedValues.push(options[i].value);
      }
    }
  
    console.log(selectedOptions);
    console.log(selectedValues);
  
  
      var url = ("{{ url('management/calculate-member-courses-total-price') }}");
      // console.log(val)
      $('#MemberCoursesInvoice').val(0);
      $.ajax({
          url: url,
          type: 'post',
          data: {
                member_courses_id: selectedValues,
                _token: "{{ csrf_token() }}",
              },
          success: function(data) {
            console.log('data = '+data);
            $('#MemberCoursesInvoice').val(data);
              //   $('#MemberCoursesInvoice').empty();
            //     data.forEach((item)=> {
            //         
            //     $('#MemberCoursesInvoice').append(`<option value="${ item.id }">${ item.name}</option>`);
            //   });
  
          }
  
  
  
      });
    
  
  });
  </script>

@endsection
