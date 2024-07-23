{{-- Model of add queue --}}
<div class="modal fade" id="addQueueAction" tabindex="-1" aria-labelledby="addQueueActionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="#" method="POST" id="add_queue_form">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addQueueActionLabel">Add Quick Queue</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="class_id" class="class_id_form_add_queue">
                    <label for="" class="fw-bold">Select level</label>
                    <select name="level" id="" class="form-control">
                        <option value="1">Urgent</option>
                        <option value="2">Medium</option>
                        <option value="3">Normal</option>
                    </select>
                    <label for="" class="fw-bold mt-3">Write quick queue</label>
                    <textarea name="text" class="form-control textqueue" id="" placeholder="Write quick queue"
                              rows="3"></textarea>
                    <small id="textErrors" class="textqueue text-danger"></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modalCancel" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary sbmit_btn_form_data">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- End Model of add queue --}}


{{-- Model of mark as attended --}}
<div class="modal fade" id="markAsAttended" tabindex="-1" aria-labelledby="markAsAttendedLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="#" method="POST" id="markAsAttended_form">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="markAsAttendedLabel">Mark as attend</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="class_id" class="class_id_form_add_queue">
                    <div class="input-group mb-3">
                        <div class="input-group-text">
                            <input class="form-check-input chkBestSellercolo" checked type="radio" name="markAsAttend"
                                   value="0" id="flexCheckDefault">
                            <label for="flexCheckDefault" class="mt-1 ms-2"> Mark Attend <small>(No class details will
                                    send)</small> </label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input class="form-check-input chkBestSeller" type="radio" name="markAsAttend"
                                   value="1" id="flexCheckDefault1">
                            <label for="flexCheckDefault1" class="mt-1 ms-2"> Mark Attend <small>(with class
                                    details)</small> </label>
                        </div>
                    </div>
                    <div class="markatt_e" style="display: none;">
                        <div class="">
                            <label class="fw-bolder mt-3">Summary</label>
                            <textarea name="summary" class="form-control textqueue" id=""
                                      placeholder="Write quick queue" rows="3"></textarea>
                            <small id="summaryErrors" class="textqueue text-danger"></small>
                        </div>
                        <div class="">
                            <label class="fw-bolder mt-3">Homework</label>
                            <textarea name="homework" class="form-control textqueue" id=""
                                      placeholder="Write quick queue" rows="3"></textarea>
                            <small id="homeworkErrors" class="textqueue text-danger"></small>
                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modalCancel"
                            data-bs-dismiss="modal">Close
                    </button>
                    <button type="submit" class="btn btn-primary sbmit_btn_form_data">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- End Model of mark as attended --}}

{{-- Model of send whatsapp message --}}
<div class="modal fade" id="sendWhatsappMessage" tabindex="-1" aria-labelledby="sendWhatsappMessageLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <form action="#" method="POST" id="sendWhatsappMessage_form">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="sendWhatsappMessageLabel">Send Whatsapp Message</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="fw-bolder mt-3">Message</label>
                        <textarea name="wa_message" class="form-control textqueue" id="wa_message"
                                  placeholder="Write quick queue" rows="4"></textarea>
                        <small id="wa_message_errors" class="textqueue text-danger"></small>
                    </div>
                    <input type="hidden" name="class_id" class="class_id_form_wa_message">
                    <div class="d-flex mt-4">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" name="send_teacher"
                                       id="sendTeacherBox">
                                <label for="sendTeacherBox" class="mt-1 ms-2"> Teacher
                                </label>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" name="send_student"
                                       id="sendStudentBox">
                                <label for="sendStudentBox" class="mt-1 ms-2"> Student(s) </label>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modalCancel"
                            data-bs-dismiss="modal">Close
                    </button>
                    <button type="submit" class="btn btn-primary sbmit_btn_form_data">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- End Model of send whatsapp message --}}


{{-- Model of mark as absent --}}
<div class="modal fade" id="markAsabsent" tabindex="-1" aria-labelledby="markAsabsentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="#" method="POST" id="markAsabsent_form">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="markAsabsentLabel">Mark as <b>Absent</b></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="class_id" class="class_id_form_add_queue">
                    <label for="">Who is absent ?</label>
                    <select class="form-control type_input" name="absent_by">
                        <option value="4">Student Absent</option>
                        <option value="3">Teacher Absent</option>
                    </select>
                    <div class="">
                        <label class="fw-bolder mt-3">Note</label>
                        <textarea name="note" class="form-control textqueue" id="" placeholder="Write custom message"
                                  rows="3"></textarea>
                        <small id="noteErrors" class="textqueue text-danger"></small>
                    </div>
                    <div class="mb-3 mt-3 d-flex justify-content-between">
                        <div class="input-group-text">
                            <input class="form-check-input chkBestSellercolomessage" checked type="radio"
                                   name="sendMessage" value="2" id="flexCheckDefault650">
                            <label for="flexCheckDefault650" class="mt-1 ms-2"> Don't send </label>
                        </div>
                        <div class="input-group-text">
                            <input class="form-check-input chkBestSellercolomessage" checked type="radio"
                                   name="sendMessage" value="0" id="flexCheckDefault3">
                            <label for="flexCheckDefault3" class="mt-1 ms-2"> Send <b>Default</b> Message </label>
                        </div>
                        {{-- </div>
          <div class="input-group mb-2"> --}}
                        <div class="input-group-text">
                            <input class="form-check-input chkBestSellercolomessage" type="radio"
                                   name="sendMessage" value="1" id="flexCheckDefault4">
                            <label for="flexCheckDefault4" class="mt-1 ms-2"> Send <b>Custom</b> Message </label>
                        </div>
                    </div>

                    <div class="markabsent_e" style="display: none;">
                        <div class="">
                            <label class="fw-bolder mt-3">Custom Message</label>
                            <textarea name="message" class="form-control textqueue" id=""
                                      placeholder="Write custom message"
                                      rows="3"></textarea>
                            <small id="messageErrors" class="textqueue text-danger"></small>
                        </div>
                    </div>
                    <div class="markClassAbsent__class" style="display: none;">
                        <div class="">
                            <label class="fw-bolder mt-3">Select new date and time </label>
                            <div>

                                <div class="input-group-text badge bg-label-primary">
                                    <input class="form-check-input" checked type="radio"
                                           name="cancelTzType" value="1" id="flexCheckDefault145">
                                    <label for="flexCheckDefault145" class="mt-1 ms-1"> Using Student Timezone </label>
                                </div>
                                <div class="input-group-text badge bg-label-warning">
                                    <input class="form-check-input" type="radio"
                                           name="cancelTzType" value="2" id="flexCheckDefault5266">
                                    <label for="flexCheckDefault5266" class="mt-1 ms-1"> Using Teacher Timezone </label>
                                </div>
                            </div>


                            {{-- <span class="ms-2 badge bg-primary"> (student timezone) </span> --}}
                            <input type="date" class="form-control my-2 basicFlatpickr_reschedual" value="{{date('Y-m-d',time())}}" name="date"
                                   id="reschadualDatas">
                            <input type="time" name="time" class="form-control flatbicker__reschedual"
                                   id="reschadualTimes">
                            <small id="dateErrorss" class="textqueue text-danger"></small><br>
                            <small id="timeErrorss" class="textqueue text-danger"></small>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modalCancel"
                            data-bs-dismiss="modal">Close
                    </button>
                    <button type="submit" class="btn btn-primary sbmit_btn_form_data">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- End Model of mark as absent --}}


{{-- Model of Edit sessions  make it in future as feature --}}
<div class="modal fade" id="editClass" tabindex="-1" aria-labelledby="editClassLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{route('management.edit.class')}}" method="POST" id="editClass_form">
            @csrf
            <input name="session_id" id="editSessionId" type="hidden"/>
            <input name="parent_id" id="parentId" type="hidden"/>
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="editClassLabel">Edit class</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label class="fw-bolder mt-3" for="reschadualData">Select new date or time </label><span
                        class="ms-2 badge bg-warning"> teacher timezone </span><br>
                    <small class="text-danger">Day will not be change, If you need to change day go to Cancel Class </small>
                    <input type="date"  class="form-control my-2 basicFlatpickr_reschedual" name="date"
                           id="reschadualData" >
                    <input type="time" name="time" class="form-control flatbicker__reschedual"
                           id="editTimeinput">
                    <small id="dateErrors" class="textqueue text-danger"></small><br>
                    <small id="timeErrors" class="textqueue text-danger"></small>
                    <label class="fw-bolder mt-2" for="reschadualData">Duration</label>
                    <select name="duration" id="editDuration" required class="form-control">
                        <option value="15"> 15</option>
                        <option value="30"> 30</option>
                        <option value="45"> 45</option>
                        <option value="60"> 60</option>
                        <option value="75"> 75</option>
                        <option value="90"> 90</option>
                        <option value="120"> 120</option>
                        <option value="150"> 150</option>
                    </select>
                    <label class="fw-bolder mt-2" for="edit_teacher_id">Teacher</label>
                    <select name="teacher_id" id="edit_teacher_id" required class="form-control select2_ed">
                        @foreach(App\Models\Teacher::select('id', 'first_name', 'last_name')->get() as $teacher)
                            <option value="{{$teacher->id}}">{{$teacher->first_name }} {{$teacher->last_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary sbmit_btn_form_data" data-bs-dismiss="modal" id="editClass_sbmtBtn">Save
                        changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- End Model of Edit sessions --}}


{{-- Model of cancel class --}}
<div class="modal fade" id="cancelClass" tabindex="-1" aria-labelledby="cancelClassLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="#" method="POST" id="cancelClass_form">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="cancelClassLabel">Cancel class <span class="text-danger" id="check_cancel" style="display: none">
                               You have reached the number of cancellations allowed </span></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="session_id" class="class_id_form_add_queue">
                    <input type="hidden" name="teacher_id" id="cancel_teacher_id">
                    <input type="hidden" name="duration" id="cancel_duration">
                    <label for="">Who wants to cancel ?</label>
                    <select class="form-control" name="cancel_by">
                        <option value="5">Teacher cancel</option>
                        <option value="6">Student cancel</option>
                        <option value="7">Admin cancel</option>
                    </select>
                    <div class="">
                        <label class="fw-bolder mt-3">Note</label>
                        <textarea name="note" class="form-control textqueue" id="" placeholder="Write custom note"
                                  rows="3"></textarea>
                        <small id="messageErrors" class="textqueue text-danger"></small>
                    </div>
                    <div class="input-group-text mt-3">
                        <input class="form-check-input" checked type="checkbox"
                               name="sendMessage" value="1" id="flexCheckDefault450">
                        <label for="flexCheckDefault450" class="mt-1 ms-2">Send Notification</label>
                    </div>
                    <div class="mb-3 mt-3 d-flex justify-content-between">
                        <div class="input-group-text">
                            <input class="form-check-input markClassAbsentBtnRadio__class" checked type="radio"
                                   name="makupclass" value="2" id="flexCheckDefault7">
                            <label for="flexCheckDefault7" class="mt-1 ms-2"> No Make-up </label>
                        </div>
                        <div class="input-group-text">
                            <input class="form-check-input markClassAbsentBtnRadio__class" checked type="radio"
                                   name="makupclass" value="0" id="flexCheckDefault5">
                            <label for="flexCheckDefault5" class="mt-1 ms-2"> Auto Make-up class </label>
                        </div>
                        <div class="input-group-text">
                            <input class="form-check-input markClassAbsentBtnRadio__class" type="radio"
                                   name="makupclass" value="1" id="flexCheckDefault6">
                            <label for="flexCheckDefault6" class="mt-1 ms-2"> Reschedual class to anther time </label>
                        </div>

                    </div>

                    <div class="markClassAbsent__class" style="display: none;">
                        <div class="">
                            <label class="fw-bolder mt-3">Select new date and time </label>
                            <div>

                                <div class="input-group-text badge bg-label-primary">
                                    <input class="form-check-input" checked type="radio"
                                    name="cancelTzType" value="1" id="flexCheckDefault145">
                                    <label for="flexCheckDefault145" class="mt-1 ms-1"> Using Student Timezone </label>
                                </div>
                                <div class="input-group-text badge bg-label-warning">
                                    <input class="form-check-input" type="radio"
                                    name="cancelTzType" value="2" id="flexCheckDefault5266">
                                    <label for="flexCheckDefault5266" class="mt-1 ms-1"> Using Teacher Timezone </label>
                                </div>
                            </div>


                            {{-- <span class="ms-2 badge bg-primary"> (student timezone) </span> --}}
                            <input type="date" class="form-control my-2 basicFlatpickr_reschedual" value="{{date('Y-m-d',time())}}" name="date"
                                   id="reschadualData">
                            <input type="time" name="time" class="form-control flatbicker__reschedual"
                                   id="reschadualTime">
                            <small id="dateErrors" class="textqueue text-danger"></small><br>
                            <small id="timeErrors" class="textqueue text-danger"></small>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modalCancel"
                            data-bs-dismiss="modal">Close
                    </button>
                    <button type="submit" class="btn btn-primary sbmit_btn_form_data" id="cancel_sbmt_btn">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- End Model of Edit sessions --}}
