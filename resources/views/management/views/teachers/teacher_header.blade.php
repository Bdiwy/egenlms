<!-- User Sidebar -->
<div class="card mb-4">
    <div class="card-body">
        <div class="user-avatar-section">
            <div class="d-flex align-items-center flex-column">
                <img class="img-fluid rounded my-4" src="{{ $data->image }}" height="110" width="110"
                     alt="User avatar"/>
                <div class="user-info text-center">
                    <h4 class="mb-2"> <span
                            class="text-muted fw-light">T.</span>{{ $data->first_name . " " . $data->last_name }}
                    </h4>
                    <h5>
                        @if($data->status == 'Active')
                            <span class="badge bg-label-success">{{ $data->status }}</span>
                        @elseif($data->status == 'Suspended')
                            <span class="badge bg-label-danger">{{ $data->status }}</span>

                        @elseif($data->status == 'On Vacation')
                            <span class="badge bg-label-info">{{ $data->status }}</span>

                        @else
                            <span class="badge bg-label-danger">{{ $data->status }}</span>
                        @endif
                    </h5>
                </div>
                <button class="btn btn-primary mt-4" id="login_as">Login as
                    {{ $data->first_name . ' ' . $data->last_name }}</button>
            </div>
        </div>
        <div class="d-flex justify-content-around flex-wrap my-4 py-3">
            <div class="d-flex align-items-start me-4 mt-3 gap-3">
                <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-alarm bx-sm"></i></span>
                <div>
                    <h5 class="mb-0">
                        {{ $total_teaching_hours }}</h5>
                    <span>Teaching Hours</span>
                </div>

            </div>
            <div class="d-flex align-items-start mt-3 gap-3">
                <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-user bx-sm"></i></span>
                <div>
                    <h5 class="mb-0">{{ $count_of_teacher_students }}</h5>
                    <span>Students list</span>
                </div>
            </div>
        </div>
        <h5 class="pb-2 border-bottom mb-4">Details</h5>
        <div class="info-container">
            <ul class="list-unstyled">
                <li class="mb-3">
                    <i class="bx bx-phone"></i> <span class="fw-bold "> Phone:</span>
                    <span>
                            <a target="_blank" class="btn btn-small bg-label-primary"
                               href="https://web.whatsapp.com/send/?phone=+{{ $data->phone }}&type=phone_number&app_absent=0">{{ $data->phone }}</a>
                            @if(!is_null($data->alt_phone))
                            <a target="_blank"
                               href="https://web.whatsapp.com/send/?phone=+{{ $data->alt_phone }}&type=phone_number&app_absent=0">
                                / {{ $data->alt_phone }}
                            </a>
                        @endif
                        </span>
                </li>
                <li class="mb-3">
                    <i class="bx bx-user"></i> <span class="fw-bold  "> User Name:</span>
                    <span>{{ $data->user_name }}</span>
                </li>
                <li class="mb-3">
                    <i class="bx bx-envelope"></i><span class="fw-bold  "> Email:</span>
                    <span>{{ $data->email }}</span>
                </li>
                <li class="mb-3">
                    <i class='bx bx-lock-alt'></i><span class="fw-bold"> Password:</span>
                    <span>

                            <span class="textOfPassword "

                                  data-password="{{ App\Models\passwordsUpdate::select('password')->where([['user_type','2'],['user_id',$data->id]])->first()->password }}">**********</span>

                            <span class="showPassword" style="cursor: pointer">

                                {{-- <i class="fa-regular fa-eye"></i> --}}

                                <i class="text-muted fa-regular fa-eye"
                                   style="margin-top:-8px;width: 18px;height:18px;"></i>

                            </span>
                        </button>
                </li>
                <li class="mb-3">
                    <i class='bx bx-location-plus'></i><span class="fw-bold  "> Address:</span>
                    <span>
                            {{full_address($data->city,$data->country)}}
                        </span>
                </li>
                <li class="mb-3">
                    <i class="bx bx-star"></i><span class="fw-bold  "> Age</span>
                    <span>{!! $data->age??'<span class="badge bg-danger">Not added</span>' !!}</span>
                </li>

                <li class="mb-3">
                    <i class="fa-solid fa-arrow-turn-down"></i><span class="fw-bold  "> Levels:</span>
                    <span>
                        @php
                            $levels = json_decode($data->level, true);

                       $levels_descriptions = [
                            1 => 'preliminary',
                            2 => 'middle',
                            3 => 'advanced',
                        ];
                      $levels_descriptions_list = [];

                        if (is_array($levels) && !empty($levels)) {
                            foreach ($levels as $age) {
                                if (isset($levels_descriptions[$age])) {
                                    $levels_descriptions_list[] = $levels_descriptions[$age];
                                }
                            }
                        }
                        @endphp

                        @if(!empty($levels_descriptions_list))
                            {!! implode(', ', $levels_descriptions_list) !!}
                        @else
                            <span class="badge bg-danger">Not added</span>
                        @endif
                    </span>
                </li>
                <li class="mb-3">
                    <i class="fa-brands fa-discourse"></i><span class="fw-bold  "> Course:</span>
                    <span>
                        @php
                            $course_ids = json_decode($data->course_id, true);
                            $course_names = [];

                            if (is_array($course_ids) && !empty($course_ids)) {
                                $course_names = \App\Models\Course::whereIn('id', $course_ids)->pluck('name')->toArray();
                            }
                        @endphp

                        @if(!empty($course_names))
                            {!! implode(', ', $course_names) !!}
                        @else
                            <span class="badge bg-danger">Not added</span>
                        @endif
                    </span>
                </li>
                <li class="mb-3">
                    <i class="fa-solid fa-school"></i><span class="fw-bold"> Age Study:</span>
                    <span>
                    @php
                        $age_student = json_decode($data->age_student, true);

                        $age_descriptions = [
                            1 => 'children (1-10)',
                            2 => 'teens (11-20)',
                            3 => 'adults (greater than 20)',
                        ];

                        $age_descriptions_list = [];

                        if (is_array($age_student) && !empty($age_student)) {
                            foreach ($age_student as $age) {
                                if (isset($age_descriptions[$age])) {
                                    $age_descriptions_list[] = $age_descriptions[$age];
                                }
                            }
                        }
                    @endphp

                        @if(!empty($age_descriptions_list))
                            {!! implode(', ', $age_descriptions_list) !!}
                        @else
                            <span class="badge bg-danger">Not added</span>
                        @endif
                </span>
                </li>

                <li class="mb-3">
                    <i class="bx bx-star"></i><span class="fw-bold  "> Gender:</span>
                    <span>{!! $data->gender??'<span class="badge bg-danger">Not added</span>' !!}</span>
                </li>
                <li class="mb-3">
                    <i class="bx bxl-whatsapp"></i><span class="fw-bold"> Whatsapp Group:</span>
                    <span>{!! $data->group_name??'<span class="badge bg-danger">Not added</span>' !!}</span>
                </li>
                <li class="mb-3">
                    <i class="fa-regular fa-handshake"></i><span class="fw-bold"> Zoom Email:</span>
                    <span>{!! $data->zoom_email??'<span class="badge bg-danger">Not added</span>' !!}</span>
                </li>
                <li class="mb-3">
                    <i class="fa-solid fa-handshake-simple"></i></i></i><span class="fw-bold"> Zoom Meeting Link:</span>
                    <span>{!! $data->zoom_meeting_link??'<span class="badge bg-danger">Not added</span>' !!}</span>
                </li>
                <li class="mb-3">
                    <i class="fa-solid fa-handshake-simple"></i><span class="fw-bold"> Zoom Password:</span>
                    <span>{!! $data->zoom_password??'<span class="badge bg-danger">Not added</span>' !!}</span>
                </li>

                <li class="mb-3">
                    <i class="bx bx-flag"></i><span class="fw-bold  "> Timezone:</span>
                    <span>{{ $data->timezone }}</span>
                </li>
                <li class="mb-3">
                    <i class="bx bx-flag"></i><span class="fw-bold  "> Time Difference <small>(UTC)</small> :</span>
                    <span>{{ $data->timezone_diff }}</span>
                </li>
                <li class="mb-3">
                    <i class='bx bx-coin-stack'></i><span class="fw-bold  "> Hour Rate: </span>
                    <span>{!! (is_null($data->hour_rate)?'
                            <span class="badge bg-danger">Not added</span>
                            ':$data->hour_rate.' '.$data->currency) !!}</span>
                </li>
                <li>
                    <i class="fa-solid fa-file"></i><span class="fw-bold  "> CV File: </span>
                    @if (!is_null($data->cv_file))
                        <a class="" href="{{ asset('storage/cv_files/' .  $data->cv_file) }}"
                           target="_blank">File (cv)</a>
                    @else
                        <span class="badge bg-danger">Not added</span>
                    @endif
                </li>
                <li>
                    <i class="fa-regular fa-file"></i><span class="fw-bold  "> Certificates: </span>
                    @if (!is_null($data->cv_certificates))
                        <a class="" href="{{ asset('storage/cv_certificates/' .  $data->cv_certificates) }}"
                           target="_blank">File (certificates)</a>
                    @else
                        <span class="badge bg-danger">Not added</span>
                    @endif
                </li>

            </ul>
            <div class="d-flex justify-content-start pt-3">


                <a href="{{ route($resource['route'].'.edit',$data->id) }}" class="btn btn-primary">Edit Profile</a>
                @if(
                is_null($data->hour_rate) or
                is_null($data->age) or
                is_null($data->alt_phone) or
                is_null($data->gender) or
                is_null($data->total_hour) or
                is_null($data->payment_method)
                )
                    {{-- <a href="javascript:;" class="btn btn-primary me-3" data-bs-toggle="modal"
                        data-bs-target="#exampleModal">Complete profile</a> --}}
                @endif
                @if($data->status != 'Active')
                    <form action="{{ route('management.teachers.activate', $data->id) }}"
                          style="display: inline-block" method="GET">
                        <a href="#" class="activateStud btn btn-primary ms-2">
                            @csrf
                            @method('GET')
                            <i class="bx bx-user-x"></i>
                            Activate
                        </a>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>



