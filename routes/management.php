<?php

use Carbon\Carbon;
use App\Models\OTP;
use Carbon\Factory;
use App\Models\User;
use App\Models\Country;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use Carbon\CarbonPeriod;
use Nette\Utils\DateTime;
use App\Mail\InvoiceEmail;
use App\Models\Permission;
use Carbon\CarbonTimeZone;
use App\Mail\ClassReminder;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
use Illuminate\Http\Request;
use App\Models\GroupSessions;
use Illuminate\Support\Collection;

use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Management\PdfController;
use App\Http\Controllers\Management\GroupController;
use App\Http\Controllers\Management\StudentController;
use App\Http\Controllers\Management\SettingsController;
use App\Http\Controllers\Management\AutoreminderController;
use App\Http\Controllers\Management\FamilyMemberController;
use App\Http\Controllers\Management\StudentCategoriesController;
use App\Http\Controllers\Management\TeacherCategoriesController;

Route::get('/admin', function () {
    return redirect('/management/home');
})->name('admin');

Route::get('management/signin', 'Management\LoginController@index')->name('management.login.form');
Route::post('management/signin', 'Management\LoginController@login')->name('management.login');



Route::get('run', function () {
    $today = date('d');

    $parents = Student::with(['member_course' => function ($query) {
        $query->whereIn('status', ['1', '2']);
    }])->where('invoice_day', $today)->get();

    foreach ($parents as $parent) {
        if ($parent->member_course->isNotEmpty()) {
            foreach ($parent->member_course as $course) {
                $member_course_ids = [];
                // create new invoice
                $price = $course->parent->hour_rate * $course->parent->total_hour;
                $sendToGroup = $course->parent->group_id;
                $currency = $course->parent->currency;

                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber = $prfix . random_int(10000, 99999);
                while (Invoice::where('serial', $serialNumber)->exists()) {
                    $serialNumber = $prfix . random_int(10000, 99999);
                }
                $invoice = new Invoice();
                $invoice->serial = $serialNumber;
                $invoice->price = $price;
                $invoice->currency = $currency;
                $invoice->status = 0;
                $invoice->due_date = date('Y-m-d', time());
                $invoice->getway = $course->parent->payment_method ?? 1;
                $invoice->parent_id = $course->parent_id;

                // renew course
                MemberCourse::find($course->id)->update([
                    'status' => '5',
                ]);
                MemberCourseDetails::where('member_course_id', $course->id)->update([
                    'class_status' => '5',
                ]);
                # 1-> Non-Recurring ## 2-> Recurring
                if ($parent->invoice_type == '2') {
                    // is recurring
                    $prfix = substr(system_details()->company_name, 0, 2);
                    $serialNumber__course = $prfix . random_int(10000, 99999);
                    while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                        $serialNumber__course = $prfix . random_int(10000, 99999);
                    }
                    $new_course = MemberCourse::find($course->id)->replicate();
                    $new_course->serial = $serialNumber__course;
                    $new_course->status = '2';
                    $new_course->has_invoice = '0';
                    $new_course->save();

                    $last_session = MemberCourseDetails::latest('admin_date')->where('member_course_id', $course->id)->first();  # last session in previous course
                    return $last_session->day;
                    $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
                    $last_session__date = $last_session->student_date; # date of last session
                    $searchValue = $last_session__day;
                    $collection = json_decode($course->schedule, true);

                    $nextValue = null;
                    $found = false;
                    foreach ($collection as $item) {
                        if ($found) {
                            $nextValue = $item['value'];
                            break;
                        }
                        if (
                            $item['value'] === $searchValue
                        ) {
                            $found = true;
                        }
                    }
                    if ($nextValue !== null) {
                        // return "Next value after '$searchValue' is: $nextValue";
                        $next_schedual__day = day_code($nextValue);
                        $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date
                        $targetDay = $next_schedual__day;
                        $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                        $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                        $new_date_of_makup = $firstSundayAfter->toDateString();
                        $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                        $new_course->start_date = $new_course_will_started_at;
                    } else {
                        // return "No value found after '$searchValue' ". end($collection)['value'];
                        $next_schedual__day = day_code(reset($collection)['value']);
                        $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date
                        $targetDay = $next_schedual__day;
                        $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                        $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                        $new_date_of_makup = $firstSundayAfter->toDateString();
                        $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                        $new_course->start_date = $new_course_will_started_at;
                    }

                    $startDate = Carbon::createFromFormat('Y-m-d', $new_course_will_started_at); # start date of course getting from user
                    $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
                    $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
                    $arry_of_dates = [];
                    $final_schedual = [];
                    foreach ($dates as $index => $date) {
                        $first_section = explode(
                            ',',
                            $date
                        );
                        $date = explode(' ', $first_section[0]);
                        $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                        $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

                    }
                    foreach ($arry_of_dates as $index1 => $arry_of_date) {
                        foreach ($collection as $index2 => $sched) {
                            $contains = str_contains($sched['value'], $arry_of_date['name']);
                            if ($contains == true) {
                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                            }
                        }
                    }
                    $teacher_id = $course->teacher_id;
                    $teacher_tz = teacher_tz($teacher_id); # get tz from DB
                    $parent_tz  = $parent->timezone; # get parent tz from DB
                    $system_tz  = system_tz(); # get system tz from DB
                    foreach ($final_schedual as $schedual_item) {

                        $date =  date("Y-m-d", strtotime($schedual_item['date']));
                        $time =  date("H:i", strtotime($schedual_item['time']));

                        $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                        $duration = $schedual_item['duration'];
                        $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                        if ($checkTeacher[0]) {
                            # this is mean no classes found in this date and time according to teacher
                            $classesinputs['parent_id']             = $parent->id;
                            $classesinputs['student_id']            = $course->family_member_id;
                            $classesinputs['teacher_id']            = $teacher_id;
                            $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                            $classesinputs['student_date']          = $student_time;
                            $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                            $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                            $classesinputs['student_time']          = $student_time;
                            $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                            $classesinputs['day']                   = day_code($schedual_item['name']);
                            $classesinputs['duration']              = $duration;
                            $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                            $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                            $classesinputs['class_status']          = 2; # Status of payment (course status)
                            $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                            $classesinputs['active_course_id']      = $course->course_id;
                            $classesinputs['member_course_id']      = $new_course->id;
                            MemberCourseDetails::create($classesinputs);
                        }
                    }
                    $new_course->has_invoice = $invoice->id;
                    $new_course->save();
                    $member_course_ids[] = $new_course->id;
                }


                $invoice->member_course_id = $member_course_ids;
                $invoice->save();

                $parentName = $parent->first_name . ' ' . $parent->last_name;
                $total_fees =  $price * $parent->fees;
                $feesR = !is_null($total_fees) ? "*Fees:* $total_fees $currency\n" : "";

                $header = "Payment Reminder";

                if ($parent->payment_method == 2) {
                    $payment_route = route('student.pay_strip_invoices', base64_encode($serialNumber));
                } else {
                    $payment_route = route('student.pay_invoices', base64_encode($serialNumber));
                }

                $message =
                    "*$header*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $price $currency\n$feesR" . "*Total:* " . $price + $total_fees . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($invoice->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . $payment_route . "\n\n" . system_details()->company_name . " Support team";

                $parentEmail = $parent->email;
                $emailData = [
                    "title" => 'Invoice Payment Request',
                    "link" => $payment_route,
                    "parent_name" => $parent->first_name . ' ' . $parent->last_name,
                    "persinta" => $total_fees,
                    "price" => $price . " " . $currency,
                    "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
                    "additional" => null,
                    "total" => $price + $total_fees . " " . $currency,
                    "dueDate" => $invoice->due_date,
                ];

                $invoicey = SystemNotify::select('invoice', 'appnotifiy')->first();
                if ($invoicey->appnotifiy == '1') {
                    // is push notification
                    # 1=>student {||} 2=>teacher
                    $fcmToken = fmcToken::select('token')->where([['user_id', $parent->id], ['user_type', '1']])->first();
                    if (!is_null($fcmToken)) {
                        $this->sendNotification("Invoice", "Unpaid Invoice", $fcmToken->token);
                    }
                    UserNotifay::create([
                        "user_id" => $parent->id,
                        "user_type" => 1,
                        "type" => 1,
                        "seen" => "0",
                        "text" => route('student.pay_invoices', base64_encode($invoice->serial)),
                    ]);
                }

                if ($invoicey->invoice == '1') {
                    // as parent profile
                    $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                        'user_id',
                        $parent->id
                    ]])->get();
                    foreach ($settingsOFUser as $userSetting) {
                        if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value == '1') {
                            // parent want invoice to whatsapp
                            return $this->whatsappSender("$sendToGroup", "$message", "low");
                        }

                        if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                            // parent want invoice to email
                            Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                            return true;
                        }
                    }
                } elseif (
                    $invoicey->invoice == '2'
                ) {
                    // system chat
                } elseif ($invoicey->invoice == '3') {
                    // whatsapp
                    $this->whatsappSender("$sendToGroup", "$message");
                } elseif ($invoicey->invoice == '4') {
                    // email
                    Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                    return true;
                }
            }

            // send new invoice

        }
    }
});


Route::prefix('management')->namespace('Management')->name('management.')->middleware(['auth'])->group(function () {
    # Home page
    Route::get('home', 'HomeController@index')->name('home');
    Route::get('search', 'HomeController@search')->name('search');
    Route::get('get-data', 'HomeController@getdata')->name('getdata');
    Route::get('filters-result', 'HomeController@filterResult')->name('filters.result');
    Route::get('home-trial', 'HomeController@trial')->name('home.trial');

    Route::get('total-queues', 'QueuesController@index')->name('total-queues');
    Route::post('inprogress-queues', 'QueuesController@inprogress');
    Route::post('reverse-queues', 'QueuesController@reversequeues');
    Route::post('close-queues', 'QueuesController@closequeues');
    Route::post('delete-queues', 'QueuesController@deletequeues');

    Route::get('total-cancel-request', 'CancelrequestController@index')->name('total-cancel-request');
    Route::post('approve-request', 'CancelrequestController@approve_request');

    Route::get('total-trial-requests', 'TrialController@getTrialRequests')->name('total-trial-requests');

    Route::get('teacher-requests', 'TeacherController@getRequests')->name('teacher-requests');

    # Families
    Route::resource('families', 'StudentController');
    Route::get('families/create-student-from-request/{request_id}', 'StudentController@createStudentFromRequest')->name('families.create_student_from_request');
    Route::get('families/basic-information/{id}', 'StudentController@show')->name('families.showy');
    Route::get('families/show-billing/{id}', 'StudentController@show_billing')->name('families.show_billing');
    Route::get('families/show-task-notes/{id}', 'StudentController@show_task_notes')->name('families.show_task_notes');
    Route::get('families/show-notifications/{id}', 'StudentController@show_notifications')->name('families.show_notifications');
    Route::post('families/store-notifications/{id}', 'StudentController@store_notifications')->name('families.store_notifications');
    Route::get('students-category', 'StudentController@category')->name('students.category');
    Route::get('families/edit-timezone/{id}', [StudentController::class, 'editTimeZoneParent'])->name('editTimeZoneParent');
    Route::post('updateTimeZoneParent/{id}', [StudentController::class, 'updateTimeZoneParent'])->name('updateTimeZoneParent');

    Route::get('families/show-settings/{id}', 'StudentController@show_settings')->name('families.show_settings');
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
    Route::post('store-request-schedule', 'SearchScheduleController@store_request_schedule')->name('store_request_schedule');
    Route::get('schedule-trials-response', 'SearchScheduleController@show_memebrs_request')->name('trial_response');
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

    Route::get('salaries/filter/{id?}', 'SalariesController@onescope')->name('salaries.onscope');


    # show families after filtering Active,deactivate, suspended
    Route::get('families/status/{id}', 'StudentController@oneScope')->name('members.status');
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
    Route::post('create-certificate', [FamilyMemberController::class, 'create_certificate'])->name('create_certificate');
    Route::post('upload-certificate', [FamilyMemberController::class, 'upload_certificate'])->name('upload-certificate');
    Route::post('certificates-student', [FamilyMemberController::class, 'certificates_student'])->name('certificates-student');
    Route::get('pdf/{id}', [PdfController::class, 'index'])->name('pdf-exeport');
    Route::get('image/{id}',)->name('image.show');
    // Route::get('pdf', [PdfController::class, 'index'])->name('pdf-exeport');



    Route::PUT('family/student-activate/{id}', 'FamilyMemberController@activate')->name('student.activate');
    // Route::get('family/student-stop/{id}', 'FamilyMemberController@stop')->name('student.stop');
    Route::post('family/student-stop-store/{id}', 'FamilyMemberController@store_stop')->name('student.stop.store');
    Route::post('family/parent-stop-store/{id}', 'StudentController@store_stop')->name('family.stop.store');
    Route::PUT('family/parent-activate-store/{id}', 'StudentController@activate')->name('family.student.activate');
    Route::post('family/get-changes/', 'StudentController@history_getdetails')->name('family.history.getdetails');
    Route::post('classdetails/get-changes/', 'MemberCourseDetailsController@history_getdetails')->name('classdetails.history.getdetails');

    // member_courses
    Route::get('family/members/courses/{id}', 'FamilyMemberController@member_courses')->name('members.courses');

    Route::get('family/members/{user}/edit/{id}', 'FamilyMemberController@edit')->name('members.edit');
    //    Route::get('family/trials/{id}', 'TrialController@show')->name('trials.show');
    Route::DELETE('members/delete/{id}', 'FamilyMemberController@destroy')->name('members.destroy');


    # for family members and trails of one family parent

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
        Route::DELETE('trials/delete/{id}', 'TrialController@delete')->name('trials.delete');
    });

    // sessions actions
    Route::post('reverseActions', 'MemberCourseDetailsController@reversActions');
    Route::post('addqueueActions', 'MemberCourseDetailsController@add_queueActions');
    Route::post('mark-as-attend', 'MemberCourseDetailsController@mark_as_attend');
    Route::post('mark-as-absent', 'MemberCourseDetailsController@mark_as_absent');
    Route::post('send-login-data', 'MemberCourseDetailsController@send_login_data');
    Route::post('cancel-classes-reschdual', 'MemberCourseDetailsController@cancel_classes_reschdual');
    Route::post('add-classes', 'MemberCourseDetailsController@add_classes')->name('add.classes');
    // sessions actions

    // public holiday
    Route::get('public-holiday', 'HomeController@public_holiday')->name('public_holiday.create');
    Route::post('public-holiday-submit', 'HomeController@public_holiday_store')->name('public_holiday.store');



    # All Family Member Courses Route
    Route::get('family_member_courses', 'MemberCourseController@indexFamilyMemberCourses')->name('family_member_courses.index');

    Route::get('member-class-details/{id}', 'MemberCourseDetailsController@member_class_details')->name('ClassHistory');
    Route::get('member-course-details/{id}', 'MemberCourseDetailsController@member_course_details')->name('CourseHistory');
    Route::get('get-course-schedule/{id}', 'MemberCourseController@getCourseSchedule')->name('getCourseSchedule');

    // Route::get('get-course-schedule/{id}',[MemberCourseController::class,'getCourseSchedule'])->name('getCourseSchedule');
    // management/get-member-courses-by-parent
    # All Family Member Courses by Parent Route
    Route::post('get-member-courses-by-parent', 'MemberCourseController@FamilyMemberCoursesByParent');
    // calculate-member-courses-total-price
    Route::post('calculate-member-courses-total-price', 'MemberCourseController@CalculateFamilyMemberCoursesTotalPrice');

    # Invoices Route
    Route::resource('invoices', 'InvoiceController');
    Route::post('invoices-resend', 'InvoiceController@resend')->name('invoices.resend');
    Route::post('invoices/change-status/{id}', 'InvoiceController@changeStatus')->name('invoices.changeStatus');
    Route::get('invoices/download/{id}', 'InvoiceController@invoiceDownload')->name('invoices.download');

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
    Route::post('admins/permission/store', 'AdminController@addpermissionstore')->name('admins.permession.store');
    Route::resource('admins', 'AdminController');
    Route::get('admins/edit-owner/{id}', 'AdminController@editOwner')->name('ownerchange');
    Route::PATCH('admins/edit-owner-form/{id}', 'AdminController@updateOwner')->name('ownerupdate');



    // add_teacher_courses

    Route::get('teacher/{teacher_id}/teacher_courses', 'TeacherCourseController@index')->name('teacher_courses.index');
    Route::get('teacher/{teacher_id}/teacher_courses/show/{member_course_id}', 'TeacherCourseController@show')->name('teacher_courses.show');
    Route::get('teacher/{teacher_id}/teacher_courses/create', 'TeacherCourseController@create')->name('teacher_courses.create');
    Route::post('teacher/{teacher_id}/teacher_courses/store', 'TeacherCourseController@store')->name('teacher_courses.store');
    Route::get('teacher/{teacher_id}/teacher_courses/edit/{member_course_id}', 'TeacherCourseController@edit')->name('teacher_courses.edit');
    Route::PATCH('teacher/{teacher_id}/teacher_courses/update/{member_course_id}', 'TeacherCourseController@update')->name('teacher_courses.update');
    Route::DELETE('teacher/{teacher_id}/teacher_courses/delete/{member_course_id}', 'TeacherCourseController@destroy')->name('teacher_courses.destroy');

    # all routs of teachers
    Route::delete('teachers/multiDelete', 'TeacherController@multiDelete')->name('teachers.multiDelete');
    Route::any('teachers/search', 'TeacherController@search')->name('teachers.search');
    Route::get('teachers/scope/{id}', 'TeacherController@teacherScope')->name('teachers.status');
    Route::resource('teachers', 'TeacherController');
    Route::get('teacher/teacher-profile/{id}', 'TeacherController@show')->name('teachers.showy');
    Route::get('teacher/teacher-activate/{id}', 'TeacherController@activate')->name('teachers.activate');
    Route::get('teacher/teacher-deactivate/{id}', 'TeacherController@deactivate')->name('teachers.deactivate');
    Route::get('teacher/teacher-timetable/{id}', 'TeacherController@show_schedule')->name('teachers.schedule');
    Route::get('teacher/teacher-timetable/{id}/update', 'TeacherController@updateScheduleForm')->name('teachers.schedule.update');
    Route::get('teacher/teacher-salary/{id}', 'TeacherController@show_salary')->name('teachers.salary');
    Route::get('teacher/teacher-notifications/{id}', 'TeacherController@show_notifications')->name('teachers.notifications');
    Route::post('teacher/teacher-notifications/{id}', 'TeacherController@store_notifications')->name('teachers.store_notifications');
    Route::get('teacher/create-teacher', 'TeacherController@create')->name('create.teachers');
    Route::get('teacher/monthly-classes/{id}', 'TeacherController@monthly_classes')->name('teachers.monthly-class');
    Route::get('teacher-on-vacation/{id}', 'TeacherController@on_vacation')->name('teachers.on_vacation');
    Route::post('teacher-on-vacation-store', 'TeacherController@teacher_on_vacation_store')->name('teachers.teacher_on_vacation_store');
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
    Route::patch('teacher/update-edit-course/{parent_id}/{student_id}/{course_id}', 'TeacherController@update_schedual')->name('teacher.update.schedual');





    Route::post('shortcuts', 'HomeController@shortcuts')->name('shortcuts');


    # Settings
    Route::resource('system-information', SettingsController::class);
    Route::get('system/whatsapp', 'SettingsController@whatsapp')->name('whatsapp-settings');
    Route::get('system/emails', 'SettingsController@emails')->name('emails-settings');
    Route::post('system/emails/save', 'SettingsController@emailsAdd')->name('add.emails');
    Route::DELETE('system/emails/destroy/{id}', 'SettingsController@emailsDestroy')->name('destroy.emails');
    Route::get('system/backup', 'SettingsController@backup')->name('backup-settings');
    Route::get('system/socila-media', 'SettingsController@SocilaMedia')->name('socila-media');
    Route::get('system/notification', 'SettingsController@notification')->name('notification-settings');
    Route::post('system/notification/store', 'SettingsController@notificationupdate')->name('notificationupdate');
    Route::post('system-privacy/{id}', 'SettingsController@save_privacy')->name('privacy.form');
    Route::post('system-privacy-teacher/{id}', 'SettingsController@save_privacy_teacher')->name('privacy.formteacher');

    # Groups
    Route::resource('groups', GroupController::class);
    Route::get('get-table/groups/timetable', 'GroupController@getTimetable')->name('getGroupsTimetable');
    Route::get('group-details/{id}', [GroupController::class, 'show'])->name('GroupDetailes');
    # logout route
    Route::post('logout', 'LoginController@logout')->name('logout');
});

// Route::get('/whatsapp-sender',function () {
//     return  response()->json([
//         'data' => App\Models\Whatsapp_sender::all(),
//         'status' => 1
//     ], 200);
// });

// Route::get('/whatsapp-sender-delete/{id}',function (Request $request) {
//     App\Models\Whatsapp_sender::where('id', $request->id)->delete();

//     return  response()->json([
//         'data' =>"succfly",
//         'status' => 1
//     ], 200);
// });
