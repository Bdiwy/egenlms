@php
$headers = [
$resource['header'] => '#'
];
@endphp
@extends('management.layouts.app')

@section('content')
<div class="col-12">
    <div class="d-flex justify-content-between  ">
        <div class="row col-6">
            <div class="layout-px-spacing">
                <div class="middle-content container-xxl p-0">
                    @include('management.components.header')
                    <div class="card mt-4 mb-2">
                        <div class="card-body">
                            {{ Form::model($item, array('method' => 'PATCH', 'route' => [$resource['route'] . '.update',$item->id], 'files' => true)) }}

                            {{-- {{ Form::open(array('route'=>[$resource['route']. '.update',$data->id],'files'=>true)) }}
                            --}}
                            <div class="box-body">
                                @include('management.views.' .$resource['view']. '.form')
                            </div>
                            <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                            {!!Form::close()!!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row col-6">
            <div class="layout-px-spacing">
                <div class="middle-content container-xxl p-0">
                    <div class="card mt-5">
                        <div class="card-header">
                            <h4 class="fw-bolder text-dark">Social Media Information</h4>
                        </div>
                        <div class="card-body">
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label">Youtube Link</label>
                                <input type="text" class="form-control" id="defaultFormControlInput" placeholder="https://youtube.com" aria-describedby="defaultFormControlHelp">
                              </div>
                              <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Facebook Link</label>
                                <input type="text" class="form-control" id="defaultFormControlInput" placeholder="https://facebook.com" aria-describedby="defaultFormControlHelp">
                              </div>
                              <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Twitter</label>
                                <input type="text" class="form-control" id="defaultFormControlInput" placeholder="https://twitter.com" aria-describedby="defaultFormControlHelp">
                              </div>
                              <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Whatsapp Number</label>
                                <input type="text" class="form-control" id="defaultFormControlInput" placeholder="+20123456789" aria-describedby="defaultFormControlHelp">
                              </div>
                              <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Management Group ID</label>
                                <input type="text" class="form-control" id="defaultFormControlInput" placeholder="+20123456789" aria-describedby="defaultFormControlHelp">
                              </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal modal-top fade" id="modalTop" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTopTitle"><span class="badge bg-label-primary">Student Timetable</span></h5>
            <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Week Days</th>
                                    <th>Time&Duration</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                </div>
                                @foreach ($data->courses as $item)
    
                                {{-- @foreach ($item->schedule as $day)
                                <tr>
                                    <td>{{$day}}</td>
                                </tr> --}}
    
                                {{-- @endforeach --}}
    
                                @endforeach
                              </div>
                            </tbody>
                        </table>
    
                    </div>
                </div>
            </div>
    
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
            Close
            </button>
        </div>
        </form>
    </div>
    </div>

@endsection
