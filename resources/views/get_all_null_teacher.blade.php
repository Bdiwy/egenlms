@extends('management.layouts.app')

@php
    $counter = 1;
    use App\Models\Teacher;
@endphp
@section('content')
    <div class="col-12">
        <div class="row">
            <div class="col-12">
                <div class="page-meta">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-style2 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                        </ol>
                    </nav>

                </div>
            </div>
        </div>


        <div class="mt-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 h5">Names of <b>Null groups</b></div>
                    </div>
                    <div class="table-responsive">

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col" width="5%"> # </th>
                                    <th class="ps-0" scope="col">Teacher name</th>
                                    <th class="text-center" scope="col">Groups Name</th>
                                    <th class="text-center" scope="col">Status</th>
                                    <th class="text-center" scope="col"></th>
                                </tr>
                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                                @php
                                        $data = Teacher::whereNull('group_id')->get();
                                @endphp
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td class="ps-0">
                                            <a href="{{ route('management.teachers.showy', $item->id) }}">

                                                <div class="d-flex">
                                                    <div class="avatar me-2">
                                                        <img alt="avatar" src="{{ $item->image }}"
                                                            class="rounded-circle" />
                                                    </div>
                                                    <div class="media-body align-self-center">
                                                        <h6 class="mb-0">{{ $item->first_name . ' ' . $item->last_name }}
                                                        </h6>
                                                        <span>{{ $item->email }} </span>
                                                    </div>
                                                </div>
                                            </a>
                                        </td>

                                        <td class="text-center">{{ $item->group_name }}</td>
                                        <td class="text-center">Null</td>
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

