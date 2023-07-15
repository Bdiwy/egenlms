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
                        @foreach($data->familyMembers as $student)
                            <tr class="odd">
                                <td valign="top" class="dataTables_empty"><a href="{{ route('management.members.show',$student->id) }}" title="View Child Profile" target="_blank">{{ $student->name }}</a></td>
                                <td valign="top" class="dataTables_empty"><a href="#" title="View Teacher Profile" target="_blank">Sayed Khaled</a></td>
                                <td valign="top" class="dataTables_empty"><a href="#" title="View Course Details" target="_blank">Arabic Lang Course</a></td>
                                <td valign="top" class="dataTables_empty">4 H</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button"
                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="">
                                            <li>
                                                <a href="{{ route('management.members.show',$student->id) }}"
                                                    class="dropdown-item">
                                                    Show Details
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('management.members.member_courses.create',[$data->id, $student->id  ] ) }}"
                                                    class="dropdown-item">
                                                    Add Courses
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('management.members.edit',[$data->id,$student->id] ) }}"
                                                    class="dropdown-item">
                                                    Edit
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('management.members.suspend',[$data->id,$student->id]) }}"
                                                    class="dropdown-item">
                                                    Suspend Student
                                                </a>
                                            </li>

                                            <li>

                                                <form action="http://127.0.0.1:8000/management/members/delete/1"
                                                    style="" class="deletForm" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="javascript:;" class="dropdown-item deleteStud">
                                                        Delete
                                                    </a>
                                                </form>
                                            </li>

                                        </ul>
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
                <span class="timeline-point timeline-point-primary"></span>
                <div class="timeline-event">
                    <div class="timeline-header mb-1">
                        <h6 class="mb-0">Action Title</h6>
                        <small class="text-muted">11/07/2023 2:00 PM</small>
                    </div>
                    <p class="mb-2">Actions Details....</p>
                    <p class="mb-2">Action Made By "User"</p>

                    <!-- <div class="d-flex">
                        <a href="javascript:void(0)" class="me-3">
                            <img src="../../assets/img/icons/misc/pdf.png" alt="PDF image" width="15" class="me-2" />
                            <span class="fw-bold text-body">invoices.pdf</span>
                        </a>
                    </div> -->
                </div>
            </li>
            <li class="timeline-item timeline-item-transparent">
                <span class="timeline-point timeline-point-warning"></span>
                <div class="timeline-event">
                    <div class="timeline-header mb-1">
                        <h6 class="mb-0">Action Title</h6>
                        <small class="text-muted">11/07/2023 2:00 PM</small>
                    </div>
                    <p class="mb-2">Actions Details....</p>
                    <p class="mb-2">Action Made By "User"</p>
                    <!-- <div class="d-flex flex-wrap">
                        <div class="avatar me-3">
                            <img src="../../assets/img/avatars/3.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                            <h6 class="mb-0">Lester McCarthy (Client)</h6>
                            <span class="text-muted">CEO of ThemeSelection</span>
                        </div>
                    </div> -->
                </div>
            </li>
            <li class="timeline-item timeline-item-transparent">
                <span class="timeline-point timeline-point-info"></span>
                <div class="timeline-event">
                    <div class="timeline-header mb-1">
                        <h6 class="mb-0">Action Title</h6>
                        <small class="text-muted">11/07/2023 2:00 PM</small>
                    </div>
                    <p class="mb-2">Actions Details....</p>
                    <p class="mb-2">Action Made By "User"</p>
                    <!-- <div class="d-flex align-items-center avatar-group">
                        <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                            data-bs-placement="top" title="Vinnie Mostowy">
                            <img src="../../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                            data-bs-placement="top" title="Marrie Patty">
                            <img src="../../assets/img/avatars/12.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                            data-bs-placement="top" title="Jimmy Jackson">
                            <img src="../../assets/img/avatars/9.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                            data-bs-placement="top" title="Kristine Gill">
                            <img src="../../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div class="avatar pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom"
                            data-bs-placement="top" title="Nelson Wilson">
                            <img src="../../assets/img/avatars/14.png" alt="Avatar" class="rounded-circle" />
                        </div>
                    </div> -->
                </div>
            </li>
            <li class="timeline-item timeline-item-transparent">
                <span class="timeline-point timeline-point-success"></span>
                <div class="timeline-event">
                    <div class="timeline-header mb-1">
                        <h6 class="mb-0">Action Title</h6>
                        <small class="text-muted">11/07/2023 2:00 PM</small>
                    </div>
                    <p class="mb-2">Actions Details....</p>
                    <p class="mb-2">Action Made By "User"</p>
                </div>
                <div class="text-end">
                    <a href="javascript:;" class="btn btn-primary me-3">Show More</a>
                </div>
            </li>
            <li class="timeline-end-indicator">
                <i class="bx bx-check-circle"></i>
            </li>
        </ul>
    </div>
</div>
@endsection
