<?php

use App\Exports\CourseDetailsExport;

use Carbon\Carbon;
use App\Models\OTP;
use Carbon\Factory;
use App\Models\User;
use GuzzleHttp\Client;
use App\Models\Country;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use Carbon\CarbonPeriod;
use Maatwebsite\Excel\Facades\Excel;
use App\Mail\BackupEmail;

use Nette\Utils\DateTime;
use App\Mail\InvoiceEmail;
use App\Models\Permission;
use Carbon\CarbonTimeZone;
use App\Mail\ClassReminder;
use App\Mail\ResetPassword;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
use Illuminate\Http\Request;
use App\Mail\ManagementEmail;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\DefaultMemberCourse;
use App\Models\MemberCourseDetails;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartMeetingController;
use App\Http\Controllers\Management\PdfController;
use App\Http\Controllers\Management\ChatController;
use App\Http\Controllers\Management\TestController;
use App\Http\Controllers\Management\GroupController;
use App\Http\Controllers\Management\ConflictContrller;
use App\Http\Controllers\Management\ProfileController;
use App\Http\Controllers\Management\StudentController;
use App\Http\Controllers\Management\SettingsController;
use App\Http\Controllers\Management\FamilyMemberController;
use App\Http\Controllers\Management\StudentCategoriesController;
use App\Http\Controllers\Management\TeacherCategoriesController;

Route::get('/admin', function () {
    return redirect('/management/home');
})->name('admin');

Route::get('/management', function () {
    return redirect('/management/home');
});

Route::prefix('management')->namespace('Management')->name('management.')->group(function () {
    Route::get('signin', 'LoginController@index')->name('login.form');
    Route::post('signin', 'LoginController@login')->name('login');
    Route::get('forgot-password', 'LoginController@forgotPasswordForm')->name('forgotPasswordForm');
    Route::post('forgot-password', 'LoginController@forgotPassword')->name('forgotPassword');
    Route::get('update-password', 'LoginController@updatePasswordForm')->name('updatePasswordForm');
    Route::post('update-password', 'LoginController@updatePassword')->name('updatePassword');
});


Route::get('run', function () {
    return true;
});

Route::prefix('management')->namespace('Management')->name('management.')->middleware(['auth'])->group(function () {
    # Home page

    Route::get('nullable-group', function () {
        return view('get_all_null');
    });
    Route::get('nullable-group-teacher', function () {
        return view('get_all_null_teacher');
    });

    Route::get('update-nullable-group-student', function () {
        $students = Student::select('id', 'group_name', 'phone')->whereNull('group_id')->get();
        $con = new Controller;
        foreach ($students as $student) {
            $group_name = $student->group_id;
            $groupID = $con->getGroupId($group_name, $student->phone);
            Student::find($student->id)->update([
                'group_id' => $groupID
            ]);
        }
    });

    Route::get('update-nullable-group-teacher', function () {

        $students = Teacher::select('id', 'group_name')->whereNull('group_id')->get();
        $con = new Controller;
        foreach ($students as $student) {
            $group_name = $student->group_id;
            $groupID = $con->getGroupId($group_name, $student->phone);
            Teacher::find($student->id)->update([
                'group_id' => $groupID
            ]);
        }
    });
    Route::get('/export', function () {
        $data = json_decode(request()->get('data'), true); // Get the data array from the request
        return Excel::download(new CourseDetailsExport($data), 'Dashboard_Data.xlsx');
    })->name('home-details');
    Route::get('export-course', 'MemberCourseController@export')->name('export-courses');
    Route::get('export-class/{id}', 'MemberCourseDetailsController@exportclass')->name('export-classes');
    Route::get('home', 'HomeController@index')->name('home');
    Route::get('search', 'HomeController@search')->name('search');
    Route::get('get-data', 'HomeController@getdata')->name('getdata');
    Route::get('get-helper-data', 'HomeController@getHelpersData')->name('getHelperData');
    Route::get('filters-result', 'HomeController@filterResult')->name('filters.result');
    Route::get('home-trial', 'HomeController@trial')->name('home.trial');

    Route::get('total-queues', 'QueuesController@index')->name('total-queues');
    Route::post('inprogress-queues', 'QueuesController@inprogress');
    Route::post('reverse-queues', 'QueuesController@reversequeues');
    Route::post('close-queues', 'QueuesController@closequeues');
    Route::post('send-whatsapp-msg', 'HomeController@sendWhatsappMessage');

    Route::post('send-wa-message', 'QueuesController@deletequeues');

    Route::get('get-teacher-hour-rate', 'TeacherController@getTeacherHourRate');
    Route::get('get-parent-hour-rate', 'StudentController@getParentHourRate');

    Route::get('total-cancel-request', 'CancelrequestController@index')->name('total-cancel-request');
    Route::get('total-report-request', 'CancelrequestController@indexRport')->name('total-report-request');
    Route::post('approve-request', 'CancelrequestController@approve_request');
    Route::post('approve-report-request', 'CancelrequestController@approve_report_quest');
    // routes/web.php
    Route::get('/generate-pdf', 'CancelrequestController@generatePDF');

    Route::get('total-trial-requests', 'TrialController@getTrialRequests')->name('total-trial-requests');
    Route::get('returning', 'StudentController@returning')->name('returning-students');
    Route::get('teacher-requests', 'TeacherController@getRequests')->name('teacher-requests');

    Route::PUT('update-returning', 'StudentController@update_returning')->name('update-returning');
    # Families
    Route::resource('families', 'StudentController');
    Route::get('families/create-student-from-request/{request_id}', 'StudentController@createStudentFromRequest')->name('families.create_student_from_request');
    Route::get('families/basic-information/{id}', 'StudentController@show')->name('families.showy');
    Route::get('families/show-billing/{id}', 'StudentController@show_billing')->name('families.show_billing');
    Route::get('families/show-task-notes/{id}', 'StudentController@show_task_notes')->name('families.show_task_notes');
    Route::get('families/show-notifications/{id}', 'StudentController@show_notifications')->name('families.show_notifications');
    Route::post('families/store-notifications/{id}', 'StudentController@store_notifications')->name('families.store_notifications');
    Route::post('send-report-again/{id}', 'StudentController@send_report_again')->name('send_report_again');
    Route::get('students-category', 'StudentController@category')->name('students.category');
    Route::get('families/edit-timezone/{id}', [StudentController::class, 'editTimeZoneParent'])->name('editTimeZoneParent');
    Route::post('updateTimeZoneParent/{id}', [StudentController::class, 'updateTimeZoneParent'])->name('updateTimeZoneParent');
    Route::get('teachers/edit-timezone/{id}', [\App\Http\Controllers\Management\TeacherController::class, 'editTimeZoneTeacher'])->name('teachers.editTimeZoneTeacher');
    Route::post('updateTimeZoneTeacher/{id}', [\App\Http\Controllers\Management\TeacherController::class, 'updateTimeZoneTeacher'])->name('teachers.updateTimeZoneTeacher');

    Route::post('login_as_student', [\App\Http\Controllers\Management\StudentController::class, 'login_as_student'])->name('student.login_as');
    Route::post('login_as_teacher', [\App\Http\Controllers\Management\TeacherController::class, 'login_as_teacher'])->name('teacher.login_as');

    //notes
    Route::PATCH('families/show-task-notes/{id}/{notes_id}', [StudentController::class, 'edit_note'])->name('families.edit_note');
    Route::DELETE('families/show-task-notes/{id}/{notes_id}', [StudentController::class, 'delete_note'])->name('families.delete_note');
    Route::post('families/edit-languageNotify/{id}', [StudentController::class, 'editLanguageNotify'])->name('editLanguageNotify');

    Route::get('families/show-settings/{id}', 'StudentController@show_settings')->name('families.show_settings');

    Route::post('teachers/edit-languageNotify/{id}', [\App\Http\Controllers\Management\TeacherController::class, 'editLanguageNotify'])->name('teachers.editLanguageNotify');
    // suspend
    Route::get('families/suspend/{id}', 'StudentController@suspend')->name('families.suspend');
    Route::post('families/suspend/{id}/apply', 'StudentController@applySuspend')->name('families.suspend.apply');

    Route::get('family/create-family', 'StudentController@create')->name('create.family'); # just to side menu to add active class
    // invoices
    Route::get('families/{id}/invoices/combiend', 'StudentController@combiendInvoice')->name('families.invoice.combiend');
    Route::get('families/{id}/invoices/{student_id}/detailed', 'StudentController@detailedInvoice')->name('families.invoice.detailed');

    # Search Schedule
    // Route::resource('searchschedule', 'SearchScheduleController');
    Route::get('search-schedule', 'SearchScheduleController@index')->name('search-schedule');
    Route::get('request-schedule/{parent_id}/{student_id}', 'SearchScheduleController@request_schedule')->name('request-schedule');
    Route::post('search-available-teacher', 'SearchScheduleController@search_available_teacher')->name('search.teacher_available');
    Route::get('search-in-category-teacher', 'SearchScheduleController@search_in_category_teacher')->name('search.search_in_category_teacher');
    Route::get('search-in-category-student', 'SearchScheduleController@search_in_category_student')->name('search.search_in_category_student');
    Route::post('store-request-schedule', 'SearchScheduleController@store_request_schedule')->name('store_request_schedule');
    Route::get('schedule-trials-response', 'SearchScheduleController@show_memebrs_request')->name('trial_response');
    Route::get('approve-trials-response', 'SearchScheduleController@approveTeacherTrial')->name('trial_request.approve');
    Route::get('approve-schedule-response', 'SearchScheduleController@approveTeacherSchedule')->name('schedule_request.approve');
    Route::DELETE('delete-request/{id}', 'SearchScheduleController@destroy')->name('request.destroy');
    Route::PUT('close-request/{id}', 'SearchScheduleController@close')->name('request.close');
    Route::get('schedule-sessions-response', 'SearchScheduleController@show_memebrs_request_sessions')->name('sessions_response');
    Route::get('get-request-teacher', 'SearchScheduleController@get_request_members')->name('request.members');


    # Search Teacher
    Route::get('search-teacher', 'StudentController@search_teacher')->name('search_teacher');


    Route::resource('family/student-categories', StudentCategoriesController::class);
    Route::PUT('family/student-categories-updateMember/{id}', [StudentCategoriesController::class, 'updateMember'])->name('studentcategory.updateMember');

    Route::prefix('student-categories')->group(function () {
        Route::get('{category_id}/create-members', 'StudentCategoriesController@createMember')->name('student-categories.createMember');
        Route::post('{category_id}/store-members', 'StudentCategoriesController@storeMember')->name('student-categories.storeMember');
        // Route::get('{category_id}/edit-members/{id}', 'StudentCategoriesController@editMember')->name('student-categories.editMember');
        // Route::put('{category_id}/update-members/{id}', 'StudentCategoriesController@updateMember')->name('student-categories.updateMember');
    });


    // Route::post('create', 'CategoryController@destroy')->name('category.create');
    // Route::post('category/delete{id}', 'CategoryController@destroy')->name('category.delete');
    // Route::get('family-category','CategoryController@create')->name('families_category');


    # All Routs of Reports
    Route::get('chat', 'ChatController@index')->name('chat');
    Route::get('owner-reports', 'ReportsController@index')->name('reports.owner-report');
    Route::get('new-request', 'ReportsController@new_request')->name('new_request');

    // new-request
    Route::resource('new-requests', 'NewRequestController');
    Route::put('new-requests/change-status/{id}', 'NewRequestController@changeStatus')->name('new-requests.change-status');
    Route::put('member-class/change-status/{id}', 'MemberCourseDetailsController@changeStatus')->name('member-class.change-status');

    Route::get('time-convertor', 'TimeConvertorController@index')->name('time-convertor');
    Route::get('get-timeConvertor', 'TimeConvertorController@convert');
    Route::DELETE('delete-timeConvertor/{id}', 'TimeConvertorController@destroy')->name('delete_timeConvertor');


    Route::get('accountant/agenda', 'AgendaController@show_income')->name('agenda.income');
    Route::get('accountant/agenda/foreign', 'AgendaController@show_foreign')->name('agenda.foreign');
    Route::post('accountant/store-head', 'AgendaController@store_head')->name('head.storehead');
    Route::post('accountant/store-transaction', 'AgendaController@store_transaction')->name('accounntanttransaction');
    Route::get('accountant/export-transaction', 'AgendaController@export_transaction')->name('export_transaction');

    Route::get('accountant/edit-transaction/{id}', 'AgendaController@edit_transaction')->name('edittransaction');
    Route::put('accountant/update-transaction/{id}', 'AgendaController@update_transaction')->name('updatetransaction');
    Route::delete('accountant/delete-transaction/{id}', 'AgendaController@delete_transaction')->name('deletetransaction');

    Route::resource('salary-class-report', 'SalaryClassReportController');
    Route::get('salary-class-report', 'SalaryClassReportController@index')->name('salary_class_report');
    Route::get('index', 'SalaryClassReportController@index')->name('index');
    Route::get('update-result', 'SalaryClassReportController@filterResult')->name('update.result');

    Route::resource('salaries', 'SalariesController');
    Route::resource('staff-salaries', 'StaffSalariesController');

    Route::get('salaries/filter/{id?}', 'SalariesController@onescope')->name('salaries.onscope');
    Route::get('staff-salaries/filter/{id?}', 'StaffSalariesController@onescope')->name('staff-salaries.onscope');
    Route::delete('teacher-bouns-fine/delete/{id}', 'TeacherController@onebouns')->name('onebouns');

    # show families after filtering Active,deactivate, suspended
    Route::get('families/members/{id}', 'StudentController@oneScope')->name('members.status');
    Route::get('families/filter/{name}', 'StudentController@FilterbyHourse')->name('members.Hourse');
    Route::PUT('families/restore/{id}', 'StudentController@restore')->name('members.restore');
    Route::get('families/student-activate/{id}', 'StudentController@activate')->name('members.activate');
    Route::get('families/student-deactivate/{id}', 'StudentController@deactivate')->name('members.deactivate');
    Route::put('families/updateData/{id}', 'StudentController@add_missing_data')->name('students.addMissingData');
    Route::put('families/createTask/{id}', 'StudentController@add_task_data')->name('students.addTaskData');
    Route::put('families/createNote/{id}', 'StudentController@add_note_data')->name('students.addNoteData');

    Route::get('familiesexportData', 'StudentController@export_transaction')->name('export_families');
    Route::get('studentsexportData', 'FamilyMemberController@export_transaction')->name('export_students');
    Route::get('invoicesexportData', 'InvoiceController@export_transaction')->name('export_invoices');


    # send ajax to get city and timezone when select country (family Form)
    Route::post('/get-country-data', 'StudentController@getCityTimezone');
    Route::post('/get-timezone', 'StudentController@getTimeDifference');
    # for general family members

    Route::get('family/members', 'FamilyMemberController@index')->name('members.index');
    Route::get('family/members/{id}', 'FamilyMemberController@show')->name('members.show');
    Route::PUT('family/members/restore/{id}', 'FamilyMemberController@restore')->name('members.familyMembers.restore');
    Route::get('family/members/status/{id}', 'FamilyMemberController@studentScope')->name('members.studentScope');
    Route::post('create-certificate', [FamilyMemberController::class, 'create_certificate'])->name('create_certificate');
    Route::post('upload-certificate', [FamilyMemberController::class, 'upload_certificate'])->name('upload-certificate');
    Route::post('certificates-student', [FamilyMemberController::class, 'certificates_student'])->name('certificates-student');
    Route::get('pdf/{id}', [PdfController::class, 'index'])->name('pdf-exeport');
    Route::get('image/{id}',)->name('image.show');
    // Route::get('pdf', [PdfController::class, 'index'])->name('pdf-exeport');


    Route::PUT('family/student-activate/{id}', 'FamilyMemberController@activate')->name('student.activate');
    // Route::get('family/student-stop/{id}', 'FamilyMemberController@stop')->name('student.stop');
    Route::post('family/student-stop-store/{id}', 'FamilyMemberController@store_stop')->name('student.stop.store');
    Route::post('family/student-stop/{id}', 'FamilyMemberController@store_stop_member')->name('stop.member.store');
    Route::post('family/parent-stop-store/{id}', 'StudentController@store_stop')->name('family.stop.store');
    Route::PUT('family/parent-activate-store/{id}', 'StudentController@activate')->name('family.student.activate');
    Route::post('family/get-changes/', 'StudentController@history_getdetails')->name('family.history.getdetails');
    Route::post('member-course-details/get-changes/', 'MemberCourseController@history_getdetails')->name('member_course.history.getdetails');
    Route::post('classdetails/get-changes/', 'MemberCourseDetailsController@history_getdetails')->name('classdetails.history.getdetails');

    // member_courses
    Route::get('family/members/courses/{id}', 'FamilyMemberController@member_courses')->name('members.courses');

    Route::get('family/members/{user}/edit/{id}', 'FamilyMemberController@edit')->name('members.edit');
    //    Route::get('family/trials/{id}', 'TrialController@show')->name('trials.show');
    Route::DELETE('members/delete/{id}', 'FamilyMemberController@destroy')->name('members.destroy');
    Route::DELETE('delete-session/{member_course_details_id}', 'MemberCourseDetailsController@delete_session')->name('members.member_course_details.delete_session');


    # for family members and trails of one family parent
    Route::post('/management/members/update_status', 'MemberCourseController@updateStatus')->name('members.member_courses.update_status');
    Route::post('/management/members/invoice', 'MemberCourseController@assignInvoice')->name('assignInvoice');
    Route::get('members-mark-as-active-unpaid/{id}', 'MemberCourseController@mark_as_active_unpaid')->name('members.member_courses.activeunpaid');
    Route::get('members-mark-as-paid/{id}', 'MemberCourseController@mark_as_active')->name('members.member_courses.active');
    Route::get('members-mark-as-complete/{id}', 'MemberCourseController@mark_as_completed')->name('members.member_courses.completed');

    Route::prefix('{user}')->group(function () {
        # Family Members routes
        Route::get('members/create', 'FamilyMemberController@create')->name('members.create');
        Route::post('members/store', 'FamilyMemberController@store')->name('members.store');
        Route::get('members/edit/{id}', 'FamilyMemberController@edit')->name('members.edity');
        Route::PATCH('members/update/{id}', 'FamilyMemberController@update')->name('members.update');
        // suspend
        Route::get('members/suspend/{id}', 'FamilyMemberController@suspend')->name('members.suspend');
        Route::post('members/suspend/{id}/apply', 'FamilyMemberController@applySuspend')->name('members.suspend.apply');


        // add_member_courses
        Route::get('members/{id}/member_courses', 'MemberCourseController@index')->name('members.member_courses.index');
        Route::get('members/{id}/member_courses/show/{member_course_id}', 'MemberCourseController@show')->name('members.member_courses.show');
        Route::get('members/{id}/member_courses/create', 'MemberCourseController@create')->name('members.member_courses.create');
        Route::get('members/{id}/member_courses/create_new_copy/{member_course_id}', 'MemberCourseController@create_new_copy')->name('members.member_courses.create_new_copy');
        Route::get('members/{id}/member_courses/create_free', 'MemberCourseController@free_course')->name('members.member_courses.free_course');
        Route::post('members/{id}/member_courses/store', 'MemberCourseController@store')->name('members.member_courses.store');
        Route::post('members/{id}/member_courses/store_freeCourse', 'MemberCourseController@store_free_course')->name('members.member_courses.store_free_course');
        Route::get('members/{id}/member_courses/edit/{member_course_id}', 'MemberCourseController@edit')->name('members.member_courses.edit');
        Route::PATCH('members/{id}/member_courses/update/{member_course_id}', 'MemberCourseController@update')->name('members.member_courses.update');
        Route::DELETE('members/{id}/member_courses/delete/{member_course_id}', 'MemberCourseController@destroy')->name('members.member_courses.destroy');


        // activate course when student is stop or suspended
        Route::get('members/{id}/member_courses/activate/{member_course_id}', 'MemberCourseController@activateCourse')->name('members.member_courses.activateCourse');
        Route::PATCH('members/{id}/member_courses/activateupdate/{member_course_id}', 'MemberCourseController@updateActivatecourse')->name('members.member_courses.updateActivatecourse');


        Route::get('members/{id}/member_course_details/show/{member_course_details_id}', 'MemberCourseDetailsController@show')->name('members.member_course_details.show');
        Route::get('members/{id}/member_course_details/{member_course_id}', 'MemberCourseDetailsController@index')->name('members.member_course_details.index');
        Route::get('members/{id}/member_course_details/create', 'MemberCourseDetailsController@create')->name('members.member_course_details.create');
        Route::post('members/{id}/member_course_details/store', 'MemberCourseDetailsController@store')->name('members.member_course_details.store');
        Route::get('members/{id}/member_courses/{member_course_id}/member_course_details/edit/{member_course_details_id}', 'MemberCourseDetailsController@edit')->name('members.member_course_details.edit');
        Route::PUT('members/{id}/member_courses/restore/{member_course_details_id}', 'MemberCourseController@restore')->name('members.member_course.restore');
        Route::PATCH('members/{id}/member_courses/{member_course_id}/member_course_details/update/{member_course_details_id}', 'MemberCourseDetailsController@update')->name('members.member_course_details.update');
        Route::DELETE('members/{id}/member_course_details/delete/{member_course_details_id}', 'MemberCourseDetailsController@destroy')->name('members.member_course_details.destroy');

        # trials routes
        Route::get('trials/create', 'TrialController@create')->name('trials.create');
        Route::post('trials/store', 'TrialController@store')->name('trials.store');
        Route::post('trials/edit/{id}', 'TrialController@edit')->name('trials.edit');
        Route::PATCH('trials/update/{id}', 'TrialController@update')->name('trials.update');
        Route::PUT('trials/restore/{id}', 'TrialController@restore')->name('trials.restore');
        Route::DELETE('trials/delete/{id}', 'TrialController@delete')->name('trials.delete');
    });

    // sessions actions
    Route::post('reverseActions', 'MemberCourseDetailsController@reversActions');
    Route::post('addqueueActions', 'MemberCourseDetailsController@add_queueActions');
    Route::post('mark-as-attend', 'MemberCourseDetailsController@mark_as_attend');
    Route::post('mark-as-absent', 'MemberCourseDetailsController@mark_as_absent');
    Route::post('send-login-data', 'MemberCourseDetailsController@send_login_data');
    Route::post('send-session-reminder', 'MemberCourseDetailsController@send_session_reminder');
    Route::post('cancel-classes-reschdual', 'MemberCourseDetailsController@cancel_classes_reschdual');
    Route::post('edit-class', 'MemberCourseDetailsController@edit_one_class')->name('edit.class');
    Route::post('check-edit-class', 'MemberCourseDetailsController@checkAvailabilityClass');
    Route::post('check-add-class', 'MemberCourseDetailsController@addClassCheckAvailability');
    Route::post('check-trial-availability', 'TrialController@checkTrialAvailability');
    Route::post('add-classes', 'MemberCourseDetailsController@add_classes')->name('add.classes');
    Route::post('send-whatsapp-test', 'HomeController@sendWhatsappTest');
    // sessions actions
    Route::post('check-teacher-availability', 'MemberCourseController@checkScheduleAvailability');
    Route::post('check-group-availability', 'GroupController@checkGroupScheduleAvailability');
    // public holiday
    Route::get('public-holiday', 'HomeController@public_holiday')->name('public_holiday.create');
    Route::post('public-holiday-submit', 'HomeController@public_holiday_store')->name('public_holiday.store');
    Route::get('public-advertisement', 'HomeController@public_advertisement')->name('public_advertisement.create');
    Route::post('public-advertisement-submit', 'HomeController@public_advertisement_store')->name('public_advertisement_store.store');
    Route::post('members/member_courses/session', 'MemberCourseController@seesion_homework')->name('members.member_courses.seesion_homework');
    // Route::DELETE('delete-session/{member_course_details_id}', 'MemberCourseDetailsController@delete_session')->name('members.member_course_details.delete_session');
    # All Family Member Courses Route
    Route::get('family_member_courses', 'MemberCourseController@indexFamilyMemberCourses')->name('family_member_courses.index');
    Route::get('member-class-details/{id}', 'MemberCourseDetailsController@member_class_details')->name('ClassHistory');
    Route::get('member-course-details/{id}', 'MemberCourseDetailsController@member_course_details')->name('CourseHistory');
    Route::get('default-member-course-details/{id}', 'MemberCourseDetailsController@default_member_course_details')->name('defaultCourseHistory');
    Route::get('get-course-schedule/{id}', 'MemberCourseController@getCourseSchedule')->name('getCourseSchedule');
    Route::get('get-course-schedules/{id}', 'MemberCourseController@getCourseSchedules')->name('getCourseSchedules');

    Route::get('session-class-room/{id}/{userType}', [StartMeetingController::class, 'runMeeting'])->name('session.classRoom');

    // Route::get('get-course-schedule/{id}',[MemberCourseController::class,'getCourseSchedule'])->name('getCourseSchedule');
    // management/get-member-courses-by-parent
    # All Family Member Courses by Parent Route
    Route::post('get-member-courses-by-parent', 'MemberCourseController@FamilyMemberCoursesByParent');
    // calculate-member-courses-total-price
    Route::post('calculate-member-courses-total-price', 'MemberCourseController@CalculateFamilyMemberCoursesTotalPrice');

    # Invoices Route\
    //    Route::get('invoices', 'InvoiceController@fillter_day')->name('fillter_day');

    Route::resource('invoices', 'InvoiceController');
    Route::post('invoices-resend', 'InvoiceController@resend')->name('invoices.resend');
    Route::post('invoices/change-status/{id}', 'InvoiceController@changeStatus')->name('invoices.changeStatus');
    Route::get('invoices/download/{id}', 'InvoiceController@invoiceDownload')->name('invoices.download');
    Route::get('monthly-invoices', 'InvoiceController@monthlyInvoices')->name('invoices.monthly.index');
    Route::PUT('invoices/{id}/restore', 'InvoiceController@restore')->name('invoices.restore');
    Route::get('invoices/status/{id}', 'InvoiceController@oneScope')->name('invoices.status');
    // ShowParentInvoice
    Route::get('invoices/show-parent-invoice/{id}', 'InvoiceController@ShowParentInvoice')->name('invoices.ShowParentInvoice');
    // createParentInvoice
    Route::get('invoices/create-parent-invoice/{id}', 'InvoiceController@createParentInvoice')->name('invoices.createParentInvoice');
    # Payments Route
    Route::resource('payments', 'PaymentController');

    # Countries routes
    Route::resource('location/countries', 'CountriesController');

    # states route
    Route::resource('location/states', 'StateController');

    # Cities Route
    Route::resource('location/cities', 'CitieController');

    # Timezone route
    Route::resource('location/timezones', 'TimezoneController');

    #currencies route
    Route::resource('location/currencies', 'CurrencieController');

    #languages route
    Route::resource('location/languages', 'LanguageController');

    #courses route
    Route::resource('settings/courses', 'CourseController');

    # Library route
    Route::resource('library', 'LibraryController');


    #Bank route
    Route::resource('banks', 'BankController');

    # all routs of admins
    Route::delete('admins/multiDelete', 'AdminController@multiDelete')->name('admins.multiDelete');
    Route::any('admins/search', 'AdminController@search')->name('admins.search');
    Route::get('admins/permission/{id}', 'AdminController@addpermission')->name('admins.permission');
    Route::get('admins/appear/{id}', 'AdminController@appear')->name('admins.appear');
    Route::post('admins/permission/store', 'AdminController@addpermissionstore')->name('admins.permession.store');
    Route::resource('admins', 'AdminController');
    Route::resource('supports', 'SupportController');

    Route::get('/supports/discussions/{id}', 'SupportController@discussion')->name('explane');
    Route::post('/supports/discussions/{id}', 'SupportController@discussion_store')->name('discussion_store');
    Route::get('/supports/show_issues/{id}', 'SupportController@show_issues')->name('show_issues');
    Route::get('/supports/formate/{id}', 'SupportController@update_id')->name('update_id');
    Route::post('/supports/formate/{id}', 'SupportController@forms_update')->name('forms_update');

    Route::delete('/delete-photo/{id}', 'SupportController@deleteImage')->name('delete.photo');
    Route::get('/delete-message/{id}', 'SupportController@deleteMessage')->name('delete.message');
    // Route::get('/supports    /discussions', 'SupportController@')->name('explane');

    // Route::get('/supports/progress/{id}', 'SupportController@progress')->name('progress');
    // Route::get('/supports/wating/{id}', 'SupportController@wating')->name('wating');
    // Route::post('supports/send-data', 'SupportController@send_data')->name('send_data');

    // Route::get('system/support','AdminController@suportindex')->name('admin.support');
    // Route::get('system/support','AdminController@suportindex')->name('admin.support');
    Route::get('admins/edit-owner/{id}', 'AdminController@editOwner')->name('ownerchange');
    Route::PATCH('admins/edit-owner-form/{id}', 'AdminController@updateOwner')->name('ownerupdate');


    // add_teacher_courses

    //    Route::get('teacher/{teacher_id}/teacher_courses', 'TeacherCourseController@index')->name('teacher_courses.index');
    //    Route::get('teacher/{teacher_id}/teacher_courses/show/{member_course_id}', 'TeacherCourseController@show')->name('teacher_courses.show');
    //    Route::get('teacher/{teacher_id}/teacher_courses/create', 'TeacherCourseController@create')->name('teacher_courses.create');
    //    Route::post('teacher/{teacher_id}/teacher_courses/store', 'TeacherCourseController@store')->name('teacher_courses.store');
    //    Route::get('teacher/{teacher_id}/teacher_courses/edit/{member_course_id}', 'TeacherCourseController@edit')->name('teacher_courses.edit');
    //    Route::PATCH('teacher/{teacher_id}/teacher_courses/update/{member_course_id}', 'TeacherCourseController@update')->name('teacher_courses.update');
    //    Route::DELETE('teacher/{teacher_id}/teacher_courses/delete/{member_course_id}', 'TeacherCourseController@destroy')->name('teacher_courses.destroy');

    # all routs of teachers
    Route::delete('teachers/multiDelete', 'TeacherController@multiDelete')->name('teachers.multiDelete');
    Route::any('teachers/search', 'TeacherController@search')->name('teachers.search');
    Route::get('teachers/scope/{id}', 'TeacherController@teacherScope')->name('teachers.status');
    Route::resource('teachers', 'TeacherController');
    Route::get('teacher/teacher-profile/{id}', 'TeacherController@show')->name('teachers.showy');
    Route::get('teacher/teacher-activate/{id}', 'TeacherController@activate')->name('teachers.activate');
    Route::get('teacher/teacher-deactivate/{id}', 'TeacherController@deactivate')->name('teachers.deactivate');
    Route::get('teacher/teacher-timetable/{id}', 'TeacherController@show_schedule')->name('teachers.schedule');
    Route::POST('teacher/teacher-timetable/{id}/edit-avaialbility', 'TeacherController@updateTeacherAvailability')->name('teachers.schedule.update_availability');
    Route::get('teacher/teacher-timetable/{id}/update', 'TeacherController@updateScheduleForm')->name('teachers.schedule.update');
    Route::get('teacher/teacher-salary/{id}', 'TeacherController@show_salary')->name('teachers.salary');
    Route::get('teacher/teacher-notifications/{id}', 'TeacherController@show_notifications')->name('teachers.notifications');
    Route::post('teacher/teacher-notifications/{id}', 'TeacherController@store_notifications')->name('teachers.store_notifications');
    Route::get('teacher/create-teacher', 'TeacherController@create')->name('create.teachers');
    Route::get('teacher/monthly-classes/{id}', 'TeacherController@monthly_classes')->name('teachers.monthly-class');
    Route::get('teacher-on-vacation/{id}', 'TeacherController@on_vacation')->name('teachers.on_vacation');
    Route::post('teacher-on-vacation-store', 'TeacherController@teacher_on_vacation_store')->name('teachers.teacher_on_vacation_store');
    Route::get('teacher-bouns-fine/{id}', 'TeacherController@bouns_fine')->name('teachers.bouns_fine');
    Route::post('teacher-bouns-fine-store', 'TeacherController@teacher_bouns_fine_store')->name('teachers.teacher_bouns_fine_store');
    Route::get('teacher-bouns-fine/edit/{id}', 'TeacherController@editbouns')->name('teachers.editbouns');
    Route::post('teacher-bouns-fine-edit', 'TeacherController@editboun_update')->name('teachers.teacher_bouns_fine_edit');

    // Route::post('teacher-on-vacation-store', 'TeacherController@teacher_on_vacation_store')->name('teachers.teacher_on_vacation_store');
    Route::PUT('teacher/restore/{id}', 'TeacherController@restore')->name('teachers.restore');
    Route::post('teacher/get-changes/', 'TeacherController@history_getdetails')->name('teacher.history.getdetails');

    Route::resource('teacher-categories', TeacherCategoriesController::class);

    Route::prefix('teacher-categories')->group(function () {
        Route::get('{category_id}/create-members', 'TeacherCategoriesController@createMember')->name('teacher-categories.createMember');
        Route::post('{category_id}/store-members', 'TeacherCategoriesController@storeMember')->name('teacher-categories.storeMember');
        // Route::get('{category_id}/edit-members/{id}', 'TeacherCategoriesController@editMember')->name('teacher-categories.editMember');
        // Route::put('{category_id}/update-members/{id}', 'TeacherCategoriesController@updateMember')->name('teacher-categories.updateMember');
    });

    // add schedual from teacher profile
    Route::post('teacher/get-details-family/', 'TeacherController@getFamilyDetails')->name('teacher.getFamilyDetails');
    Route::post('teacher/store-schedual/{id}', 'TeacherController@store_schedual')->name('teacher.store_schedual');

    Route::get('teacher/edit-course/{id}', 'TeacherController@edit_schedual')->name('teacher.edit.schedual');
    Route::get('teacher/create-course/{id}', 'TeacherController@create_schedual')->name('teacher.create.schedual');
    Route::patch('teacher/update-edit-course/{parent_id}/{student_id}/{course_id}', 'TeacherController@update_schedual')->name('teacher.update.schedual');


    Route::post('shortcuts', 'HomeController@shortcuts')->name('shortcuts');
    Route::get('/shortcuts/{id}','HomeController@destroyShortCut')->name('shortcuts.destroy');


    # Settings
    Route::resource('system-information', SettingsController::class);
    Route::get('system/whatsapp', 'SettingsController@whatsapp')->name('whatsapp-settings');
    Route::get('system/timezone', 'TimezoneController@show')->name('timezone');
    Route::get('system/timezone/conv', 'TimezoneController@showConvert')->name('timezone.conv');
    Route::post('system/update-timezone', 'TimezoneController@updateCountryTimezone')->name('update_timezone');
    Route::get('system/timezone-updater-example', 'TimezoneController@transitionDateWithExample')->name('timezone-example');
    Route::get('system/emails', 'SettingsController@emails')->name('emails-settings');
    Route::post('system/emails/save', 'SettingsController@emailsAdd')->name('add.emails');
    Route::DELETE('system/emails/destroy/{id}', 'SettingsController@emailsDestroy')->name('destroy.emails');
    Route::get('system/backup', 'SettingsController@backup')->name('backup-settings');
    Route::get('/run-backup', 'SettingsController@runBackup')->name('backup.run');
    Route::get('system/socila-media', 'SettingsController@SocilaMedia')->name('socila-media');
    Route::get('system/notification', 'SettingsController@notification')->name('notification-settings');
    Route::post('system/notification/store', 'SettingsController@notificationupdate')->name('notificationupdate');
    Route::post('system-privacy/{id}', 'SettingsController@save_privacy')->name('privacy.form');
    Route::post('system-privacy-teacher/{id}', 'SettingsController@save_privacy_teacher')->name('privacy.formteacher');

    # Profile
    Route::prefix('profile')->controller(ProfileController::class)->group(function () {
        Route::get('show', 'index')->name('profile.index');
        Route::get('edit', 'edit')->name('profile.edit');
        Route::post('edit', 'update')->name('profile.update');
    });

    # Conflicts
    Route::prefix('conflicts')->controller(ConflictContrller::class)->group(function () {
        Route::get('index/{status?}', 'index')->name('conflicts.index');
        Route::post('resolve', 'resolve')->name('conflicts.resolve');
        //        Route::post('edit', 'update')->name('profile.update');
    });

    # Groups
    Route::resource('groups', GroupController::class);
    Route::get('group/index', 'GroupController@index')->name('groupsz.index');
    Route::get('get-table/groups/timetable', 'GroupController@getTimetable')->name('getGroupsTimetable');
    Route::get('groups/index', 'GroupController@index');
    Route::prefix('group-details/{id}')->group(function () {
        Route::get('/', [GroupController::class, 'show'])->name('GroupDetailes');
        Route::get('delete-student/{student_id}', [GroupController::class, 'deleteStudent']);
        Route::POST('add-student', [GroupController::class, 'addStudent'])->name('groups.students.add');
        Route::POST('/{student_id}/edit', [GroupController::class, 'editStudentHourRate'])->name('groups.students.edit');
    });

    # logout route
    Route::post('logout', 'LoginController@logout')->name('logout');

    Route::get('chat',
        [ChatController::class, 'index']
    )->name('chat');
    Route::post('storeGroup', [ChatController::class, 'storeGroup'])->name('storeGroup');
    Route::get('loadGroupMessages/{chatId}', [ChatController::class, 'loadGroupMessages']);
    Route::post('sendMessage', [ChatController::class, 'sendMessage'])->name('sendMessage');
    Route::post('addMemberToGroup', [ChatController::class, 'addmemberToGroup'])->name('addmemberToGroup');
    Route::DELETE('/delete-member', [ChatController::class, 'deleteMember'])->name('delete.member');
    Route::post('/make-admin', [ChatController::class, 'makeAdmin'])->name('make.admin');
    Route::put('/chats/edit', [ChatController::class, 'editDetailesGroup'])->name('editDataGroup');
    Route::get('/chats/{id}/edit', [ChatController::class, 'getGroupDetails'])->name('getGroupDetails');
    Route::get('isadmin/{id}', [ChatController::class, 'isadmin']);
    Route::DELETE('deleteMessage', [ChatController::class, 'deleteMessage'])->name('deleteMessage');
    Route::post('/management/leave', [ChatController::class, 'leave'])->name('leave');
    Route::post('/destroy', [ChatController::class, 'destroy'])->name('destroychat');
    Route::get('/storage/{fielFilename}', [ChatController::class, 'downloadfile']);
    Route::post('/save-token', [ChatController::class, 'savetoken']);
    Route::get('firebase/messaging ', [ChatController::class, 'firebaseMessaging']);
});
Route::get('laratrust', function () {
    return Redirect::to('laratrust/roles-assignment');
})->middleware('role:developer');
Route::post('/management/message-seen ', [ChatController::class, 'messageseen']);
