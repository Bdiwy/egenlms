@php
    use App\Models\FamilyMembers;
        $headers = [
               $resource['header'] => '#'
            ];
            $counter =1;
@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@extends('management.layouts.app')
@section('title', $resource['title'])

@section('content')
    <div class="">
        <div class="middle-content container-xxl p-0">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-6 h5">List of Courses</div>
                        <div class="col-2 h5">
                            <form action="" method="GET" class="me-2" id="fillter_form">
                                <select name="name" id="filter_select" class="form-control">
                                    <option value="">All Teacher</option>
                                    @foreach($uniqueDatas as $first_name)
                                        <option @if(isset($_GET['name']) && $_GET['name'] == $first_name) selected @endif value="{{ $first_name }}">{{ $first_name }} </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                        <div class="col-4 text-end">
                            <button class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-sort me-2"></i> <span> Filter</span>
                            </button>
                            @permission('export-course')
                            <a href="{{ route('management.export-courses') }}" class="btn btn-success">Export Courses</a>
                            @endpermission
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="form-check form-check-danger ms-3 mt-2 me-2">
                                        <input name="course_type" class="form-check-input" type="checkbox" value="0"
                                               id="monthly"
                                               checked
                                        />
                                        <label class="form-check-label" for="monthly">Inactive</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check form-check-warning ms-3 mt-2 me-2">
                                        <input name="course_type" class="form-check-input" type="checkbox" value="2"
                                               id="hpc"
                                               checked/>
                                        <label class="form-check-label" for="hpc">Active & Unpaid</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check form-check-primary ms-3 mt-2 me-2">
                                        <input name="course_type" class="form-check-input" type="checkbox" value="1"
                                               id="act"
                                               checked/>
                                        <label class="form-check-label" for="act">Active</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check form-check-secondary ms-3 mt-2 me-2">
                                        <input name="course_type" class="form-check-input" type="checkbox" value="3"
                                               id="sus"
                                               checked/>
                                        <label class="form-check-label" for="sus">Suspended</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check form-check-info ms-3 mt-2 me-2">
                                        <input name="course_type" class="form-check-input" type="checkbox" value="4"
                                               id="indebt"
                                               checked/>
                                        <label class="form-check-label" for="indebt">In Debt</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check form-check-success ms-3 mt-2 me-2">
                                        <input name="course_type" class="form-check-input" type="checkbox" value="5"
                                               id="comp"
                                               checked/>
                                        <label class="form-check-label" for="comp">Completed</label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget-content widget-content-area br-8">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th scope="col" width="5%"> #</th>
                                <th class="text-center">Student name</th>
                                <th class=" text-center">Teacher Name</th>
                                <th class=" text-center">Date <span
                                        class="badge bg-primary">student timezone</span></th>
                                {{-- <th class=" text-center">Start time</th> --}}
                                <th class=" text-center">Total Hours</th>
                                <th class=" text-center">Status</th>

                                <th class=" text-center">Has Invoice</th>

                                <th class=" text-center">Price</th>
                                <th class=" text-center">Actions</th>

                            </tr>
                            <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                            @foreach($data as $item)
                                <tr class="course_status-{{$item->status}}">
                                    <td>{{ $counter++}}</td>
                                    <td class="text-center">
                                        @if ($item->family_member_id)
                                            <a href="{{ route('management.members.show', $item->family_member_id) }}"
                                               class="h6">
                                                {{ student_name($item->family_member_id) }}
                                            </a>
                                        @else
                                            <span>Deleted Student</span>
                                        @endif
                                        @if ($item->parent_id)
                                            <a href="{{ route('management.families.showy', $item->parent_id) }}"
                                               class="h6">
                                                ({{ parent_name($item->parent_id) }})
                                            </a>
                                        @else
                                            <span>Deleted Parent</span>
                                        @endif

                                    </td>
                                    <td class="text-center">
                                        {{ $item->teacher->first_name }}   {{ $item->teacher->last_name }}
                                    </td>
                                    <td class="text-center">{{$item->start_date}} </td>
                                    <td class="text-center">{{$item->total_hours}} </td>
                                    <td class="text-center">
                                        @if ($item->status == '0')
                                            <span class="badge bg-label-danger">Inactive</span>
                                        @elseif($item->status == '1')
                                            <span class="badge bg-label-primary">Active</span>
                                        @elseif($item->status == '2')
                                            <span class="badge bg-label-warning">Active&Unpaid</span>
                                        @elseif($item->status == '3')
                                            <span class="badge bg-label-danger">Suspended</span>
                                        @elseif($item->status == '4')
                                            <span class="badge bg-label-danger">Indebted</span>
                                        @elseif($item->status == '5')
                                            <span class="badge bg-label-success">Completed</span>
                                        @endif
                                        @if ($item->has_invoice == '-1')
                                            <span class="badge bg-label-success">Free</span>
                                        @endif
                                    </td>

                                    <td class="text-center">{{$item->has_invoice_value}}</td>

                                    <td class="text-center">{{$item->price}}</td>


                                    <td class="text-center">
                                        @php
                                            $resource['route'] = 'management.members.member_courses';
                                        @endphp
                                        <div class="btn-group">
                                            <button type="button"
                                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" style="">


                                                <li>
                                                    <a href="{{ route('management.CourseHistory',[$item->id])}}"
                                                       class="dropdown-item">
                                                        Show Details
                                                    </a>
                                                </li>

                                                {{-- <li>
                                                    <a href="{{ route($resource['route'].'.courses',$item->id )}}" class="dropdown-item">
                                                        Add Courses
                                                    </a>
                                                </li> --}}

                                                <li>
                                                    <a href="{{ route($resource['route'].'.edit',[$item->family_member->parent->id,$item->family_member->id,$item->id] )}}"
                                                       class="dropdown-item">
                                                        Edit
                                                    </a>
                                                </li>
                                                <li>

                                                    <form
                                                        action="{{ route($resource['route'].'.destroy',[$item->family_member->parent->id,$item->family_member->id,$item->id] ) }}"
                                                        style="" class="deletForm" method="POST">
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
        {!! $data->links() !!}
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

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

        $('input[name="course_type"]').on('change', function() {
            if ($(this).is(":checked")) {
                $('.course_status-'+$(this).val()).show()
            } else {
                $('.course_status-'+$(this).val()).hide()
            }
        })
    </script>
@endsection
