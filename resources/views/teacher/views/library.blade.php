@extends('teacher.layouts.app')



@section('styles')
<!-- Vendors CSS -->
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/plyr/plyr.css') }}" />

<!-- Page CSS -->

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-academy.css') }}" />
@endsectio

@section('content')


<div class="app-academy">
    <div class="card p-0 mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between p-0 pt-4">
            <div class="app-academy-md-25 card-body py-0">
                <img src="{{ asset('storage/assets/img/illustrations/bulb-light.png') }}"
                    class="img-fluid app-academy-img-height scaleX-n1-rtl" alt="Bulb in hand"
                    data-app-light-img="illustrations/bulb-light.png" data-app-dark-img="illustrations/bulb-dark.png"
                    height="90" />
            </div>
            <div class="app-academy-md-50 card-body d-flex align-items-md-center flex-column text-md-center">
                <h3 class="card-title mb-4 lh-sm px-md-5 text-center">
                    Education, talents, and career opportunities.
                    <span class="text-primary fw-medium text-nowrap">All in one place</span>.
                </h3>
                <p class="mb-4">
                    Grow your skill with the most reliable online courses and certifications in marketing,
                    information technology, programming, and data science.
                </p>
                <div class="d-flex align-items-center justify-content-between app-academy-md-80">
                    <input type="search" placeholder="Search" class="form-control me-2" />
                    <button type="submit" class="btn btn-primary btn-icon"><i class="bx bx-search"></i></button>
                </div>
            </div>
            <div class="app-academy-md-25 d-flex align-items-end justify-content-end">
                <img src="{{ asset('storage/assets/img/illustrations/pencil-rocket.png') }}" alt="pencil rocket"
                    height="188" class="scaleX-n1-rtl" />
            </div>
        </div>
    </div>
    {{-- @include('teacher.includes.library_nav') --}}

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between gap-3">
            <div class="card-title mb-0 me-1">
                <h5 class="mb-1">All Categories</h5>
            </div>
            <div class="col-md-4">
                <select id="select2_course_select" class="select2 form-select col-md-12"
                    data-placeholder="Filter Categories">
                    <option value="">Filter Categories</option>
                    <option >All Categories</option>
                    <option>Quran Memorization</option>
                    <option>Arabic Language</option>
                    <option>Tafseer</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="row gy-4 mb-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="card p-2 h-100 shadow-none border">
                        <div class="rounded-2 text-center mb-3">
                            <a href="#"><img class="img-fluid" src="{{ asset('assets/images/Holy Quran.png') }}"
                                    alt="quran" /></a>
                        </div>
                        <div class="card-body p-3 pt-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-label-primary">Quran & Tajweed</span>
                            </div>
                            <a href="#" class="h5">Hafs from Assem</a>
                            <p class="mt-2">Introductory course for Angular and framework basics in web development.</p>
                            <div class="d-flex flex-column flex-md-row gap-2 text-nowrap pe-xl-3 pe-xxl-0">
                                <a class="app-academy-md-50 btn btn-label-secondary me-md-2 d-flex align-items-center"
                                    href="#">
                                    <i class="bx bx-download align-middle me-2"></i><span>Download</span>
                                </a>
                                <a class="app-academy-md-50 btn btn-label-primary d-flex align-items-center" href="#">
                                    <span class="me-2">Open</span><i class="bx bx-book-open"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card p-2 h-100 shadow-none border">
                        <div class="rounded-2 text-center mb-3">
                            <a href="#"><img class="img-fluid" src="{{ asset('assets/images/arabic.jpg') }}"
                                    alt="quran" /></a>
                        </div>
                        <div class="card-body p-3 pt-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-label-primary">Arabic Language (Grammar & Syntax)</span>
                            </div>
                            <a href="#" class="h5">Dr.Fareed</a>
                            <p class="mt-2">Arabic Language (Grammar & Syntax) #Level-1.</p>
                            <div class="d-flex flex-column flex-md-row gap-2 text-nowrap pe-xl-3 pe-xxl-0">
                                <a class="app-academy-md-50 btn btn-label-secondary me-md-2 d-flex align-items-center"
                                    href="#">
                                    <i class="bx bx-download align-middle me-2"></i><span>Download</span>
                                </a>
                                <a class="app-academy-md-50 btn btn-label-primary d-flex align-items-center" href="#">
                                    <span class="me-2">Open</span><i class="bx bx-book-open"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card p-2 h-100 shadow-none border">
                        <div class="rounded-2 text-center mb-3">
                            <a href="#"><img class="img-fluid" src="{{ asset('assets/images/quran1.jpg') }}"
                                    alt="quran" /></a>
                        </div>
                        <div class="card-body p-3 pt-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-label-primary">Quran & Tajweed</span>
                            </div>
                            <a href="#" class="h5">Hafs from Assem</a>
                            <p class="mt-2">Introductory course for Angular and framework basics in web development.</p>
                            <div class="d-flex flex-column flex-md-row gap-2 text-nowrap pe-xl-3 pe-xxl-0">
                                <a class="app-academy-md-50 btn btn-label-secondary me-md-2 d-flex align-items-center"
                                    href="#">
                                    <i class="bx bx-download align-middle me-2"></i><span>Download</span>
                                </a>
                                <a class="app-academy-md-50 btn btn-label-primary d-flex align-items-center" href="#">
                                    <span class="me-2">Open</span><i class="bx bx-book-open"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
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