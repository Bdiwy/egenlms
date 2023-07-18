@php
    $headers = [
       $resource['header'] => '#'
            ];
@endphp
@extends('management.layouts.app')

@section('title', __('management.'.$resource['title']))

@php
    $counter =1;
    use App\Models\Teacher;
@endphp

@section('content')


    <div class="container">
        <!-- BREADCRUMB -->

        <div class="row">
            <div class="col-4">
                @include('management.components.header')
            </div>
            <div class="col-8 ">
                <div class="text-end page-meta">
                    <a href="{{route('management.teachers.status','Active')}}" type="button" class=" btn btn-success" >
                        <i data-feather="activity"></i> Active Teachers ({{Teacher::where('status','Active')->count()}})
                    </a>
                    <a href="{{route('management.teachers.status','Deactivated')}}" type="button" class=" btn btn-warning" >
                        <i data-feather="plus"></i> Deactivated Teachers ({{Teacher::where('status','Deactivated')->count()}})
                    </a>
                    <a href="{{route('management.teachers.status','SoftDelete')}}" type="button" class=" btn btn-danger" >
                        <i data-feather="x"></i> Deleted Teachers ({{Teacher::onlyTrashed()->count()}})
                    </a>

                </div>
            </div>
        </div>

        <!-- /BREADCRUMB -->
        <div class="row">

            <div class="card mt-4 col-xl-12 col-lg-12 col-sm-12">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="container">
                            <div class="row">
                                <div class="col-6 h5">{{$titleOfTable}}</div>
                                <div class="col-6 text-end">
                                    <a href="{{route('management.teachers.create')}}" type="button" class="my-2 btn btn-primary" >
                                        <i data-feather="plus"></i> create
                                    </a>
                                </div>
                            </div>
                        </div>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" scope="col"> # </th>
                                    <th class="text-center" scope="col">Teacher name</th>
                                    <th class="text-center" scope="col">Phone</th>
                                    <th class="text-center" scope="col">Zoom Email</th>
                                    <th class="text-center" scope="col">Gender</th>
                                    <th class="text-center" scope="col">Country</th>
                                    <th class="text-center" scope="col">Timezone</th>
                                    <th class="text-center" scope="col">Settings</th>
                                </tr>
                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                                @foreach($data['Active'] as $item)
                                <tr>
                                    <td>{{ $counter++}}</td>
                                    <td class="text-start">
                                        <div class="d-flex">
                                            <div class="avatar me-2">
                                                <img alt="avatar" src="{{$item->image}}" class="rounded-circle" />
                                            </div>
                                            <div class="media-body align-self-center">
                                                <a href="{{ route($resource['route'].'.show',$item->id )}}" target="_blank"><h6 class="mb-0">{{ $item->first_name.' '.$item->last_name}}</h6>
                                                <span>{{$item->email}}</span></a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"> <span class="table-inner-text">{{$item->phone}}</span> </td>
                                    <td class="text-center">{{$item->zoom_email}}</td>
                                    <td class="text-center">{{$item->gender}}</td>
                                    <td class="text-center">{{$item->country}}</td>
                                    <td class="text-center">{{$item->timezone}}</td>
                                    <td class="text-center">
                                        <div class="action-btns">
                                            @if ($titleOfTable == 'Deleted Teachers')
                                                <a href="{{route('management.members.restore',$item->id)}}" class="btn btn-success">
                                                    <i data-feather="repeat" class="text-white"></i> Restore
                                                </a>

                                                <a href="{{ route($resource['route'].'.destroy',$item->id )}}" class="action-btn btn-delete">
                                                    <form  action="{{ route($resource['route'].'.destroy', $item->id ) }}" class="d-inline-block" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <span class="text-danger deleteStud"><i data-feather="trash-2" class=""></i> Force Delete</span>

                                                    </form>
                                                </a>
                                            @else

                                            <a href="{{ route($resource['route'].'.show',$item->id )}}" target="_blank" class="action-btn btn-view bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="View">
                                                <i data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route($resource['route'].'.edit',$item->id )}}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="Edit">
                                                <i data-feather="edit-2"></i>
                                            </a>
                                            <a href="{{ route($resource['route'].'.destroy',$item->id )}}" class="action-btn btn-delete bs-tooltip" data-toggle="tooltip" data-placement="top" title="Delete">
                                                <form  action="{{ route($resource['route'].'.destroy', $item->id ) }}" style="display: inline-block" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <i data-feather="trash-2" class="deleteStud"></i>
                                                </form>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-no_spacing mt-4" >
                        {!! $data['Active']->links() !!}
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('scripts')

<script>
    // const button = document.getElementById('kt_docs_sweetalert_html');
    $('.deleteStud').on('click', function(e){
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
        }).then((result) =>{
            if(result.isConfirmed){
                form.submit();
            }
        });

    });
</script>




@endsection
