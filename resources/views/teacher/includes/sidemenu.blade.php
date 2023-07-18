
{{-- <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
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
                <div >Dashboard</div>
            </a>
        </li>
        <!-- Courses -->

        <!-- Dashboard -->

        <li class="menu-item">
            <a href="{{route('teacher.homePage')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-credit-card"></i>
                <div >homePage</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.weekly')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="calendar"></i>
                <div >Weekly</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.listStudent')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="users"></i>
                <div >List of Students</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.course')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="book-open"></i>
                <div > Course Material</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.salaryDetails')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="dollar-sign"></i>
                <div > Salary Details</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.classDetails')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="box"></i>

                <div >ClassDetails</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.logout')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="log-out"></i>

                <div >logout</div>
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
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Co-Name</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Menue Buttons -->
        <li class="menu-item {{active_route('home')}}">
            <a href="" class="menu-link">
                <i class="fa-solid fa-house fa-lg"></i>
                <div>Home</div>
            </a>
        </li>
        <li class="menu-item {{active_route('schedule')}}">
            <a href="{{route('teacher.schedule')}}" class="menu-link">
                <i class="fa-solid fa-calendar-days fa-lg"></i>
                <div>Schedule</div>
            </a>
        </li>

        <!-- List OF Students -->
        <li class="menu-item {{active_route('studentslist')}}">
            <a href="{{route('teacher.studentslist')}}" class="menu-link">
                <i class="menu-icon" data-feather="user-check"></i>
                <div>List Of Students</div>
            </a>
        </li>

        <!-- Salaray -->
        <li class="menu-item {{active_route('salary')}}">
            <a href="{{route('teacher.salary')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="dollar-sign"></i>
                <div >Salaray</div>
            </a>
        </li>

        <li class="menu-item {{active_route('library')}}">
            <a href="{{route('teacher.library')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-book fa-xl"></i>
                <div>Library</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('teacher.logout')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="log-out"></i>
                <div>Logout</div>
            </a>
        </li>
    </ul>

</aside>
