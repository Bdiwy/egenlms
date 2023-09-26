@extends('management.layouts.app')

@php
use Carbon\Carbon;
$counter = 1;
@endphp
@permission('total-queues')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css') }}" />
@endsection


@section('content')

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h4>Total Queues</h4>
            <div class="d-flex justify-content-end">
                <div class="col-2">

                    <select id="select2_level" class="select2 form-select form-conntrol">
                        <option value="">Filter by Level</option>
                        <option value="1">Urgent</option>
                        <option value="2">Medium</option>
                        <option value="3">Normal</option>
                    </select>

                </div>
                <div class="col-2 ms-3">
                    <select id="select2_status" class="select2 form-select form-conntrol">
                        <option value="">Filter by Status</option>
                        <option value="1">Open</option>
                        <option value="2">In progress</option>
                        <option value="3">Closed</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Added By</th>
                            <th>Level</th>
                            <th>Text</th>
                            <th>Class</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($queues as $item)
                        <tr>
                            <td>{{$counter++}}</td>
                            <td>
                                {{ admin_name($item->user_id) }}
                            </td>
                            <td>
                                @if ($item->level == '1')
                                <span class="badge bg-label-danger">Urgent</span>
                                @elseif ($item->level == '2')
                                <span class="badge bg-label-warning">Medium</span>
                                @else
                                <span class="badge bg-label-primary">Normal</span>
                                @endif
                            </td>
                            <td>{{$item->text}}</td>
                            <td> <a href="{{route('management.ClassHistory',$item->class_id)}}">View</a></td>
                            <td>{!! $item->status? admin_name($item->status).' Close it':'<span
                                    class="badge bg-label-danger">Still open</span>' !!}</td>
                            <td>{{date('d-m-Y h:i A',strtotime($item->created_at))}}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @permission('reverse-queues')
                                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-revision'></i> Reverse Status</a>
                                        @endpermission
                                        @permission('inprogress-queues')
                                        <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-cog"></i> In Progress</a>
                                        @endpermission
                                        @permission('close-queues')
                                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-badge-check'></i> Close
                                        </a>
                                        @endpermission
                                        @permission('delete-queues')
                                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-trash'></i> Delete
                                        </a>
                                        @endpermission
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection


@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
@endsection
@endpermission