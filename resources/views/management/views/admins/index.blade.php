@php
    $headers = [
        $resource['header'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />

@endsection
@section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="card-title mt-2">Staff Members</h5>
                </div>
                <div class="d-flex justify-content-between">
                    <form action="" method="GET" class="me-2" id="fillter_form">
                    <select name="role" id="filter_select" class="form-control">
                        
                        <option  value="">All</option>
                        <option {{ $category == 'owner' ? 'selected' : '' }} value="owner">Owner</option>
                        <option {{ $category == 'manager' ? 'selected' : '' }} value="manager">Manager</option>
                        <option {{ $category == 'accountant' ? 'selected' : '' }} value="accountant">Accountant</option>
                        <option {{ $category == 'supervisor' ? 'selected' : '' }} value="supervisor">Supervisor</option>
                        <option {{ $category == 'support' ? 'selected' : '' }} value="support">Support</option>
                    </select>

                </form>
                <a  href="{{route('management.admins.create')}}" class="btn btn-label-primary"><i class="bx bx-plus"></i>Add Member</a>
                </div>
                


            </div>
            <div class="card-body">

                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>User name</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data as $item)
                            <tr>
                                <td class="ps-0">
                                            <div class="d-flex">
                                                <div class="avatar me-2">
                                                    <img alt="avatar" src="{{ $item->image }}" class="rounded-circle" />
                                                </div>
                                                <div class="media-body align-self-center">
                                                        <h6 class="mb-0">{{ $item->name }}
                                                        </h6>
                                                        <span>{{ $item->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                <td>{{$item->username}}</td>
                                <td>1140973083</td>
                                <td>
                                    @if (empty($item->category))
                                        @foreach ($item->roles as $role) 
                                           <span class="badge bg-label-primary">{{$role->name}}</span>
                                           @if (!$loop->last())
                                                ,
                                           @endif
                                        @endforeach
                                    @else 
                                        <span class="badge bg-label-primary">{{$item->category}}</span>
                                    @endif
                                </td>
                                <td>20/07/2023</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-show'></i>
                                                Show</a>
                                            <a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="bx bx-edit-alt me-1"></i>
                                                Edit</a>
                                            <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x'></i>
                                                Delete</a>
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
@endsection
