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

                            <div class="col-12 attachment-item"
                                style="width: 100px; height: 70px; display: flex; align-items: center; margin-left:10px; background:rgb(246, 243, 243)">
                                <img src="{{$attachment['path']}}" style="width: 70px; height:70px "
                                    alt="Attachment">
                                <button style="margin-left:10px " type="button" data-id="{{ $attachment['id'] }}" class="btn-close delete-btn"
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
                    <button type="button" class="btn btn-secondary" id="confirmdelete" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmActionBtn" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script>
    $(document).ready(function() {
        $(document).on('click', '.delete-btn', function() {
            var attachmentId = $(this).data('id');
            $('#confirmationModal').modal('show'); // Show the modal

            $('#confirmActionBtn').off('click').on('click', function() {
                // Send AJAX request to delete the attachment
                $.ajax({
                    type: 'DELETE',
                    url: "{{ route('management.delete.photo', '') }}/" + attachmentId,
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Remove the attachment from the DOM
                            $('.attachment-item[data-id="' + attachmentId + '"]').remove();
                            $('#confirmActionBtn').off('click'); // Hide the modal
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });

        // Close the modal if the cancel button is clicked
        $('#confirmationModal').on('hide.bs.modal', function() {
            $('#confirmActionBtn').off('click'); // Unbind the click event handler
        });
    });
</script>

@endsection
