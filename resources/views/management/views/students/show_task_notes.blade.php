@extends('management.views.students.showtemplate')

@section('show_parent_content')
<div class="card mb-4">
    <div class="card-header">
        <h5>Tasks</h5>
        <div class="d-flex justify-content-center">
            <button href="javascript:;" class="btn btn-primary me-3">Create Task</a></button>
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
                    <tr>
                        <td>12/07/2023</td>
                        <td>Invoice</td>
                        <td>Send separated invoice to this family separated</td>
                        <td>Fareed</td>
                        <td>
                            <span class="badge bg-success">Done</span>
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
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>12/07/2023</td>
                        <td>Invoice</td>
                        <td>Send separated invoice to this family separated</td>
                        <td>Fareed</td>
                        <td>
                            <!-- <span class="badge bg-success">Done</span> -->
                            <span class="badge bg-danger">Pending</span>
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
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>12/07/2023</td>
                        <td>Invoice</td>
                        <td>Send separated invoice to this family separated</td>
                        <td>Fareed</td>
                        <td>
                            <!-- <span class="badge bg-success">Done</span> -->
                            <span class="badge bg-danger">Pending</span>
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
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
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

<!-- End Of Tasks Card -->

<div class="card mb-4">
    <div class="card-header">
        <h5>Notes</h5>
        <div class="d-flex justify-content-center">
            <button href="javascript:;" class="btn btn-primary me-3">Create Note</a></button>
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
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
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
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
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
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="http://127.0.0.1:8000/management" class="dropdown-item">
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
@endsection
