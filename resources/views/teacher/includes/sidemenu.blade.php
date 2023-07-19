{{-- 
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{route('teacher.home')}}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <!-- Logo -->
              </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">System</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item active">
            <a href="{{route('teacher.home')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        <!-- Courses -->

        <!-- Dashboard -->

        <li class="menu-item">
            <a href="{{route('teacher.homePage')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-credit-card"></i>
                <div data-i18n="Analytics">homePage</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.weekly')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="calendar"></i>
                <div data-i18n="Analytics">Weekly</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.listStudent')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="users"></i>
                <div data-i18n="Analytics">List of Students</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.course')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="book-open"></i>
                <div data-i18n="Analytics"> Course Material</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.salaryDetails')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="dollar-sign"></i>
                <div data-i18n="Analytics"> Salary Details</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.classDetails')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="box"></i>

                <div data-i18n="Analytics">ClassDetails</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.logout')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="log-out"></i>

                <div data-i18n="Analytics">logout</div>
            </a>
        </li>
        <!-- Courses -->



        <!-- Families -->
        <div class="scrollbar-sidebar">
            <div class="app-sidebar__inner">
            <!-- Main menu start  --><ul class="vertical-nav-menu">



            </div></div></ul>


    </ul>
</aside> --}}



<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{route('teacher.home')}}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <!-- Logo -->
              </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">System</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Home -->
        <li class="menu-item {{active_route('home')}}">
            <a href="{{route('teacher.home')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Home</div>
            </a>
        </li>

        <!-- TimeTable -->
        <li class="menu-item {{active_route('timetable')}}">
            <a href="{{route('teacher.timetable')}}" class="menu-link">
                <i data-feather="monitor" class='menu-icon'></i>
                <div>TimeTable</div>
            </a>
        </li>

        <!-- List Of Students -->
        <li class="menu-item {{active_route('studentslist')}}">
            <a href="{{route('teacher.studentslist')}}" class="menu-link ">
                <i class="menu-icon" data-feather="user-check"></i>
                <div>List Of Students</div>
            </a>
        </li>

        <!-- Salary -->
        <li class="menu-item {{active_route('salary')}}">
            <a href="{{route('teacher.salary')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="dollar-sign"></i>
                <div >Salary</div>
            </a>
        </li>

        <li class="menu-item {{active_route('library')}}">
            <a href="{{route('teacher.library')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="dollar-sign"></i>
                <div>Library</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{route('teacher.logout')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="log-out"></i>

                <div data-i18n="Analytics">logout</div>
            </a>
        </li>
    </ul>

</aside>



