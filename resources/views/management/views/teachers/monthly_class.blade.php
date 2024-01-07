@php
use Carbon\Carbon;

$headers = [
$resource['header'] => $resource['route'].'.index',
$resource['action'] => '#',
];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
<div class="col-12 mb-4">
    @include('management.components.header')
</div>



<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

    @include('management.views.teachers.teacher_header')

</div>
<div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')

    <div class="card">
        <div class="card-body">
            <h4 class="mb-4">Monthly Classes</h4>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>Date & Time</th>
                      <th>Student</th>
                      <th>Course & Duration</th>
                      {{-- <th>Left Hours</th> --}}
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody class="table-border-bottom-0">
                    @foreach ($monthly_classes as $class)
                        <tr>
                            <td>{{date('d-m-y',strtotime($class->teacher_date))}} <p> {{date('h:i A',strtotime($class->teacher_time))}} </p></td>
                            <td>
                                @if ($class->type == '3')
                                <span class="badge bg-label-warning">Group</span>
                                @else
                                <a href="{{ route('management.members.show',$class->student_id) }}"> {{student_name($class->student_id) ." ". parent_name($class->parent_id)}}</a> 
                                @endif
                            </td>
                            <td>{{course_name($class->active_course_id)}} <p>Duration <span class="badge bg-primary">({{$class->duration}} min) </span></p></td>
                            {{-- <td>
                                {!! hours_left($class->member_course_id,$class->type) !!}
                            </td> --}}
                            <td><a href="{{route('management.ClassHistory',$class->id)}}" data-status="{{$class->id}}">
                                @if ($class->type =='2')
                                    <span class="badge bg-primary">Trial</span><br>
                                @endif
                                {!! getStatusBadge($class->status) !!}
                                <p><small> Show Details </small></p>
                                </a> </td>
                        </tr>
                    @endforeach

                  </tbody>
                </table>
              </div>
            </div>
    </div>
</div>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        var check = true;
        $('.showPassword').on('click', function(e) {
            e.preventDefault();
            var password = $('.textOfPassword').data('password');
            var stars = '***********';

            if (check) {
                $('.textOfPassword').html(password);
                check = false;
            } else {
                $('.textOfPassword').html(stars);
                check = true;
            }
        });


        $('.activateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Activate</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Activate!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });


        $('.deactivateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Deactive</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Deactive!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

        $('.getDetaislData').on('click', function(e) {
            var token = $(this).data('token');
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('management.teacher.history.getdetails') }}",
                method: 'post',
                data: {
                    "_token": token,
                    "id": id,
                },

                beforeSend: function() {
                    $('#backData').html('<div class="loader"></div>');
                },
                success: function(data) {
                    if (data.status == '1') {
                        console.log(data.msg);
                        $('#backData').html(data.msg);
                    }
                },

            })
        });
    </script>
@endsection