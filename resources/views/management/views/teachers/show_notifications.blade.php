@php
    use Carbon\Carbon;

    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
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
    <div class="card mb-4">
        <!-- Notifications -->
        <div class="card-header">
            <h5 class="card-title">Profile Notifications</h5>
            <span class="card-subtitle">Control in how the teacher gets their notifications</span>
        </div>
    {{ Form::open(array('route'=>[$resource['route']. '.store_notifications',$data->id],'files'=>false, 'class' => 'notifications_form')) }}
        <div class="table-responsive">
            <table class="table border-top table-striped">
                <thead>
                    <tr>
                        <th class="text-nowrap">Categorization</th>
                        <th class="text-nowrap text-center"> SYSTEM CHAT</th>
                        <th class="text-nowrap text-center"> WHATS APP</th>
                        <th class="text-nowrap text-center"> EMAIL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-nowrap">Courses Update</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="course_updates_by_chat" value="0" type="hidden" />
                                <input class="form-check-input" name="course_updates_by_chat" value="1"
                                    type="checkbox" id="defaultCheck7"
                                    @if (
                                        $data->user_notification_settings->where('key', 'course_updates_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'course_updates_by_chat')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="course_updates_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="course_updates_by_whatsapp" value="1"
                                    type="checkbox" id="defaultCheck8"
                                    @if (
                                        $data->user_notification_settings->where('key', 'course_updates_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'course_updates_by_whatsapp')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="course_updates_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="course_updates_by_email" value="1"
                                    type="checkbox" id="defaultCheck9"
                                    @if (
                                        $data->user_notification_settings->where('key', 'course_updates_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'course_updates_by_email')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Class Reminders</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="class_reminders_by_chat" value="0" type="hidden"  />
                                <input class="form-check-input" name="class_reminders_by_chat" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','class_reminders_by_chat')->first() && $data->user_notification_settings->where('key','class_reminders_by_chat')->first()->value==1)
                                    checked
                                @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="class_reminders_by_whatsapp" value="0" type="hidden"  />
                                <input class="form-check-input" name="class_reminders_by_whatsapp" value="1" type="checkbox" id="defaultCheck5"
                                @if($data->user_notification_settings->where('key','class_reminders_by_whatsapp')->first() && $data->user_notification_settings->where('key','class_reminders_by_whatsapp')->first()->value==1)
                                    checked
                                @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="class_reminders_by_email" value="0" type="hidden"  />
                                <input class="form-check-input" name="class_reminders_by_email" value="1" type="checkbox" id="defaultCheck6"
                                @if($data->user_notification_settings->where('key','class_reminders_by_email')->first() && $data->user_notification_settings->where('key','class_reminders_by_email')->first()->value==1)
                                    checked
                                @endif />


                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-nowrap">Class Updates</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="class_updates_by_chat" value="0" type="hidden"  />
                                <input class="form-check-input" name="class_updates_by_chat" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','class_updates_by_chat')->first() && $data->user_notification_settings->where('key','class_updates_by_chat')->first()->value==1)
                                    checked
                                @endif />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="class_updates_by_whatsapp" value="0" type="hidden"  />
                                <input class="form-check-input" name="class_updates_by_whatsapp" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','class_updates_by_whatsapp')->first() && $data->user_notification_settings->where('key','class_updates_by_whatsapp')->first()->value==1)
                                    checked
                                @endif />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="class_updates_by_email" value="0" type="hidden"  />
                                <input class="form-check-input" name="class_updates_by_email" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','class_updates_by_email')->first() && $data->user_notification_settings->where('key','class_updates_by_email')->first()->value==1)
                                    checked
                                @endif />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Salary</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="salary_by_chat" value="0" type="hidden"  />
                                <input class="form-check-input" name="salary_by_chat" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','salary_by_chat')->first() && $data->user_notification_settings->where('key','salary_by_chat')->first()->value==1)
                                    checked
                                @endif />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="salary_by_whatsapp" value="0" type="hidden"  />
                                <input class="form-check-input" name="salary_by_whatsapp" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','salary_by_whatsapp')->first() && $data->user_notification_settings->where('key','salary_by_whatsapp')->first()->value==1)
                                    checked
                                @endif />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input  name="salary_by_email" value="0" type="hidden"  />
                                <input class="form-check-input" name="salary_by_email" value="1" type="checkbox" id="defaultCheck4"
                                @if($data->user_notification_settings->where('key','salary_by_email')->first() && $data->user_notification_settings->where('key','salary_by_email')->first()->value==1)
                                    checked
                                @endif />
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
        <div class="card-body">
            @permission('save-notificaion-changes')
            <button type="submit" class="btn btn-primary me-2">Save changes</button>
            @endpermission
            <button type="reset" class="btn btn-label-secondary">Discard</button>
        </div>
        {{ Form::close() }}
        <!-- /Notifications -->
    </div>


</div>



@endsection
@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/popper/popper.js')}}"></script>
<script src="{{ asset('storage/assets/js/ui-modals.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
<script src="{{ asset('storage/assets/js/config.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>
<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>


<script>


$('.deleteStud').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            html: `Are you sure you want to <strong>Delete</strong> ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes, Delete!",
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

</script>
@endsection
