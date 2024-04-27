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
                    <h5 class="card-title mt-3">System Support - All Issues </h5>
                </div>
                <div class="d-flex justify-content-between">
                    <select name="role" id="filter_select" class="form-control">
                        <option value="0">Show Issues</option>
                        <option value="1">Show Suggestion</option>
                    </select>
                </div>

                <a href="{{ route('management.supports.create') }}" class="btn btn-label-primary"><i class="bx bx-plus"></i>
                    Add Issues
                </a>
                {{-- <a href="{{ route('management.explane',Auth::user()->id)}}" class="btn btn-label-primary"><i class="bx bx-plus"></i>
                    Discussion
                </a> --}}
            {{-- </div> --}}
        </div>
        <div class="card-body">

            <div class="table-responsive text-nowrap" id="issuesTable">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Serail</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Show Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($datas as $item)
                        @if ($item['option'] == 0)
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
                                <td> <span>{{ $item['status'] }}</span></td>
                                <td> <a href="{{ route('management.show_issues', $item['id']) }}"><span>Show</span></a> </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>

                                        <div class="dropdown-menu">
                                            @if ($item['status'] == 'Pending')
                                                <a class="dropdown-item"
                                                    href="{{ route('management.update_id', $item['id']) }}"><i
                                                        class="bx bx-edit-alt me-1"></i>
                                                    Edit</a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-responsive text-nowrap" id="suggestionTable" style="display: none;">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Serail</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Delivery Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($datas as $item)
                        @if ($item['option'] == 1)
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
                            <td> <span>{{ $item['status'] }}</span></td>
                            <td> <span>{{ $item['delevery'] }}</span></td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>

                                    <div class="dropdown-menu">
                                        @if ($item['status'] == 'Pending')
                                            <a class="dropdown-item"
                                                href="{{ route('management.update_id', $item['id']) }}"><i
                                                    class="bx bx-edit-alt me-1"></i>
                                                Edit</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endif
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
        const filterSelect = document.getElementById('filter_select');
        const issuesTable = document.getElementById('issuesTable');
        const suggestionTable = document.getElementById('suggestionTable');
        const deliveryTimeColumn = document.getElementById('delivery_time_column');

        // Listen for the change event on the select element
        filterSelect.addEventListener('change', function() {
            // Show or hide table bodies based on the selected option
            if (filterSelect.value === '0') {
                issuesTable.style.display = 'block';
                suggestionTable.style.display = 'none';
                deliveryTimeColumn.style.display = 'table-cell'; // Show the column for issues
            } else if (filterSelect.value === '1') {
                issuesTable.style.display = 'none';
                suggestionTable.style.display = 'block';
                deliveryTimeColumn.style.display = 'none'; // Hide the column for suggestions
            }
        });
    });
</script>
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
