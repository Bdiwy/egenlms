@extends('management.layouts.app')
@section('styles')

@endsection


@permission('notification-settings')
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
                            <th class="text-nowrap text-center"> SELECT OPION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-nowrap">App Notification</td>
                            <td>
                                <select name="" @if (is_null(env('JWT_SECRET'))) disabled @endif id="" class="form-control">
                                    @if (!is_null(env('JWT_SECRET')))
                                        
                                    <option value="0">Off</option>
                                    <option value="1" selected>On</option>
                                    @else
                                    <option selected>Off</option>
                                    <option>On</option>
                                     
                                    @endif
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Invoices</td>
                            <td>
                                <select name="" id="" class="form-control">
                                    <option value="0">Off</option>
                                    <option value="1" selected>As Parent Profile</option>
                                    <option value="2">System Chat</option>
                                    <option value="3">Whats app</option>
                                    <option value="4">Email</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Class Reminders</td>
                            <td>
                                <select name="" id="" class="form-control">
                                    <option value="0">Off</option>
                                    <option value="1" selected>As Parent Profile</option>
                                    <option value="2">System Chat</option>
                                    <option value="3">Whats app</option>
                                    <option value="4">Email</option>
                                </select>
                            </td>
                        </tr>


                        <tr>
                            <td class="text-nowrap">Class Updates</td>
                            <td>
                                <select name="" id="" class="form-control">
                                    <option value="0">Off</option>
                                    <option value="1" selected>As Parent Profile</option>
                                    <option value="2">System Chat</option>
                                    <option value="3">Whats app</option>
                                    <option value="4">Email</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-nowrap">Courses Update</td>
                            <td>
                                <select name="" id="" class="form-control">
                                    <option value="0">Off</option>
                                    <option value="1" selected>As Parent Profile</option>
                                    <option value="2">System Chat</option>
                                    <option value="3">Whats app</option>
                                    <option value="4">Email</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Family Status</td>
                            <td>
                                <select name="" id="" class="form-control">
                                    <option value="0">Off</option>
                                    <option value="1" selected>As Parent Profile</option>
                                    <option value="2">System Chat</option>
                                    <option value="3">Whats app</option>
                                    <option value="4">Email</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-nowrap">Salaries</td>
                            <td>
                                <select name="" id="" class="form-control">
                                    <option value="0">Off</option>
                                    <option value="1" selected>As Parent Profile</option>
                                    <option value="2">System Chat</option>
                                    <option value="3">Whats app</option>
                                    <option value="4">Email</option>
                                </select>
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
@endpermission