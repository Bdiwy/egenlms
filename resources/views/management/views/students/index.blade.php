@extends('management.layouts.app')
@section('title', $resource['title'])

@php
$counter = 1;
use App\Models\Student;

@endphp
@section('styles')
<link rel="stylesheet" href="{{asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
@endsection
@section('content')

<div class="col-12">
    <div class="layout-px-spacing">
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



            <!-- /BREADCRUMB -->

            <div class="card mt-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="container">
                            <div class="row">
                                <div class="col-6 h5">{{ $titleOfTable }}</div>
                                <div class="col-6 text-end">
                                    <button class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-sort "></i> <span class="ms-2"> Filtter</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('management.members.status', 'Active') }}">
                                                <i class="fa-solid fa-check"></i> Active Families ({{ Student::where('status', 'Active')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('management.members.status', 'Suspended') }}">
                                                <i class="fa-solid fa-circle-exclamation"></i> Suspended Families ({{ Student::where('status', 'Suspended')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('management.members.status', 'Deactivated') }}">
                                                <i class="fa-solid fa-xmark"></i> Deactivated Families ({{ Student::where('status', 'Deactivated')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('management.members.status', 'SoftDelete') }}">
                                                <i class="fa-regular fa-trash-can"></i> Deleted Families ({{ Student::onlyTrashed()->count() }})

                                            </a>
                                            <a href="{{ route('management.invoices.ShowParentInvoice', $item->id) }}"
                                                class="dropdown-item">
                                                <i class="fa-solid fa-dollar-sign"></i>
                                                Show Invoices
                                            </a>
                                            @if ($titleOfTable == 'Active Families')
                                            <a href="{{ route('management.families.suspend', $item->id) }}"
                                                class="dropdown-item">
                                                <i class="fa-solid fa-circle-exclamation"></i>
                                                Suspend
                                            </a>
                                            @else

                                            @endif
                                            <form action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                style="" class="deletForm" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    Delete {{$item->first_name}}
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
                    confirmButton: "btn btn-primary me-2",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>



@endsection

