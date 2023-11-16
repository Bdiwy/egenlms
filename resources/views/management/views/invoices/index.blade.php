@extends('management.layouts.app')
@php
$counter = 1;

@endphp
@permission('view-invoices-list')
@section('content')
<div class="col-12">

    <div class="page-meta">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-style2 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Invoice list</li>
            </ol>
        </nav>

    </div>
    <div class="mt-4 card">
        <div class="card-body">
            <div class="table-responsive">
                <div class="container">
                    <div class="row">
                        <div class="col-6 h5">{{ $titleOfTable }}</div>
                        <div class="col-6 text-end">
                            @role('owner')
                            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Export
                                <ul class="dropdown-menu" style="">
                                    <li><a class="dropdown-item" href="javascript:void(0);">PDF</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0);">XLSX</a></li>
                                </ul>
                            </button>
                            @endrole
                        </div>

                    </div>
                </div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col" width="5%"> # </th>
                            <th class="" scope="col">Serial No.</th>
                            <th class="" scope="col">Due Date</th>
                            <th class="" scope="col">Parent</th>
                            <th class="" scope="col">Courses</th>
                            
                            <th class="" scope="col">Total price</th>
                            <th class="" scope="col">Status</th>
                            
                            <th class="" scope="col">Actions</th>
                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                        <tr>
                            <td>{{ $counter++ }}</td>
                            <td>{{ $item->serial }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->due_date)->format('d-m-Y') }}</td>
                            <td><a href="{{route('management.families.show',$item->parent_id)}}"
                                    title="View Parent Profile">{{ $item->parent ? $item->parent->first_name . ' ' . $item->parent->last_name : ' -- ' }}</a>
                            </td>
                            <td>
                                @php
                               $courses = App\Models\MemberCourse::select('id','serial')->whereIn('id',$item->member_course_id)->get(); 
                                @endphp
                                @foreach ($courses as $course)
                                <a class="badge bg-label-info d-block mb-2" href="{{ route('management.CourseHistory', $course->id) }}">{{$course->serial}}</a>
                                @endforeach
                            </td>
                            <td>
                                @php
                                    $persinta =  $item->price * ($item->fees / 100);
                                    echo $item->price+$persinta+$item->additional.' '.$item->currency;
                                @endphp
                            </td>
                            
                            <td>{!! $item->status_value !!}</td>
                            
                            <td>
                                {{-- 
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
                                            <form action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                style="" class="deletForm" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                @permission('delete-invoice')
                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                    Delete
                                                </a>
                                                @endpermission
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                 --}}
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
@endsection
@endpermission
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
    