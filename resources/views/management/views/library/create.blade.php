@extends('management.layouts.app')
@php
$counter = 1;

@endphp

@section('content')
{{-- <div class="card mb-4">
    <div class="card-header">
        <h6>New Book</h6>
    </div>
    <div class="crad-body mb-4">
        <div class="row">

            <div class="col-md-6">
                <label>Title:</label>
                <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                <label>Upload:</label>
                <div class="input-group">
                    <input type="file" class="form-control" id="inputGroupFile02">
                  </div>
            </div>

            <div class="col-md-6">
                <label>Category</label>
                <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                <label>Description:</label>
                <textarea class="form-control " id="exampleFormControlTextarea1"></textarea>

            </div>
        </div>
        <button type="button" class="btn btn-primary">Submit</button>

    </div>
</div> --}}


<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="add_book">
    Launch demo modal
  </button>
  
  <!-- Modal -->
  <div class="modal fade" id="add_book" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Add Book</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        {{Form::open()}}
        <div class="modal-body">
            <div class="row">

                <div class="col-md-6">
                    <label>Title:</label>
                    <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                    <label>Upload:</label>
                    <div class="input-group">
                        <input type="file" class="form-control" id="inputGroupFile02">
                      </div>
                </div>
    
                <div class="col-md-6">
                    <label>Category</label>
                    <input type="text" class="form-control mb-3" id="defaultFormControlInput">
                    <label>Description:</label>
                    <textarea class="form-control " id="exampleFormControlTextarea1"></textarea>
    
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
        {{Form::close()}}
      </div>
    </div>
  </div>

@endsection

@section('scripts')
<script src="{{ asset('storage/assets/js/sweetalert.js') }}"></script>
<script>
    // Assuming you have a jQuery library included
    $(document).ready(function() {
        $('add_book').on('click', function() {
            $('.modal').show();
        });
    });
</script>

@endsection