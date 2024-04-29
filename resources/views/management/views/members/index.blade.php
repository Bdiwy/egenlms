@extends('management.layouts.app')
@section('title', __('management.' . $resource['title']))

@php
    $headers = [
        $resource['header'] => '#',
    ];
    $counter = 1;
    use App\Models\FamilyMembers;

@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('show-students-list')
@section('content')
    <div class="">
        <div class="middle-content container-xxl p-0">
            <div class="page-meta">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-style2 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Student list</li>
                    </ol>
                </nav>
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 h5">{{$titleOfTable}}</div>
                            <div class="col-6 text-end">
                                <button
                                    class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-sort me-2"></i> <span> Filter</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('management.members.studentScope', 'Active') }}">
                                            <i class="fa-regular fa-circle-check"></i> Active Students
                                            ({{ FamilyMembers::where('status', 'Active')->count() }})
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('management.members.studentScope', 'Suspended') }}"
                                           class=" dropdown-item">
                                            <i class="fa-solid fa-circle-exclamation"></i> Suspended Students
                                            ({{ FamilyMembers::where('status', 'Suspended')->count() }})
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('management.members.studentScope', 'SoftDelete') }}">
                                            <i class="fa-regular fa-trash-can"></i> Deleted Students
                                            ({{ FamilyMembers::onlyTrashed()->count() }})
                                        </a>
                                    </li>
                                </ul>
                                @role('owner')
                                <a href="{{ route('management.export_students') }}" type="button"
                                   class="my-2 btn btn-label-success">
                                    <i class="fa-solid fa-plus me-2"></i> Export data
                                </a>
                                @endrole

                            </div>
                        </div>
                        <div class="widget-content widget-content-area br-8">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th> # </th>
                                        <th>Student name</th>
                                        <th>Parent name</th>
                                        <th>Timezone</th>
                                        <th>Whatsapp Group</th>
                                        <th>Language</th>
                                        <th>Gender</th>
                                        <th>Age</th>
                                        <th>Status</th>
                                        <th>Options</th>
                                    </tr>
                                    <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                </thead>
                                <tbody>

                                @foreach ($data['Active'] as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <a class="fw-bolder"
                                               href="{{ route('management.members.show', [$item->id]) }}">
                                                {{ ucwords($item->name) }}
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('management.families.showy', $item->parent->id) }}"
                                               class="fw-bolder">
                                                {{ $item->parent->first_name . ' ' . $item->parent->last_name }}
                                            </a>
                                        </td>
                                        <td>{{ $item->parent->timezone }}</td>
                                        <td>{{ $item->parent->group_name }}</td>
                                        <td>{{ App\Models\Language::find($item->language)->name }}</td>
                                        <td>{{ $item->gender }}</td>
                                        <td>{{ $item->age }}</td>
                                        <td>

                                            @if ($item->status == 'Active')
                                                <span class="badge bg-label-success">{{ $item->status }}</span>
                                            @elseif($item->status == 'Suspended')
                                                <span class="badge bg-label-dark">{{ $item->status }}</span>
                                            @elseif($item->status != null)
                                                <span class="badge bg-label-dark">{{ $item->status }}</span>
                                            @else
                                                <span class="badge bg-label-warning">Not Defined</span>
                                            @endif

                                        </td>

                                        <td>
                                            @php
                                                $resource['route'] = 'management.members';
                                            @endphp
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" style="">
                                                    @if($titleOfTable != "Deleted Students")
                                                        @permission('show-families-details')
                                                        <li>
                                                            <a href="{{ route('management.members.show', [$item->id]) }}"
                                                               class="dropdown-item">
                                                                <i class="fa-regular fa-eye"></i>
                                                                Show Details
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('add-course')
                                                        <li>
                                                            <a href="{{ route('management.members.member_courses.create', [$item->parent->id, $item->id]) }}"
                                                               class="dropdown-item">
                                                                <i class="fa-regular fa-plus"></i>
                                                                Add Courses
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('edit-students-details')
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', [$item->parent->id, $item->id]) }}"
                                                               class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                Edit
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('suspend')
                                                        <li>
                                                            <a href="{{ route('management.members.suspend', [$item->parent->id, $item->id]) }}"
                                                               class="dropdown-item">
                                                                <i class="fa-solid fa-circle-exclamation"></i>
                                                                Suspend Student
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('delete-students')
                                                        <li>
                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:" class="dropdown-item deleteStud">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Delete
                                                                </a>
                                                            </form>
                                                        </li>
                                                        @endpermission
                                                    @endif
                                                    @if($titleOfTable == "Deleted Students")
                                                        @permission('restore-families')
                                                        <li>
                                                            <a href="javascript:" class="dropdown-item">
                                                                <form
                                                                    action="{{ route($resource['route'] . '.familyMembers.restore', $item->id) }}"
                                                                    class="d-block" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <span class="text-success d-block restoreStud">
                                                                                <i class="fa-solid fa-rotate-right"></i>
                                                                                Restore</span>

                                                                </form>
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('delete-students')
                                                        <li>
                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:" style="color: #ff4136;"
                                                                   class="dropdown-item deleteStud">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Force Delete
                                                                </a>
                                                            </form>
                                                        </li>
                                                        @endpermission
                                                    @endif

                                                </ul>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-no_spacing mt-4">
                            {!! $data['Active']->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="pagination-no_spacing mt-4">
            {!! $data->links() !!}
        </div> --}}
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
                        confirmButtonText: "Ok!",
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
                $('.restoreStud').on('click', function (e) {
                    e.preventDefault();
                    var form = $(this).parents('form');
                    Swal.fire({
                        html: `Are you sure you want to <strong>Restore</strong> ?`,
                        icon: "question",
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: "Ok!",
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
        @endpermission
