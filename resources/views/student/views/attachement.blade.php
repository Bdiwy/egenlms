<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
      data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>
    @php
        $system_details = system_details();
    @endphp
    <title>{{ $system_details->company_name }}</title>

    <meta name="description" content=""/>
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}"/>

    <!-- Favicon -->
    {{--
    <link rel="icon" type="image/x-icon" href="{{asset('storage/assets/img/favicon/favicon.ico')}}" /> --}}

    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/apex-charts/apex-charts.css') }}">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/rtl/core.css') }}"
          class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/rtl/theme-default.css') }}"
          class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('storage/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/swiper/swiper.css') }}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/ui-carousel.css') }}" />

    <style>
        .align-right {
            text-align: right;
        }
    </style>

</head>

<body>
<!-- Layout wrapper -->
<div class="col-12">
    <h6 class="text-muted mt-3">Homework Gallery</h6>

    <div id="swiper-gallery">
        <div class="swiper gallery-top">
            <div class="swiper-wrapper">
                @php
                    $imageFilenames = explode(',', $session->files);
                    $count = 1; // Initialize count before the loop
                @endphp
                @foreach ($imageFilenames as $imageFilename)
                    @php
                        $extension = pathinfo($imageFilename, PATHINFO_EXTENSION);
                    @endphp
                    @if ($extension === 'pdf')
                        <div class="swiper-slide pdf-slide"
                             style="background-size: contain;
                                    background-repeat: no-repeat;
                                    background-position: center;
                                    width: 100%;
                                    height: 100%;
                                    background-image: url('{{ asset('storage/assets/img/backgrounds/pdf_filet.png') }}')">
                            <a href="{{ asset('storage/' . $imageFilename) }}" download>
                                <span  class="btn btn-primary">
                                    <i class="fa-solid fa-download"></i> PDF {{ $count++ }}
                                </span>
                            </a>
                        </div>
                    @else
                        <!-- Image layout -->
                        <div class="swiper-slide"
                             style=" background-size: contain;
                                    background-repeat: no-repeat;
                                    background-position: center;
                                    width: 100%;
                                    height: 100%; background-image: url('{{ asset('storage/' . $imageFilename) }}')" >
                            <span style="color: black">Slide {{ $count++ }}</span>
                            <a href="{{ asset('storage/' . $imageFilename) }}" download>
                                <button class="btn btn-primary" >Download</button>
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
            <!-- Add Arrows -->
            <div class="swiper-button-next swiper-button-white"></div>
            <div class="swiper-button-prev swiper-button-white"></div>
        </div>
        <div class="swiper gallery-thumbs">
            <div class="swiper-wrapper">
                @foreach ($imageFilenames as $imageFilename)
                    @php
                        $extension = pathinfo($imageFilename, PATHINFO_EXTENSION);
                        $count = 1; // Reset count for each loop iteration
                    @endphp
                    @if ($extension === 'pdf')
                        <div class="swiper-slide pdf-slide"
                             style="background-repeat: no-repeat;
                                    background-position: center;
                                    width: 10px;
                                    height: 10px;
                                    background-image: url('{{ asset('storage/assets/img/backgrounds/pdf_filet.png') }}')">
                            <span style="color: black">PDF {{ $count++ }}</span>
                        </div>
                    @else
                        <div class="swiper-slide"
                             style="background-size: contain;
                                    background-repeat: no-repeat;
                                    background-position: center;
                                    width: 100%;
                                    height: 100%;background-image: url('{{ asset('storage/' . $imageFilename) }}')">
                            {{--                            <span style="color: black">Slide {{ $count++ }}</span>--}}
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <button onclick="downloadAllImages()" class="btn btn-primary ms-4">Download All</button>
</div>
<!-- / Layout wrapper -->

<!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
@include('student.includes.scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('assets/js/moment.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<!-- Helpers -->
<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>

<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
<!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>

<!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
<script src="{{ asset('storage/assets/vendor/js/config.js') }}"></script>


<script src="{{ asset('storage/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/hammer/hammer.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/i18n/i18n.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/swiper/swiper.js') }}"></script>
<script src="{{ asset('storage/assets/js/main.js') }}"></script>
<script src="{{ asset('storage/assets/js/ui-carousel.js') }}"></script>

<script>
    function downloadAllImages() {
        var imageFilenames = @json($imageFilenames);
        var imageUrls = imageFilenames.map(function(filename) {
            return '{{ asset("storage") }}/' + filename;
        });

        imageUrls.forEach(function(url, index) {
            setTimeout(function() {
                var a = document.createElement('a');
                a.href = url;
                a.download = 'image' + (index + 1) + '.jpg';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            }, index * 500); // Delay to avoid overloading the server
        });
    }
</script>


</body>

</html>
