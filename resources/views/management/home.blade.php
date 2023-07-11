@php
    $headers = [
       $resource['header'] => '#'
            ];
@endphp
@extends('management.layouts.app')

@section('title', "Dashboard")

@section('styles') 
    <style>
        a.card-body{
            border: 0;
            border-radius:0 
        }

        a.card-body h3{
            font-size: 16px;
            font-weight: 100
        }

        a.card-body.middle{
            border-right: 1px solid #d9dee3!important;
            border-left: 1px solid #d9dee3!important; 
        }
        a i.i-size-own {
            font-size: 29px;
            margin-top: -5px;
            margin-right: 8px;
        }

    </style>
@endsection


@section('content')

<div class="col-md-6 text-center">

    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-primary ">
                    <i class="i-size-own bx bx-home-circle"></i>                    
                    <span class="d-block">Total (120)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-success  middle">
                    <i class="i-size-own bx bx-book-add"></i>
                    <span class="d-block">Taken (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-dark ">
                    <i class="i-size-own bx bx-reset"></i>
                    <span class="d-block">Remaining (10)</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-danger ">
                    <i class="i-size-own bx bx-user-x"></i>
                    <span class="d-block">Absent (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning middle">
                    <i class="i-size-own bx bx-x"></i>
                    <span class="d-block">Cancel (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <i class="i-size-own bx bx-alarm-snooze"></i>
                    <span class="d-block">Waiting (10)</span>
                </a>
            </div>
        </div>
    </div>
</div>


<div class="col-md-6 text-center">
    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-danger ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Declined (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-danger middle">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Suspended (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Trial (10)</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Advance (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning middle">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Re (10)-Scheduled</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Current (10) Classes</span>
                </a>
            </div>
        </div>
    </div>
</div>

{{--
<div class="col-md-6">
    <div class="card">
        <div class="row">
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="card">
        <div class="row">
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn-transition btn btn-outline-primary" >
                    <div class=" d-flex align-items-baseline justify-content-center">
                        <div class="avatar flex-shrink-0">
                            <i class="bx-md bx bx-home-circle"></i>
                            
                        </div>
                        <span class="d-block" style="margin-left: 10px">Total <b>(120)</b></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
--}}

@endsection


@section('scripts')

@endsection
