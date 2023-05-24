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
            <a href="{{route('student.home')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('student.homePage')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">homePage</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('student.students') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics"> List of Students</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('student.course_material') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">  Course Material </div>
            </a>
        </li>

                <li class="menu-item">
                    <a href="{{ route('student.complaint') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-home-circle"></i>
                        </i>Regarding Teacher
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('student.new_complaint_other') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-home-circle"></i>
                        </i>Other Issues
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('student.complaint_pending') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-home-circle"></i>
                        </i>Complaint Records
                    </a>
                </li>

        <li class="menu-item">
            <a href="{{ route('student.ind_details') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">  Invoice(s) </div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('student.refer_friend') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">   Refer A Friend </div>
            </a>
        </li>
        <li class="menu-item">
            <a href="https://www.edusystem.com/sheikh-blog/" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">   Blog </div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ route('student.logout') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">    Logout </div>
            </a>
        </li>
    </ul>
</aside>

