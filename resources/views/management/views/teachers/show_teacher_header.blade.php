<div class="row">
    <div class="col-12">
        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="user-profile-header-banner">
                        <img src="{{ asset('storage/assets/img/pages/profile-banner.png') }}" alt="Banner image"
                            class="rounded-top" />
                    </div>
                    <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                        <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                            <img src="{{ $data->image }}" alt="user image" style="border-color: transparent;"
                                class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" />
                        </div>
                        <div class="flex-grow-1 mt-3 mt-sm-5">
                            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                <div class="user-profile-info">
                                    <h4 class="fw-bold py-3 mb-1"><span class="text-muted fw-light">T.</span>
                                        {{ $data->first_name . " " . $data->last_name }}
                                    </h4>

                                    {{-- <ul>

                                        <li class="d-flex align-items-center mb-3">
                                            <span class="fw-semibold mx-2"></span>
                                            <span
                                                class="{{ $data->status == 'Active' ? 'badge bg-label-success' : 'badge bg-label-danger'}}">
                                                {{ $data->status}}
                                            </span>
                                        </li>
                                    </ul> --}}
                                </div>

                                
                                <div class="btn-group">
                                    <button type="button"
                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="javascript:void(0);">On Vacation</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Suspend Account</a>
                                        </li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Something else
                                                here</a>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                <li class="nav-item">
                    <a class="nav-link {{ active_route('teacher-profile') }}"
                        href="{{ route('management.teachers.show',$data->id) }}"><i class="bx bx-user me-1"></i>
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_route('teacher-schedule') }}"
                        href="{{ route('management.teachers.schedule',$data->id) }}"><i
                            class="bx bx-group me-1"></i>Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_route('teacher-salary') }}"
                        href="{{ route('management.teachers.salary',$data->id) }}"><i class="bx bx-grid-alt me-1"></i>
                        Salaries</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_route('teacher-settings') }}"
                        href="{{ route('management.teachers.settings',$data->id) }}"><i class="bx bx-link-alt me-1"></i>
                        Settings</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- /Header -->