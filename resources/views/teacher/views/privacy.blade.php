@extends('teacher.layouts.app')



@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <h5 class="card-header border-bottom mb-4">{{system_details()->company_name}}'s privacy and policy for teachers</h5>
            <div class="card-body">
                {!! system_details()->teacherprivacy !!}
            </div>
        </div>
        <!--/ Hoverable Table rows -->
    </div>
@endsection
