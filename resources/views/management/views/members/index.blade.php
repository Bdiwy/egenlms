@php
    $headers = [
           $resource['header'] => '#'
        ];
        $counter =1;
@endphp
@extends('management.layouts.app')
@section('title', $resource['title'])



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
                            <th class="text-center">Age</th>
                            <th class="text-center">Gender</th>
                            <th class="text-center">Language</th>
                            <th class="text-center">Active course</th>
                            <th class="text-center">Additional course</th>
                            <th class="text-center">Settings (here)</th>
                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                        </thead>
                        <tbody >
                        @foreach($data as $item)

                            <tr>
                                <td>{{ $counter++}}</td>
                                <td class="text-center">{{$item->name}}</td>
                                <td class="text-center">
                                    <a href="{{route('management.families.show',$item->parent->id)}}"> {{$item->parent->first_name}} </a>
                                </td>
                                <td class="text-center">{{$item->age}} </td>
                                <td class="text-center">{{$item->gender}}</td>
                                <td class="text-center">{{App\Models\Language::select('name')->where('id',$item->language)->first()->name}}</td>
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


                                            <li>
                                                <a href="{{ route('management.members.show',[ $item->id])}}" class="dropdown-item">
                                                    Show Details
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('management.members.member_courses.create',[$item->parent->id, $item->id  ] )}}" class="dropdown-item">
                                                    Add Courses
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route($resource['route'].'.edit',[$item->parent->id,$item->id] )}}" class="dropdown-item">
                                                    Edit
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('management.members.suspend',[ $item->parent->id,$item->id]) }}"
                                                    class="dropdown-item">
                                                    Suspend Student 
                                                </a>
                                            </li>

                                            <li>

                                                <form  action="{{ route($resource['route'].'.destroy', $item->id ) }}" style="" class="deletForm" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="javascript:;" class="dropdown-item deleteStud">
                                                        Delete
                                                    </a>
                                                </form>
                                            </li>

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
