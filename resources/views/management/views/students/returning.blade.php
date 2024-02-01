@extends('management.layouts.app')

@php
    use Carbon\Carbon;
    $counter = 1;
@endphp
@permission('total-queues')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    @endsection


    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Returning Students</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Parent</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($returning as $item)
                                    <tr id="{{ $item->id }}">
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if ($item->parent_id)
                                                <a href="{{ route('management.families.showy', $item->parent_id) }}"
                                                    class="h6">
                                                    {{ parent_name($item->parent_id) }}
                                                </a>
                                            @else
                                                <span>Deleted Parent</span>
                                            @endif

                                            @if ($item->student_id)
                                                <a href="{{ route('management.members.show', $item->student_id) }}"
                                                    class="h6">
                                                    ({{ student_name($item->student_id) }})
                                                </a>
                                            @else
                                                <span>Deleted Student</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item->returned_at }}
                                        </td>
                                        <td>

                                            <div class="btn-group">
                                                <button type="button"
                                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" style="">
                                                    <li>
                                                        <a class="dropdown-item action-btn" data-bs-toggle="modal"
                                                            data-bs-target="#SuspendedModal" data-note="{{ $item->note }}"
                                                            data-date="{{ $item->returned_at }}" href="javascript:;"
                                                            data-id="{{ $item->id }}">
                                                            <i class='bx bxs-chevron-up-circle me-1 mb-1'></i>
                                                            Update Suspension
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('management.families.showy', $item->parent_id) }}"
                                                            class="dropdown-item">
                                                            <i class='bx bx-user me-1 mb-1'></i>
                                                            Show Profile
                                                        </a>
                                                    </li>

                                                </ul>
                                            </div>
                                            @if ($item->parent_id)
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- suspended Form --}}
        <div class="modal fade" id="SuspendedModal" tabindex="-1" aria-labelledby="SuspendedModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('management.update-returning') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input name="id" class="returning_id" type="hidden">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id=""><span class="badge bg-primary">Update Suspension</span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label for=""> Returned date <small>(student time)</small></label>
                            <input type="date" class="form-control basicFlatpickr returned_at" required name="returned_at"
                                placeholder="Return Date">
                            <label for="" class="mt-2"> Note </label>
                            <textarea name="note" rows="3" class="form-control note" placeholder="Write notes: date,notes and etc"></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-label-success">
                                Submit
                            </button>
                            <button type="button" class="btn btn-label-danger" data-bs-dismiss="modal">
                                Close
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endsection


    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

        <script>
            $('.action-btn').on('click', function() {
                var dataId = $(this).data('id')
                var dataDate = $(this).data('date')
                var dataNote = $(this).data('note')
                $('.returning_id').val(dataId);
                $('.returned_at').val(dataDate);
                $('.note').val(dataNote);
            })
            $('.basicFlatpickr').flatpickr({
                minDate: 'today',
            });
        </script>
    @endsection
@endpermission
