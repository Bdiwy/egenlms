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
                                            <option value="January-2024" {{ $boun->month == "January-2024" ? 'selected' : '' }}>January 2024</option>
                                            <option value="February-2024"{{ $boun->month =="February-2024" ? 'selected' : '' }}>February 2024</option
                                            <option value="March-2024"{{ $boun->month =="March-2024" ? 'selected' : '' }}>March 2024</option>
                                            <option value="April-2024"{{ $boun->month =="April-2024" ? 'selected' : '' }}>April 2024</option>
                                            <option value="May-2024"{{ $boun->month == "May-2024" ? 'selected' : '' }}>May 2024</option>
                                            <option value="June-2024"{{ $boun->month =="June-2024" ? 'selected' : '' }}>June 2024</option>
                                            <option value="July-2024"{{ $boun->month == "July-2024" ? 'selected' : '' }}>July 2024</option>
                                            <option value="August-2024"{{ $boun->month == "August-2024" ? 'selected' : '' }}>August 2024</option>
                                            <option value="September-2024"{{ $boun->month == "September-2024" ? 'selected' : '' }}>September 2024</option>
                                            <option value="October-2024"{{ $boun->month == "October-2024" ? 'selected' : '' }}>October 2024</option>
                                            <option value="November-2024"{{ $boun->month == "November-2024" ? 'selected' : '' }}>November 2024</option>
                                            <option value="December-2024"{{ $boun->month == "December-2024" ? 'selected' : '' }}>December 2024</option>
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
