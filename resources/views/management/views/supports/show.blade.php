@php
    use App\Models\User;
    use App\Models\Role;
    $domain = request()->getHttpHost();
    $persoin = User::get();
    $user = Role::find(Auth::user()->id); // Assuming you are getting the currently authenticated user
    $prfix = substr(system_details()->company_name, 0, 3);
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('title', 'Dashboard')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->
        <div class="content-backdrop fade"></div>

    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="card-title mt-2">
                        @if ($support['option'] == 0)
                            Issues
                        @else
                            Suggestion
                        @endif

                    </h5>
                </div>
                <h5> Status: {{ $support['status'] }}</h5>
            </div>
            <div class="card-body" style="font-size: 16px; line-height: 2;">
                <span style="font-weight: bold;">Serial:</span> {{ $support['serial'] }} <br>
                <span style="font-weight: bold;">Subject:</span> {{ $support['subject'] }} <br>
                <span style="font-weight: bold;">Message:</span> <span style="">{{ $support['descreption'] }}</span>
                <br>
                <span style="font-weight: bold;">Attachment:</span><hr>
                <div class="row">
                    @foreach ($support['attachments'] as $attachment)
                        <div class="col-1" style="margin-right: 10px;">
                            <img src="{{ $attachment['path'] }}" style="width: 80px; height: 80px; margin-right: 5px;"
                                alt="Attachment" onclick="openFullScreen(this)">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row overflow-hidden">
            <div class="col-12">
                <ul class="timeline timeline-center mt-5">
                    @foreach ($support['discussion'] as $discussion)
                        @if ($discussion['domin'] == $domain)
                            <li class="timeline-item timeline-item-left" style="padding-bottom: 1rem">
                                <span class="timeline-indicator timeline-indicator-primary aos-init aos-animate"
                                    data-aos="zoom-in" data-aos-delay="200">
                                    <i class="bx bx-paint"></i>
                                </span>
                                </span>
                                <div class="timeline-event card p-0" data-aos="fade-left">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        @foreach ($persoin as $pers)
                                            @if ($pers->id == $discussion['persoin_id'])
                                                <h6 class="mb-0"> {{ $pers->name }}
                                                </h6>
                                                <a href="{{ route('management.delete.message', $discussion['id']) }}"
                                                    class="btn btn-label-danger">Delete</a>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex flex-sm-row flex-column">
                                                <img src="{{ $pers->image }}" class="rounded me-3 mb-sm-0 mb-2"
                                                    alt="doughnut" height="64" width="64" />
                                                <div>
                        @endif
                    @endforeach

                    <p class="mb-2">
                        {{ $discussion['message'] }}
                    </p>
                    <div
                        style="cursor: pointer;
                                                display: inline-flex;
                                                align-items: center;
                                                justify-content: center">
                        <span>
                            {{ \Carbon\Carbon::parse($discussion['created_at'])->format('h:i') }}</span>
                    </div>
            </div>
    </div>
    <div class="timeline-event-time">
        {{ \Carbon\Carbon::parse($discussion['created_at'])->format('jS F') }}
    </div>
    </div>
    </li>
@else
    <li class="timeline-item timeline-item-right">
        <span class="timeline-indicator timeline-indicator-primary aos-init aos-animate" data-aos="zoom-in"
            data-aos-delay="200">
            <i class="bx bx-paint"></i>
        </span>
        <div class="timeline-event card p-0" data-aos="fade-left">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"> Egensolve Support Team
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-sm-row flex-column">
                    <img src="{{ asset('storage/assets/img/avatars/15.png')}}" class="rounded me-3 mb-sm-0 mb-2" alt="doughnut" height="64"
                        width="64" />
                    <div>
                        <p class="mb-2">
                            {{ $discussion['message'] }}
                        </p>
                        <div class="d-flex">
                            <div>
                                <span
                                    class="fw-medium">{{ \Carbon\Carbon::parse($discussion['created_at'])->format('h:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="timeline-event-time">
                {{ \Carbon\Carbon::parse($discussion['created_at'])->format('jS F') }}
            </div>
        </div>
    </li>
    @endif
    @endforeach
    </ul>
    </div>
    </div>
    </div>
    <!-- / Content -->
    @if ($support['status'] != 'Complete')
        <div class="col-12">
            <div class="card mt-4">
                <div class="card-body">
                    <form action="{{ route('management.discussion_store', $support['id']) }}" method="post">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="persoin_id" value="{{ Auth::user()->id }}" class="form-control">
                            <input type="hidden" name="domin" value="{{ $domain }}" class="form-control">
                            <input type="hidden" name="role" value="{{ $user->display_name }}" class="form-control">
                            <div class="col-12 mt-3">
                                <label for="description">Add New Discussion</label>
                                <textarea id="description" placeholder="message" class="form-control" name="message" cols="50" rows="5"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-label-primary" style="margin-top: 10px;">Send</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
<script>
    function openFullScreen(imageElement) {
        if (imageElement.requestFullscreen) {
            imageElement.requestFullscreen();
        } else if (imageElement.mozRequestFullScreen) {
            /* Firefox */
            imageElement.mozRequestFullScreen();
        } else if (imageElement.webkitRequestFullscreen) {
            /* Chrome, Safari and Opera */
            imageElement.webkitRequestFullscreen();
        } else if (imageElement.msRequestFullscreen) {
            /* IE/Edge */
            imageElement.msRequestFullscreen();
        }
    }
</script>

