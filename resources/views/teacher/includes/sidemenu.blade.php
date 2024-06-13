<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('teacher.home') }}" class="app-brand-link">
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
            <a href="{{ route('teacher.home') }}" class="menu-link">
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
            <a href="{{ route('teacher.timetable') }}" class="menu-link">
                <i class="menu-icon fa-regular fa-calendar"></i>
                <div style="padding-left: 5px">Schedule</div>
            </a>
        </li>

        <!-- List Of Students -->
        <li class="menu-item {{ active_route('studentslist') }}">
            <a href="{{ route('teacher.studentslist') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-graduation-cap"></i>
                <div style="padding-left: 5px">Students</div>
            </a>
        </li>

        <!-- Salary -->
        <li class="menu-item {{ active_route('reports', true) }} {{ active_route('salary') }}{{ active_route('salaries', true) }}">
            <a class="menu-link menu-toggle" href="javascript:void(0);">
                <i class="menu-icon fa-solid fa-magnifying-glass-chart"></i>
                <div>Reports</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ active_route('salary', true) }}">
                    <a class="menu-link" href="{{ route('teacher.salary') }}">
                        <div>Salaries</div>
                    </a>
                </li>
                <li class="menu-item {{ active_route('salary-class-report', true) }}">
                    <a class="menu-link" href="{{ route('teacher.salary_class_report') }}">
                        <div>Salary Class Report</div>
                    </a>
                </li>
            </ul>
        </li>


        <li class="menu-item {{ active_route('library') }}">
            <a href="{{ route('teacher.library') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book-open-reader"></i>
                <div style="padding-left: 5px">Library</div>

            </a>
        </li>
        </li>
        @if (!empty(system_details()->teacherprivacy))
            <li class="menu-item {{ active_route('policy') }}">
                <a href="{{ route('teacher.privacy') }}" target="_blank" class="menu-link">
                    <i class="menu-icon fa-solid fa-triangle-exclamation fa-lg"></i>
                    <div style="padding-left: 5px">Policy</div>
                </a>
            </li>
        @endif

        <li class="menu-item">

            <a class="menu-link" href="{{ route('teacher.logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="menu-icon fa-solid fa-arrow-right-from-bracket"></i>
                <div style="padding-left: 5px">Log Out</div>
            </a>


            <form id="logout-form" action="{{ route('teacher.logout') }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="id" value="{{ Auth::guard('teacher')->user()->id }}">
            </form>
        </li>
    </ul>

</aside>
