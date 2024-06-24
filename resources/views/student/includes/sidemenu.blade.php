<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('student.home') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <!-- Logo -->
                <img src="{{ asset('storage/' . system_details()->logo) }}" style="width:30px" alt="">

            </span>
            <span style="font-size:1.25rem"
                class="app-brand-text demo menu-text text-capitalize fw-bolder ms-2">{{ system_details()->company_name }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Home -->
        <li class="menu-item {{ active_route('home') }}">
            <a href="{{ route('student.home') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-house fa-lg"></i>
                <div style="padding-left: 5px">Home</div>
            </a>
        </li>
        <li class="menu-item {{ active_route('chat') }}">
            <a class="menu-link" href="{{ route('teacher.chat') }}">
                <i class="menu-icon fa-solid fa-comments fa-lg"></i>
                <div> Chat </div>
            </a>
        </li>

        <!-- TimeTable -->
        <li class="menu-item {{ active_route('timetable') }}">
            <a href="{{ route('student.timetable') }}" class="menu-link">
                <i class="menu-icon fa-regular fa-calendar"></i>
                <div style="padding-left: 7px">Schedule</div>
            </a>
        </li>
        {{--history      --}}
        @if(Auth::guard('student')->check())
        <li class="menu-item {{ active_route('history') }}">
            <a href="{{route('student.history_fillter',Auth::guard('student')->user()->id)}}" class="menu-link">
                <i class="menu-icon fa-regular fa-calendar"></i>
                <div style="padding-left: 7px">Classes Summary</div>
            </a>
        </li>
        @endif
        <!-- List Of Students -->
        <li class="menu-item {{ active_route('studentslist') }}">
            <a href="{{ route('student.studentslist') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-graduation-cap"></i>
                <div style="padding-left: 7px">Courses</div>
            </a>
        </li>

        <!-- Salary -->
        <li class="menu-item {{ active_route('billing') }}">
            <a href="{{ route('student.billing') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-sack-dollar"></i>
                <div style="padding-left: 7px">Billing</div>
            </a>
        </li>

        <!-- library -->
        <li class="menu-item {{ active_route('library') }}">
            <a href="{{ route('student.library') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book-open-reader fa-lg"></i>
                <div style="padding-left: 5px">Library</div>
            </a>
        </li>

        @if (!empty(system_details()->blog_link))
            <li class="menu-item {{ active_route('offers') }}">
                <a href="{{ system_details()->blog_link }}" class="menu-link">
                    <i class="menu-icon fa-solid fa-quote-left fa-lg"></i>
                    <div style="padding-left: 5px">Blogs</div>
                </a>
            </li>
        @endif
        @if (!empty(system_details()->privacy))
            <li class="menu-item {{ active_route('policy') }}">
                <a href="{{ route('student.privacy') }}" class="menu-link">
                    <i class="menu-icon fa-solid fa-triangle-exclamation fa-lg"></i>
                    <div style="padding-left: 5px">Policy</div>
                </a>
            </li>
        @endif


        <li class="menu-item">
            <a href="{{ route('student.logout') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-arrow-right-from-bracket fa-lg"></i>
                <div data-i18n="Logout" style="padding-left: 5px">Logout</div>
            </a>
        </li>
    </ul>

</aside>
