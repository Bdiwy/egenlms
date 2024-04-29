@extends('management.layouts.app')
@section('content')
    <div class="col-12">
        {{-- @include('management.components.header') --}}
        <div class="card mt-4">
            <div class="card-body">
                {{-- @foreach ($support->attachments as $attachment)
                {{ $attachment->attachments->path}}
                        @endforeach --}}
{{-- {{$support->attachments[0]}} --}}
                <form action="{{ route('management.forms_update', $support['id']) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                        </div>
                        <div class="col-12 mt-3">
                            <label for="subject">Subject</label>
                            <input type="text" name="subject" class="form-control" value="{{ $support['subject'] }}"
                                placeholder="Subject">
                        </div>
                        <div class="col-12 mt-3">
                            <label for="description">Category Description</label>
                            <textarea id="description" placeholder="Description" class="form-control" name="descreption" cols="50"
                                rows="10">{{ $support['descreption'] }}</textarea>
                        </div>
                        <div class="col-12 mt-3">
                            <label for="attachment">Attachment</label>
                            <input type="file" name="attachment[]" class="form-control"
                                accept=".pdf, .doc, .docx, .txt, image/*" multiple>
                        </div>
                        @foreach ($support['attachments'] as $attachment)

                            <div class="col-12"
                                style="width: 100px; height: 70px; display: flex; align-items: center; margin-left:10px; background:rgb(246, 243, 243)">
                                <img src="{{$attachment['path']}}" style="width: 70px; height:70px "
                                    alt="Attachment">

                                <button style="margin-left:10px " type="button" data-id="{{ $attachment['id'] }}" class="btn-close deletbtn"
                                    aria-label="Close"></button>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-label-primary" style="margin-top: 10px;">Update</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Confirmation Modal -->
    <div class="modal" id="confirmationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this attachment?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteAttachmentForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" id="confirmActionBtn" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.deletbtn', function() {
                var attachmentId = $(this).data('id');
                var deleteUrl = "{{ route('management.delete.photo', ':id') }}"; // Route with parameter placeholder
                deleteUrl = deleteUrl.replace(':id',
                attachmentId); // Replace placeholder with attachment ID
                $('#deleteAttachmentForm').attr('action',
                deleteUrl); // Set the form action with attachment ID
                $('#confirmationModal').modal('show'); // Show the modal
            });
        });
    </script>
@endsection
