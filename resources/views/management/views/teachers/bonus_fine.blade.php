@php
    $counter = 1;
    use App\Models\BounsFine;
    $teacher = request()->segment(3);
    $bouns = BounsFine::where('teacher_id', $teacher)->get();
    $hidden = false;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@permission('vacation')
    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Bouns & Fine To <span class="badge  bg-label-primary">{{ teacher_name($teacher) }} </span></h5>
                    <a href="#bouns" class="btn btn-label-primary"><i class="bx bx-plus"></i>
                        Go
                    </a>
                </div>
                <div class="card-body">
                    <div class="card-body" style="font-size:14px">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Descreption</th>
                                        <th>Amount</th>
                                        <th>Type</th>

                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($bouns as $boun)
                                        @php
                                            $hidden = true; // Set flag to true if course is to be hidden
                                        @endphp
                                        <tr>
                                            @switch($boun->month)
                                                @case(1)
                                                    <td>January</td>
                                                @break

                                                @case(2)
                                                    <td>February</td>
                                                @break

                                                @case(3)
                                                    <td>March</td>
                                                @break

                                                @case(4)
                                                    <td>April</td>
                                                @break

                                                @case(5)
                                                    <td>May</td>
                                                @break

                                                @case(6)
                                                    <td>June</td>
                                                @break

                                                @case(7)
                                                    <td>July</td>
                                                @break

                                                @case(8)
                                                    <td>August</td>
                                                @break

                                                @case(9)
                                                    <td>September</td>
                                                @break

                                                @case(10)
                                                    <td>October</td>
                                                @break

                                                @case(11)
                                                    <td>November</td>
                                                @break

                                                @case(12)
                                                    <td>December</td>
                                                @break
                                            @endswitch
                                            <td> {{ $boun->descreption }}</td>
                                            <td> {{ $boun->amount }}</td>
                                            <td class="">
                                            @if ($boun->type == 1)
                                                    <span class="badge bg-label-success">Bonus</span>

                                            @else

                                                    <span class="badge bg-label-danger">
                                                    Fine
                                                </span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{route('management.teachers.editbouns',$boun->id)}}" class="btn btn-label-primary">Edit</a>
                                                <button type="button" class="btn btn-label-danger deleteButton" data-bs-toggle="modal" data-bs-target="#confirmationModal" data-boun-id="{{ $boun->id }}">Delete</button>                                        </tr>

                                    @endforeach
                                    @unless ($hidden)
                                        <td colspan="8">
                                            <div class="alert alert-danger">No Bonus And Fine</div>
                                        </td>
                                    @endunless
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-12 mt-3" id="bouns">
            <div class="card">
                <div class="card-header">
                    <h5>Add Bouns | Fine To <span class="badge  bg-label-primary">{{ teacher_name($teacher) }} </span></h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('management.teachers.teacher_bouns_fine_store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <input type="hidden" name='teacher_id' value="{{ request()->segment(3) }}">
                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Type</label>
                                        <select class="form-control" name="type">
                                            <option value="1">Bouns</option>
                                            <option value="0">Fine</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Month</label>
                                        <select class="form-control" name="month">
                                            <option value="1">January</option>
                                            <option value="2">February</option>
                                            <option value="3">March</option>
                                            <option value="4">April</option>
                                            <option value="5">May</option>
                                            <option value="6">June</option>
                                            <option value="7">July</option>
                                            <option value="8">August</option>
                                            <option value="9">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Amount</label>
                                        <input type="number" name="amount" class="form-control" placeholder="price">
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Descreption</label>
                                        <textarea type="text" name="descreption" class="form-control"> </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="button mt-4">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal" id="confirmationModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Action</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteForm" class="d-inline" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="submit" class="btn btn-label-danger" value="Delete">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
@endpermission
@section('scripts')
<script>
   document.querySelectorAll('.deleteButton').forEach(button => {
    button.addEventListener('click', function() {
        const bounId = this.getAttribute('data-boun-id');
        const form = document.getElementById('deleteForm');
        const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));

        // Set the form action URL dynamically
        form.action = "{{ route('management.onebouns', '') }}" + '/' + bounId;

        // Show the modal
        modal.show();
    });
});
document.querySelector('.modal-footer .btn-secondary').addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    modal.hide(); // Hide the modal
</script>
});
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script>
        $(function() {
            $('.basicFlatpickr').flatpickr();
        });
    </script>



@endsection
