@extends('teacher.layouts.app')



@section('styles')

@endsection

@section('title', 'Teacher Schedule')


@section('content')


<div class="col-12">
    <div class="card">
        <h5 class="card-header">Time table</h5>
    </div>
    <div class="card mt-3">
        <div class="card-body">
            
            @foreach ($data as $key=>$day)
                <div class="mt-3 fw-bolder">{{day_name(day_code($key))}}</div>

                @foreach ($day as $oneday) 
                    <div class="row mb-2">
                        @foreach ($oneday as $key => $ff)
                        <div class="col-md-4">{{$key}}: {{$ff}}</div>
                        
                        @endforeach 
                    </div>
                    @if (!end($oneday))
                    <hr>
                    @endif
                @endforeach 
                    <hr>
            @endforeach
        </div>
    </div>

</div>


@endsection


@section('scripts')

@endsection
