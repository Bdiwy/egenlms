@extends('management.layouts.app')

@php

$counter = 1

@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection


@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="fw-bolder">Search For a Teacher</h5>

    </div>
    <div class="card-body">

        <div class="row">

            <div class="col-md-6">
                <div class="btn-group mb-4">
                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Choose Category
                    </button>
                    <ul class="dropdown-menu" style="">
                        <li><a class="dropdown-item" href="javascript:void(0);">A</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">B</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">C</a></li>
                    </ul>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Teacher Name</th>
                                        <th> <input class="form-check-input mt-0" type="checkbox" value=""
                                            aria-label="Checkbox for following text input"> <span class="ms-2"> Select All</span> </th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    <tr>
                                        <td>{{$counter++}}</td>
                                        <td>Fareed</td>
                                        <td><input class="form-check-input mt-0" type="checkbox" value=""
                                                aria-label="Checkbox for following text input"></td>
                                    </tr>
                                    <tr>
                                        <td>{{$counter++}}</td>
                                        <td>Fareed</td>
                                        <td><input class="form-check-input mt-0" type="checkbox" value=""
                                                aria-label="Checkbox for following text input"></td>
                                    </tr>
                                    <tr>
                                        <td>{{$counter++}}</td>
                                        <td>Fareed</td>
                                        <td><input class="form-check-input mt-0" type="checkbox" value=""
                                                aria-label="Checkbox for following text input"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>  
            </div>

            <div class="col-md-6">
                <label class="fw-bolder">Select Schedule <small>(Student Time Zone)</small> </label>


                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[0][value]" value="Sat"
                            id="flexCheckDefault0" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault0" class="mt-1 ms-2"> Saturday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[0][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[0][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>

                </div>
                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[1][value]" value="Sun"
                            id="flexCheckDefault1" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault1" class="mt-1 ms-2"> Sunday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[1][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[1][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>

                </div>
                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[2][value]" value="Mon"
                            id="flexCheckDefault2" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault2" class="mt-1 ms-2"> Monday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[2][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[2][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>

                </div>
                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[3][value]" value="Tue"
                            id="flexCheckDefault3" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault3" class="mt-1 ms-2"> Tuesday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[3][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[3][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>

                </div>
                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[4][value]" value="Wed"
                            id="flexCheckDefault4" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault4" class="mt-1 ms-2"> Wednesday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[4][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[4][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>

                </div>
                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[5][value]" value="Thu"
                            id="flexCheckDefault5" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault5" class="mt-1 ms-2"> Thursday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[5][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[5][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>

                </div>
                <div class="input-group mb-4">
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="schedule[6][value]" value="Fri"
                            id="flexCheckDefault6" aria-label="Checkbox for following text input">
                        <label for="flexCheckDefault6" class="mt-1 ms-2"> Friday </label>
                    </div>
                    <input type="text" class="timeFlatpickr form-control flatpickr-input" name="schedule[6][time]"
                        value="06:10" readonly="readonly">

                    <select name="schedule[6][duration]" required="" class="form-control">
                        <option value="15"> 15 </option>
                        <option value="30"> 30 </option>
                        <option value="45"> 45 </option>
                        <option value="60"> 60 </option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-primary col-md-1 mb-3">Submit</button>

</div>
@endsection


@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({})
})
</script>
@endsection