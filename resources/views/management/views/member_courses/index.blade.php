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
                            <th class=" text-center">Teacher Name </th>
                            <th class=" text-center">Date</th>
                            {{-- <th class=" text-center">Start time</th> --}}
                            <th class=" text-center">Status</th>

                            <th class=" text-center">Has Invoice</th>

                            <th class=" text-center">Price</th>

                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                        </thead>
                        <tbody >
                        @foreach($data as $item)

                            <tr>
                                <td>{{ $counter++}}</td>
                                <td class="text-center">{{$item->family_member->name}}</td>
                                <td class="text-center">
                                    {{ $item->teacher->first_name }} 
                                </td>
                                <td class="text-center">{{$item->start_date}} </td>
                                <td class="text-center">{{$item->status_value}}</td>

                                <td class="text-center">{{$item->has_invoice_value}}</td>

                                <td class="text-center">{{$item->price}}</td>


                                <td class="text-center" >
                                    @php
                                        $resource['route'] = 'management.members.member_courses';
                                    @endphp
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="">


                                            <li>
                                                <a href="{{ route($resource['route'].'.show',[$item->family_member->parent->id,$item->family_member->id,$item->id] )}}" class="dropdown-item">
                                                    Show Details
                                                </a>
                                            </li>

                                            {{-- <li>
                                                <a href="{{ route($resource['route'].'.courses',$item->id )}}" class="dropdown-item">
                                                    Add Courses
                                                </a>
                                            </li> --}}

                                            <li>
                                                <a href="{{ route($resource['route'].'.edit',[$item->family_member->parent->id,$item->family_member->id,$item->id] )}}" class="dropdown-item">
                                                    Edit
                                                </a>
                                            </li>
                                            <li>

                                                <form  action="{{ route($resource['route'].'.destroy',[$item->family_member->parent->id,$item->family_member->id,$item->id] ) }}" style="" class="deletForm" method="POST">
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
