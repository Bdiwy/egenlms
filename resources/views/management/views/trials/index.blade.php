@extends('management.layouts.app')

@php
    use Carbon\Carbon;
    $counter = 1;
@endphp
@permission('total-queues')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    @endsection


    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Trial Requests</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>From</th>
                                    <th>Timezone</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($requests as $item)
                                    <tr id="{{ $item->id }}">
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <span class="badge bg-label-info">Parent</span><br>
                                            @if ($item->parent_id)
                                                <a href="{{ route('management.families.showy', $item->parent_id) }}"
                                                    class="h6">
                                                    {{ parent_name($item->parent_id) }}
                                                </a>
                                            @else
                                                <span>Deleted Parent</span>
                                            @endif

                                            @if ($item->student_id)
                                                <a href="{{ route('management.members.show', $item->student_id) }}"
                                                    class="h6">
                                                    ({{ student_name($item->student_id) }})
                                                </a>
                                            @else
                                                <span>Deleted Student</span>
                                            @endif


                                        </td>
                                        <td>
                                            @if ($item->parent_id)
                                                {{ parent_tz($item->parent_id) }}
                                            @endif
                                        </td>
                                        <td data-status="{{ $item->id }}">
                                            @if ($item->class_status == '2')
                                                <span class="badge bg-label-danger">Rejected</span>
                                            @elseif ($item->class_status == '1')
                                                <span class="badge bg-label-success">Accepted</span>
                                            @else
                                                <span class="badge bg-label-primary">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ date('d-m-Y', strtotime($item->created_at)) }}<br>
                                            {{ date('h:i A', strtotime($item->created_at)) }}
                                        </td>
                                        <td>
                                            @if ($item->parent_id)
                                                <form
                                                    action="{{ route('management.trials.edit', ['user' => $item->parent_id, 'id' => $item->id]) }}"
                                                    method="post">
                                                    @csrf
                                                    <input name="data" value="{{ $item }}" id="data" hidden>
                                                    <button type="submit" class="btn btn-label-primary">
                                                        <i class='bx bxs-edit'></i>
                                                        <span class="ms-1">Complete</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>


        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" id="formtoreject">
                        @csrf
                        <input type="hidden" name="id" class="id" value="">
                        <input type="hidden" name="type" value="" class="type">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Reject request</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label for="" class="form-label">Message[Optional]</label>
                            <textarea rows="3" class="form-control" name="message" placeholder="Write message"></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary sbmit_btn_form_data">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection


    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

        <script>
            $('.approve').on('click', function(e) {
                e.preventDefault();
                var queueID = $(this).data('id');
                var typet = $(this).data('type');
                var csrf_token = $(this).data('csrf_token');
                Swal.fire({
                    html: `Are you sure <b>To Approve ?</b>`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes !",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-danger"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var routey = "/management/approve-request";

                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                id: queueID,
                                typo: typet,
                                _token: csrf_token,
                            },
                            success: function(data) {

                                if (data.status == 1) {
                                    Swal.fire(
                                        'Successfully',
                                        data.msg,
                                        'success'
                                    );

                                    var elementsWithStatus1 = $('[data-status="' + queueID + '"]');
                                    elementsWithStatus1.find('span:first').remove();
                                    if (typet == '1') {
                                        elementsWithStatus1.prepend(
                                            '<span class="badge bg-label-success">Accepted</span>'
                                        )
                                    } else {
                                        elementsWithStatus1.prepend(
                                            '<span class="badge bg-label-danger">Rejected</span>'
                                        )
                                    }

                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.msg,
                                        'error'
                                    )
                                }
                            },
                            error: function(data) {
                                console.log(data);

                            }

                        });
                    }
                });

            });

            $('.rejected').on('click', function(e) {
                var queueID = $(this).data('id');
                var typet = $(this).data('type');
                $('.id').val(queueID);
                $('.type').val(typet);
            });
            $('#formtoreject').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                var id = $('.id').val();
                var type = $('.type').val();

                var routey = "/management/approve-request";

                $.ajax({
                    url: link + routey,
                    method: 'post',
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function() {
                        $('.sbmit_btn_form_data').html(
                            `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                        );
                    },
                    success: function(data) {

                        if (data.status == 1) {
                            Swal.fire(
                                'Successfully',
                                data.msg,
                                'success'
                            );
                            $('.sbmit_btn_form_data').html(`Save changes`);
                            $('[data-bs-dismiss="modal"]').click();
                            var elementsWithStatus1 = $('[data-status="' + id + '"]');
                            elementsWithStatus1.find('span:first').remove();
                            if (type == '1') {
                                elementsWithStatus1.prepend(
                                    '<span class="badge bg-label-success">Accepted</span>')
                            } else {
                                elementsWithStatus1.prepend(
                                    '<span class="badge bg-label-danger">Rejected</span>')
                            }
                        } else {
                            Swal.fire('Error', data.msg, 'error')
                        }


                    },
                    error: function(data) {
                        Swal.fire({
                            title: 'Error',
                            text: data.msg,
                            icon: 'error',
                            padding: '2em'
                        })
                        $('.sbmit_btn_form_data').html(`Save changes`);
                    }
                });
            });
        </script>
    @endsection
@endpermission
