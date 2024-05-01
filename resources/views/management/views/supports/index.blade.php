@php
    $headers = [
        $resource['header'] => '#',
    ];
@endphp
@extends('management.layouts.app')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    @endsection
    @section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="d-flex justify-content-between">
            <div style="margin:16px;">
                <h5 class="card-title mt-3" >System Support - All Issues </h5>
            </div>
            <div class="card-header d-flex justify-content-end">
                
                <div class="d-flex justify-content-between" style="margin-right:16px;">
                    <select name="role" id="filter_select" class="form-control">
                        <option value="all" selected>All</option>
                        <option value="0">Issues</option>
                        <option value="1">Suggestion</option>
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
    </div>

        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Serial</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Type</th>
                            <th>Show Details</th>
                            <th>Delivery Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($datas as $item)
                        @if ($item['option'] == 0)
                        <tr id="issuesTable" > 
                            <td class="ps-0" style="padding-top:30px;">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-2">
                                        <h6 class="mb-0">{{ $item['serial'] }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <h6 class="mb-0">{{ $item['descreption'] }}</h6>
                            </td>
                            <td>
                                <span class="{{ 
                                    $item['status'] === 'Complete' ? 'badge bg-success' : 
                                    ($item['status'] === 'Progress' || $item['status'] === 'Pending' ? 'badge bg-warning' : 
                                    ($item['status'] === 'Waiting' ? 'badge bg-primary' : 
                                    ($item['status'] === 'Reject' ? 'badge bg-danger' : 
                                    ($item['status'] === 'Accept' ? 'badge bg-info' : 'badge bg-primary')))) 
                                }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td>
                                Issues
                            </td>
                            <td>
                                <a href="{{ route('management.show_issues', $item['id']) }}">Show</a>
                            </td>
                            <td>
                                <span>{{ $item['delevery'] != null ? $item['delevery'] : "Not selected yet!" }}</span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @if ($item['status'] == 'Pending')
                                        <a class="dropdown-item" href="{{ route('management.update_id', $item['id']) }}">
                                            <i class="bx bx-edit-alt me-1"></i> Edit
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endif
                        @endforeach
            
                        @foreach ($datas as $item)
                        @if ($item['option'] == 1)
                        <tr id="suggestionTable" >
                            <td class="ps-0" style="padding-top:30px;">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-2">
                                        <h6 class="mb-0">{{ $item['serial'] }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <h6 class="mb-0">{{ $item['descreption'] }}</h6>
                            </td>
                            <td>
                                <span class="{{ 
                                    $item['status'] === 'Complete' ? 'badge bg-success' : 
                                    ($item['status'] === 'Progress' || $item['status'] === 'Pending' ? 'badge bg-warning' : 
                                    ($item['status'] === 'Waiting' ? 'badge bg-primary' : 
                                    ($item['status'] === 'Reject' ? 'badge bg-danger' : 
                                    ($item['status'] === 'Accept' ? 'badge bg-info' : 'badge bg-primary')))) 
                                }}">
                                    {{ $item['status'] }}
                                </span>
                                </td>
                            <td>
                                Suggestion
                            </td>
                            <td>
                                <a href="{{ route('management.show_issues', $item['id']) }}">Show</a>
                            </td>
                            <td>
                                <span>{{ $item['delevery'] }}</span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @if ($item['status'] == 'Pending')
                                        <a class="dropdown-item" href="{{ route('management.update_id', $item['id']) }}">
                                            <i class="bx bx-edit-alt me-1"></i> Edit
                                        </a>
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
    issuesTable.classList.remove('d-none');
    suggestionTable.classList.remove('d-none');

    // Listen for the change event on the select element
    filterSelect.addEventListener('change', function() {
        // Toggle Bootstrap classes based on the selected filter
        if (filterSelect.value === '0') {
            issuesTable.classList.remove('d-none');
            suggestionTable.classList.add('d-none');
        } else if (filterSelect.value === '1') {
            issuesTable.classList.add('d-none');
            suggestionTable.classList.remove('d-none');
        }else if (filterSelect.value === 'all')
        {
            issuesTable.classList.remove('d-none');
            suggestionTable.classList.remove('d-none');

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
