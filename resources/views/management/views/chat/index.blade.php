@permission('chat')
@extends('management.layouts.app')

@section('styles')
<!-- Page CSS -->
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-chat.css') }}" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.1.1/socket.io.js"></script>
<style>
    /* Reset default body margins and padding */
body {
    margin: 0;
    padding: 0;
}

/* Center align the container */
.containerr {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 70vh;
    margin: 10px; /* Added px for clarity */
    padding: 100px; /* Added px for clarity */
}

/* Default display block for the element */
.block-or-none {
    display: block;
}

/* Styling for the main block */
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

/* Chat icon styling */
.chat-icon {
    font-size: 48px;
    color: #007bff;
    margin-bottom: 20px;
}

/* Styling for the chat messages list */
.chat-messages-list {
    max-height: 100%;
    overflow-y: auto;
    box-sizing: border-box;
}

    .chat-messages-list::-webkit-scrollbar {
        width: 8px;
    }
    
    .chat-messages-list::-webkit-scrollbar-track {
        background: #58667615;
    }
    
    .chat-messages-list::-webkit-scrollbar-thumb {
        background-color: #696cff; 
        border-radius: 4px;
    }
    
    .chat-messages-list::-webkit-scrollbar-thumb:hover {
        background-color: #6264ed;
}

/* File info section styling */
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
    color: #555;
}

/* Heading and paragraph styling */
h1, p { 
    margin-bottom: 20px;
}

/* Remove option button styling */
.remove-option-btn {
    background-color: transparent;
    border: none;
    color: #666;
    cursor: pointer;
    font-size: 12px;
    position: absolute;
    top: 8px;
    right: -10px;
    padding: 0;
}

/* Custom scrollbar styles for .form-select */
.form-select {
    scrollbar-width: thin;
    scrollbar-color: #ccc #f4f4f4;
}

/* Hide default scrollbar for .form-select */
.form-select::-webkit-scrollbar {
    width: 5px;
    height: 5px;
}

.form-select::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 3px;
}

.form-select::-webkit-scrollbar-thumb:hover {
    background-color: #999;
}

/* User badge styling */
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

/* Badge color variations */
.badge-owner { background-color: #b5bb00; }
.badge-admin { background-color: #a0a0a0; }
.badge-management { background-color: #6c757d; }
.badge-teacher { background-color: #007bff; }
.badge-student { background-color: #17a2b8; }

/* Chat member row styling */
.chat-member-row {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Ensure space between name and badge */
}

/* User photo styling */
.user-photo {
    width: 35px;
    height: 35px;
    margin-right: 10px;
    border-radius: 50%;
}

/* Message body styling for deletion */
.messagebodyfordelete {
    word-wrap: break-word; 
    max-width: 300px; 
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
                        <img src="{{ Auth::user()->image }}" />
                    </div>
                    <h5 class="mt-3 mb-1">{{ Auth::user()->name }}</h5>
                    <small class="text-muted">{{ Auth::user()->name }}</small>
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
                            <img class="user-avatar rounded-circle cursor-pointer" src="{{ Auth::user()->image }}"
                                alt="Avatar" />
                        </div>
                        <a href="#" type="button" id="creatGroupModal" data-bs-toggle="modal"
                            data-bs-target="#exampleModal"><i class="fa-sharp fa-solid fa-plus"></i></a>
                        {{-- creating group --}}
                    <div class="modal-onboarding modal fade animate__animated" id="exampleModal" tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                            <div class="modal-content text-center">
                                <div class="modal-header border-0">
                                </div>
                                <div class="modal-body onboarding-horizontal p-0">
                                    <div class="onboarding-content mb-0">
                                        <h4 class="onboarding-title text-body">Creat Group</h4>
                                        <form action="{{ route('management.storeGroup')}}" method="POST"
                                            enctype="multipart/form-data" id="storgroup">
                                            @csrf
                                            <input type="hidden" name="admin_id" value="{{ Auth::user()->id }}">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="nameEx7" class="form-label">Group
                                                            Name</label>
                                                        <input class="form-control" type="text" name='name' />
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="nameEx7" class="form-label">Bio</label>
                                                        <input class="form-control teacher_name_input" type="text"
                                                            name='bio' tabindex="0" id="nameEx7" />
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="nameEx7" class="form-label">Image</label>
                                                        <input type="file" name="image" id="image"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 d-none">
                                                    <div class="mb-3" style="position: relative;">
                                                        <label for="selectedOptions" class="form-label">Select Multiple Options (Staff)</label>
                                                        <select class="form-select user-type-selector" id="selectedOptionsStaff" name="staff[]" multiple>
                                                            @foreach ($memberStaff as $item)
                                                            @if ($item->id != Auth::guard('web')->user()->id)
                                                            @if ($item->name != "System Bot")
                                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                            @endif
                                                            @endif
                                                            @endforeach
                                                        </select>
                                                        <button type="button" id="cancelSelectionBtn" class="remove-option-btn">&#10006;</button>
                                                    </div>
                                                </div>  
                                                <div class="col-6">
                                                    <label for="" class="form-label d-block">Select Multiple Options (Staff)</label>
                                                    <select id="selected2OptionsStaff" class="select2 form-select form-conntrol"
                                                            data-placeholder="Select Staff Members" multiple name="staff[]">
                                                        @foreach ($memberStaff as $item)
                                                        @if ($item->id != Auth::guard('web')->user()->id)
                                                        @if ($item->name != "System Bot")
                                                        <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                                        @endif
                                                        @endif
                                                        @endforeach
                                                    </select>
                                                </div>                                              
                                                <div class="col-sm-6 d-none">
                                                    <div class="mb-3" style="position: relative;">
                                                        <label for="selectedOptionsTeacher" class="form-label">Select Multiple Options (Teacher)</label>
                                                        <select class="form-select user-type-selector" id="selectedOptionsTeacher" name="teachers[]" multiple>
                                                            @foreach ($memberTeacher as $item)
                                                                <option value="{{ $item->id }}">{{ $item->first_name }} {{ $item->last_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="button" class="remove-option-btn">&#10006;</button>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <label for="" class="form-label d-block">Select Multiple Options (Teacher)</label>
                                                    <select id="selected2OptionsTeacher" class="select2 form-select form-conntrol"
                                                            data-placeholder="Select Teacher Members" multiple name="teachers[]">
                                                            @foreach ($memberTeacher as $item)
                                                            <option value="{{ $item->id }}" selected>{{ $item->first_name }} {{ $item->last_name }}</option>
                                                            @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-sm-6 d-none">
                                                    <div class="mb-3" style="position: relative;">
                                                        <label for="selectedOptionsStudent" class="form-label">Select Multiple Options (Student)</label>
                                                        <select class="form-select user-type-selector" id="selectedOptionsStudent" name="students[]" multiple>
                                                            @foreach ($memberStudent as $item)
                                                                <option value="{{ $item->id }}">{{ $item->first_name }} {{ $item->last_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="button" class="remove-option-btn">&#10006;</button>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <label for="" class="form-label d-block">Select Multiple Options (Student)</label>
                                                    <select id="selected2OptionsStudent" class="select2 form-select form-conntrol"
                                                            data-placeholder="Select Student Members" multiple name="students[]">
                                                            @foreach ($memberStudent as $item)
                                                            <option value="{{ $item->id }}" selected>{{ $item->first_name }} {{ $item->last_name }}</option>
                                                            @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-label-secondary"
                                                        data-bs-dismiss="modal">
                                                        Close
                                                    </button>
                                                    <button  type="submit" id="storgroupbtn" data-bs-dismiss="modal" class="btn btn-primary">Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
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
                <div class="sidebar-body ">
                    <!-- Chat contacts header -->
                    <ul class="list-unstyled chat-contact-list pt-1 newchat " id="chat-list">
                        <li class="chat-contact-list-item chat-contact-list-item-title">
                            <h5 class="text-primary mb-0">Chats</h5>
                            
                        </li>
                        {{-- @dd($chatData) --}}
                        @if ($chatData === [])
                        <class="list-unstyled chat-contact-list pt-1" id="chat-list" style="text-align: center;">

                            <li class="list-item chat-list-item-0 " >
                                <h6 class="text-muted mb-0 No-Chats" style='display:block;'>No Chats Found</h6>
                            </li>
                    </ul>
                    @endif

                    {{-- chats --}}
                    @foreach (collect($chatData)->sortByDesc(function ($item) {
                    return optional($item['lastMessage'])->created_at;
                    }) as $item)
                    <a class="d-flex align-items-center groups" onclick="loadGroupMessages({{ $item['chat']->id }}) ; ">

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
                            @php
                            $totalUnreadMessagesCount = '';
                            foreach ($unreadChatsMesages[$item['chat']->id] as $chatMessages) {
                                if($chatMessages->user_id != Auth::user()->id) 
                                {$totalUnreadMessagesCount ++;}
                            }
                            @endphp
                            <div class="ms-auto">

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
                                    <h6 class="m-0 groupName" id="groupName" data-bs-toggle="sidebar"
                                    data-overlay data-target="#app-chat-sidebar-right"  style="cursor:default"></h6>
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
                        <ul class="list-unstyled chat-history mb-0 chat-messages-list chatidforrealtime"  id="chatidforrealtime">
                            <!-- Owner Messages -->

                        </ul>

                    

                    </div>

                    <!-- /end of Chat History -->

                    <!-- Chat message form -->
                    {{-- <div class="chat-history-footer"> --}}
                    <div class="chat-history-footer" style="display: none">
                        <form method="POST" action="{{ route('management.sendMessage') }}" id="sendMessageForm"
                            class="form-send-message d-flex justify-content-between align-items-center"
                            enctype="multipart/form-data">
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
                    <span class="text-muted text-uppercase">Chat Members</span>
                    <div class="my-4 chat-members">
                    </div>

                    <div class="mt-4 admin-options">

                    </div>

                </div>
            </div>
            <!-- /Sidebar Right -->  
            <div class="modal fade" id="addMemberGroupmodle" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="addMemberGroupLab1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="addMemberGroupLab1">Add Member to Group</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addMemberGroup" action="{{ route('management.addmemberToGroup') }}" method="POST">
                                @csrf
                                <input type="hidden" value="" name="chat_id" id="chat_idd">
                                <div class="row">
                                    <div class="col-sm-6 d-none">
                                        <div class="mb-3 position-relative">
                                            <label for="selectedOptionsStaff" class="form-label">Select Multiple Options (Staff)</label>
                                            <select class="form-select user-type-selector" id="selectedOptionsStaff" name="staffMember[]" multiple>
                                                @foreach ($memberStaff as $item)
                                                @if ($item->id != Auth::user()->id)
                                                @if ($item->name != "System Bot")
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endif
                                                @endif
                                                @endforeach
                                            </select>
                                            <button type="button" class="remove-option-btn">&#10006;</button>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label for="" class="form-label d-block">Select Multiple Options (Staff)</label>
                                        <select id="selected2OptionsAddStaff" class="select2 form-select form-conntrol"
                                                data-placeholder="Select Staff Members" multiple name="staff[]">
                                            @foreach ($memberStaff as $item)
                                            @if ($item->id != Auth::guard('web')->user()->id)
                                            @if ($item->name != "System Bot")
                                            <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                            @endif
                                            @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6 d-none">
                                        <div class="mb-3 position-relative">
                                            <label for="selectedOptionsTeacher" class="form-label">Select Multiple Options (Teacher)</label>
                                            <select class="form-select user-type-selector" id="selectedOptionsTeacher" name="teachersMember[]" multiple>
                                                @foreach ($memberTeacher as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->first_name }} {{ $item->last_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="remove-option-btn">&#10006;</button>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label for="" class="form-label d-block">Select Multiple Options (Teacher)</label>
                                        <select id="selected2OptionsAddTeacher" class="select2 form-select form-conntrol"
                                                data-placeholder="Select Teacher Members" multiple name="teachers[]">
                                                @foreach ($memberTeacher as $item)
                                                <option value="{{ $item->id }}" selected>{{ $item->first_name }} {{ $item->last_name }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6 d-none">
                                        <div class="mb-3 position-relative">
                                            <label for="selectedOptionsStudent" class="form-label">Select Multiple Options (Student)</label>
                                            <select class="form-select user-type-selector" id="selectedOptionsStudent" name="studentsMembers[]" multiple>
                                                @foreach ($memberStudent as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->first_name }} {{ $item->last_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="remove-option-btn">&#10006;</button>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6">
                                    <label for="" class="form-label d-block">Select Multiple Options (Student)</label>
                                    <select id="selected2OptionsAddStudent" class="select2 form-select form-conntrol"
                                            data-placeholder="Select Student Members" multiple name="students[]">
                                            @foreach ($memberStudent as $item)
                                            <option value="{{ $item->id }}" selected>{{ $item->first_name }} {{ $item->last_name }}</option>
                                            @endforeach
                                    </select>
                                </div>
                                    
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" id="addMemberGroupbtn" data-bs-dismiss="modal" class="btn btn-primary">Add New Member</button>
                                </div>
                            </form>

            </div>

        </div>
    </div>            
</div>

<div class="modal fade" id="addadminGroupmodle" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
aria-labelledby="addadminGroupmodle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="addadminGroupmodle">Make Group Admin</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p>Select the member you want to make them admin:</p>
            <form action="{{route('management.make.admin')}}" method="POST">
                @csrf
                <input type="hidden" value="" name="chat_id" id="chat_iddd">
                <input type="hidden" value="" name="user_id" id="user_id">
                <select id="memberSelect" class="form-select mb-3 chat-members-make-admin" name="user_data" value="">
                </select>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary" id="confirmDelete">Ok!</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Nope, cancel
                        it</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
            
<div class="modal fade" id="editGroupDetailes" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editGroupDetailesLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editGroupDetailesLabel">Edit Group Details</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="{{ route('management.editDataGroup') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" value="" name="chat_id" id="chat_id_forEdit">
                    <div class="mb-3">
                        <label for="name" class="form-label">Group Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter group name">
                    </div>
                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea name="bio" id="bio" class="form-control" rows="3" placeholder="Enter group bio"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control" >
                        <img id="groupImagePreview" src="" alt="Group Image" style="width: -webkit-fill-available ;" class="mt-3 rounded-circle image">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

            <div class="modal fade" id="Deletechat" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="Deletechat" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="swal2-icon swal2-question swal2-icon-show" style="display: flex;"><div class="swal2-icon-content">?</div></div>                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="Deletechat" >Are you sure you want to <strong>DELETE THE CHAT</strong> ?</h1>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('management.destroychat')}}" method="POST">
                                @csrf
                                {{-- @method('DELETE') --}}
                                <input type="hidden" value="" name="chat_id" id="chat_id_destroychat">
                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary" id="confirmDelete">Ok!</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Nope, cancel
                                        it</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="leavechat" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="leavechat" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="swal2-icon swal2-question swal2-icon-show" style="display: flex;"><div class="swal2-icon-content">?</div></div>                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="leavechat" >Are you sure you want to <strong>Leave</strong> ?</h1>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('management.leave')}}" method="POST">
                                @csrf
                                {{-- @method('DELETE') --}}
                                <input type="hidden" value="" name="chat_id" id="chat_id_forLeaveing">
                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary" id="confirmDelete">Ok!</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Nope, cancel
                                        it</button>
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
                            <form action="{{route('management.deleteMessage')}}" method="post" id="deletemessageForm">
                                @method('Delete')
                                @csrf
                                <input type="hidden" value="" name="message_id" id="message_id">
                                <input type="hidden" value="hero" name="message_value" id="message_value">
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

            <div class="modal fade" id="deletemessageN2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="deletemessageN2" aria-hidden="true">
                <div class="modal-dialog">
                <div class="modal-content">
                    <div class="swal2-icon swal2-question swal2-icon-show" style="display: flex;"><div class="swal2-icon-content">?</div></div>                        <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deletemessageN2" >Are you sure you want to <strong>Delete it</strong> ?</h1>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('management.deleteMessage')}}" method="post" id="deletemessageFormRealtime">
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

            <div class="modal fade" id="deleted" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="deleted" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="swal2-icon swal2-question swal2-icon-show" style="display: flex;"><div class="swal2-icon-content">!!</div></div>                        <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deletemessage" > <strong>Already deleted</strong> !</h1>
                    </div>
                    <div class="modal-body">
                                <button type="submit" class="btn btn-primary" data-bs-dismiss="modal" >Ok!</button>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deletemember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="deletemember" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editGroupDetailesLabel">Remove Member</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Select the member you want to remove:</p>
                        <form id="remove_form" action="{{route('management.delete.member')}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" value="" name="chat_id" id="chat_id_fordeleteMember">
                            <input type="hidden" value="" name="user_id" id="user_id">
                            <select id="memberSelect" class="form-select mb-3 chat-members-delete" name="user_data" value="">
                            </select>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary" id="confirmDelete">Ok!</button>
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Nope, cancel
                                    it</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
                        <form method="POST" id="sendFileForm" action="{{ route('management.sendMessage') }}" enctype="multipart/form-data">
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
$currentUserId = Auth::user()->id;
@endphp

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script>
    $(document).ready(function() {
        $('.remove-option-btn').on('click', function() {
            $(this).siblings('select').find('option:selected').prop('selected', false);
        });
    });
    $(document).ready(function () {
            $('#selected2OptionsStaff').select2();
    });
    $(document).ready(function () {
            $('#selected2OptionsStudent').select2();
    });
    $(document).ready(function () {
            $('#selected2OptionsTeacher').select2();
    });
    $(document).ready(function () {
            $('#selected2OptionsAddStaff').select2();
    });
    $(document).ready(function () {
            $('#selected2OptionsAddStudent').select2();
    });
    $(document).ready(function () {
            $('#selected2OptionsAddTeacher').select2();
    });
</script>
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
$(document).ready(function() {
    // Use event delegation to attach the event to dynamically added elements
    $(document).on('click', '#editforgroup', function(e) {
        console.log('working');
        e.preventDefault();
        var chatId = $(this).data('chat-id');

        $.ajax({
            url: 'chats/' + chatId + '/edit',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#chat_id_forEdit').val(chatId);
                    $('#name').val(response.group.name);
                    $('#bio').val(response.group.bio);
                    $('#groupImagePreview').attr('src', response.group.image);
                    $('#editGroupDetailes').modal('show');
                } else {
                    alert('Error fetching group details.');
                }
            },
            error: function(response) {
                alert('Error fetching group details.');
            }
        });
    });

    // Handle form submission
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: '{{ route("management.editDataGroup") }}',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    $('#editGroupDetailes').modal('hide');
                    alert(response.message);

                    // Update the UI with the new details
                    var chatId = $('#chat_id_forEdit').val();
                    $('li.edit-group[data-chat-id="' + chatId + '"]').closest('.chat-item').find('.chat-contact-name').text($('#name').val());
                    $('li.edit-group[data-chat-id="' + chatId + '"]').closest('.chat-item').find('.groupName').text($('#name').val());
                    $('li.edit-group[data-chat-id="' + chatId + '"]').closest('.chat-item').find('.image').attr('src', $('#groupImagePreview').attr('src'));

                    // Optionally update bio if you display it elsewhere
                    // $('.bio-selector').text($('#bio').val());
                } else {
                    alert(response.message);
                }
            },
            error: function(response) {
                alert('Error updating group details.');
            }
        });
    });
});

</script>
<script>
    var newMessagefromdb = null;
    var RealTimeResponse = null ;
    var filemeessage = null;
    var user_type = 0 ;
    var currentUserId = "{{ $currentUserId }}";
    var timezone = null ;
    function loadGroupMessages(chatId) {
        // console.log("chatId: " + chatId);
        const chatHistory = document.getElementsByClassName('chatidforrealtime');
        chatHistory.id=chatId;
        $('#chat_id').val(chatId);
        $('#chat_id_forsendfile').val(chatId);
        $('#chat_idd').val(chatId);
        $('#chat_iddd').val(chatId);
        $('#chat_id_forEdit').val(chatId);
        $('#chat_id_forsearch').val(chatId);
        $('#chat_id_destroychat').val(chatId);
        $('#chat_id_forLeaveing').val(chatId);
        $('#chat_id_fordeleteMember').val(chatId);

        $.ajax({
            url: 'loadGroupMessages/' + chatId,
            type: 'GET',
            success: function(response) {
                RealTimeResponse = response;
                // document.querySelector('.seen').style.display='none';
                $('.chat-members-delete').empty();
                $('.chat-members-make-admin').empty();
                $('.chat-messages-list').empty();
                for (var i = 0; i < response.Chat_messages.length; i++) {
                
                var createdAtDate = new Date(response.Chat_messages[i].created_at);
                var daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                var formattedDay = daysOfWeek[createdAtDate.getDay()];
                var formattedHour = createdAtDate.getHours() % 12 || 12;
                var period = createdAtDate.getHours() >= 12 ? 'PM' : 'AM';
                var formattedTime = formattedDay + ' ' + formattedHour + ':' +
                ('0' + createdAtDate.getMinutes()).slice(-2) + ' ' + period;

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
                    <a href="javascript:void(0)"  style="color:red; text-align:center;" data-bs-toggle="modal" data-bs-target="#deletemessageN2" onclick="deleteMessage(${message.id} , '${message.content.body}')"> <i class="bx bx-trash-alt"></i>Delete </a>
                </div>
                </div>`;
                for (let i = 0; i < response.chatmembers.length; i++) {

                    let id = response.chatmembers[i].id;
                    let link = '';
                    if (message.user_type== "0") {
                        link = `<span>${message.name}</span>`;
                    } else if (message.user_type == "1") {
                        link = `<a href="/management/teachers/${message.user_id}" class="user-name">${message.name}</a>`;
                    } else if (message.user_type == "2") {
                        link = `<a href="/management/families/${message.user_id}" class="user-name">${message.name}</a>`;
                    }

                    var profileLink = '';
                    if (message.user_type == "1") {
                        profileLink = `/management/teachers/${message.user_id}`;
                    } else if (message.user_type == "2") {
                        profileLink = `/management/families/${message.user_id}`;
                    }

                    var messageHtml = `
                    <li class="chat-message ${messageClass} ${chatId}">
                        <div class="d-flex overflow-hidden">
                            ${!isCurrentUserMessage ? `
                            <div class="user-avatar flex-shrink-0 ms-3">
                                <div class="avatar avatar-sm" style="margin-top: 1px;">
                                    <a href="${profileLink}" target="_blank">
                                        <img src="${message.image}" alt="${message.name}" class="rounded-circle" style="margin-left:10px;" />
                                    </a>
                                </div>
                            </div>` : ''}
                            ${isCurrentUserMessage ? dropdown :''}
                            <div class="chat-message-wrapper flex-grow-1">
                                <div class="chat-message-text messageid" id="${message.id}" style="${isCurrentUserMessage ? 'margin-right:20px' : 'margin-left:20px'} ;" >
                                    <div class="chat-sender-name text-muted mb-1" style="cursor: pointer;">${!isCurrentUserMessage ? link : ''}</div>
                                    ${hasImage ? `
                                        <div>
                                            <a  href="${imagePath}${imageFilename}" target="_blank" style="color:red;">
                                                ${message.deleted_at == null ?
                                                    `<img id="hero" src="${imagePath}${imageFilename}" alt="Image" style="width: 325px ; height: 225px;" />`:`<span style="color: red;">&#x2716;<b> DELETED PHOTO</b></span> <br> <center><small style="color:black;">click to open</small></center>`}
                                                
                                            </a>
                                        </div>
                                    `  : hasFile ? 
                                    ` <div>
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
                                                </p>`:`<span style="color: red;">&#x2716;<b> DELETED FILE</b></span> <br> <center><small style="color:black;">click to open</small></center>`}
                                        </a>
                                            </div>
                                            </div>
                                            
                                            
                                    </div>` :
                                        `<p class="mb-0 messagebodyfordelete ${isCurrentUserMessage ? 'right' : 'left'}" dir="auto">${message.deleted_at != null ? 
                                        ' <span style="color: red;">&#x2716; this message was deleted</span> <br> ' + message.content.body : message.content.body}</p>`}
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
                let addedMemberValues = new Set();
                for (let i = 0; i < response.chatmembers.length; i++) {
                    let id = response.chatmembers[i].id;
                    let names = response.chatmembers[i].name !== undefined ? response.chatmembers[i].name :
                        response.chatmembers[i].first_name + ' ' + response.chatmembers[i].last_name;
                    let images = response.chatmembers[i].image;
                    let userType = response.chatmembers[i].user_type;
                    let link = '';
                    let badgeClass = '';
                    let memberValue = `${id}-${userType}`;
                    if(userType == 0 && response.chatmembers[i].name == "System Bot" ){
                        continue;
                    }else if (userType == 0 && response.Chat_members[i].is_admin == 1) {
                        link = `<span>${names}</span>`;
                        badgeClass = 'badge-owner';
                        // var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                    } else if (userType == 0 && response.Chat_members[i].is_admin == 2) {
                        link = `<span>${names}</span>`;
                        badgeClass = 'badge-admin';
                        var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                    } else if (userType == 0) {
                        link = `<span>${names}</span>`;
                        badgeClass = 'badge-management';
                        var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                        var memberstoAdmin = `<option value="${id}">${names}</option>`;
                        if (!addedMemberValues.has(memberValue)) {
                            $('.chat-members-make-admin').append(memberstoAdmin);
                            addedMemberValues.add(memberValue);
                        }

                    } else if (userType == 1) {
                        link = `<a href="/management/teachers/${id}" class="user-name">${names}</a>`;
                        var memberstoDelete = `<option value="${id}-1>${names}</option>`;

                        badgeClass = 'badge-teacher';
                    } else if (userType == 2) {
                        link = `<a href="/management/families/${id}" class="user-name">${names}</a>`;
                        var memberstoDelete = `<option value="${id}-2">${names}</option>`;
                        badgeClass = 'badge-student';
                    }
                
                    // var memberstoDelete = `
                    //     <option value="${id}">${names}</option>
                    // `;
                
                    // Set the user_id value into the hidden input field
                    // document.getElementById('user_id').value = id;
                
                    var members = `
                        <ul class="list-unstyled d-grid gap-2 mt-2">
                            <li class="chat-member-row">
                                <img src="${images}" class="user-photo">
                                <div>
                                    <b>${link}</b>
                                </div>
                                <span class="user-badge ${badgeClass}">${userType == 0 && badgeClass == 'badge-owner'? 'Owner'  : userType == 0 && badgeClass == 'badge-admin'? 'Admin'  : userType == 0 ? 'Management' : userType == 1 ? 'Teacher' : 'Student'}</span>
                            </li>
                        </ul>
                    `;
                    $('.chat-members').append(members);
                    $('.chat-members-delete').append(memberstoDelete);
                }


                $(document).ready(function() {
                    $('#confirmDelete').click(function() {
                        var selectedUserId = $('#memberSelect').val();
                        $('#user_id').val(selectedUserId);
                    });
                });

                var chatMessagesList = document.querySelector('.chat-messages-list');
                chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                $('.image').attr('src', "{{ asset('/') }}" + response.Chat_details.image);
                $('.groupName').html(response.Chat_details.name);
                $('.bio').html(response.Chat_details.bio);
                var bioElement = document.querySelector(".bio");
                var maxLength = 20;
                var bioText = bioElement.textContent.trim();
                if (bioText.length > maxLength) {
                    var truncatedBio = bioText.substring(0, maxLength) + " ...";
                    bioElement.textContent = truncatedBio;
                }
                $('.chatId').html(chatId);
                document.querySelector('.chat-history-header').style.display = 'block';
                document.querySelector('.chat-history-footer').style.display = 'block';
                document.querySelector('.block-or-none').style.display = 'none';
                // document.querySelector('.seen').style.display='none';
                $.ajax({
                    url: 'isadmin/' + chatId,
                    type: 'get',
                    success: function(response) {
                        $('.admin-options').empty();
                        var adminOptions = `
                        <span class="text-muted text-uppercase">Options</span>
                        <ul class="list-unstyled d-grid gap-2 mt-2">
                            <li class="text-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <span class="ms-2">Sorry, you are not a super admin in this group.</span>
                            </li>
                        </ul>`;
                    var superAdminOptions = `
                        <span class="text-muted text-uppercase">Options</span>
                        <ul class="list-unstyled d-grid gap-2 mt-2">
                            <li class="cursor-pointer d-flex align-items-center">
                                <i class="bx bx-user-plus"></i>
                                <a href="#" id="chat_id" data-bs-toggle="modal" data-bs-target="#addMemberGroupmodle" data-chat-id="123">
                                    <span class="align-middle text-success ms-2">Add Member</span>
                                </a>
                            </li>
                            <li class="cursor-pointer d-flex align-items-center">
                                <i class="fa fa-level-up"></i>
                                <a href="#" id="chat_id" data-bs-toggle="modal" data-bs-target="#addadminGroupmodle" data-chat-id="123">
                                    <span class="align-middle ms-2">Make Admin</span>
                                </a>
                            </li>
                            <li class="cursor-pointer d-flex align-items-center " id="editforgroup" data-chat-id="${response.chat_id}">
                                <i class="bx bx-edit"></i>
                                <a href="#" id="chat_id" data-bs-toggle="modal" data-bs-target="#editGroupDetailes" data-chat-id="123">
                                    <span class="align-middle ms-2">Edit Group</span>
                                </a>
                            </li>
                            <li class="cursor-pointer d-flex align-items-center">
                                <i class="bx bx-trash-alt"></i>
                                <a href="#" id="chat_id" data-bs-toggle="modal" data-bs-target="#deletemember" data-chat-id="123">
                                    <span class="align-middle text-warning ms-2">Remove Member</span>
                                </a>
                            </li>
                            <li class="cursor-pointer d-flex align-items-center">
                                <i class="fas fa-door-open"></i>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#leavechat">
                                    <span class="align-middle ms-2 text-danger leave">Leave</span>
                                </a>
                            </li>
                            <li class="cursor-pointer d-flex align-items-center">
                                <i class="fas fa-minus-circle"></i>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#Deletechat">
                                    <span class="align-middle text-danger ms-2">Delete The Chat</span>
                                </a>
                            </li>
                        </ul>`;
                    
                    if (response.isSuperAdmin) {
                        $('.admin-options').html(superAdminOptions);
                    } else {
                        $('.admin-options').html(adminOptions);
                    }
                    },
            error: function(error) {
                console.log(error);
            }
                })
            },
            complete: function() {
                messagesRetrieving = false;
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    
    function hideAndClearModal(modalSelector) {
    $(modalSelector).modal('hide');
    $(modalSelector).find('form')[0].reset(); 
    }

    $(document).ready(function() {
        $("#addMemberGroupbtn").on("click", function(e) {
        event.preventDefault(); 
        var formData = new FormData($("#addMemberGroup")[0]);
        var modal = $(this).closest('#addMemberGroupmodle');

        $.ajax({
            url: "{{ route('management.addmemberToGroup') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                hideAndClearModal('#addMemberGroupmodle');
                $('.chat-members').empty(); 
                console.log(response);
                for (let i = 0; i < response.chatmembers.length; i++) {
                    let id = response.chatmembers[i].id;
                    let names = response.chatmembers[i].name !== undefined ? response.chatmembers[i].name :
                        response.chatmembers[i].first_name + ' ' + response.chatmembers[i].last_name;
                    let images = response.chatmembers[i].image;
                    let userType = response.chatmembers[i].user_type;
                let link = '';
                if(userType == 0 && response.chatmembers[i].name == "System Bot" ){
                        continue;
                    }else if (userType == 0 && response.chatmembers[i].is_admin == 1) {
                        link = `<span>${names}</span>`;
                        badgeClass = 'badge-owner';
                        var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                    } else if (userType == 0 && response.chatmembers[i].is_admin == 2) {
                        link = `<span>${names}</span>`;
                        badgeClass = 'badge-admin';
                        var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                    } else if (userType == 0) {
                        link = `<span>${names}</span>`;
                        badgeClass = 'badge-management';
                        var memberstoDelete = `<option value="${id}-0">${names}</option>`;
                        var memberstoAdmin = `<option value="${id}">${names}</option>`;
                        // if (!addedMemberValues.has(memberValue)) {
                        //     $('.chat-members-make-admin').append(memberstoAdmin);
                        //     addedMemberValues.add(memberValue);
                        // }

                    } else if (userType == 1) {
                        link = `<a href="/management/teachers/${id}" class="user-name">${names}</a>`;
                        var memberstoDelete = `<option value="${id}-1>${names}</option>`;

                        badgeClass = 'badge-teacher';
                    } else if (userType == 2) {
                        link = `<a href="/management/families/${id}" class="user-name">${names}</a>`;
                        var memberstoDelete = `<option value="${id}-2">${names}</option>`;
                        badgeClass = 'badge-student';
                    }
                    var members = `
                        <ul class="list-unstyled d-grid gap-2 mt-2">
                            <li class="chat-member-row">
                                <img src="${images}" class="user-photo">
                                <div>
                                    <b>${link}</b>
                                </div>
                                <span class="user-badge ${badgeClass}">${userType == 0 && badgeClass == 'badge-owner'? 'Owner'  : userType == 0 && badgeClass == 'badge-admin'? 'Admin'  : userType == 0 ? 'Management' : userType == 1 ? 'Teacher' : 'Student'}</span>
                            </li>
                        </ul>
                    `;
                    console.log(response.message);
                    $('.chat-members').append(members);}
                },
            error: function(xhr, status, error) {
                // Handle error
                console.error(xhr.responseText);
            }
        });
    });
});




function active(id) {

    chatContactListItems = [].slice.call(
        document.querySelectorAll('.chat-contact-list-item:not(.chat-contact-list-item-title)')
    )
    chatContactListItems.forEach(chatContactListItem => {
    chatContactListItem.addEventListener('click', e => {
        chatContactListItems.forEach(chatContactListItem => {
        chatContactListItem.classList.remove('active');
        });
        e.currentTarget.classList.add('active');
    });
    });


};



$(document).ready(function() {
        $("#storgroupbtn").on("click", function() {
            event.preventDefault(); 
        var formData = new FormData($("#storgroup")[0]);
        var modal = $(this).closest('#exampleModal');

        $.ajax({
            url: "{{ route('management.storeGroup')}}",
            type: 'POST',
            data: formData, // Form data
            processData: false,
            contentType: false,
            success: function(response) {
            console.log(response)
                hideAndClearModal('#exampleModal'); 
                
                let Newchat= `
                <a class="d-flex align-items-center groups" onclick="  active(${response.id});  loadGroupMessages(${response.id}) ; ">
                <li class="chat-contact-list-item ${response.id}">
                            <div class="flex-shrink-0 avatar avatar-online">
                                <img src="/${response.image}" alt="Avatar" class="rounded-circle">
                            </div>
                            <div class="chat-contact-info flex-grow-1 ms-3">
                                <h6 class="chat-contact-name text-truncate m-0"> ${response.name}</h6>
                                <p class="chat-contact-status text-truncate mb-0 text-muted ">
                                    ${response.bio}
                                </p>
                            </div>
                            <div class="ms-auto">
                            </div>
                            <small class="text-muted mb-auto">
                            </small>
                    </a>
                    </li>` ;

                $('.newchat').append(Newchat);
                document.querySelector('.No-Chats').style.display='none';
            },
            error: function(xhr, status, error) {
                // Handle error
                console.error(xhr.responseText);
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
        $("#sendMessageBtn").on("click", function() {
            var formData = new FormData($("#sendMessageForm")[0]);
            event.preventDefault(); 
            $.ajax({
                type: "POST",
                url: "{{ route('management.sendMessage') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    newMessagefromdb = response;
                    var chatMessagesList = document.querySelector('.chat-messages-list');
                    chatMessagesList.scrollTop = chatMessagesList.scrollHeight;
                    $("#sendMessageForm")[0].reset();
                },
                error: function(error) {
                    console.error(error);
                }
            });
        });
    });

    
    $(document).ready(function() {
    $("#sendFileBtn").on("click", function(event) {
        event.preventDefault();
        var formData = new FormData($("#sendFileForm")[0]);        
        $.ajax({
            type: "POST",
            url: "{{ route('management.sendMessage') }}",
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

    $(document).ready(function() {
        $("#deletemessageForm").on("submit", function(event) {
            event.preventDefault();
            var formData = new FormData($(this)[0]);        
            $.ajax({
                url: "{{ route('management.deleteMessage') }}",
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
                url: "{{ route('management.deleteMessage') }}",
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



$('.leave').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Ok!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

$(document).ready(function() {
    $(document).on("submit", "#remove_form", function(e) {
        e.preventDefault(); 
        var form = $(this); 
        var formData = new FormData(form[0]); 

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#deletemember').modal('hide'); 
                } else {
                    alert('Failed to remove member');
                }
            },
            error: function(xhr, status, error) {
                alert('An error occurred');
            }
        });
    });
});



</script>
@endsection
@else
@section('content')
@include('management.components.header')
<div class="middle-content container-xxl p-0 d-flex justify-content-center">
    <div class="badge bg-label-warning mt-2 mb-2 ms-2 me-2">
        <span class="mt-2 mb-2">You Don't Have Permission To View This Page<br><br>Contact Your Owner For
            More Info</span>
    </div>
</div>
@endsection
@endpermission