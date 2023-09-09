@extends('teacher.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/plyr/plyr.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-academy.css') }}" />
@endsection

@section('content')


<div class="app-academy">
    <div class="card">
        <div class="card-body">
            <img src="{{asset('storage/assets/img/illustrations/boy-with-laptop-dark.png')}}" alt="">
        </div>
    </div>
</div>


@endsection

@section('scripts')

<!-- Helpers -->
<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>
<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
<!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
<!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
<script src="{{ asset('storage/assets/js/config.js') }}"></script>

<!-- Vendors JS -->
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/plyr/plyr.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('storage/assets/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('storage/assets/js/app-academy-course.js') }}"></script>
@endsection