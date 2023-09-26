<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use App\Models\passwordsUpdate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $developeruser = User::create([
            'name' => 'System Bot',
            'email' => 'bot@gmail.com',
            'username' => '987654321',
            'phone' => '01153198183',
            'image' => "https://ui-avatars.com/api/?name=System+Bot&background=random&rounded=true&bold=true&uppercase=true",
            'password' => '123456',
        ]);
        $ownerUser = User::create([
            'name' => 'Owner',
            'email' => 'owner@gmail.com',
            'username' => '12345',
            'phone' => '011111111111',
            'image' => "https://ui-avatars.com/api/?name=Company+Owner&background=random&rounded=true&bold=true&uppercase=true",
            'password' => '123456',
        ]);
        passwordsUpdate::updateOrCreate([
                'user_id'       => $developeruser->id,
                'user_type'     => '3'
            ],['password'       => "123456"]);
        passwordsUpdate::updateOrCreate([
                'user_id'       => $ownerUser->id,
                'user_type'     => '3'
            ],['password'       => "123456"]);
            
        DB::table('settings')->insert([
            'company_name' => 'Egensolve',
        ]);

        $developer = Role::create([
            'name' => 'developer',
            'display_name' => 'developer',
            'description' => 'User is the developer',
        ]);
        
        $owner = Role::create([
            'name' => 'owner',
            'display_name' => 'Owner',
            'description' => 'User is the Owner',
        ]);
        
        $manager = Role::create([
            'name' => 'manager',
            'display_name' => 'Manager',
            'description' => 'User is the Manager',
        ]);
        $accountant = Role::create([
            'name' => 'accountant',
            'display_name' => 'Accountant',
            'description' => 'User is the Accountant',
        ]);
        $supervisor = Role::create([
            'name' => 'supervisor',
            'display_name' => 'Supervisor',
            'description' => 'User is the Supervisor',
        ]);
        $support = Role::create([
            'name' => 'support',
            'display_name' => 'Support',
            'description' => 'User is the Support',
        ]);
        // management/system-information/edit
        $show_system_settings = Permission::create([ 
            'name' => 'system-settings',
            'display_name' => 'Show System Settings',
            'description' => '',
        ]);
        $show_basic_settings = Permission::create([ 
            'name' => 'basic-settings',
            'display_name' => 'Show Basic Settings',
            'description' => '',
        ]);
        $show_backup_settings = Permission::create([ 
            'name' => 'backup-settings',
            'display_name' => 'Show Backup Settings',
            'description' => '',
        ]);
        $show_media_settings = Permission::create([ 
            'name' => 'media-settings',
            'display_name' => 'Show social media Settings',
            'description' => '',
        ]);
        $show_whatsapp_settings = Permission::create([ 
            'name' => 'whatsapp-settings',
            'display_name' => 'Show WhatsApp Settings',
            'description' => '',
        ]);
        $show_email_settings = Permission::create([ 
            'name' => 'email-settings',
            'display_name' => 'Show Emails Settings',
            'description' => '',
        ]);
        $show_notification_settings = Permission::create([ 
            'name' => 'notification-settings',
            'display_name' => 'Show Notifications Settings',
            'description' => '',
        ]);

        // Start Staff Members management/admins       
        $show_staff_members =Permission::create([
            'name' => 'staff-members',
            'display_name' => 'Show Staff Members',
            'description' => '',
        ]);
         
        $add_staff = Permission::create([
            'name' => 'add-members',
            'display_name' => 'Show Add Staff Members',
            'description' => '',
        ]);
        $staff_action_button = Permission::create([
            'name' => 'staff-actions',
            'display_name' => 'Show Staff Actions Button',
            'description' => '',
        ]);
        $show_staff_perm = Permission::create([
            'name' => 'show-member-permission',
            'display_name' => 'Show Staff Member Permissions',
            'description' => '',
        ]);
        $edit_staff = Permission::create([
            'name' => 'edit-member-permission',
            'display_name' => 'Edit Staff Member Permissions',
            'description' => '',
        ]);
        $delete_staff = Permission::create([
            'name' => 'delete-member',
            'display_name' => 'Delete Staff Member',
            'description' => '',
        ]);
        // End Staff Members 

        $show_banks = Permission::create([
            'name' => 'banks',
            'display_name' => 'Show Banks',
            'description' => '',
        ]);
        $add_banks = Permission::create([ 
            'name' => 'add-banks',
            'display_name' => 'Add Banks',
            'description' => '',
        ]);        
        $edit_banks = Permission::create([ 
            'name' => 'edit-banks',
            'display_name' => 'Edit Banks',
            'description' => '',
        ]);        
        $delete_banks = Permission::create([ 
            'name' => 'delete-banks',
            'display_name' => 'Delete Banks',
            'description' => '',
        ]);
       
        //------ Start Library management/library  
        $show_library = Permission::create([
            'name' => 'library',
            'display_name' => 'Show Library',
            'description' => 'Show Library',
        ]);
        $upload_book = Permission::create([
            'name' => 'upload-book',
            'display_name' => 'Upload Books',
            'description' => '',
        ]);
        $add_library_category = Permission::create([
            'name' => 'add-book-category',
            'display_name' => 'Add Book Category',
            'description' => '',
        ]);
        $delete_lib_book = Permission::create([
            'name' => 'delete-book',
            'display_name' => 'Delete Books',
            'description' => '',
        ]);
        //------ End Library  
        //------ Start Courses management/settings/courses  
        $show_materials = Permission::create([
            'name' => 'show-courses-material',
            'display_name' => 'Show Courses Material',
            'description' => '',
        ]);
        $add_materials = Permission::create([
            'name' => 'add-course-material',
            'display_name' => 'Add Course Material',
            'description' => '',
        ]);
        $edit_materials = Permission::create([
            'name' => 'edit-course-material',
            'display_name' => 'Edit Courses Material',
            'description' => '',
        ]);
        $delete_materials = Permission::create([
            'name' => 'delete-course-material',
            'display_name' => 'Delete Courses Material',
            'description' => '',
        ]);
        //------ End Courses  
        //------ Start Locations management/location  

        $show_locations = Permission::create([
            'name' => 'locations',
            'display_name' => 'Show Locations',
            'description' => '',
        ]);
        $add_locations = Permission::create([
            'name' => 'add-locations',
            'display_name' => 'Add Locations',
            'description' => 'Add Locations',
        ]);
        $edit_locations = Permission::create([
            'name' => 'edit-locations',
            'display_name' => 'Edit Locations',
            'description' => '',
        ]);
        $delete_locations = Permission::create([
            'name' => 'delete-locations',
            'display_name' => 'Delete Locations',
            'description' => '',
        ]);
        //------ End Locations  
        //------ Start Payment Methods management/payments   
        $show_payments = Permission::create([
            'name' => 'payment-methods',
            'display_name' => 'Show Payment Methods',
            'description' => 'Show Payment Methods',
        ]);
        $add_payment = Permission::create([
            'name' => 'add-payment-methods',
            'display_name' => 'Add Payment Methods',
            'description' => 'Add Payment Methods',
        ]);
        $edit_payment = Permission::create([
            'name' => 'edit-payment-methods',
            'display_name' => 'Edit Payment Methods',
            'description' => 'Edit Payment Methods',
        ]);
        $delete_payment = Permission::create([
            'name' => 'delete-payment-methods',
            'display_name' => 'Delete Payment Methods',
            'description' => 'Delete Payment Methods',
        ]);
        //------ End Payment Methods  
        //------ Start Reports  
        $show_reports = Permission::create([
            'name' => 'reports',
            'display_name' => 'Show Reports',
            'description' => 'Show Reports',
        ]);
        //------ Start Agenda  management/accountant/agenda -----       
        $show_agenda = Permission::create([
            'name' => 'agenda',
            'display_name' => 'Show Agenda',
            'description' => 'Show Agenda',
        ]);
        $add_transaction = Permission::create([
            'name' => 'add-transaction',
            'display_name' => 'Add Transactions',
            'description' => 'Add Transactions',
        ]);
        $export_transaction = Permission::create([
            'name' => 'export-transaction',
            'display_name' => 'Export Transactions',
            'description' => 'Export Transactions',
        ]);
        $edit_transaction = Permission::create([
            'name' => 'edit-transaction',
            'display_name' => 'Edit Transactions',
            'description' => 'Edit Transactions',
        ]);
        $delete_transaction = Permission::create([
            'name' => 'delete-transaction',
            'display_name' => 'Delete Transactions',
            'description' => 'Delete Transactions',
        ]);
        //------ End Agenda -----
        //------ Start  List of Invoices management/invoices -----
        $show_invoices_lst = Permission::create([
            'name' => 'view-invoices-list',
            'display_name' => 'View List of Invoice',
            'description' => '',
        ]);

        $add_invoice = Permission::create([
            'name' => 'add-invoice',
            'display_name' => 'Add Invoice',
            'description' => '',
        ]);
        $export_invoice = Permission::create([
            'name' => 'export-invoice',
            'display_name' => 'Export Invoice',
            'description' => 'Export Invoice',
        ]);
        $show_invoice = Permission::create([
            'name' => 'show-invoice',
            'display_name' => 'Show Invoice',
            'description' => '',
        ]);        
        $edit_invoice = Permission::create([
            'name' => 'edit-invoice',
            'display_name' => 'Edit Invoice',
            'description' => '',
        ]);
        $delete_invoice = Permission::create([
            'name' => 'delete-invoice',
            'display_name' => 'Delete Invoice',
            'description' => 'Delete Invoice',
        ]);
        //------ End List of Invoices -----
        //------ Start  Salaries management/salaries -----
        $show_salaries = Permission::create([
            'name' => 'show-salaries',
            'display_name' => 'Show Salaries Page',
            'description' => '',
        ]);

       $generate_salaries =  Permission::create([
            'name' => 'generate-salaries',
            'display_name' => 'Generate Salaries',
            'description' => 'Generate Salaries',
        ]);

        $send_salaries = Permission::create([
            'name' => 'send-salaries',
            'display_name' => 'Send Salaries Status',
            'description' => 'Send Salaries Status',
        ]);

        $salaries_status = Permission::create([
            'name' => 'salaries-status',
            'display_name' => 'Edit Salaries Status',
            'description' => 'Edit Salaries Status',
        ]);
        $edit_salaries = Permission::create([
            'name' => 'edit-salaries',
            'display_name' => 'Edit Salaries',
            'description' => 'Edit Salaries',
        ]);
        $delete_salaries = Permission::create([
            'name' => 'delete-salaries',
            'display_name' => 'Delete Salaries',
            'description' => 'Delete Salaries',
        ]);
        //------ End Salaries -----
        //------ Start  Salary Class Report management/salary-class-report -----
        $show_salaryReport = Permission::create([
            'name' => 'salary-class-report',
            'display_name' => 'Show Salary Class Report',
            'description' => 'Show Salary Class Report',
        ]);
        //------ End Salary Class Report -----
        //------ End Reports  
        // management/request-schedule   management/search-schedule
        $search_schedule = Permission::create([
            'name' => 'search-schedule',
            'display_name' => 'Show Search Schedule',
            'description' => 'Show Search Schedule',
        ]);

        $request_schedule = Permission::create([
            'name' => 'request-schedule',
            'display_name' => 'Show Request Schedule',
            'description' => 'Show Request Schedule',
        ]);
        //------ Start Teachers  

        $show_teachers = Permission::create([
            'name' => 'teachers',
            'display_name' => 'Show Teachers',
            'description' => 'Show Teachers',
        ]);
        // Start Teachers List management/teachers 
        $show_teachers_lst = Permission::create([
            'name' => 'teachers-list',
            'display_name' => 'Show Teachers List',
            'description' => 'Show Teachers List',
        ]);

        $show_teachers_filter = Permission::create([
            'name' => 'teachers-filter',
            'display_name' => 'Show Teachers Filter',
            'description' => 'Show Teachers Filter',
        ]);

        $add_teacher = Permission::create([
            'name' => 'add-teachers',
            'display_name' => 'Add Teachers',
            'description' => 'Add Teachers',
        ]);
        $show_teacher_details = Permission::create([
            'name' => 'show-teachers-details',
            'display_name' => 'Show Teachers Details',
            'description' => 'Show Teachers Details',
        ]);
        $edit_teacher_details = Permission::create([
            'name' => 'edit-teachers-details',
            'display_name' => 'Edit Teachers Details',
            'description' => 'Edit Teachers Details',
        ]);
        $delete_teacher = Permission::create([
            'name' => 'delete-teachers',
            'display_name' => 'Delete Teachers',
            'description' => 'Delete Teachers',
        ]);
        $restore_teacher = Permission::create([
            'name' => 'restore-teachers',
            'display_name' => 'Restore Deleted Teachers',
            'description' => 'Restore Deleted Teachers',
        ]);
        $force_delete_teacher = Permission::create([
            'name' => 'force-delete-teachers',
            'display_name' => 'Force Delete Teachers',
            'description' => 'Force Delete Teachers',
        ]);
        //------ End Teachers List -----
        //------ Start Teachers Category management/teacher-categories -----

        $show_teacher_category = Permission::create([
            'name' => 'view-teacher-category',
            'display_name' => 'View Teacher Category',
            'description' => 'View Teacher Category',
        ]);

        $create_teacher_category = Permission::create([
            'name' => 'create-teacher-category',
            'display_name' => 'Create Teacher Category',
            'description' => 'Create Teacher Category',
        ]);
        $add_teacher_category = Permission::create([
            'name' => 'add-teachers-to-category',
            'display_name' => 'Add Teachers to Category',
            'description' => 'Add Teachers to Category',
        ]);
        $edit_teacher_category = Permission::create([
            'name' => 'edit-teacher-category',
            'display_name' => 'Edit Category',
            'description' => 'Edit Category',
        ]);
        $delete_teacher_category = Permission::create([
            'name' => 'delete-teachers-category',
            'display_name' => 'Delete Category',
            'description' => 'Delete Category',
        ]);
        //------ End Teachers Category -----
        //------ End Teachers 
        //------ Start Account Status 
        $suspend = Permission::create([
            'name' => 'suspend',
            'display_name' => 'User Can Suspend any Account',
            'description' => '',
        ]);        
        $activate = Permission::create([
            'name' => 'activate',
            'display_name' => 'User Can Activate any Account',
            'description' => '',
        ]);          
        $deactivate = Permission::create([
            'name' => 'deactivate',
            'display_name' => 'User Can Deactivate any Account',
            'description' => '',
        ]);        
        $vacation = Permission::create([
            'name' => 'vacation',
            'display_name' => 'User Can set teachers On Vacation',
            'description' => '',
        ]);
        $holiday = Permission::create([
            'name' => 'holiday',
            'display_name' => 'User Can set Families On Holiday',
            'description' => '',
        ]);

        //------ End Account Status 

        //------ Start Families -------------------------------------
        $show_families = Permission::create([
            'name' => 'families',
            'display_name' => 'Show Families',
            'description' => 'Show Families',
        ]);
        //------ Start Families List management/families -----
        $show_families_lst = Permission::create([
            'name' => 'families-list',
            'display_name' => 'Show Families List',
            'description' => 'Show Families List',
        ]);
        $add_families = Permission::create([
            'name' => 'add-families',
            'display_name' => 'Add Families',
            'description' => 'Add Families',
        ]);
        $show_families_datails = Permission::create([
            'name' => 'show-families-details',
            'display_name' => 'Show Families Details',
            'description' => 'Show Families Details',
        ]);
        $edite_families_details = Permission::create([
            'name' => 'edit-families-details',
            'display_name' => 'Edit Families Details',
            'description' => 'Edit Families Details',
        ]);
        $delete_families = Permission::create([
            'name' => 'delete-families',
            'display_name' => 'Delete Families',
            'description' => 'Delete Families',
        ]);
        $restore_families = Permission::create([
            'name' => 'restore-families',
            'display_name' => 'Restore Deleted Families',
            'description' => 'Restore Deleted Families',
        ]);
        $force_delete_families = Permission::create([
            'name' => 'force-delete-families',
            'display_name' => 'Force Delete Families',
            'description' => 'Force Delete Families',
        ]);
        $show_families_bills = Permission::create([
            'name' => 'show-families-invoices',
            'display_name' => 'Show Families Invoices',
            'description' => 'Show Families Invoices',
        ]);
        $add_families_bills = Permission::create([
            'name' => 'create-families-invoices',
            'display_name' => 'Create Families Invoices',
            'description' => 'Create Families Invoices',
        ]);
        $show_active_families = Permission::create([
            'name' => 'show-active-student',
            'display_name' => 'Show Active Student',
            'description' => '',
        ]);
        
        $show_suspended_families = Permission::create([
            'name' => 'show-suspended-student',
            'display_name' => 'Show Suspended Student',
            'description' => '',
        ]);
        $show_stopped_families = Permission::create([
            'name' => 'show-deactivated-student',
            'display_name' => 'Show Deactivated Student',
            'description' => '',
        ]);
        $show_deleted_families = Permission::create([
            'name' => 'show-deleted-student',
            'display_name' => 'Show Deleted Student',
            'description' => '',
        ]);
        //------ End Families List -----

        //------ Start Family Account management/families/basic-information 
        $parent_phone = Permission::create([
            'name' => 'parent-phone',
            'display_name' => 'Show Parent Phone Number',
            'description' => '',
        ]);
        $parent_email = Permission::create([
            'name' => 'parent-email',
            'display_name' => 'Show Parent Email',
            'description' => '',
        ]);
        $add_child = Permission::create([
            'name' => 'add-child',
            'display_name' => 'Add Child to Parent',
            'description' => '',
        ]);        
        $delete_course = Permission::create([
            'name' => 'delete-course',
            'display_name' => 'Delete Student Course',
            'description' => '',
        ]);
        $add_trial = Permission::create([
            'name' => 'add-trial',
            'display_name' => 'Add Trial to Students',
            'description' => '',
        ]);
        $paid_invoce = Permission::create([
            'name' => 'paid-invoice',
            'display_name' => 'Mark Invoice as Paid',
            'description' => '',
        ]);
        $save_notification = Permission::create([
            'name' => 'save-notificaion-changes',
            'display_name' => 'Edit on Notifications',
            'description' => 'User will be able to edit notifications settings for both teachers and students',
        ]);
        //------ End Family Account  time-convertor
        $time_convertor = Permission::create([
            'name' => 'time-convertor',
                'display_name' => 'Show Time Convertor',
                'description' => '',
            ]);

        //------ Start Students List management/family/members -----
        $show_students_lst = Permission::create([
            'name' => 'show-students-list',
            'display_name' => 'Show Students List',
            'description' => 'Show Students List',
        ]);
        $show_student_details = Permission::create([
            'name' => 'show-students-details',
            'display_name' => 'Show Students Details',
            'description' => 'Show Students Details',
        ]);
        $edit_student_details = Permission::create([
            'name' => 'edit-students-details',
            'display_name' => 'Edit Students Details',
            'description' => 'Edit Students Details',
        ]);
        $delete_student_details = Permission::create([
            'name' => 'delete-students',
            'display_name' => 'Delete Students',
            'description' => 'Delete Students',
        ]);
        $add_course = Permission::create([
            'name' => 'add-course',
            'display_name' => 'Add Course to Students',
            'description' => '',
        ]);           
        $edit_course = Permission::create([
            'name' => 'edit-course',
            'display_name' => 'Edit Student Course',
            'description' => '',
        ]);                  
        $add_free_course = Permission::create([
            'name' => 'add-free-course',
            'display_name' => 'Add free Course to Students',
            'description' => '',
        ]);        
        $add_free_class = Permission::create([
            'name' => 'add-free-class',
            'display_name' => 'Add Course to Students',
            'description' => '',
        ]);
        //------ End Students List -----
        //------ Start  List of Family Member Courses management/family_member_courses  -----
        $show_member_course_lst = Permission::create([
            'name' => 'show-member-courses-list',
            'display_name' => 'Show List of Family Member Courses',
            'description' => 'Show List of Family Member Courses',
        ]);
        $show_member_course = Permission::create([
            'name' => 'show-member-courses-details',
            'display_name' => 'Show Family Member Courses Details',
            'description' => 'Show Family Member Courses Details',
        ]);
        $edit_member_course = Permission::create([
            'name' => 'edit-member-courses-details',
            'display_name' => 'Edit Family Member Courses Details',
            'description' => 'Edit Family Member Courses Details',
        ]);
        $delete_member_course = Permission::create([
            'name' => 'delete-member-courses',
            'display_name' => 'Delete Family Member Courses',
            'description' => 'Delete Family Member Courses',
        ]);
        $edit_course_status = Permission::create([
            'name' => 'edit-course-status',
            'display_name' => 'Change Course Status',
            'description' => '',
        ]);
        //------ End  List of Family Member Courses  -----
        //------ Start Families Category management/student-categories -----
        $show_families_category = Permission::create([
            'name' => 'show-families-category',
            'display_name' => 'Show Families Category',
            'description' => 'Show Families Category',
        ]);
        $add_families_category = Permission::create([
            'name' => 'create-families-category',
            'display_name' => 'Create Families Category',
            'description' => 'Create Families Category',
        ]);
        $add_families_to_category = Permission::create([
            'name' => 'add-families-to-category',
            'display_name' => 'Add Families to Category',
            'description' => 'Add Families to Category',
        ]);
        $edit_families_category = Permission::create([
            'name' => 'edit-families-category',
            'display_name' => 'Edit Category',
            'description' => 'Edit Category',
        ]);
        $delete_families_category = Permission::create([
            'name' => 'delete-families-category',
            'display_name' => 'Delete Category',
            'description' => 'Delete Category',
        ]);
        //------ End Teachers Category -----

        //------ End Families  
        //------ Start New Requests  management/new-requests  

        $show_new_request = Permission::create([
            'name' => 'new-requests',
            'display_name' => 'Show New Requests',
            'description' => '',
        ]);
        $on_trial = Permission::create([
            'name' => 'on-trial',
            'display_name' => 'Mark New Requests as on Trial',
            'description' => '',
        ]);
        $new_requests_paid = Permission::create([
            'name' => 'new-requests-paid',
            'display_name' => 'Mark New Requests as on Paid',
            'description' => '',
        ]);
        $new_requests_unpaid = Permission::create([
            'name' => 'new-requests-unpaid',
            'display_name' => 'Mark New Requests as on Unpaid',
            'description' => '',
        ]);
        $new_requests_archive = Permission::create([
            'name' => 'new-requests-archive',
            'display_name' => 'Mark New Requests as on Archive',
            'description' => '',
        ]);
        $new_requests_delete = Permission::create([
            'name' => 'new-requests-delete',
            'display_name' => 'Delete New Requests',
            'description' => '',
        ]);
        //------ End New Requests  
        $show_chat = Permission::create([
            'name' => 'chat',
            'display_name' => 'Show Chat',
            'description' => '',
        ]);
        //------ Start Dashboard  
        $show_dashboard = Permission::create([
            'name' => 'dashboard',
            'display_name' => 'Show Dashboard',
            'description' => '',
        ]);
        //-------- Staert Dashboard Actions --------
        $reverse_action = Permission::create([
            'name' => 'reverse-action',
            'display_name' => 'Reverse Class Actions',
            'description' => '',
        ]);
        $add_queue = Permission::create([
            'name' => 'add-queue',
            'display_name' => 'Add Queue to Class',
            'description' => '',
        ]);
        $total_queues = Permission::create([
            'name' => 'total-queues',
                'display_name' => 'Show Total Queues',
                'description' => '',
            ]);
        $inprogress_queues = Permission::create([
            'name' => 'inprogress-queues',
                'display_name' => 'Mark Queues as In progress',
                'description' => '',
            ]);
        $reverse_queues = Permission::create([
            'name' => 'reverse-queues',
                'display_name' => 'Reverse Queues Status',
                'description' => '',
            ]);
        $close_queues = Permission::create([
            'name' => 'close-queues',
                'display_name' => 'Close Queues',
                'description' => '',
            ]);
        $delete_ques = Permission::create([
        'name' => 'delete-queues',
            'display_name' => 'Delete Queues',
            'description' => '',
        ]);
        $attend = Permission::create([
            'name' => 'attend',
            'display_name' => 'Attend Classes',
            'description' => '',
        ]);
        $cancel = Permission::create([
            'name' => 'cancel',
            'display_name' => 'Cancel Classes',
            'description' => '',
        ]);
        $absent = Permission::create([
            'name' => 'absent',
            'display_name' => 'Absent Classes',
            'description' => '',
        ]);
        $enter = Permission::create([
            'name' => 'enter',
            'display_name' => 'Enter Classes',
            'description' => '',
        ]);
        $send_t_login = Permission::create([
            'name' => 'send-teacher-login',
            'display_name' => 'Send Teacher Login Data',
            'description' => '',
        ]);
        $send_s_login = Permission::create([
            'name' => 'send-student-login',
            'display_name' => 'Send Student Login Data',
            'description' => '',
        ]);
        //-------- End Dashboard Actions --------
        //------ End Dashboard  
        //------ Start Family Member Account management/family/members 
       $copy_course = Permission::create([
            'name' => 'copy-course',
            'display_name' => 'Copy Student Course Data',
            'description' => '',
        ]);
        $add_certificate = Permission::create([
            'name' => 'add-certificate',
            'display_name' => 'Add Certificates to Student',
            'description' => '',
        ]);
        $view_certificate = Permission::create([
            'name' => 'view-certificate',
            'display_name' => 'View Certificates',
            'description' => '',
        ]);
        //------ End Family Member Account 
        $developeruser->attachRole($developer);
        $ownerUser->attachRole($owner);
        $permissions = Permission::all();
        $developer->attachPermissions($permissions);
        $owner->attachPermissions($permissions);
        $manager->attachPermissions($permissions);

        // $manager->attachPermissions(
        //     [   $show_library,$upload_book,$add_library_category,$delete_lib_book,
        //         $show_materials,$add_materials,$edit_materials,$delete_materials,$search_schedule,$request_schedule,
        //         $show_teachers,$show_teachers_lst,$show_teachers_filter,$add_teacher,$show_teacher_details,$delete_teacher,
        //         $restore_teacher,$show_teacher_category,$create_teacher_category,$add_teacher_category,$edit_teacher_category,
        //         $delete_teacher_category,$suspend,$activate,$deactivate,$vacation,$holiday,$show_families,$show_families_lst,$add_families,
        //         $show_families_datails,$edite_families_details, $delete_families,$restore_families,$show_families_bills,$add_families_bills,
        //         $show_suspended_families,$show_active_families,$show_stopped_families,$show_deleted_families,$parent_phone,$parent_email,$add_child,
        //         $delete_course, $add_trial,$save_notification,$show_students_lst,$show_student_details,$edit_student_details, $delete_student_details,
        //         $add_course,$edit_course,$add_free_course,$add_free_class,$show_member_course_lst,$show_member_course,$edit_member_course,$delete_member_course,
        //         $show_families_category,$add_families_category,$add_families_to_category,$edit_families_category,$delete_families_category,$show_new_request,$on_trial,
        //         $new_requests_paid,$new_requests_unpaid,$new_requests_archive,$new_requests_delete,$show_chat,$show_dashboard,$reverse_action,$add_queue,$attend,$cancel,$absent,
        //         $enter,$send_t_login,$send_s_login,$copy_course,$add_certificate,$view_certificate,$time_convertor,$edit_course_status, $total_queues,$inprogress_queues,
        //         $reverse_queues,$close_queues,$delete_ques,$paid_invoce
        //     ]);

        $accountant->attachPermissions(
            [   $show_banks, $add_banks, $edit_banks, $delete_banks, 
                $show_payments, $add_payment, $edit_payment,$delete_payment,
                $show_salaryReport, $show_reports,$show_agenda,$add_transaction,
                $export_transaction,$edit_transaction,$delete_transaction, $show_invoices_lst,
                $add_invoice,$show_invoice,$export_invoice,$edit_invoice,$delete_invoice,$show_salaries,
                $generate_salaries,$send_salaries,$salaries_status,$edit_salaries,$delete_salaries,$paid_invoce
            ]);

        $supervisor->attachPermissions(
            [   $show_dashboard, $reverse_action,$add_queue,$total_queues,$inprogress_queues,$reverse_queues,$close_queues,$delete_ques,$attend,$cancel,$absent,$enter,$send_t_login,$send_s_login,
                $show_families, $show_families_lst, $add_families, $show_families_datails, $edite_families_details, $show_active_families, $show_families_category, $add_families_category, $add_families_to_category,
                $edit_families_category, $delete_families_category, $show_teachers, $show_teachers_lst, $show_teachers_filter, $add_teacher, $show_teacher_details, $edit_teacher_details, $delete_teacher, $force_delete_teacher,
                $restore_teacher, $show_teacher_category, $create_teacher_category, $add_teacher_category, $edit_teacher_category, $delete_teacher_category
                ,$suspend, $activate, $deactivate, $vacation, $holiday, $request_schedule, $search_schedule, $show_library, $upload_book, $add_library_category, $delete_lib_book, $show_materials, $add_materials, $edit_materials, 
                $delete_materials, $copy_course, $add_certificate, $view_certificate, $show_chat, $show_new_request, $on_trial, $new_requests_paid, $new_requests_unpaid, $new_requests_archive, $new_requests_delete,
                $show_member_course_lst, $show_member_course, $edit_member_course, $delete_member_course, $edit_course_status, $show_families_bills, $add_families_bills, $parent_phone, $parent_email, $add_child,
                $delete_course, $add_trial, $save_notification, $time_convertor, $show_students_lst, $show_student_details, $edit_student_details, $delete_student_details, $add_course, $edit_course, $add_free_course, $add_free_class
            ]);

        $support->attachPermissions(
            [   $show_dashboard, $reverse_action,$add_queue,$total_queues,$inprogress_queues,$reverse_queues,$close_queues,$delete_ques,$attend,$cancel,$absent,$enter,$send_t_login,$send_s_login,
                $show_families, $show_families_lst, $add_families, $show_families_datails, $edite_families_details, $show_active_families, $show_families_category,
            ]);
    }
}
