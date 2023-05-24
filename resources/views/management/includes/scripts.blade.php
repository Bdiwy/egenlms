<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="{{ asset('storage/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

<script src="{{ asset('storage/assets/vendor/js/menu.js') }}"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('storage/assets/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('storage/assets/js/dashboards-analytics.js') }}"></script>
<script src="{{ asset('storage/assets/js/featherLib.js') }}"></script>
<script src="{{ asset('storage/assets/custom/request_sender.js') }}"></script>
<script>
    feather.replace()
</script>
{{--<script src="https://unpkg.com/axios/dist/axios.min.js"></script>--}}
{{--<script>--}}
{{--    axios.interceptors.response.use(null, (error) => {--}}
{{--        if(error.response && error.response.status == 419) {--}}
{{--            // session timed out | not authenticated--}}
{{--            window.location.href = '/login';--}}
{{--        }--}}
{{--        return Promise.reject(error);--}}
{{--    });--}}
{{--</script>--}}
