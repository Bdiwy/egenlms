@php
    use Carbon\Carbon;
        $headers = [
               $resource['header'] => '#'
            ];
            $counter =1;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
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
                                <th scope="col" width="5%"> #</th>
                                <th class="text-center">Day</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Time</th>
                                <th class="text-center">Time</th>
                                <th class="text-center">Duration</th>
                                <th class="text-center">Status</th>
                                {{-- <th class="text-center">Additional course</th> --}}
                                <th class="text-center">Settings</th>
                            </tr>
                            <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                            @foreach($data['UserCourseDetails'] as $item)

                                <tr>
                                    <td>{{ $counter++}}</td>
                                    <td class="text-center">{{day_name($item->day)}}</td>
                                    <td class="text-center">
                                        {{ $item->admin_date }}
                                    </td>
                                    <td class="text-center">{{Carbon::parse($item->admin_time)->format('H:i')}} </td>
                                    <td class="text-center">{{$item->duration}}
                                    </td>
                                    <td class="text-center">{!! getStatusBadge($item->status) !!}</td>
                                    {{-- <td class="text-center">{{App\Models\Course::select('name')->where('id',$item->additional_course_id)->first()->name}}</td> --}}

                                    <td class="text-center">
                                        @php
                                            $resource['route'] = 'management.members.member_course_details';
                                        @endphp
                                        <div class="btn-group">
                                            <button type="button"
                                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" style="">


                                                {{-- <li>
                                                    <a href="{{ route($resource['route'].'.show',[$data['UserInfo']->parent->id,$data['UserInfo']->id,$item->id] )}}" class="dropdown-item">
                                                        Show Details
                                                    </a>
                                                </li> --}}


                                                <li>
                                                    <a href="{{ route($resource['route'].'.edit',[$data['UserInfo']->parent->id,$data['UserInfo']->id,$item->id , $item->member_course_id] )}}"
                                                       class="dropdown-item">
                                                        Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form
                                                        action="{{ route($resource['route'].'.destroy', ['user' => $data['UserInfo']->parent->id,'id' => $data['UserInfo']->id, 'member_course_id' => $item->member_course_id, $item->id] ) }}"
                                                        class="deletForm" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="javascript:" class="dropdown-item deleteStud">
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
    <div class="pagination-no_spacing mt-4">
        {{-- {!! $data->links() !!} --}}
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        $('.deleteStud').on('click', function (e) {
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
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>
@endsection
