@php
    use App\Models\User;
    use App\Models\Role;
    $domain = request()->getHttpHost();
    $id = Auth::user()->id;
    $user = Role::find($id); // Assuming you are getting the currently authenticated user
    $prfix = substr(system_details()->company_name, 0, 3);
    $serialNumber__course = '#' . $prfix . random_int(100000, 999999);
@endphp
@permission('add-members')

    @extends('management.layouts.app')
    @section('content')
        <div class="col-12">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    <form action="{{route('management.supports.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <label for="serial">Serial</label>
                                <input type="text" name="serial" value="{{  $serialNumber__course }}" class="form-control" readonly>
                            </div>

                                <input type="hidden" name="domin" value="{{ $domain }}" class="form-control">
                                <!-- Hidden input for 'role' -->
                                <input type="hidden" name="role" value="{{ $user->display_name }}" class="form-control">

                            <div class="col-12 mt-3">
                                <label for="subject">Subject</label>
                                <!-- Input field for 'subject' -->
                                <input type="text" name="subject" class="form-control" placeholder="Subject">
                            </div>

                            <div class="col-12 mt-3">
                                <label for="descreption">Description</label>
                                <!-- Input field for 'descreption' -->
                                <input type="text" name="descreption" id="descreption" class="form-control"
                                    placeholder="Description">
                            </div>
                            <div class="col-12 mt-3">
                                <label for="attachement">Attachment</label>
                                <input type="file" name="attachment[]" id="attachment" class="form-control" accept=".pdf, .doc, .docx, .txt, image/*" multiple>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-label-primary" style="margin-top: 10px;">Send</button>
                    </form>
                </div>
            </div>
        </div>
    @endsection

@endpermission

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {

        var form = document.querySelector('.create');

        form.addEventListener('submit', function(event) {
            event.preventDefault();


            var formData = new FormData(form);


            fetch('http://127.0.0.1:8000/api/form_req', {
                    method: 'POST',
                    body: formData
                })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(function(data) {

                    console.log(data);

                })
                .catch(function(error) {

                    console.error('There was a problem with the request:', error);
                });
        });
    });
</script> --}}
