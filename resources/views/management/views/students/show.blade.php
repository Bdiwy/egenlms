@extends('management.views.students.showtemplate')

@section('show_parent_content')
    <div class="card mb-4">
        <div class="card-body">
            <h5>Family Memebers</h5>
            <div class="table-responsive mb-3">
                <div>
                    <table class="table border-top dtr-column">
                        <thead>
                            <tr>
                                <th rowspan="1" colspan="1">Student Name</th>
                                <th class="text-nowrap" rowspan="1" colspan="1">Teacher Name</th>
                                <th class="text-nowrap" rowspan="1" colspan="1">Course Detials</th>
                                <th rowspan="1" colspan="1">Subscription</th>
                                <th rowspan="1" colspan="1">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data->familyMembers as $student)
                                <tr class="odd">
                                    <td>
                                        <a href="{{ route('management.members.show', $student->id) }}" title="View Child Profile" target="_blank">
                                            {{ $student->name }}
                                        </a>
                                    </td>
                                    <td><a href="#" title="View Teacher Profile" target="_blank">Sayed Khaled</a></td>
                                    <td><a href="#" title="View Course Details" target="_blank">Arabic Lang Course</a>
                                    </td>
                                    <td>4 H</td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button type="button"
                                                class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                <li>
                                                    <a href="{{ route('management.members.show', $student->id) }}"
                                                        class="dropdown-item">
                                                        Show Details
                                                    </a>
                                                </li>

                                                <li>
                                                    <a href="{{ route('management.members.member_courses.create', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        Add Courses
                                                    </a>
                                                </li>

                                                <li>
                                                    <a href="{{ route('management.members.edit', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        Edit
                                                    </a>
                                                </li>

                                                <li>
                                                    <a href="{{ route('management.members.suspend', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        Suspend Student
                                                    </a>
                                                </li>

                                                <li>

                                                    <form action="{{ route('management.members.destroy', $student->id) }}"
                                                        style="" class="deletForm" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                                            Delete
                                                        </a>
                                                    </form>
                                                </li>

                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Project table -->

    <!-- Activity Timeline -->
    <div class="card mb-4">
        <h5 class="card-header">Profile Activity</h5>
        <div class="card-body">
            <ul class="timeline">
                <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">12 Invoices have been paid</h6>
                            <small class="text-muted">12 min ago</small>
                        </div>
                        <p class="mb-2">Invoices have been paid to the company</p>
                        {{-- <div class="d-flex">
                              <a href="javascript:void(0)" class="me-3">
                                <img src="../../assets/img/icons/misc/pdf.png" alt="PDF image" width="15" class="me-2">
                                <span class="fw-medium text-body">invoices.pdf</span>
                              </a>
                            </div> --}}
                    </div>
                </li>
                <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-warning"></span></span>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">Client Meeting</h6>
                            <small class="text-muted">45 min ago</small>
                        </div>
                        <p class="mb-2">Project meeting with john @10:15am</p>
                        {{-- <div class="d-flex flex-wrap">
                              <div class="avatar me-3">
                                <img src="../../assets/img/avatars/3.png" alt="Avatar" class="rounded-circle">
                              </div>
                              <div>
                                <h6 class="mb-0">Lester McCarthy (Client)</h6>
                                <span class="text-muted">CEO of ThemeSelection</span>
                              </div>
                            </div> --}}
                    </div>
                </li>
                <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-info"></span></span>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">Create a new project for client</h6>
                            <small class="text-muted">2 Day Ago</small>
                        </div>
                        <p class="mb-2">5 team members in a project</p>
                        {{-- <div class="d-flex align-items-center avatar-group">
                              <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy">
                                <img src="../../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle">
                              </div>
                              <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Marrie Patty" data-bs-original-title="Marrie Patty">
                                <img src="../../assets/img/avatars/12.png" alt="Avatar" class="rounded-circle">
                              </div>
                              <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Jimmy Jackson" data-bs-original-title="Jimmy Jackson">
                                <img src="../../assets/img/avatars/9.png" alt="Avatar" class="rounded-circle">
                              </div>
                              <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Kristine Gill" data-bs-original-title="Kristine Gill">
                                <img src="../../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle">
                              </div>
                              <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Nelson Wilson" data-bs-original-title="Nelson Wilson">
                                <img src="../../assets/img/avatars/14.png" alt="Avatar" class="rounded-circle">
                              </div>
                            </div> --}}
                    </div>
                </li>
                <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-success"></span></span>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">Design Review</h6>
                            <small class="text-muted">5 days Ago</small>
                        </div>
                        <p class="mb-0">Weekly review of freshly prepared design for our new app.</p>
                    </div>
                </li>
                <li class="timeline-end-indicator">
                    <i class="bx bx-check-circle"></i>
                </li>
            </ul>
            <div class="text-end">
                <button class="btn btn-primary">Show more</button>
            </div>
        </div>
    </div>
@endsection
