@extends('management.views.students.showtemplate')

@section('show_parent_content')
    <!-- Invoice table -->
    <div class="card">
        <div class="card-body">
            <h5>Billings & Invoices</h5>
            <div class="table-responsive mb-3">
                <table class="table datatable-invoice border-top">
                    <thead>
                        <tr>
                            <th>Biller Name</th>
                            <th>Serial</th>
                            <th>Amount</th>
                            <th>STATUS</th>
                            <th>ACtions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($total_invoice as $total_fee)
                            <tr>
                                <td>{{ $data->first_name . ' ' . $data->last_name }}</td>
                                <td>{{ $total_fee->serial }}</td>
                                <td>{{ $total_fee->price }} {{ $total_fee->currency }}</td>
                                <td>
                                    {!! $total_fee->status == '1'
                                        ? '<span
                                                            class="badge bg-success">Paid</span>'
                                        : '<span
                                                            class="badge bg-danger">UnPaid</span>' !!}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">


                                            <li>
                                                <a href="{{ route('management.invoices.edit', $total_fee->id) }}"
                                                    class="dropdown-item">
                                                    Edit
                                                </a>
                                            </li>

                                            <li >
                                                <a href="{{ route('management.invoices.resend', $total_fee->id) }}"
                                                    class="dropdown-item disabled">
                                                    Re-Send
                                                </a>
                                            </li>

                                            @if($total_fee->status!=1)
                                                <li>
                                                    <form action="{{route('management.invoices.changeStatus', $total_fee->id) }}"
                                                        style="" class="" method="POST">
                                                        @csrf
                                                        @method('POST')
                                                        <a href="javascript:;" class="dropdown-item changeStatusStud">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                            Mark as Paid
                                                        </a>
                                                    </form>
                                                    {{-- <a href="javascript:;" class="dropdown-item">
                                                        Mark as Paid
                                                    </a> --}}
                                                </li>
                                            @endif



                                            <li>
                                                <form action="{{route('management.invoices.destroy', $total_fee->id) }}"
                                                    style="" class="" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="javascript:;" class="dropdown-item deleteStud">
                                                        <i class="fa-regular fa-trash-can"></i>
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
    <!-- /Invoice table -->
@endsection
