@extends('management.layouts.app')
<blade
    section|(%26%2339%3Btitle%26%2339%3B%2C%20__(%26%2339%3Bdashboard.%26%2339%3B%20.%20%24resource%5B%26%2339%3Btitle%26%2339%3B%5D))%0D />


@php
    $counter = 1;
    use App\Models\Country;

@endphp
@section('content')


<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">

        <div class="page-meta">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style2 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Invoice list</li>
                </ol>
            </nav>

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
                                    <button type="button" class="btn btn-primary dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Export
                                        <ul class="dropdown-menu" style="">
                                            <li><a class="dropdown-item" href="javascript:void(0);">PDF</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">XLSX</a>
                                            </li>
                                        </ul>
                                    </button>
                                    <a href="{{ url('management/invoices/create') }}"
                                        type="button" class="my-2 btn btn-primary">
                                        <i data-feather="plus"></i> Create
                                    </a>
                                </div>

                            </div>
                        </div>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col" width="5%"> # </th>
                                    <th class="text-center" scope="col">Parent</th>
                                    <th class="text-center" scope="col">Child</th>
                                    <th class="text-center" scope="col">Course</th>
                                    <th class="text-center" scope="col">Fee</th>
                                    <th class="text-center" scope="col">Status</th>
                                    <th class="text-center" scope="col">Type</th>
                                    <th class="text-center" scope="col">Creation Date</th>
                                    <th class="text-center" scope="col">Actions</th>

                                    {{-- <th class="text-center" scope="col">Settings</th> --}}
                                </tr>
                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                                {{-- @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                <td class="text-center">{{ $item->price }}</td>
                                <td class="text-center">{{ $item->currency }} </td>
                                <td class="text-center">{{ $item->type_value }} </td>
                                <td class="text-center">{{ $item->status_value }} </td>
                                <td class="text-center">
                                    {{ $item->parent?$item->parent->first_name ." ". $item->parent->first_name :" -- " }}
                                </td>
                                <td class="text-center">
                                    {{ $item->family_member?$item->family_member->name  :" -- " }}
                                </td>
                                <td class="text-center">
                                    {{ $item->course?$item->course->name:" -- " }}
                                </td>

                                {{-- <td class="text-center" colspan="2">

                                                <div class="btn-group">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" style="">

                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                class="dropdown-item">
                                Show
                                </a>
                                </li>
                                <li>

                                    <form
                                        action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                        style="" class="deletForm" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                            Delete
                                        </a>
                                    </form>
                                </li>
                                </ul>
                    </div>
                    </td> --}}
                    {{-- </tr> --}}
                    {{-- @endforeach --}}
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $counter++ }}</td>
                            <td><a href="#" title="View Parent Profile">{{ $item->parent?$item->parent->first_name ." ". $item->parent->last_name :" -- " }}</a>
                            </td>
                            <td><a href="#" title="View Child Profile">--</a></td>
                            <td>Arabic Language Course <p><small>(Course Status)</small></p></td>
                            <td>{{ $item->price ." ".  $item->currency }} </td>
                            <td>{{ $item->status_value }}</td>
                            <td>Auto & Gathered</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->startOfDay() }}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button"
                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" style="">

                                        <li>
                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                class="dropdown-item">
                                                Show
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                class="dropdown-item">
                                                Edit
                                            </a>
                                        </li>
                                        <li>
                                            <form
                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                style="" class="deletForm" method="POST">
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
                <div class="pagination-no_spacing mt-4">
                    {!! $data->links() !!}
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
