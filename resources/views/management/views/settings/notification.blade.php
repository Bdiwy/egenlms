@extends('management.layouts.app')
@section('styles')
@endsection


@permission('notification-settings')
    @section('content')
        <div class="col-12">
            <div class="card">
                <form action="{{ route('management.notificationupdate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $data->id }}">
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
                                        <select name="appnotifiy" @if (is_null(env('JWT_SECRET'))) disabled @endif
                                            id="" class="form-control">
                                            @if (!is_null(env('JWT_SECRET')))
                                                <option value="0" {{ $data->appnotifiy == '0' ? 'selected' : '' }}>Off
                                                </option>
                                                <option value="1" {{ $data->appnotifiy == '1' ? 'selected' : '' }}>On
                                                </option>
                                            @else
                                                <option selected>Off</option>
                                            @endif
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Invoices</td>
                                    <td>
                                        <select name="invoice" id="" class="form-control">
                                            <option value="0" {{ $data->invoice == '0' ? 'selected' : '' }}>Off</option>
                                            <option value="1" {{ $data->invoice == '1' ? 'selected' : '' }}>As
                                                Profile
                                            </option>
                                            <option value="2" {{ $data->invoice == '2' ? 'selected' : '' }} disabled>System Chat
                                            </option>
                                            <option value="3" {{ $data->invoice == '3' ? 'selected' : '' }}>Whats app
                                            </option>
                                            <option value="4" {{ $data->invoice == '4' ? 'selected' : '' }}>Email</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Invoices Reminder</td>
                                    <td>
                                        <select name="invoicereminder" id="" class="form-control">
                                            <option value="0" {{ $data->invoicereminder == '0' ? 'selected' : '' }}>Off</option>
                                            <option value="1" {{ $data->invoicereminder == '1' ? 'selected' : '' }}>As
                                                Profile
                                            </option>
                                            <option value="2" {{ $data->invoicereminder == '2' ? 'selected' : '' }} disabled>System Chat
                                            </option>
                                            <option value="3" {{ $data->invoicereminder == '3' ? 'selected' : '' }}>Whats app
                                            </option>
                                            <option value="4" {{ $data->invoicereminder == '4' ? 'selected' : '' }}>Email</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Class Reminders Teacher</td>
                                    <td>
                                        <select name="classreminderteacher" id="" class="form-control">
                                            <option value="0" {{ $data->classreminderteacher == '0' ? 'selected' : '' }}>Off
                                            </option>
                                            <option value="1" {{ $data->classreminderteacher == '1' ? 'selected' : '' }}>As

                                                Profile</option>
                                            <option value="2" {{ $data->classreminderteacher == '2' ? 'selected' : '' }} disabled>System
                                                Chat
                                            </option>
                                            <option value="3" {{ $data->classreminderteacher == '3' ? 'selected' : '' }}>Whats
                                                app
                                            </option>
                                            <option value="4" {{ $data->classreminderteacher == '4' ? 'selected' : '' }}>Email
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Class Update</td>
                                    <td>
                                        <select name="class_updates" id="" class="form-control">
                                            <option value="0" {{ $data->class_updates == '0' ? 'selected' : '' }}>Off
                                            </option>
                                            <option value="1" {{ $data->class_updates == '1' ? 'selected' : '' }}>As

                                                Profile</option>
                                            <option value="2" {{ $data->class_updates == '2' ? 'selected' : '' }} disabled>System
                                                Chat
                                            </option>
                                            <option value="3" {{ $data->class_updates == '3' ? 'selected' : '' }}>Whats
                                                app
                                            </option>
                                            <option value="4" {{ $data->class_updates == '4' ? 'selected' : '' }}>Email
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Class Reminders Student</td>
                                    <td>
                                        <select name="classreminder" id="classreminder" class="form-control">
                                            <option value="0" {{ $data->classreminder == '0' ? 'selected' : '' }}>Off
                                            </option>
                                            <option value="1" {{ $data->classreminder == '1' ? 'selected' : '' }}>As

                                                Profile</option>
                                            <option value="2" {{ $data->classreminder == '2' ? 'selected' : '' }} disabled>System
                                                Chat
                                            </option>
                                            <option value="3" {{ $data->classreminder == '3' ? 'selected' : '' }}>Whats
                                                app
                                            </option>
                                            <option value="4" {{ $data->classreminder == '4' ? 'selected' : '' }}>Email
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Courses Update Teacher</td>
                                    <td>
                                        <select name="course_updates" id="" class="form-control">
                                            <option value="0" {{ $data->course_updates == '0' ? 'selected' : '' }}>Off
                                            </option>
                                            <option value="1" {{ $data->course_updates == '1' ? 'selected' : '' }}>As

                                                Profile</option>
                                            <option value="2" {{ $data->course_updates == '2' ? 'selected' : '' }} disabled>System
                                                Chat
                                            </option>
                                            <option value="3" {{ $data->course_updates == '3' ? 'selected' : '' }}>Whats
                                                app
                                            </option>
                                            <option value="4" {{ $data->course_updates == '4' ? 'selected' : '' }}>Email
                                            </option>

                                            <div class="form-check form-check-inline mt-5">
                                                <input class="form-check-input" type="checkbox" name="columnteacher2" value="1" {{ $drop->columnteacher2 ? 'checked' : '' }} />
                                                <label class="form-check-label" for="inlineCheckbox1">Create</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="columnteacher3" value="1" {{ $drop->columnteacher3 ? 'checked' : '' }} />
                                                <label class="form-check-label" for="inlineCheckbox2">Edit</label>
                                            </div>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Courses Update Student</td>
                                    <td>
                                        <select name="courseupdates_student" id="" class="form-control">
                                            <option value="0" {{ $data->courseupdates_student == '0' ? 'selected' : '' }}>Off
                                            </option>
                                            <option value="1" {{ $data->courseupdates_student == '1' ? 'selected' : '' }}>As

                                                Profile</option>
                                            <option value="2" {{ $data->courseupdates_student == '2' ? 'selected' : '' }} disabled>System
                                                Chat
                                            </option>
                                            <option value="3" {{ $data->courseupdates_student == '3' ? 'selected' : '' }}>Whats
                                                app
                                            </option>
                                            <option value="4" {{ $data->courseupdates_student == '4' ? 'selected' : '' }}>Email
                                            </option>
                                            <div class="form-check form-check-inline mt-5">
                                                <input class="form-check-input" type="checkbox" name="columnstudent2" value="1" {{ $drop->columnstudent2 ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="inlineCheckbox1">Create</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="columnstudent3" value="1" {{ $drop->columnstudent3 ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="inlineCheckbox2">Edit</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="columnstudent4" value="1" {{ $drop->columnstudent4 ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="inlineCheckbox3">Status</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="columnstudent5" value="1" {{ $drop->columnstudent5 ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="inlineCheckbox4">Complete</label>
                                            </div>

                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Family Status</td>
                                    <td>
                                        <select name="family_status" id="" class="form-control">
                                            <option value="0" {{ $data->family_status == '0' ? 'selected' : '' }}>Off
                                            </option>
                                            <option value="1" {{ $data->family_status == '1' ? 'selected' : '' }}>As

                                                Profile</option>
                                            <option value="2" {{ $data->family_status == '2' ? 'selected' : '' }} disabled>System
                                                Chat
                                            </option>
                                            <option value="3" {{ $data->family_status == '3' ? 'selected' : '' }}>Whats
                                                app
                                            </option>
                                            <option value="4" {{ $data->family_status == '4' ? 'selected' : '' }}>Email
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap">Salaries</td>
                                    <td>
                                        <select name="salaries" id="" class="form-control">
                                            <option value="0" {{ $data->salaries == '0' ? 'selected' : '' }}>Off</option>
                                            <option value="1" {{ $data->salaries == '1' ? 'selected' : '' }}>As
                                                Profile
                                            </option>
                                            <option value="2" {{ $data->salaries == '2' ? 'selected' : '' }} disabled>System Chat
                                            </option>
                                            <option value="3" {{ $data->salaries == '3' ? 'selected' : '' }}>Whats app
                                            </option>
                                            <option value="4" {{ $data->salaries == '4' ? 'selected' : '' }}>Email
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="card-body d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary me-2">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endsection

    @section('scripts')
    @endsection
@endpermission
