@extends('management.layouts.app')
@section('title', $resource['title'])

@php
    $counter = 1;
    use App\Models\Student;
    
@endphp
@section('content')


    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            <div class="row">
                <div class="col-4">
                    <div class="page-meta">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-style2 mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Families list</li>
                            </ol>
                        </nav>

                    </div>
                </div>
                <div class="col-8 ">
                    <div class="text-end page-meta">
                        <a href="{{ route('management.members.status', 'Active') }}" type="button" class=" btn btn-success">
                            <i data-feather="activity"></i> Active Families
                            ({{ Student::where('status', 'Active')->count() }})
                        </a>
                        <a href="{{ route('management.members.status', 'Suspended') }}" type="button" class=" btn btn-dark">
                            <i data-feather="alert-circle"></i> Suspended Families
                            ({{ Student::where('status', 'Suspended')->count() }})
                        </a>
                        <a href="{{ route('management.members.status', 'Deactivated') }}" type="button"
                            class=" btn btn-warning">
                            <i data-feather="plus"></i> Deactivated Families
                            ({{ Student::where('status', 'Deactivated')->count() }})
                        </a>
                        <a href="{{ route('management.members.status', 'SoftDelete') }}" type="button"
                            class=" btn btn-danger">
                            <i data-feather="x"></i> Deleted Families ({{ Student::onlyTrashed()->count() }})
                        </a>

                    </div>
                </div>
            </div>

            <!-- /BREADCRUMB -->

            <div class="row layout-top-spacing mt-4">
                <div class="col-xl-12 col-lg-12 col-sm-12  card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6 h5">{{ $titleOfTable }}</div>
                                    <div class="col-6 text-end">
                                        <a href="{{ route($resource['route'] . '.create') }}" type="button"
                                            class="my-2 btn btn-primary">
                                            <i data-feather="plus"></i> create
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col" width="5%"> # </th>
                                        <th class="ps-0" scope="col">Family name</th>
                                        <th scope="col">Phone</th>
                                        <th class="text-center" scope="col">Username</th>
                                        <th class="text-center" scope="col">Country</th>
                                        <th class="text-center" scope="col">Hour rate</th>
                                        <th class="text-center" scope="col">Total hours</th>
                                        <th class="text-center" scope="col">Settings</th>
                                        <th class="text-center" scope="col"></th>
                                    </tr>
                                    <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['Active'] as $item)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td class="ps-0">
                                                <div class="d-flex">
                                                    <div class="avatar me-2">
                                                        <img alt="avatar" src="{{ $item->image }}"
                                                            class="rounded-circle" />
                                                    </div>
                                                    <div class="media-body align-self-center">
                                                        <a href="{{ route($resource['route'] . '.show', $item->id) }}">
                                                            <h6 class="mb-0">{{ $item->first_name . ' ' . $item->last_name }}
                                                            </h6>
                                                            <span>{{ $item->email }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td> <span class="table-inner-text">+{{ $item->phone }}</span> </td>

                                            <td class="text-center">{{ $item->user_name }}</td>
                                            <td class="text-center">
                                                {{ App\Models\Country::where('id', $item->country)->first()->name }}</td>
                                            <td class="text-center">
                                                {!! is_null($item->hour_rate)
                                                    ? '
                                                                                            <span class="badge bg-danger">Not added</span>
                                                                                            '
                                                    : $item->hour_rate . ' ' . $item->currency !!}
                                            </td>
                                            <td class="text-center">
                                                {!! is_null($item->total_hour)
                                                    ? '
                                                                                            <span class="badge bg-danger">Not added</span>
                                                                                            '
                                                    : $item->total_hour . ' hours' !!}
                                            </td>

                                            <td class="text-center" colspan="2">
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="javascript:void(0);">
                                                            <i class='bx bx-revision'></i>
                                                            Reverse Action
                                                        </a>
                                                        @if ($titleOfTable == 'Deleted Families')
                                                            <a href="{{ route('management.members.restore', $item->id) }}"
                                                                dropdown-item">
                                                                <i data-feather="repeat" class=""></i>
                                                                Restore
                                                            </a>
                                                            <a href="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                class="dropdown-item">
                                                                <form
                                                                    action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                    class="d-inline-block" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <span class="text-danger deleteStud"><i
                                                                            data-feather="trash-2" class=""></i> Force
                                                                        Delete</span>

                                                                </form>
                                                            </a>
                                                        @else
                                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                                class="dropdown-item">
                                                                Show Details
                                                            </a>
                                                            <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                                class="dropdown-item">
                                                                Edit
                                                            </a>
                                                            <a href="{{ route('management.invoices.ShowParentInvoice', $item->id) }}"
                                                                class="dropdown-item">
                                                                Show Invoices
                                                            </a>
                                                            <a href="{{ route('management.families.suspend', $item->id) }}"
                                                                class="dropdown-item">
                                                                Suspend
                                                            </a>
                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                                    Delete
                                                                </a>
                                                            </form>
                                                        @endforelse
                                                    </div>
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
    </div>

@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/js/sweetalert.js') }}"></script>


    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function(e) {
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
