@extends('management.views.students.showtemplate')

@section('show_parent_content')
    <!-- Project table -->
    <div class="card mb-4">
        <!-- Notifications -->
        <div class="card-header">
            <h5 class="card-title">Profile Notifications</h5>
            <span class="card-subtitle">Control in how the family gets their notifications</span>
        </div>
        {{ Form::open(['route' => [$resource['route'] . '.store_notifications', $data->id], 'files' => false, 'class' => 'notifications_form']) }}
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
                        <td class="text-nowrap">Invoices</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="invoice_by_chat" disabled value="0" type="hidden" />
                                <input class="form-check-input" disabled name="invoice_by_chat" value="1"
                                    type="checkbox" id="defaultCheck1" @if (
                                        $data->user_notification_settings->where('key', 'invoice_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'invoice_by_chat')->first()->value == 1) checked @endif />

                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="invoice_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="invoice_by_whatsapp" value="1" type="checkbox"
                                    id="defaultCheck2" @if (
                                        $data->user_notification_settings->where('key', 'invoice_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'invoice_by_whatsapp')->first()->value == 1) checked @endif />

                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="invoice_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="invoice_by_email" value="1" type="checkbox"
                                    id="defaultCheck3" @if (
                                        $data->user_notification_settings->where('key', 'invoice_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'invoice_by_email')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Invoices Reminders</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="invoice_reminders_by_chat" disabled value="0" type="hidden" />
                                <input class="form-check-input" disabled name="invoice_reminders_by_chat" value="1"
                                    type="checkbox" id="defaultCheck1" @if (
                                        $data->user_notification_settings->where('key', 'invoice_reminders_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'invoice_reminders_by_chat')->first()->value == 1) checked @endif />

                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="invoice_reminders_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="invoice_reminders_by_whatsapp" value="1"
                                    type="checkbox" id="defaultCheck2" @if (
                                        $data->user_notification_settings->where('key', 'invoice_reminders_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'invoice_reminders_by_whatsapp')->first()->value == 1) checked @endif />

                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="invoice_reminders_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="invoice_reminders_by_email" value="1"
                                    type="checkbox" id="defaultCheck3" @if (
                                        $data->user_notification_settings->where('key', 'invoice_reminders_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'invoice_reminders_by_email')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-nowrap">Class Reminders</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="class_reminders_by_chat" value="0" type="hidden" />
                                <input class="form-check-input" name="class_reminders_by_chat" value="1"
                                    type="checkbox" id="defaultCheck4" @if (
                                        $data->user_notification_settings->where('key', 'class_reminders_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'class_reminders_by_chat')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="class_reminders_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="class_reminders_by_whatsapp" value="1"
                                    type="checkbox" id="defaultCheck5" @if (
                                        $data->user_notification_settings->where('key', 'class_reminders_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'class_reminders_by_whatsapp')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="class_reminders_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="class_reminders_by_email" value="1"
                                    type="checkbox" id="defaultCheck6" @if (
                                        $data->user_notification_settings->where('key', 'class_reminders_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'class_reminders_by_email')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                    </tr>


                    <tr>
                        <td class="text-nowrap">Class Updates</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="class_updates_by_chat" value="0" type="hidden" />
                                <input class="form-check-input" name="class_updates_by_chat" value="1"
                                    type="checkbox" id="defaultCheck4" @if (
                                        $data->user_notification_settings->where('key', 'class_updates_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'class_updates_by_chat')->first()->value == 1) checked @endif />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="class_updates_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="class_updates_by_whatsapp" value="1"
                                    type="checkbox" id="defaultCheck4"
                                    @if (
                                        $data->user_notification_settings->where('key', 'class_updates_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'class_updates_by_whatsapp')->first()->value == 1) checked @endif />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="class_updates_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="class_updates_by_email" value="1"
                                    type="checkbox" id="defaultCheck4"
                                    @if (
                                        $data->user_notification_settings->where('key', 'class_updates_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'class_updates_by_email')->first()->value == 1) checked @endif />
                            </div>
                        </td>
                    </tr>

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
                        <td class="text-nowrap">Certificates</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="certificate_by_chat" value="0" type="hidden" />
                                <input class="form-check-input" name="certificate_by_chat" value="1"
                                    type="checkbox" id="defaultCheck10"
                                    @if (
                                        $data->user_notification_settings->where('key', 'certificate_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'certificate_by_chat')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="certificate_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="certificate_by_whatsapp" value="1"
                                    type="checkbox" id="defaultCheck11"
                                    @if (
                                        $data->user_notification_settings->where('key', 'certificate_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'certificate_by_whatsapp')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="certificate_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="certificate_by_email" value="1"
                                    type="checkbox" id="defaultCheck12"
                                    @if (
                                        $data->user_notification_settings->where('key', 'certificate_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'certificate_by_email')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Family Status</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="family_status_by_chat" value="0" type="hidden" />
                                <input class="form-check-input" name="family_status_by_chat" value="1"
                                    type="checkbox" id="defaultCheck10"
                                    @if (
                                        $data->user_notification_settings->where('key', 'family_status_by_chat')->first() &&
                                            $data->user_notification_settings->where('key', 'family_status_by_chat')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="family_status_by_whatsapp" value="0" type="hidden" />
                                <input class="form-check-input" name="family_status_by_whatsapp" value="1"
                                    type="checkbox" id="defaultCheck11"
                                    @if (
                                        $data->user_notification_settings->where('key', 'family_status_by_whatsapp')->first() &&
                                            $data->user_notification_settings->where('key', 'family_status_by_whatsapp')->first()->value == 1) checked @endif />


                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input name="family_status_by_email" value="0" type="hidden" />
                                <input class="form-check-input" name="family_status_by_email" value="1"
                                    type="checkbox" id="defaultCheck12"
                                    @if (
                                        $data->user_notification_settings->where('key', 'family_status_by_email')->first() &&
                                            $data->user_notification_settings->where('key', 'family_status_by_email')->first()->value == 1) checked @endif />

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
    <!-- /Project table -->
@endsection
