<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{route('student.home')}}" class="app-brand-link">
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
            <a href="{{route('student.home')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-house fa-lg"></i>
                <div style="padding-left: 5px">Home</div>
            </a>
        </li>

        <!-- TimeTable -->
        <li class="menu-item {{active_route('timetable')}}">
            <a href="{{route('student.timetable')}}" class="menu-link">
                <i class="menu-icon fa-regular fa-calendar-days fa-lg"></i>
                <div style="padding-left: 7px">Schedule</div>
            </a>
        </li>
        
        <!-- List Of Students -->
        <li class="menu-item {{active_route('studentslist')}}">
            <a href="{{route('student.studentslist')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-users fa-lg"></i>
                <div style="padding-left: 7px">Family members</div>
            </a>
        </li>

        <!-- Salary -->
        <li class="menu-item {{active_route('billing')}}">
            <a href="{{route('student.billing')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-dollar-sign fa-lg"></i>
                <div style="padding-left: 7px">Billing</div>
            </a>
        </li> 

        <!-- library -->
        <li class="menu-item {{active_route('library')}}">
            <a href="{{route('student.library')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-book-open-reader fa-lg"></i>
                <div style="padding-left: 5px">Library</div>
            </a>
        </li>

        <li class="menu-item {{active_route('offers')}}">
            <a href="#" class="menu-link">
                <i class="menu-icon fa-solid fa-bullhorn fa-lg"></i>
                <div style="padding-left: 5px">Offers</div>
            </a>
        </li>

        <li class="menu-item {{active_route('offers')}}">
            <a href="#" class="menu-link">
                <i class="menu-icon fa-solid fa-quote-left fa-lg"></i>
                <div style="padding-left: 5px">Blogs</div>
            </a>
        </li>
                <li class="menu-item {{active_route('policy')}}">
            <a href="#" class="menu-link">
                <i class="menu-icon fa-solid fa-triangle-exclamation fa-lg"></i>
                <div style="padding-left: 5px">Pliocy</div>
            </a>
        </li>                

        <li class="menu-item">
            <a href="{{route('student.logout')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-arrow-right-from-bracket fa-lg"></i>
                <div data-i18n="Analytics" style="padding-left: 5px">Logout</div>
            </a>
        </li>
    </ul>

</aside>

