@extends('management.views.teachers.showtemplate')

@section('teacher_template_content')

<div class="card">
    <div class="card-body">
        <h5 class="mb-4">List of Students</h5>
        <div class="table-responsive text-nowrap">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Language</th>
                        <th>Country</th>
                        <th>Gender</th>
                        <th>History</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td><a href="#" title="View Parent Profile" target="_blank">Mohammad Fareed</a></td>
                        <td><a href="#" title="View Course Details" target="_blank">Course Name</a></td>
                        <td>English</td>
                        <td>UK</td>
                        <td>Male</td>
                        <td><a href="#" title="View History">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add missing data </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form
                        action="{{ route('management.students.addMissingData', $data->id) }}"
                        method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            @if(is_null($data->age))
                                <label class="fw-bolder mt-3">Parent age</label>
                                {!! Form::number('age', null, ['id' => 'age', 'placeholder' => 'Age', 'class' =>
                                'form-control']) !!}
                            @endif

                            @if(is_null($data->alt_phone))
                                <label class="fw-bolder mt-3">Alt-Phone </label>
                                {!! Form::number('alt_phone', null, [
                                'id' => 'altphone',
                                'placeholder' => 'Alternative Phone',
                                'class' => 'form-control',
                                ]) !!}
                            @endif

                            @if(is_null($data->gender))
                                <label class="fw-bolder mt-3">Parent gender</label>
                                <select name="gender" id="gender" class="form-select"
                                    data-mce-placeholder="Select gender" data-control="select2" data-hide-search="true"
                                    data-placeholder="Choose gender">
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            @endif

                            @if(is_null($data->hour_rate))
                                <label class="fw-bolder mt-3">Hour rate</label>
                                {!! Form::number('hour_rate', null, [
                                'id' => 'hour_rate',
                                'placeholder' => 'Hour Rate',
                                'class' => 'form-control',
                                ]) !!}
                            @endif

                            @if(is_null($data->total_hour))
                                <label class="fw-bolder mt-3">Total of hours<b class="text-danger"></b> </label><small>
                                    (per
                                    month)</small>
                                {!! Form::number('total_hour', null, [
                                'id' => 'total_hour',
                                'placeholder' => 'Total Hours',
                                'class' => 'form-control',
                                ]) !!}
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

@endsection