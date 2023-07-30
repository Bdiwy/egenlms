@extends('management.layouts.app')
@section('title', $resource['title'])

@php
    $counter = 1;
    use App\Models\Student;
    
@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('content')


    <div class="col-12">
        <div class="row">
            <div class="col-12">
                <div class="page-meta">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-style2 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Families list</li>
                        </ol>
                    </nav>

                </div>
            </div>
        </div>


        <div class="mt-4">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="container">
                            <div class="row">
                                <div class="col-6 h5">{{ $titleOfTable }}</div>
                                <div class="col-6 text-end">
                                    <button
                                        class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-sort me-2"></i> <span> Filtter</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('management.members.status', 'Active') }}">
                                                <i class="fa-regular fa-circle-check"></i> Active Families
                                                ({{ Student::where('status', 'Active')->count() }})
                                            </a>
                                        </li>
                                        <li>

                                            <a href="{{ route('management.members.status', 'Suspended') }}"
                                                class=" dropdown-item">
                                                <i class="fa-solid fa-circle-exclamation"></i> Suspended Families
                                                ({{ Student::where('status', 'Suspended')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('management.members.status', 'Deactivated') }}">
                                                <i class="fa-regular fa-circle-xmark"></i> Deactivated Families
                                                ({{ Student::where('status', 'Deactivated')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('management.members.status', 'SoftDelete') }}">
                                                <i class="fa-regular fa-trash-can"></i> Deleted Families
                                                ({{ Student::onlyTrashed()->count() }})
                                            </a>
                                        </li>
                                    </ul>
                                    <a href="{{ route($resource['route'] . '.create') }}" type="button"
                                        class="my-2 btn btn-primary">
                                        <i class="fa-solid fa-plus me-2"></i> Create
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
                                                    <img alt="avatar" src="{{ $item->image }}" class="rounded-circle" />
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
                                                <ul class="dropdown-menu dropdown-menu-end" style="">

                                                    @if ($titleOfTable == 'Deleted Families')
                                                        <li>
                                                            <a href="{{ route('management.members.restore', $item->id) }}"
                                                                class="text-success dropdown-item">
                                                                <i class="fa-solid fa-rotate-right"></i> Restore
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                class="dropdown-item">
                                                                <form
                                                                    action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                    class="d-inline-block" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <span class="text-danger deleteStud">
                                                                    <i class="fa-regular fa-trash-can"></i>

                                                                        Force Delete</span>

                                                                </form>
                                                            </a>
                                                        </li>
                                                    @else
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-eye"></i>
                                                                Show Details
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                Edit {{ $item->first_name }}
                                                            </a>
                                                        </li>

                                                        <li>
                                                            <a href="{{ route('management.invoices.ShowParentInvoice', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                                                Show Invoices
                                                            </a>
                                                        </li>

                                                        <li>
                                                            <a href="{{ route('management.invoices.createParentInvoice', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-dollar-sign"></i>
                                                                Create Invoice
                                                            </a>
                                                        </li>

                                                        <li>
                                                            <a href="{{ route('management.families.suspend', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-circle-exclamation"></i>
                                                                Suspend {{ $item->first_name }}
                                                            </a>
                                                        </li>

                                                        <li>

                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Delete {{ $item->first_name }}
                                                                </a>
                                                            </form>
                                                        </li>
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

@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>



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
