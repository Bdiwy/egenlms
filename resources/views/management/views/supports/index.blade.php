@php
    $headers = [
        $resource['header'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@permission('staff-members')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    @endsection
    @section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="card-title mt-2">System Support - All Issues </h5>
                </div>
                <div class="d-flex justify-content-between">

                    @permission('add-members')
                        <a href="{{ route('management.supports.create') }}" class="btn btn-label-primary"><i
                                class="bx bx-plus"></i>
                            Add Issues
                        </a>
                    @endpermission
                </div>



            </div>
            <div class="card-body">

                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Serail</th>
                                <th>Message</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($datas as $item)
                                <tr>
                                    <td class="ps-0">
                                        <div class="d-flex">
                                            <div class="avatar me-2">
                                                <h6 class="mb-0">{{ $item['serial'] }}
                                                </h6>
                                            </div>

                                        </div>
                                    </td>
                                    <td>
                                        <h6 class="mb-0">{{ $item['descreption'] }}
                                        </h6>
                                    </td>
                                    <td>  <span>{{ $item['status'] }}</span></td>

                                </tr>
                                
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--/ Hoverable Table rows -->
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('filter_select');
            const formElement = document.getElementById('fillter_form');

            // Listen for the change event on the select element
            selectElement.addEventListener('change', function() {
                // Submit the form when the select value changes
                formElement.submit();
            });
        });
    </script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>



    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>
@endsection
@else
@section('content')
    @include('management.components.header')
    <div class="middle-content container-xxl p-0 d-flex justify-content-center">
        <div class="badge bg-label-warning mt-2 mb-2 ms-2 me-2">
            <span class="mt-2 mb-2">You Don't Have Permission To View This Page<br><br>Contact Your Owner For
                More Info</span>
        </div>
    </div>
@endsection
@endpermission
