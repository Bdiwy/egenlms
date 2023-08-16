@extends('management.views.students.showtemplate')

@section('show_parent_content')
<!-- Project table -->
<div class="card mb-4">
    <!-- Notifications -->
    <div class="card-header">
        <h5 class="card-title">Profile Notifications</h5>
        <span class="card-subtitle">Control in how the family gets their notifications</span>
    </div>
    <form action="#">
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
                                <input class="form-check-input" type="checkbox" id="defaultCheck1" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck2" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck3" checked />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Class Reminders</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck4" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck5" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck6" checked />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Courses Update</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck7" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck8" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck9" />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Certificates</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck10" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck11" />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck12" />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-nowrap">Family Status</td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck10" checked />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck11" />
                            </div>
                        </td>
                        <td>
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="defaultCheck12" />
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-body">
            <button type="submit" class="btn btn-primary me-2">Save changes</button>
            <button type="reset" class="btn btn-label-secondary">Discard</button>
        </div>
    </form>
    <!-- /Notifications -->
</div>
<!-- /Project table -->
@endsection
