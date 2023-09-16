{{-- @permission('system-settings') --}}

@extends('management.layouts.app')
@section('styles')

@endsection


@section('content')

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">System Notifications</h5>
            <span class="card-subtitle">Manage how your clients receive their notifications.</span>
        </div>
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
                                    <input name="invoice_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="invoice_by_chat" value="1" type="checkbox"
                                        id="defaultCheck1">

                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="invoice_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="invoice_by_whatsapp" value="1" type="checkbox"
                                        id="defaultCheck2">

                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="invoice_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="invoice_by_email" value="1" type="checkbox"
                                        id="defaultCheck3">


                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Class Reminders</td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="class_reminders_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="class_reminders_by_chat" value="1"
                                        type="checkbox" id="defaultCheck4">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="class_reminders_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="class_reminders_by_whatsapp" value="1"
                                        type="checkbox" id="defaultCheck5">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="class_reminders_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="class_reminders_by_email" value="1"
                                        type="checkbox" id="defaultCheck6">
                                </div>
                            </td>
                        </tr>


                        <tr>
                            <td class="text-nowrap">Class Updates</td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="class_updates_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="class_updates_by_chat" value="1"
                                        type="checkbox" id="defaultCheck4">
                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="class_updates_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="class_updates_by_whatsapp" value="1"
                                        type="checkbox" id="defaultCheck4">
                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="class_updates_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="class_updates_by_email" value="1"
                                        type="checkbox" id="defaultCheck4">
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-nowrap">Courses Update</td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="course_updates_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="course_updates_by_chat" value="1"
                                        type="checkbox" id="defaultCheck7">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="course_updates_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="course_updates_by_whatsapp" value="1"
                                        type="checkbox" id="defaultCheck8">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="course_updates_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="course_updates_by_email" value="1"
                                        type="checkbox" id="defaultCheck9">


                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Certificates</td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="certificate_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="certificate_by_chat" value="1" type="checkbox"
                                        id="defaultCheck10">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="certificate_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="certificate_by_whatsapp" value="1"
                                        type="checkbox" id="defaultCheck11">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="certificate_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="certificate_by_email" value="1"
                                        type="checkbox" id="defaultCheck12">


                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Family Status</td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="family_status_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="family_status_by_chat" value="1"
                                        type="checkbox" id="defaultCheck10">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="family_status_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="family_status_by_whatsapp" value="1"
                                        type="checkbox" id="defaultCheck11">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="family_status_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="family_status_by_email" value="1"
                                        type="checkbox" id="defaultCheck12">

                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Salaries</td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="salaries_by_chat" value="0" type="hidden">
                                    <input class="form-check-input" name="salaries_by_chat" value="1"
                                        type="checkbox" id="defaultCheck10">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="salaries_by_whatsapp" value="0" type="hidden">
                                    <input class="form-check-input" name="salaries_by_whatsapp" value="1"
                                        type="checkbox" id="defaultCheck11">


                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input name="salaries_by_email" value="0" type="hidden">
                                    <input class="form-check-input" name="salaries_by_email" value="1"
                                        type="checkbox" id="defaultCheck12">

                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-body d-flex justify-content-end">
                <button type="submit" class="btn btn-primary me-2">Save changes</button>
                <button type="reset" class="btn btn-label-secondary">Discard</button>
            </div>
    </div>
</div>

@endsection

@section('scripts')
@endsection
{{-- @endpermission --}}