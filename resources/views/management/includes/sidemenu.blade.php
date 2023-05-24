
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{route('management.home')}}" class="app-brand-link">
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
        <li class="menu-item {{active_route('home')}}">
            <a href="{{route('management.home')}}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Users</span>
        </li>
        <!-- Families -->
        <li class="menu-item {{active_route('famil',true)}}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i data-feather="monitor" class='menu-icon'></i>
                <div data-i18n="Layouts">Families</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{active_route('families')}}">
                    <a class="menu-link" href="{{route('management.families.index')}}">
                        <div data-i18n="Without menu"> List of Families </div>
                    </a>
                </li>
                <li class="menu-item {{active_route('family/members')}}">
                    <a class="menu-link" href="{{route('management.members.index')}}">
                        <div data-i18n="Without menu"> List of Students </div>
                    </a>
                </li>
                <li class="menu-item {{active_route('create-family')}}">
                    <a class="menu-link" href="{{route('management.create.family')}}">
                        <div data-i18n="Without menu">  Add new Family </div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Teacher -->
        <li class="menu-item {{active_route('teacher',true)}}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon" data-feather="user-check"></i>
                <div data-i18n="Layouts">Teachers</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{active_route('teachers')}}">
                    <a class="menu-link" href="{{route('management.teachers.index')}}">
                        <div data-i18n="Without menu"> List of teachers </div>
                    </a>
                </li>
                <li class="menu-item {{active_route('create-teacher')}}">
                    <a class="menu-link" href="{{route('management.create.teachers')}}">
                        <div data-i18n="Without menu"> Add new teacher </div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Settings</span>
        </li>

        <li class="menu-item {{active_route('payments',true)}}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons" data-feather="dollar-sign"></i>
                <div data-i18n="Analytics">Payment methods</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.payments.index')}}">
                        <div data-i18n="Without menu"> List of payments </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.payments.create')}}">
                        <div data-i18n="Without menu">Add new payment </div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{active_route('location',true)}}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon" data-feather="map-pin"></i>
                <div data-i18n="Layouts">Location</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.countries.index')}}">
                        <div data-i18n="Without menu"> Countries </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.states.index')}}">
                        <div data-i18n="Without menu"> States </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.cities.index')}}">
                        <div data-i18n="Without menu"> Cities </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.timezones.index')}}">
                        <div data-i18n="Without menu"> Timezone </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.currencies.index')}}">
                        <div data-i18n="Without menu"> Currencies </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.languages.index')}}">
                        <div data-i18n="Without menu"> Languages </div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{active_route('settings',true)}}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons" data-feather="copy"></i>
                <div data-i18n="Analytics"> Courses </div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.courses.index')}}">
                        <div data-i18n="Without menu"> List of Courses </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.courses.create')}}">
                        <div data-i18n="Without menu"> Add new course </div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{active_route('banks',true)}}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons" data-feather="briefcase"></i>
                <div data-i18n="Analytics"> Banks </div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.banks.index')}}">
                        <div data-i18n="Without menu"> List of Bank </div>
                    </a>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="{{route('management.banks.create')}}">
                        <div data-i18n="Without menu"> Add new Bank </div>
                    </a>
                </li>
            </ul>
        <li class="menu-item">
            <a href="{{route('management.admins.index')}}" class="menu-link">
                <i class="menu-icon tf-icons" data-feather="shield"></i>
                <div data-i18n="Analytics">Staff members</div>
            </a>
        </li>


    </ul>

</aside>
