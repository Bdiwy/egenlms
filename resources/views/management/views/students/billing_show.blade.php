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
                    <td>{{ $data->first_name ." ". $data->last_name }}</td>
                    <td>SR120341</td>
                    <td>{{ $total_fee->price }} {{ $total_fee->currency }}</td>         
                    <td>
                        {!! ($total_fee->status == '0')?'<span 
                        class="badge bg-success">Paid</span>':'<span 
                        class="badge bg-danger">UnPaid</span>' !!}</td>
                    <td>
                        <div class="btn-group">
                            <button type="button"
                                class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">


                                <li>
                                    <a href="http://127.0.0.1:8000/management/family/members/2" class="dropdown-item">
                                        Edit
                                    </a>
                                </li>

                                <li>
                                    <a href="http://127.0.0.1:8000/management/1/members/2/member_courses/create"
                                        class="dropdown-item">
                                        Re-Send
                                    </a>
                                </li>



                                <li>
                                    <a href="http://127.0.0.1:8000/management/1/members/suspend/2"
                                        class="dropdown-item">
                                        Mark as Paid
                                    </a>
                                </li>

                                <li>
                                    <a href="http://127.0.0.1:8000/management/1/members/edit/2" class="dropdown-item">
                                        Download as PDF
                                    </a>
                                </li>


                                <li>
                                    <a href="http://127.0.0.1:8000/management/1/members/edit/2" class="dropdown-item">
                                        Delete
                                    </a>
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
