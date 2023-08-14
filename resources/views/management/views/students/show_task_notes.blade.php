@extends('management.views.students.showtemplate')

@section('show_parent_content')
<div class="card mb-4">
    <div class="card-header">
        <h5>Tasks</h5>
        <div class="d-flex justify-content-center">
            <button href="javascript:;" class="btn btn-primary me-3"data-bs-toggle="modal"
            data-bs-target="#taskModal">Create Task</a></button>
            <select class="form-control" name="Filter1">
                <option selected disabled>Filter Tasks By</option>
                <option value="Teacher">Teacher</option>
                <option value="Parent">Parent</option>
                <option value="Admin">Admin</option>

            </select>
        </div>
    </div>
    <div class="card-body">
        <div class="card-datatable mt-4 table-responsive">
            <table class="datatables-basic table border-top">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>assigned to</th>
                        <th>status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                    <tr>
                        <td>{{date('Y-m-d',strtotime($task->created_at))}}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>{{ $task->to_admin->name }}</td>
                        <td>
                            @if($task->status == 1)
                                <span class="badge bg-label-success">Active</span>
                            @elseif($task->status == 0)
                                <span class="badge bg-label-dark">Pending</span>
                            @endif
                            <!-- <span class="badge bg-danger">Pending</span> -->
                        </td>
                        <td>
                            <div class="btn-group">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Delete
                                        </a>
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

<!-- End Of Tasks Card -->

<div class="card mb-4">
    <div class="card-header">
        <h5>Notes</h5>
        <div class="d-flex justify-content-center">
            <button href="javascript:;" class="btn btn-primary me-3"data-bs-toggle="modal"
            data-bs-target="#noteModal">Create Note</a></button>
            <select class="form-control" name="Filter1">
                <option selected disabled>Filter Notes By</option>
                <option value="Teacher">Teacher</option>
                <option value="Parent">Parent</option>
                <option value="Admin">Admin</option>

            </select>
        </div>
    </div>
    <div class="card-body">
        <div class="card-datatable mt-4 table-responsive">
            <table class="datatables-basic table border-top">
                <thead>
                    <tr>
                        <th></th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td>12/07/2023</td>
                        <td>some description</td>
                        <td>T.Fareed</td>
                        <td>Teacher only</td>
                        <td>
                            <div class="btn-group">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>12/07/2023</td>
                        <td>some description</td>
                        <td>T.Fareed</td>
                        <td>Management only</td>
                        <td>
                            <div class="btn-group">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>12/07/2023</td>
                        <td>some description</td>
                        <td>T.Fareed</td>
                        <td>Teacher & Management</td>
                        <td>
                            <div class="btn-group">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>





{{-- Models --}}

{{-- Add Task fields Form --}}
<div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="taskModalLabel">Add Task Data </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('management.students.addTaskData', $data->id) }}"
                method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">



                        <label class="fw-bolder mt-3">Staff Members<b class="text-danger"></b> </label>
                        <select name="staff_member_id" required class="form-select form-select-solid" data-control="select2">
                            <option value="" selected>Select Staff Member</option>
                            @foreach($staff_members as $staff_member)
                                <option value="{{ $staff_member->id }}">{{ $staff_member->name }}</option>
                            @endforeach
                        </select>


                        <label class="fw-bolder mt-3">Task Title </label>
                        {!! Form::text('title', null, [
                        'id' => 'title',
                        'placeholder' => 'Task Title',
                        'class' => 'form-control',
                        'required',

                        ]) !!}



                    <label class="fw-bolder mt-3">Task Description </label>
                        {!! Form::textarea('description', null, [
                        'id' => 'description',
                        'placeholder' => 'Task Description',
                        'class' => 'form-control',
                        'required',

                        ]) !!}



                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Add Task fields Form --}}




{{-- Add Note fields Form --}}
<div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="noteModalLabel">Add Note Data </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('management.students.addNoteData', $data->id) }}"
                method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">


                    <label class="fw-bolder mt-3">Staff Members<b class="text-danger"></b> </label>
                    <select name="staff_member_id" required class="form-select form-select-solid" data-control="select2">
                        <option value="" selected>Select Staff Member</option>
                        @foreach($staff_members as $staff_member)
                            <option value="{{ $staff_member->id }}">{{ $staff_member->name }}</option>
                        @endforeach
                    </select>



                    <label class="fw-bolder mt-3">Note Description </label>
                        {!! Form::textarea('description', null, [
                        'id' => 'description',
                        'placeholder' => 'Note Description',
                        'class' => 'form-control',
                        'required',
                        ]) !!}



                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Add Note fields Form --}}



@endsection
