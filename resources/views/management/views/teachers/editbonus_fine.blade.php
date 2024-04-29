@php
    $counter = 1;
    use App\Models\BounsFine;
    $teacher = request()->segment(4);
    $bouns = BounsFine::find($boun->id);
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
        <div class="col-12 mt-3" id="bouns">
            <div class="card">
                <div class="card-header">
                    <h5>Update @if ($boun->type == 1)
                            Bonus
                        @else
                            Fine
                        @endif To <span
                            class="badge  bg-label-primary">{{ teacher_name($bouns->teacher_id) }}
                        </span></h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('management.teachers.teacher_bouns_fine_edit') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <input type="hidden" name='id' value="{{ request()->segment(4) }}">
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
                                            <option value="1" {{ $boun->month == 1 ? 'selected' : '' }}>January</option>
                                            <option value="2" {{ $boun->month == 2 ? 'selected' : '' }}>February</option>
                                            <option value="3" {{ $boun->month == 3 ? 'selected' : '' }}>March</option>
                                            <option value="4" {{ $boun->month == 4 ? 'selected' : '' }}>April</option>
                                            <option value="5" {{ $boun->month == 5 ? 'selected' : '' }}>May</option>
                                            <option value="6" {{ $boun->month == 6 ? 'selected' : '' }}>June</option>
                                            <option value="7" {{ $boun->month == 7 ? 'selected' : '' }}>July</option>
                                            <option value="8" {{ $boun->month == 8 ? 'selected' : '' }}>August</option>
                                            <option value="9" {{ $boun->month == 9 ? 'selected' : '' }}>September</option>
                                            <option value="10" {{ $boun->month == 10 ? 'selected' : '' }}>October</option>
                                            <option value="11" {{ $boun->month == 11 ? 'selected' : '' }}>November</option>
                                            <option value="12" {{ $boun->month == 12 ? 'selected' : '' }}>December</option>

                                        </select>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Amount</label>
                                        <input type="hidden" name='teacher_id' value="{{ $bouns->teacher_id }}">
                                        <input type="number" name="amount" value="{{ $boun->amount }}" class="form-control"
                                            placeholder="price">
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="" class="form-label">Descreption</label>
                                        <textarea type="text" name="descreption" class="form-control">{{ $boun->descreption }} </textarea>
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
    @endsection
@endpermission
@section('scripts')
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
