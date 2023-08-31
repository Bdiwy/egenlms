@php
    $headers = [
           $resource['header'] => '#'
        ];
        $counter =1;
@endphp
@extends('management.layouts.app')
@section('title', $resource['title'])
@permission('show-students-list')
@section('content')
<div class="">
    <div class="middle-content container-xxl p-0">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                <div class="widget-content widget-content-area br-8">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col" width="5%"> # </th>
                            <th class="text-center">Student name</th>
                            <th class="text-center">Parent name</th>
                            <th class="text-center">Teacher Name</th>
                            <th class="text-center">Course Name</th>
                            <th class="text-center">Subscription</th>
                            <th class="text-center">Student Status</th>
                            <th class="text-center">Settings (here)</th>
                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                        </thead>
                        <tbody >
                        @foreach($data as $item)

                            <tr>
                                <td>{{ $counter++}}</td>
                                <td class="text-center"> <a href="{{ route('management.members.show',[ $item->id])}}" target="_blank"> {{$item->name}} </a></td>
                                <td class="text-center">
                                    <a href="{{route('management.families.show',$item->parent->id)}}" target="_blank"> {{$item->parent->first_name ." ". $item->parent->last_name}} </a>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                {{-- <td class="text-center">{{App\Models\Language::select('name')->where('id',$item->language)->first()->name}}</td> --}}
                                {{-- <td class="text-center">{{App\Models\Course::select('name')->where('id',$item->active_course_id)->first()->name}}</td> --}}
                                {{-- <td class="text-center">{{App\Models\Course::select('name')->where('id',$item->additional_course_id)->first()->name}}</td> --}}

                                <td class="text-center" >
                                    @php
                                        $resource['route'] = 'management.members';
                                    @endphp
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="">

                                            @permission('show-families-details')
                                            <li>
                                                <a href="{{ route('management.members.show',[ $item->id])}}" class="dropdown-item">
                                                    <i class="fa-regular fa-eye"></i>
                                                    Show Details
                                                </a>
                                            </li>
                                            @endpermission
                                            @permission('add-course')
                                            <li>
                                                <a href="{{ route('management.members.member_courses.create',[$item->parent->id, $item->id  ] )}}" class="dropdown-item">
                                                    <i class="fa-regular fa-plus"></i>
                                                    Add Courses
                                                </a>
                                            </li>
                                            @endpermission
                                            @permission('edit-students-details')
                                            <li>
                                                <a href="{{ route($resource['route'].'.edit',[$item->parent->id,$item->id] )}}" class="dropdown-item">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                    Edit
                                                </a>
                                            </li>
                                            @endpermission
                                            @permission('suspend')
                                            <li>
                                                <a href="{{ route('management.members.suspend',[ $item->parent->id,$item->id]) }}"
                                                    class="dropdown-item">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    Suspend Student 
                                                </a>
                                            </li>
                                            @endpermission
                                            @permission('delete-students')
                                            <li>

                                                <form  action="{{ route($resource['route'].'.destroy', $item->id ) }}" style="" class="deletForm" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="javascript:;" class="dropdown-item deleteStud">
                                                        <i class="fa-regular fa-trash-can"></i>
                                                        Delete
                                                    </a>
                                                </form>
                                            </li>
                                            @endpermission

                                        </ul>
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
</div>
<div class="pagination-no_spacing mt-4" >
    {!! $data->links() !!}
</div>
@endsection

@section('scripts')
@endsection
@endpermission