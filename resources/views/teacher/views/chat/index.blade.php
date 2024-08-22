@extends('teacher.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-chat.css') }}" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.1.1/socket.io.js"></script>
<style>
        body {
        /* background-color: #6610f2; */
        margin: 0;
        padding: 0;
    }

    .containerr {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 70vh;
        margin: 10;
        padding: 100;
    }

    .block-or-none {
        display: block
    }

    .x {
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: center;
        max-width: 60%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .chat-icon {
        font-size: 48px;
        color: #007bff;
        margin-bottom: 20px;
    }

    .chat-messages-list {
    max-height: 100%;
    overflow-y: auto;
    box-sizing: border-box;
    }

     .chat-messages-list::-webkit-scrollbar {
        width: 8px;
    }

    .chat-messages-list::-webkit-scrollbar-track {
        background: #f0f0f0; 
    }

    .chat-messages-list::-webkit-scrollbar-thumb {
        background-color: #007bff; 
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    .chat-messages-list::-webkit-scrollbar-thumb:hover {
        background-color: #0056b3; /* Darker color on hover */
    }

    .form-select {
        scrollbar-width: thin; 
        scrollbar-color: rgba(105, 108, 255, 0.834) #f0f0f0;
    }

    .form-select::-webkit-scrollbar {
        width: 5px;
    }

    .form-select::-webkit-scrollbar-track {
        background: #f0f0f0;
    }

    .form-select::-webkit-scrollbar-thumb {
        background-color: #007bff; 
        border-radius: 3px;
        transition: background-color 0.3s; 
    }

    .form-select::-webkit-scrollbar-thumb:hover {
        background-color: #0056b3; 
    }


    .file-info {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.file-info a {
    margin-right: 10px;
}

.file-details {
    display: flex;
    flex-direction: column;
}

.file-info-line {
    margin: 0;
}

.file-type, .file-name, .file-size {
    margin: 0;
    font-size: 14px;
    color: #555; /* Adjust the color as needed */
}

    h1,
    p {
        margin-bottom: 20px;
    }
    .user-badge {
    display: inline-block;
    padding: 0.4em 0.5em;
    font-size: 0.65em;
    font-weight: 600;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25rem;
    margin-left: auto; /* Push the badge to the end of the row */
    }
    
    .badge-owner {
        background-color: #b5bb00; /* Secondary color */
    }
    .badge-admin {
        background-color: #a0a0a0; /* Secondary color */
    }
    
    .badge-management {
        background-color: #6c757d; /* Secondary color */
    }
    
    .badge-teacher {
        background-color: #007bff; /* Primary color */
    }
    
    .badge-student {
        background-color: #17a2b8; /* Info color */
    }
    
    .chat-member-row {
        display: flex;
        align-items: center;
        justify-content: space-between; /* Ensure space between name and badge */
        /* padding: 1px 0; */
    }
    
    .user-photo {
        width: 35px;
        height: 35px;
        margin-right: 10px;
        border-radius: 50%;
    }
    
    .messagebodyfordelete {
    word-wrap: break-word; /* Ensure words break if they exceed container width */
    max-width: 300px; /* Adjust as per your layout */
}

</style>
@endsection

@section('content')
<!-- Content -->

<div class="col-12">
    <div class="app-chat overflow-hidden card">
        <div class="row g-0">
            <!-- Sidebar Left -->
            <div class="col app-chat-sidebar-left app-sidebar overflow-hidden" id="app-chat-sidebar-left">
                <div
                    class="chat-sidebar-left-user sidebar-header d-flex flex-column justify-content-center align-items-center flex-wrap p-4 mt-2">
                    <div class="avatar avatar-xl avatar-online">
                        <img src="{{ Auth::guard('teacher')->user()->image }}" />
                    </div>
                    <h5 class="mt-3 mb-1">{{ Auth::guard('teacher')->user()->name }}</h5>
                    <small class="text-muted">{{ Auth::guard('teacher')->user()->name }}</small>
                    <i class="bx bx-x bx-sm cursor-pointer close-sidebar me-1 fs-4" data-bs-toggle="sidebar"
                        data-overlay data-target="#app-chat-sidebar-left"></i>
                </div>
                <div class="sidebar-body px-4 pb-4">
                    <div class="my-4">
                        <span class="text-muted text-uppercase">Settings</span>
                        <ul class="list-unstyled d-grid gap-2 mt-2">
                            <li class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bx bx-check-circle me-1"></i>
                                    <span class="align-middle">Two-step Verification</span>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="twoStepVerification" />
                                </div>
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bx bx-bell me-1"></i>
                                    <span class="align-middle">Notification</span>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="switchNotification" checked />
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Sidebar Left-->

            <!-- Chat & Contacts -->
            <div class="col app-chat-contacts app-sidebar flex-grow-0 overflow-hidden border-end"
                id="app-chat-contacts">
                {{-- navbar for contacts  --}}
                <div class="sidebar-header pt-3 px-3 mx-1">
                    <div class="d-flex align-items-center me-3 me-lg-0">
                        <div class="flex-shrink-0 avatar avatar-online me-2" data-bs-toggle="sidebar"
                            data-overlay="app-overlay-ex" data-target="#app-chat-sidebar-left">
                            <img class="user-avatar rounded-circle cursor-pointer" src="{{Auth::guard('teacher')->user()->image}}"
                                alt="Avatar" />
                        </div>

                        {{-- end of creating group --}}
                        <div class="flex-grow-1 input-group input-group-merge rounded-pill ms-1">
                            <span class="input-group-text" id="basic-addon-search31"><i
                                    class="bx bx-search fs-4"></i></span>
                            <input type="text" class="form-control chat-search-input" placeholder="Search..."
                                aria-label="Search..." aria-describedby="basic-addon-search31" />
                        </div>
                    </div>
                    <i class="bx bx-x cursor-pointer position-absolute top-0 end-0 mt-2 me-1 fs-4 d-lg-none d-block"
                        data-overlay data-bs-toggle="sidebar" data-target="#app-chat-contacts"></i>
                </div>
                {{-- end of navbar for contacts  --}}

                <hr class="container-m-nx mt-3 mb-0" />

                {{-- sidebar for groubs --}}
                <div class="sidebar-body">
                    <!-- Chat contacts header -->
                    <ul class="list-unstyled chat-contact-list pt-1" id="chat-list">
                        <li class="chat-contact-list-item chat-contact-list-item-title">
                            <h5 class="text-primary mb-0">Chats</h5>
                        </li>
                        {{-- @dd($chatData) --}}
                        @if ($chatData === [])
                        <class="list-unstyled chat-contact-list pt-1" id="chat-list" style="text-align: center;">

                            <li class="list-item chat-list-item-0">
                                <h6 class="text-muted mb-0">No Chats Found</h6>
                            </li>
                    </ul>
                    @endif

                    {{-- chats --}}
                    {{-- @dd($chatData) --}}
                    @foreach (collect($chatData)->sortByDesc(function($item) {
                        return optional($item['lastMessage'])->created_at;
                    }) as $item)
                    <a class="d-flex align-items-center" onclick="  loadGroupMessages({{ $item['chat']->id }}) ; ">

                        <li class="chat-contact-list-item">
                            
                            <div class="flex-shrink-0 avatar avatar-online">
                                <img src="{{ asset($item['chat']->image) }}" alt="Avatar" class="rounded-circle" />
                            </div>
                            <div class="chat-contact-info flex-grow-1 ms-3">
                                <h6 class="chat-contact-name text-truncate m-0">{{ $item['chat']->name }}</h6>
                                <p class="chat-contact-status text-truncate mb-0 text-muted " id="gr-{{ $item['chat']->id }}">
                                    {{ $item['lastMessage']->content['body'] ?? null }}
                                </p>
                            </div>
                            <div class="ms-auto">
                                @php
                            $totalUnreadMessagesCount = '';
                            foreach ($unreadChatsMesages[$item['chat']->id] as $chatMessages) {
                                if($chatMessages->user_id != Auth::guard('teacher')->user()->id) 
                                {$totalUnreadMessagesCount ++;}
                            }
                            @endphp
                            <div class="ms-auto" group-seen-id="{{ $item['chat']->id }}">

                                @if ($unreadChatsMesages[$item['chat']->id]->count() == 0)
                                {{-- <span class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20" style="display: none;"></span> --}}
                            @else
                            <span
                            class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20 chat-button seen">{{ $totalUnreadMessagesCount }}</span>
                        </div>
                            @endif

                            <small class="text-muted mb-auto">
                            </small>
                    </a>
                    </li>
                    @endforeach
                    </ul>
                    <!-- /Chat  -->
                    <!-- end of Chat contacts header -->

                </div>
                {{-- end of sidebar for groubs --}}

            </div>
            <!-- /end of Chat contacts -->
            {{-- message-sound --}}
            
            <audio id="messageSound" src="/message-pop.mp3" preload="auto"></audio>
            
            {{-- end message-sound --}}
            
            {{-- chat partison --}}

            <div class="col app-chat-history">

                <div class="chat-history-wrapper">
                    {{-- Navebar for groub --}}

                    <div class="containerr block-or-none" id="welcomMsg" style="display: block">
                        <div class="card x">
                            <h1>Welcome to Our Chat Application</h1>
                            <div class="chat-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <p>Start a conversation by selecting a chat</p>
                        </div>
                    </div>

                    <div class="chat-history-header border-bottom " style="display: none">

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex overflow-hidden align-items-center">

                                <i class="bx bx-menu bx-sm cursor-pointer d-lg-none d-block me-2"
                                    data-bs-toggle="sidebar" data-overlay data-target="#app-chat-contacts"></i>
                                <div class="flex-shrink-0 avatar">
                                    <img src="" alt="Avatar" class="rounded-circle image" data-bs-toggle="sidebar"
                                        data-overlay data-target="#app-chat-sidebar-right" />
                                </div>

                                <div class="chat-contact-info flex-grow-1 ms-3">
                                    <h6 class="m-0 groupName" id="groupName"></h6>
                                    <small class="user-status text-muted bio"></small>
                                </div>
                            </div>

                            {{-- Nave bar for chat call vedio and call voice and search  --}}
                            <div class="d-flex align-items-center">
                                {{-- <i class="bx bx-phone-call cursor-pointer d-sm-block d-none me-3 fs-4"></i>
                                <i class="bx bx-video cursor-pointer d-sm-block d-none me-3 fs-4"></i> --}}
                                <div class="flex-grow-1 input-group input-group-merge rounded-pill ms-1">
                                    <span class="input-group-text" id="basic-addon-search31"><i
                                            class="bx bx-search fs-4"></i></span>
                                            <input type="hidden" value="" id="chat_id_forsearch">
                                    <input type="text" class="form-control chat-search-input" id="searchInput" placeholder="Search..."
                                        aria-label="Search..." aria-describedby="basic-addon-search31" />
                                </div>
                            </div>

                        </div>

                    </div>
                    {{-- end of Navebar for groub --}}

                    <!-- Chat History -->
                    <div class="chat-history-body">

                        <!-- messages -->
                        <ul class="list-unstyled chat-history mb-0 chat-messages-list chatidforrealtime" id="chatidforrealtime">
                            <!-- Owner Messages -->

                        </ul>


                        <!-- end of messages -->

                    </div>

                    <!-- /end of Chat History -->

                    <!-- Chat message form -->
                    {{-- <div class="chat-history-footer"> --}}
                    <div class="chat-history-footer" style="display: none">
                        <form method="POST" action="{{ route('teacher.sendMessage') }}" id="sendMessageForm"
                        class="form-send-message d-flex justify-content-between align-items-center"
                        onsubmit="return false;" enctype="multipart/form-data">
                        @csrf
                        <input class="form-control message-input border-0 me-3 shadow-none" name="body"
                                placeholder="Type your message here..." />
                            <input type="hidden" value="" name="chat_id" id="chat_id">
                            <div class="message-actions d-flex align-items-center">
                                {{-- <i class="speech-to-text bx bx-microphone bx-sm cursor-pointer"></i> --}}
                                {{-- <i class="emoji-picker-button fas fa-microphone cursor-pointer"></i> --}}
                                <label for="attach-doc" class="form-label mb-0">
                                    <a href="#" id="chat_id" data-bs-toggle="modal"
                                            data-bs-target="#sendfile" data-chat-id="123">
                                            <i class="bx bx-paperclip bx-sm cursor-pointer mx-3"></i>
                                        </a>
                                </label>
                                <button  class="btn btn-primary d-flex send-msg-btn" id="sendMessageBtn">
                                    <i class="bx bx-paper-plane me-md-1 me-0"></i>
                                    <span class="align-middle d-md-inline-block d-none">Send</span>
                                </button>
                        </div>
                    </form>
                    </div>
                    {{-- </div> --}}
                </div>
            </div>


{{-- end of chat partison --}}
<div class="modal fade" id="sendfile" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
aria-labelledby="sendfileLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="sendfileLabel">Send File</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p>Select the file you want to send:</p>
            <form method="POST" id="sendFileForm" action="{{ route('teacher.sendMessage') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <input class="form-control" type="file" id="attach-doc" name="path" accept="image/jpeg, image/png, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document, application/pdf, application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" 
                    onchange="previewFile()"  required />
                    <br>
                    <img src="#" alt="Preview" id="previewImage" style="display:none; max-width: 100%; height: auto;" />
                    <input type="hidden" value="" name="chat_id" id="chat_id_forsendfile">
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" id="sendFileBtn" data-bs-dismiss="modal" class="btn btn-primary">Send</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


            <div class="modal fade" id="deletemessage" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="deletemessage" aria-hidden="true">
                <div class="modal-dialog">
                <div class="modal-content">
                    <div class="swal2-icon swal2-question swal2-icon-show" style="display: flex;"><div class="swal2-icon-content">?</div></div>                        <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deletemessage" >Are you sure you want to <strong>Delete it</strong> ?</h1>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('teacher.deleteMessage')}}" method="post" id="deletemessageForm">
                            @method('Delete')
                            @csrf
                            <input type="hidden" value="" name="message_id" id="message_id">
                            <input type="hidden" value="" name="message_value" id="message_value">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary deleteforSt&Te" data-bs-dismiss="modal" >Ok!</button>
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Nope, cancel
                                    it</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

            <div class="modal fade" id="deletemessageN2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="deletemessageN2" aria-hidden="true">
                <div class="modal-dialog">
                <div class="modal-content">
                <div class="swal2-icon swal2-question swal2-icon-show" style="display: flex;"><div class="swal2-icon-content">?</div></div>                        <div class="modal-header">
                    <h1 class="modal-title fs-5" id="deletemessageN2" >Are you sure you want to <strong>Delete it</strong> ?</h1>
                </div>
                <div class="modal-body">
                    <form action="{{route('teacher.deleteMessage')}}" method="post" id="deletemessageFormRealtime">
                        @method('Delete')
                        @csrf
                        <input type="hidden" value="" name="message_id" id="message_idN2">
                        <input type="hidden" value="hero" name="message_value" id="message_valueN2">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary" data-bs-dismiss="modal" >Ok!</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Nope, cancel
                                it</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>


            
            <!-- Sidebar Right -->
            <div class="col app-chat-sidebar-right app-sidebar overflow-hidden" id="app-chat-sidebar-right">
                <div
                    class="sidebar-header d-flex flex-column justify-content-center align-items-center flex-wrap p-4 mt-2">
                    <div class="avatar avatar-xl avatar-online">
                        <img src="" alt="Avatar" class="rounded-circle image" />
                    </div>
                    <h6 class="mt-3 mb-1 groupName"></h6>
                    <small class="text-muted bio"></small>
                    <i class="bx bx-x bx-sm cursor-pointer close-sidebar me-1 fs-4 d-block image"
                        data-bs-toggle="sidebar" data-overlay data-target="#app-chat-sidebar-right"></i>
                </div>
                <div class="sidebar-body px-4 pb-4">
                    
                    <div class="sidebar-body px-4 pb-4">
                        <div class="my-3">
                            <span class="text-muted text-uppercase">About</span>
                            <p class="mb-0 mt-2 bio">
    
                            </p>
                        </div>
    
                        <span class="text-muted text-uppercase">Chat Members</span>
                        <div class="my-4 chat-members">
                        </div>
                        
                    </div>
                </div>
            </div>
            <!-- /Sidebar Right -->

            <div class="app-overlay"></div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection

@section('scripts')
{{-- <script src="https://kit.fontawesome.com/a076d05399.js"></script> --}}
<script src="http://localhost:5000/client.js"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
<!-- Page JS -->
<script src="{{ asset('storage/assets/js/app-chat.js') }}"></script>

@php
$currentUserId = Auth::guard('teacher')->user()->id;
$timezone =Auth::guard('teacher')->user()->timezone; 
@endphp
<script>
    function handleCustomScrolling(element) {
     element.addEventListener('wheel', function(event) {
       event.preventDefault();
       this.scrollTop += event.deltaY;
     }, { passive: false });
   }

   const chatMessagesList = document.querySelector('.chat-messages-list');
   const formSelect = document.querySelector('.form-select');

   if (chatMessagesList) {
     handleCustomScrolling(chatMessagesList);
   }

   if (formSelect) {
     handleCustomScrolling(formSelect);
   }
</script>
<script>
    var appUrl = "{{ env('APP_URL') }}";
    var _token = @json(csrf_token());
    var newMessagefromdb = null;
    var RealTimeResponse = null ;
    var filemeessage = null ;
    var currentGroup = null ;
    var user_type = 1 ;
    var currentUserId = "{{ $currentUserId }}";    
    var timezone = "{{ $timezone }}";
function formatDate(date, timezone) {
    if (timezone) {
        var options = {
            timeZone: timezone,
            weekday: 'short',
            hour: 'numeric',
            minute: 'numeric',
            hour12: true
        };
        var dateTimeFormat = new Intl.DateTimeFormat('en-US', options);
        var parts = dateTimeFormat.formatToParts(date);
        var day = parts.find(part => part.type === 'weekday').value;
        var hour = parts.find(part => part.type === 'hour').value;
        var minutes = parts.find(part => part.type === 'minute').value;
        var period = parts.find(part => part.type === 'dayPeriod').value;
        minutes = ('0' + minutes).slice(-2);
        return day + ' ' + hour + ':' + minutes + ' ' + period;
    } else {
        var daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        var day = daysOfWeek[date.getDay()];
        var hour = date.getHours() % 12 || 12;
        var period = date.getHours() >= 12 ? 'PM' : 'AM';
        var minutes = ('0' + date.getMinutes()).slice(-2);
        return day + ' ' + hour + ':' + minutes + ' ' + period;
    }
}
    
    function loadGroupMessages(chatId) {
        currentGroup = chatId ;
        $('div[group-seen-id="' + chatId + '"]').empty();
        const chatHistory = document.getElementsByClassName('chatidforrealtime');
        chatHistory.id=chatId;
        $('#chat_id').val(chatId);
        $('#chat_id_forsendfile').val(chatId);
        
        $.ajax({
            url: 'loadGroupMessages/' + chatId,
            type: 'GET',
            success: function(response) {
                RealTimeResponse = response ;
                $('.chat-messages-list').empty();
                $('#chat_id').val(chatId);
                $('#chat_id_forsearch').val(chatId);

                for (var i = 0; i < response.Chat_messages.length; i++) {
                    var createdAtDate = new Date(response.Chat_messages[i].created_at);
                    var daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                    var formattedDay = daysOfWeek[createdAtDate.getDay()];
                    var formattedHour = createdAtDate.getHours() % 12 || 12;
                    var period = createdAtDate.getHours() >= 12 ? 'PM' : 'AM';
                    var formattedTime_old = formattedDay + ' ' + formattedHour + ':' +
                        ('0' + createdAtDate.getMinutes()).slice(-2) + ' ' + period;
                    var formattedTime =formatDate(createdAtDate, timezone);
                    var message = response.Chat_messages[i];
                    var isCurrentUserMessage = message.user_id == currentUserId && message.member_id == response.memberid;
                    var messageClass = isCurrentUserMessage ? 'chat-message-right' : 'chat-message-left';
                    var hasFile = message.content.body.includes('.doc') || 
                    message.content.body.includes('.docx') || 
                    message.content.body.includes('.xls') || 
                    message.content.body.includes('.xlsx') || 
                    message.content.body.includes('.pdf') ||
                    (message.content.type === 'Word') ||
                    (message.content.type === 'Excel') ||
                    (message.content.type === 'PDF');
                    var hasImage = message.content.body.includes('.jpg') || message.content.body.includes('.png') || message.content.body.includes('.jpeg');
                    var imagePath = hasImage ? '/storage/' : '';
                    var imageFilename = message.content.path;
                    var fielFilename = message.content.path;
                        var dropdown= `<div class="dropdown">
                                    <button class="btn p-0" type="button" id="chat-header-actions"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded fs-4"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-start" aria-labelledby="chat-header-actions">
                                        <a href="javascript:void(0)"  style="color:red; text-align:center;" data-bs-toggle="modal" data-bs-target="#deletemessageN2" onclick="deleteMessage('${message.tempid}' , '${message.content.body}')"> <i class="bx bx-trash-alt"></i>Delete </a>
                                    </div>
                                </div>`;


                                for (let i = 0; i < response.chatmembers.length; i++) {
                
                                let id = response.chatmembers[i].id;
                

                                var messageHtml = `
                                <li class="chat-message ${messageClass}" >
                                    <div class="d-flex overflow-hidden">
                                        ${!isCurrentUserMessage ? `
                                        <div class="user-avatar flex-shrink-0 ms-3">
                                            <div class="avatar avatar-sm" style="margin-top: 1px;">
                                                    <img src="${message.image}" alt="${message.name}" class="rounded-circle" style="margin-left:10px;" />
                                            </div>
                                        </div>` : ''}
                                        ${isCurrentUserMessage ? dropdown : ''}
                                        <div class="chat-message-wrapper flex-grow-1">
                                            <div class="chat-message-text ${message.tempid}" id="${message.tempid}" style="${isCurrentUserMessage ? 'margin-right:20px' : 'margin-left:20px'} ;" >
                                                <div class="chat-sender-name text-muted mb-1" style="cursor: pointer;">${!isCurrentUserMessage ? message.name : ''}</div>
                                                ${hasImage ? `
                                                    <div>
                                                        <a  href="${imagePath}${imageFilename}" target="_blank" style="color:red;">
                                                            ${message.deleted_at == null ? ` <a  href="${imagePath}${imageFilename}" target="_blank" style="color:red;">`+
                                                                `<img id="hero" src="${imagePath}${imageFilename}" alt="Image" style="width: 325px ; height: 225px;" />`:`<a  href="#">`+`<span style="color: red;">&#x2716;<b> DELETED PHOTO</b></span> <br>`}
                                                                
                                                        </a>
                                                    </div>
                                                `: hasFile ? 
                                                    `<div style="max-width: 1024px;">
                                            <div class="file-info" ${isCurrentUserMessage ? 'style="background-color: #7096FF; border-radius: 4px;"' : 'style="background-color: #E3E3E3 ; border-radius: 4px;"'}>
                                                <a  href="/storage/${fielFilename}" target="_blank">
                                                    ${message.deleted_at == null ?`
                                                    ${message.content.type == 'Word' ? `
                                                    <img width="48" height="48" src="https://img.icons8.com/stickers/100/word.png" alt="word"/>` 
                                            : message.content.type == 'PDF' ? `
                                            <img width="48" height="48" src="https://img.icons8.com/fluency/48/pdf-2.png" alt="pdf-2"/>
                                            ` : message.content.type == 'Excel' ? `
                                            <img width="48" height="48" src="https://img.icons8.com/fluency/48/xls.png" alt="xls"/>
                                            `:''}
                                                <div class="file-details" style="padding:10px; padding-left:3px; ">
                                                <b><p class="file-info-line">
                                                    <span class="file-name" ${isCurrentUserMessage ? 'style="color:white"' : 'style="color: black ; postion:center;"'}>${message.content.body}</span>
                                                </p></b>
                                                
                                                <p class="file-info-line" style="text-align:left;">
                                                    <span class="file-type"${isCurrentUserMessage ? 'style="color: #ddd ; font-size:12px;"' : 'style="color: black ;font-size:12px;"'}><small>${message.content.type}</small></span>
                                                    <span class="file-size" ${isCurrentUserMessage ? 'style="color: #ddd ;font-size:10px;"' : 'style="color: black ; font-size:10px;"'} ><small>(${message.content.size})</small></span>
                                                </p>`:`<a  href="#">`+`<span style="color: red;">&#x2716;<b> DELETED FILE</b></span> <br>`}
                                        </a>
                                            </div>
                                            </div>
                                            
                                            
                                    </div>`  :
                                                    `<p class="mb-0 messagebodyfordelete ${isCurrentUserMessage ? 'right' : 'left'}" dir="auto">${message.deleted_at != null ? 
                                                    ' <span style="color: red;">&#x2716; this message was deleted</span> <br> ': message.content.body}</p>`}
                                                </div>
                                                <div class="text-end text-muted mt-1" style="${isCurrentUserMessage ? 'margin-right:20px' : 'margin-left:20px'} ;">
                                                ${isCurrentUserMessage ? ' <i class="bx bx-check-double text-success"></i>' : ''}
                                                <small>${formattedTime}</small>
                                            </div>
                                        </div>
                                    </div>
                                </li>`;}
                    $('.chat-messages-list').append(messageHtml);}
                $('.chat-members').empty();
                if (response && response.chatmembers && Array.isArray(response.chatmembers)) {
                    for (let i = 0; i < response.chatmembers.length; i++) {
                        let id = response.chatmembers[i].id;
                        let names = response.chatmembers[i].name !== undefined ? response.chatmembers[i].name :
                            response.chatmembers[i].first_name + ' ' + response.chatmembers[i].last_name;
                        let images = response.chatmembers[i].image;
                        let userType = response.chatmembers[i].user_type;
                        let link = '';
                        let badgeClass = '';
                        if(userType == 0 && response.chatmembers[i].name == "System Bot" ){
                        continue;
                        }else if (userType == 0 && response.Chat_members[i].is_admin == 1) {
                            link = `<span>${names}</span>`;
                            badgeClass = 'badge-owner';
                            var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                        } else if (userType == 0 && response.Chat_members[i].is_admin == 2) {
                            link = `<span>${names}</span>`;
                            badgeClass = 'badge-admin';
                            var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                        } else if (userType == 0) {
                            link = `<span>${names}</span>`;
                            badgeClass = 'badge-management';
                            var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                        
                        } else if (userType == 1) {
                            link = `<span>${names}</span>`;
                            var memberstoDelete = `<option value="${id}-1>${names}</option>`;
                        
                            badgeClass = 'badge-teacher';
                        } else if (userType == 2) {
                        link = `<span>${names}</span>`;
                        var memberstoDelete = `<option value="${id}-2">${names}</option>`;
                        badgeClass = 'badge-student';
                    }
                        var members = `
                            <ul class="list-unstyled d-grid gap-2 mt-2">
                            <li class="chat-member-row">
                                <img src="${images}" class="user-photo">
                                <div>
                                    <b>${names}</b>
                                </div>
                                <span class="user-badge ${badgeClass}">${userType == 0 && badgeClass == 'badge-owner'? 'Owner'  : userType == 0 && badgeClass == 'badge-admin'? 'Admin'  : userType == 0 ? 'Management' : userType == 1 ? 'Teacher' : 'Student'}</span>
                            </li>
                        </ul>`;
                    $('.chat-members').append(members);
                }
            }
    
    
                var chatMessagesList = document.querySelector('.chat-messages-list');
                chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                $('.image').attr('src', "{{ asset('/') }}" + response.Chat_details.image);
                $('.groupName').html(response.Chat_details.name);
                $('.bio').html(response.Chat_details.bio);
                $('.chatId').html(chatId);
                document.querySelector('.chat-history-header').style.display = 'block';
                document.querySelector('.chat-history-footer').style.display = 'block';
                document.querySelector('.block-or-none').style.display = 'none';
            },
            error: function(error) {
                console.log(error);
            }
        });
    }
    $(document).ready(function() {
        $("#sendMessageBtn").on("click", function() {
            var formData = new FormData($("#sendMessageForm")[0]);
            formData.append('tempid',tempid);
            event.preventDefault(); 
            $.ajax({
                type: "POST",
                url: "{{ route('teacher.sendMessage') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    newMessagefromdb = response;
                    var chatMessagesList = document.querySelector('.chat-messages-list');
                    chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                    // $('.last-message').html(response.content.body);
                    // loadGroupMessages(25);
                    $("#sendMessageForm")[0].reset();
                    
                },
                error: function(error) {
                    console.error(error);
                    console.log(response.chatMessage);

                
                }
            });
        });
    });


    function previewFile() {
    var preview = document.getElementById('previewImage');
    var fileInput = document.getElementById('attach-doc');
    var file = fileInput.files[0];
    var reader = new FileReader();
    
    
    reader.onloadend = function() {
        if (file.type.startsWith('image/')) {
            preview.src = reader.result;
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    };

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}


$(document).ready(function() {
        $("#deletemessageForm").on("submit", function(event) {
            event.preventDefault();
            var formData = new FormData($(this)[0]);        
            $.ajax({
                url: "{{ route('teacher.deleteMessage') }}",
                type: 'post', 
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Handle success response
                },
                error: function(error) {
                    // Handle error response
                    console.log(error);
                }
            });
        }); 
    });



    $(document).ready(function() {
        $("#deletemessageFormRealtime").on("submit", function(event) {
            event.preventDefault();
            var formData = new FormData($(this)[0]);        
            $.ajax({
                url: "{{ route('teacher.deleteMessage') }}",
                type: 'post', 
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Handle success response
                },
                error: function(error) {
                    // Handle error response
                    console.log(error);
                }
            });
        }); 
    });

function deleteMessage(messageId, messagevalue) {
    // console.log(messageId);
    resetMessageFields();
    $('#message_valueN2').val(messagevalue);
    $('#message_idN2').val(messageId); 
}
function resetMessageFields() {
    $('#message_valueN2').val('');
    $('#message_idN2').val(''); 
}
            
            function searchMessages() {
            var query = document.getElementById('searchInput').value.toLowerCase();
            var messages = document.getElementsByClassName('chat-message');
            for (var i = 0; i < messages.length; i++) {
                var messageText = messages[i].innerText.toLowerCase();
                if (query === '') { 
                    messages[i].style.display = 'block';
                    var chatMessagesList = document.querySelector('.chat-messages-list');
                    chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                    var inputValue = document.getElementById('chat_id_forsearch').value;
                    loadGroupMessages(inputValue); 
                } else if (messageText.includes(query)) {
                    messages[i].style.display = 'block';
                    var chatMessagesList = document.querySelector('.chat-messages-list');
                    chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                } else {
                    messages[i].style.display = 'none';
                }
    }
}

document.getElementById('searchInput').addEventListener('input', searchMessages);



$(document).ready(function() {
    $("#sendFileBtn").on("click", function(event) {
        var formData = new FormData($("#sendFileForm")[0]); 
        formData.append('tempid',tempid);
        event.preventDefault();        
        $.ajax({
            type: "POST",
            url: "{{ route('teacher.sendMessage') }}",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                filemeessage = response;
                var chatMessagesList = document.querySelector('.chat-messages-list');
                chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                $("#sendFileForm")[0].reset();
                $("#previewImage").hide();
                $("#previewImage").attr('src', 'null').hide();
            },
            error: function(error) {
                console.error("AJAX Error:", error); 
            }
        });
    });
});

</script>
@endsection
