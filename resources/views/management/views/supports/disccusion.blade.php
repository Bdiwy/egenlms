@php
    use App\Models\User;
    use App\Models\Role;
    $domain = request()->getHttpHost();
    $user = Role::find(Auth::user()->id); // Assuming you are getting the currently authenticated user
    $prfix = substr(system_details()->company_name, 0, 3);
@endphp
@extends('management.layouts.app')
@section('content')
    <div class="col-12">
        <div class="card mt-4">
            <div class="card-body">
                <form action="{{ route('management.discussion_store',$id) }}" method="post">
                    @csrf
                    <div class="row">
                        {{-- <input type="hidden" name="support_id" value="{{ $id }}" class="form-control"> --}}
                        <input type="hidden" name="domin" value="{{ $domain }}" class="form-control">
                        <!-- Hidden input for 'role' -->
                        <input type="hidden" name="role" value="{{ $user->display_name }}" class="form-control">
                        <div class="col-12 mt-3">
                            <label for="description">Message</label>
                            <textarea id="description" placeholder="message" class="form-control" name="message" cols="50" rows="10"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-label-primary" style="margin-top: 10px;">Send</button>
                </form>
            </div>
        </div>
    </div>
@endsection
