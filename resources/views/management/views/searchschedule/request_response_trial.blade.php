@extends('management.layouts.app')

@section('content')
    <div class="col-12">
        <ul class="nav nav-pills flex-column flex-md-row mb-3">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('management.trial_response') }}">
                    <i class="menu-icon fa-brands fa-resolving"></i> 
                    Trial Responses
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('management.sessions_response') }}">
                    <i class="menu-icon fa-brands fa-resolving"></i>
                    Schedule Responses
                </a>
            </li>
        </ul>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Parent</th>
                                <th>Course Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Requests</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($data as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('management.members.show', $item->student_id) }}"
                                            target="_blank">{{ student_name($item->student_id) }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('management.families.show', $item->parent_id) }}"
                                            target="_blank">{{ parent_name($item->parent_id) }}
                                        </a>
                                    </td>
                                    <td>{{ course_name($item->course_id) }}</td>
                                    <td>{{ $item->date }}</td>
                                    <td>{{ $item->time }}</td>
                                    <td>{{ $item->duration }}</td>
                                    <td>
                                        @if ($item->status == '1')
                                            <span class="badge bg-label-success">Opend</span>
                                        @else
                                            <span class="badge bg-label-danger">CLosed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-label-primary members" data-bs-toggle="modal"
                                            data-bs-target="#basicModal" data-id="{{$item->id}}">Requests
                                            ({{ is_null($item->members) ? '0' : count($item->members) }})
                                        </a>
                                        <a href="#" class="btn btn-label-success accepted" data-bs-toggle="modal"
                                            data-bs-target="#basicModal" data-id="{{$item->id}}">Accepted
                                            ({{ is_null($item->members_accepted) ? '0' : count($item->members_accepted) }})
                                        </a>
                                    </td>
                                    <td>
                                        <div class="dropdown ">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                @if ($item->status == '1')
                                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                                            class="bx bx-x me-1"></i>
                                                        Close
                                                    </a>
                                                @endif
                                                {{-- <a class="dropdown-item" href="javascript:void(0);"><i
                                                        class="bx bx-edit-alt me-1"></i>
                                                    Edit
                                                </a> --}}
                                                <a class="dropdown-item" href="javascript:void(0);"><i
                                                        class="bx bx-trash me-1"></i>
                                                    Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="alert alert-danger">No trial requests</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>




    <div class="modal fade" id="basicModal" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Result</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" >

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    
    $(function () {
        'use strict';


        $('.members').on('click',function (){
                var items = $(this).val();
                $.ajax({
                    url: "{{ route('management.request.members') }}",
                    type: 'get',
                    data: {
                        "category": items,
                    },
                    beforeSend: function() {
                        $('#get_teacher_in_categories').html(
                            `<div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div>`
                        );
                    },
                    success: function(data) {
                        if (data.status == '1') {
                            $('#get_teacher_in_categories').html('').append(data.msg);
                        } else {
                            $('#get_teacher_in_categories').html('').append(
                                '<div>Something wrong please try again</div>');
                        }
                    }

                });

        });


        $('.accepted').on('click',function (){

        });

    });
    
</script>
@endsection