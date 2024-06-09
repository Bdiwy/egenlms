<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme pb-5">
    <div class="app-brand demo">
        <a href="{{ route('management.home') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <!-- Logo -->
                <img src="{{ asset('storage/' . system_details()->logo) }}" style="width:30px" alt="">

            </span>

            <span class="app-brand-text demo menu-text text-capitalize fw-bolder ms-2"
                style="font-size: 1.25rem">{{ system_details()->company_name }}</span>

        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <!-- Dashboard -->

        @permission('dashboard')
            <li class="menu-item {{ active_route('home') }}">
                <a href="{{ route('management.home') }}" class="menu-link ">
                    <i class="menu-icon fa-solid fa-house fa-lg"></i>
                    <div>Dashboard</div>
                </a>
            </li>
        @endpermission

        {{-- @permission('chat')
            <li class="menu-item {{ active_route('chat') }}">
                <a class="menu-link" href="{{ route('management.chat') }}">
                    <i class="menu-icon fa-solid fa-comments fa-lg"></i>
                    <div> Chat </div>
                </a>
            </li>
        @endpermission --}}
        @permission('new-requests')
            <li class="menu-item {{ active_route('new-requests') }}">
                <a href="{{ route('management.new-requests.index') }}" class="menu-link ">
                    <i class="menu-icon fa-solid fa-user-plus"></i>
                    <div>New Requests</div>
                    <span class="badge badge-center rounded-pill bg-danger ms-auto">5</span>
                </a>
            </li>
        @endpermission

        <li class="menu-item {{ active_route('time-convertor') }}">
            <a href="{{ route('management.time-convertor') }}" class="menu-link ">
                <i class="menu-icon fa-solid fa-hourglass-half"></i>
                <div>Time Convertor</div>
            </a>
        </li>


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Users</span>
        </li>
        <!-- Families -->
        @permission('families')
            <li class="menu-item {{ active_route('famil', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-users fa-lg"></i>
                    <div>Families</div>
                    <span class="badge badge-center rounded-pill bg-danger ms-auto">5</span>
                </a>

                <ul class="menu-sub">
                    @permission('families-list')
                        <li class="menu-item {{ active_route('families') }}">
                            <a class="menu-link" href="{{ route('management.families.index') }}">
                                <div> List of Families</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('show-students-list')
                        <li class="menu-item {{ active_route('family/members') }}">
                            <a class="menu-link" href="{{ route('management.members.index') }}">
                                <div> List of Students</div>
                            </a>
                        </li>
                    @endpermission

                    <li class="menu-item {{ active_route('family_member_courses') }}">
                        <a class="menu-link" href="{{ route('management.family_member_courses.index') }}">
                            <div> List of Courses</div>
                        </a>
                    </li>
                    {{-- @permission('show-member-courses-list') --}}
                    {{--
                    <li class="menu-item">
                        <a class="menu-link" href="{{route('management.family_member_courses.index')}}">
                            <div> List of Family Member Courses </div>
                        </a>
                    </li>
                    --}}
                    {{-- @endpermission --}}
                    @permission('add-families')
                        <li class="menu-item {{ active_route('create-family') }}">
                            <a class="menu-link" href="{{ route('management.create.family') }}">
                                <div> Add new Family</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('show-families-category')
                        <li class="menu-item {{ active_route('student-categories') }}">
                            <a class="menu-link" href="{{ route('management.student-categories.index') }}">
                                <div>Families Category</div>
                            </a>
                        </li>
                    @endpermission
                </ul>
            </li>
        @endpermission

        <!-- Teacher -->
        @permission('teachers')
            <li class="menu-item {{ active_route('teacher', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-person-chalkboard fa-lg"></i>
                    <div>Teachers</div>
                    <span class="badge badge-center rounded-pill bg-danger ms-auto">5</span>
                </a>
                <ul class="menu-sub">
                    @permission('teachers-list')
                        <li class="menu-item {{ active_route('teachers') }}">
                            <a class="menu-link" href="{{ route('management.teachers.index') }}">
                                <div> List of teachers</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('add-teachers')
                        <li class="menu-item {{ active_route('create-teacher') }}">
                            <a class="menu-link" href="{{ route('management.create.teachers') }}">
                                <div> Add new teacher</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('view-teacher-category')
                        <li class="menu-item {{ active_route('teacher-categories') }}">
                            <a class="menu-link" href="{{ route('management.teacher-categories.index') }}">
                                <div> Teachers Category</div>
                            </a>
                        </li>
                    @endpermission
                </ul>
            </li>
        @endpermission


        <!--Family  Member Courses -->
        {{-- <li class="menu-item {{active_route('family_member_courses',true)}}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i data-feather="monitor" class='menu-icon'></i>
            <div data-i18n="Analytics">Family Member Courses</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a class="menu-link" href="{{route('management.family_member_courses.index')}}">
                    <div data-i18n="Without menu"> List of Family Member Courses </div>
                </a>
            </li>

        </ul>
        </li> --}}
        {{-- <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Users</span>
        </li> --}}

        <!-- Search Schedule -->
        @permission('search-teacher')
            <li class="menu-item {{ active_route('schedule', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-magnifying-glass fa-sm"></i>
                    <div>Search Schedule</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ active_route('search-schedule', true) }}">
                        <a class="menu-link" href="{{ route('management.search-schedule') }}">
                            <div>Search</div>
                        </a>
                    </li>
                    <li class="menu-item {{ active_route('s-response', true) }}">
                        <a class="menu-link" href="{{ route('management.trial_response') }}">
                            <div>Request Result</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endpermission

        @permission('reports')
            <!-- Invoices -->
            <li
                class="menu-item {{ active_route('reports', true) }} {{ active_route('invoices', true) }} {{ active_route('accountant', true) }} {{ active_route('salaries', true) }} {{ active_route('staff-salaries', true) }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon fa-solid fa-magnifying-glass-chart"></i>
                    <div> Reports</div>
                </a>
                <ul class="menu-sub">
                    @role('owner')
                        <li class="menu-item {{ active_route('owner', true) }}">
                            <a class="menu-link" href="{{ route('management.reports.owner-report') }}">
                                <div>Owner Report</div>
                            </a>
                        </li>
                    @endrole
                    @permission('agenda')
                        <li class="menu-item {{ active_route('agenda', true) }}">
                            <a class="menu-link" href="{{ route('management.agenda.income') }}">
                                <div>Agenda</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('view-invoices-list')
                        <li class="menu-item {{ active_route('/invoices', true) }}">
                            <a class="menu-link" href="{{ route('management.invoices.index') }}">
                                <div> List of Invoices</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('view-invoices-list')
                        <li class="menu-item {{ active_route('monthly-invoices', true) }}">
                            <a class="menu-link" href="{{ route('management.invoices.monthly.index') }}">
                                <div> List of Monthly Invoices</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('generate-salaries')
                        <li class="menu-item {{ active_route('/salaries', true) }}">
                            <a class="menu-link" href="{{ route('management.salaries.index') }}">
                                <div>Salaries</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('generate-salaries')
                        <li class="menu-item {{ active_route('staff-salaries', true) }}">
                            <a class="menu-link" href="{{ route('management.staff-salaries.index') }}">
                                <div>Satff Salaries</div>
                            </a>
                        </li>
                    @endpermission
                    @permission('salary-class-report')
                        <li class="menu-item {{ active_route('salary-class-report', true) }}">
                            <a class="menu-link" href="{{ route('management.salary_class_report') }}">
                                <div>Salary Class Report</div>
                            </a>
                        </li>
                    @endpermission
                </ul>
            </li>
        @endpermission
        @permission('show-groups')
            <li
                class="menu-item {{ active_route('groups', true) }} {{ active_route('group', true) }} {{ active_route('group-details', true) }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon fa-solid fa-people-group"></i>
                    <div> Groups</div>
                </a>
                <ul class="menu-sub">
                    <li
                        class="menu-item {{ active_route('group/index', true) }} {{ active_route('group-details', true) }}">
                        <a class="menu-link" href="{{ route('management.groupsz.index') }}">
                            <div>Show Groups</div>
                        </a>
                    </li>
                    <li class="menu-item {{ active_route('groups/create', true) }}">
                        <a class="menu-link" href="{{ route('management.groups.create') }}">
                            <div>Add new Group</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endpermission
        @permission('holiday')
            <li class="menu-item {{ active_route('public-holiday') }}">
                <a href="{{ route('management.public_holiday.create') }}" class="menu-link ">
                    <i class="menu-icon fa-solid fa-mug-hot"></i>
                    <div>Public holiday</div>
                </a>
            </li>
        @endpermission
        <li class="menu-item {{ active_route('public-advertisement') }}">
            <a href="{{ route('management.public_advertisement.create') }}" class="menu-link ">
                <i class="menu-icon fa-solid fa-bullhorn"></i>
                <div>Advertis & Notify</div>
            </a>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Settings</span>
        </li>
        @permission('payment-methods')
            <li class="menu-item {{ active_route('payments', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-regular fa-credit-card fa-lg"></i>
                    <div>Payment Methods</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.payments.index') }}">
                            <div> List of payments</div>
                        </a>
                    </li>
                    @permission('add-payment-methods')
                        <li class="menu-item">
                            <a class="menu-link" href="{{ route('management.payments.create') }}">
                                <div>Add new payment</div>
                            </a>
                        </li>
                    @endpermission
                </ul>
            </li>
        @endpermission
        @permission('locations')
            <li class="menu-item {{ active_route('location', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-location-dot fa-lg"></i>
                    <div>Location</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.countries.index') }}">
                            <div> Countries</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.states.index') }}">
                            <div> States</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.cities.index') }}">
                            <div> Cities</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.timezones.index') }}">
                            <div> Timezone</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.currencies.index') }}">
                            <div> Currencies</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.languages.index') }}">
                            <div> Languages</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endpermission
        @permission('show-courses-material')
            <li class="menu-item {{ active_route('settings', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-book-open-reader fa-lg"></i>
                    <div> Courses</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.courses.index') }}">
                            <div> List of Courses</div>
                        </a>
                    </li>
                    {{-- @permission('add-course-material') --}}
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.courses.create') }}">
                            <div> Add new course</div>
                        </a>
                    </li>
                    {{-- @endpermission --}}
                </ul>
            </li>
        @endpermission

        <!-- Library -->
        @permission('library')
            <li class="menu-item {{ active_route('library', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-book fa-lg"></i>
                    <div>Library</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ active_route('library.index', true) }}">
                        <a class="menu-link" href="{{ route('management.library.index') }}">
                            <div>List of Books</div>
                        </a>
                    </li>
                    {{-- @permission('upload-book') --}}
                    <li class="menu-item {{ active_route('library.create', true) }}">
                        <a class="menu-link" href="{{ route('management.library.create') }}">
                            <div>Add new Book</div>
                        </a>
                    </li>
                    {{-- @endpermission --}}
                </ul>
            </li>
        @endpermission
        @permission('banks')
            <li class="menu-item {{ active_route('banks', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-building-columns fa-lg"></i>
                    <div> Banks</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.banks.index') }}">
                            <div> List of Bank</div>
                        </a>
                    </li>
                    {{-- @permission('add-banks') --}}
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('management.banks.create') }}">
                            <div> Add new Bank</div>
                        </a>
                    </li>
                    {{-- @endpermission --}}
                </ul>
            </li>
        @endpermission

        {{-- @permission('system-settings') --}}
        @permission('system-settings')

            <li class="menu-item {{ active_route('system', true) }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-gear"></i>
                    <div>System infomation</div>
                </a>

                <ul class="menu-sub">
                    @permission('basic-settings')
                        <li class="menu-item {{ active_route('system-information') }}">
                            <a href="{{ route('management.system-information.edit', 1) }}" class="menu-link">Basic
                                Settings</a>
                        </li>
                    @endpermission

                    @permission('backup-settings')
                        <li class="menu-item {{ active_route('system/backup') }}">
                            <a href="{{ route('management.backup-settings') }}" class="menu-link">Backup Settings</a>
                        </li>
                    @endpermission

                    {{-- @permission('media-settings')
                <li class="menu-item {{ active_route('system/socila-media') }}">
                    <a href="{{ route('management.socila-media') }}" class="menu-link">Social Media Settings</a>
                </li>
                @endpermission --}}

                    @permission('whatsapp-settings')
                        <li class="menu-item {{ active_route('system/whatsapp') }}">
                            <a href="{{ route('management.whatsapp-settings') }}" class="menu-link">Whatsapp Settings</a>
                        </li>
                    @endpermission

                    {{-- @permission('email-settings')
                <li class="menu-item {{ active_route('system/emails') }}">
                    <a href="{{ route('management.emails-settings') }}" class="menu-link">Emails Settings</a>
                </li>
                @endpermission --}}

                    @permission('notification-settings')
                        <li class="menu-item {{ active_route('system/notification') }}">
                            <a href="{{ route('management.notification-settings') }}" class="menu-link">Notification
                                Settings</a>
                        </li>
                    @endpermission
                    {{-- @permission('basic-settings')
            <li class="menu-item {{ active_route('system/timezone') }}">
                <a href="{{ route('management.timezone') }}" class="menu-link">Timezone Settings</a>
            </li>
            @endpermission --}}
            </li>
        </ul>
    @endpermission
    @permission('staff-members')
        <li class="menu-item">
            <a href="{{ route('management.admins.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-people-roof fa-lg"></i>
                <div>Staff Members</div>
            </a>
        </li>
    @endpermission
    {{-- @permission('system-support') --}}
    <li class="menu-item">
        <a href="{{ route('management.supports.index') }}" class="menu-link">
            {{-- <i class="menu-icon fa-solid fa-people-roof fa-lg"></i> --}}
            <i class="menu-icon tf-icons bx bx-support fa-lg"></i>
            <div>System Support</div>
        </a>
    </li>
    {{-- @endpermission --}}


    </ul>

</aside>
