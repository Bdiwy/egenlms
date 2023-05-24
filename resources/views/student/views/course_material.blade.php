@extends('student.layouts.app')
@section('content')
<div class="app-main__outer">

    <!-- App inner start-->
        <div class="app-main__inner">

        <!-- Page Title Start-->
            <div class="app-page-title">
                <div class="page-title-wrapper">
                    <div class="page-title-heading">
                        <div class="page-title-icon">
                            <i class="pe-7s-drawer icon-gradient bg-happy-itmeo">
                            </i>
                        </div>
                        </div>
                    </div>
                    </div>
            </div>
            <!-- Page Title End-->
            <!-- Table Row Start-->
            <ul class="body-tabs body-tabs-layout tabs-animated body-tabs-animated nav">
                <li class="nav-item">
                    <a role="tab" class="nav-link active" id="tab-0" data-toggle="tab" href="#tab-content-0">
                        <span>Regular Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a role="tab" class="nav-link" id="tab-1" data-toggle="tab" href="#tab-content-1">
                        <span>Addition Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a role="tab" class="nav-link" id="tab-2" data-toggle="tab" href="#tab-content-2">
                        <span>Learning Material</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                <div class="row">
                                                <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=1&cname=Quraan Ijaza">Quraan Ijaza</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=1&cname=Quraan Ijaza"><img src="../uploads/thumb/369807_1470684675.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="{{ route('student.course_material_lesson') }}"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=125&cname=Noorani Qaida">Noorani Qaida</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=125&cname=Noorani Qaida"><img src="../uploads/thumb/917966_1561587000.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="course-material-lesson?c_id=125&cname=Noorani Qaida"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=2&cname=Reading Quran">Reading Quran</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=2&cname=Reading Quran"><img src="../uploads/thumb/933823_1470684704.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="course-material-lesson?c_id=2&cname=Reading Quran"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=3&cname=Hifz-E-Quran">Hifz-E-Quran</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=3&cname=Hifz-E-Quran"><img src="../uploads/thumb/609041_1470684734.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="course-material-lesson?c_id=3&cname=Hifz-E-Quran"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=35&cname=Nahav">Nahav</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=35&cname=Nahav"><img src="../uploads/thumb/940237_1474892238.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="course-material-lesson?c_id=35&cname=Nahav"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=113&cname=Arabic language">Arabic language</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=113&cname=Arabic language"><img src="../uploads/thumb/918732_1487959788.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="course-material-lesson?c_id=113&cname=Arabic language"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=124&cname=Islamic Studies">Islamic Studies</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=124&cname=Islamic Studies"><img src="../uploads/thumb/638070_1530978856.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="course-material-lesson?c_id=124&cname=Islamic Studies"><button class="btn btn-success btn-lg">Open Course</button></a>
                                </div>
                            </div>
                            </div>
                                                                </div>
                </div>
                <div class="tab-pane tabs-animation fade show active" id="tab-content-1" role="tabpanel">
                <div class="row">
                                                <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=128&cname=Hifz-E-Quran">Hifz-E-Quran</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=128&cname=Hifz-E-Quran"><img src="../uploads/thumb/737482_1569336516.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=128&cname=Hifz-E-Quran"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=128&cname=Hifz-E-Quran"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=128&cname=Hifz-E-Quran"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=127&cname=Noorani Qaida">Noorani Qaida</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=127&cname=Noorani Qaida"><img src="../uploads/thumb/71885_1561587000.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=127&cname=Noorani Qaida"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=127&cname=Noorani Qaida"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=127&cname=Noorani Qaida"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=123&cname=Tajweed">Tajweed</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=123&cname=Tajweed"><img src="../uploads/thumb/650086_1511200871.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=123&cname=Tajweed"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=123&cname=Tajweed"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=123&cname=Tajweed"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=8&cname=Tafsir-Translation">Tafsir-Translation</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=8&cname=Tafsir-Translation"><img src="../uploads/thumb/63934_1474892379.png" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=8&cname=Tafsir-Translation"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=8&cname=Tafsir-Translation"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=8&cname=Tafsir-Translation"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=116&cname=Islamic Studies Pre-Primer">Islamic Studies Pre-Primer</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=116&cname=Islamic Studies Pre-Primer"><img src="../uploads/thumb/158006_1509828500.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=116&cname=Islamic Studies Pre-Primer"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=116&cname=Islamic Studies Pre-Primer"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=116&cname=Islamic Studies Pre-Primer"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=117&cname=Islamic Studies Primer">Islamic Studies Primer</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=117&cname=Islamic Studies Primer"><img src="../uploads/thumb/525433_1509947301.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=117&cname=Islamic Studies Primer"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=117&cname=Islamic Studies Primer"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=117&cname=Islamic Studies Primer"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=118&cname=Islamic Studies 1">Islamic Studies 1</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=118&cname=Islamic Studies 1"><img src="../uploads/thumb/470142_1509955649.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=118&cname=Islamic Studies 1"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=118&cname=Islamic Studies 1"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=118&cname=Islamic Studies 1"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=119&cname=Islamic Studies 2">Islamic Studies 2</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=119&cname=Islamic Studies 2"><img src="../uploads/thumb/796841_1509965008.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=119&cname=Islamic Studies 2"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=119&cname=Islamic Studies 2"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=119&cname=Islamic Studies 2"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=120&cname=Islamic Studies 3">Islamic Studies 3</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=120&cname=Islamic Studies 3"><img src="../uploads/thumb/356539_1510044744.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=120&cname=Islamic Studies 3"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=120&cname=Islamic Studies 3"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=120&cname=Islamic Studies 3"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=121&cname=Islamic Studies 4">Islamic Studies 4</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=121&cname=Islamic Studies 4"><img src="../uploads/thumb/299817_1510046503.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=121&cname=Islamic Studies 4"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=121&cname=Islamic Studies 4"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=121&cname=Islamic Studies 4"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=122&cname=Islamic Studies 5">Islamic Studies 5</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=122&cname=Islamic Studies 5"><img src="../uploads/thumb/985255_1510046620.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=122&cname=Islamic Studies 5"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=122&cname=Islamic Studies 5"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=122&cname=Islamic Studies 5"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                                </div>
                </div>
                <div class="tab-pane tabs-animation fade show active" id="tab-content-2" role="tabpanel">
                <div class="row">
                                                <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=108&cname=Islamic Knowledge Pri-School 1">Islamic Knowledge Pri-School 1</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=108&cname=Islamic Knowledge Pri-School 1"><img src="../uploads/thumb/762295_1471266438.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=108&cname=Islamic Knowledge Pri-School 1"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=108&cname=Islamic Knowledge Pri-School 1"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=108&cname=Islamic Knowledge Pri-School 1"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=109&cname=Islamic Knowledge Pri-School 2">Islamic Knowledge Pri-School 2</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=109&cname=Islamic Knowledge Pri-School 2"><img src="../uploads/thumb/806010_1471266494.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=109&cname=Islamic Knowledge Pri-School 2"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=109&cname=Islamic Knowledge Pri-School 2"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=109&cname=Islamic Knowledge Pri-School 2"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=103&cname=Islamic Knowledge Grade 1">Islamic Knowledge Grade 1</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=103&cname=Islamic Knowledge Grade 1"><img src="../uploads/thumb/836725_1471265469.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=103&cname=Islamic Knowledge Grade 1"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=103&cname=Islamic Knowledge Grade 1"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=103&cname=Islamic Knowledge Grade 1"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=112&cname=Asan Urdu Tajweed">Asan Urdu Tajweed</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=112&cname=Asan Urdu Tajweed"><img src="../uploads/thumb/99213_1472820068.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=112&cname=Asan Urdu Tajweed"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=112&cname=Asan Urdu Tajweed"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=112&cname=Asan Urdu Tajweed"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=104&cname=Islamic Knowledge Grade 2">Islamic Knowledge Grade 2</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=104&cname=Islamic Knowledge Grade 2"><img src="../uploads/thumb/664596_1471265604.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=104&cname=Islamic Knowledge Grade 2"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=104&cname=Islamic Knowledge Grade 2"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=104&cname=Islamic Knowledge Grade 2"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=105&cname=Islamic Knowledge Grade 3">Islamic Knowledge Grade 3</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=105&cname=Islamic Knowledge Grade 3"><img src="../uploads/thumb/772977_1471265654.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=105&cname=Islamic Knowledge Grade 3"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=105&cname=Islamic Knowledge Grade 3"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=105&cname=Islamic Knowledge Grade 3"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=106&cname=Islamic Knowledge Grade 4">Islamic Knowledge Grade 4</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=106&cname=Islamic Knowledge Grade 4"><img src="../uploads/thumb/928866_1471265697.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=106&cname=Islamic Knowledge Grade 4"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=106&cname=Islamic Knowledge Grade 4"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=106&cname=Islamic Knowledge Grade 4"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=107&cname=Islamic Knowledge Grade 5">Islamic Knowledge Grade 5</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=107&cname=Islamic Knowledge Grade 5"><img src="../uploads/thumb/180690_1471266311.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=107&cname=Islamic Knowledge Grade 5"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=107&cname=Islamic Knowledge Grade 5"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=107&cname=Islamic Knowledge Grade 5"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=110&cname=DUAS">DUAS</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=110&cname=DUAS"><img src="../uploads/thumb/95219_1472642687.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=110&cname=DUAS"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=110&cname=DUAS"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=110&cname=DUAS"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                            <div class="col-md-6">
                            <div class="main-card mb-3 card">
                                <div class="card-header"><a href="course-material-lesson?c_id=111&cname=Islamic Knowledge GloriousLife">Islamic Knowledge GloriousLife</a></div>
                                <div class="card-body"><a href="course-material-lesson?c_id=111&cname=Islamic Knowledge GloriousLife"><img src="../uploads/thumb/902488_1472721759.jpeg" alt=""></a></div>
                                <div class="d-block text-right card-footer">
                                    <a href="edit-course-image?c_id=111&cname=Islamic Knowledge GloriousLife"><button class="btn btn-success btn-lg">Edit Image</button></a>
                                    <a href="edit-course?c_id=111&cname=Islamic Knowledge GloriousLife"><button class="btn btn-info btn-lg">Edit Course</button></a>
                                    <a href="add-new-lesson?c_id=111&cname=Islamic Knowledge GloriousLife"><button class="btn btn-success btn-lg">Add Lesson</button></a>
                                </div>
                            </div>
                            </div>
                                                                </div>
                </div>
             </div>
            <!-- Table Row End -->

        </div>
        @endsection
        <!-- App inner end -->
<!-- Footer Start  -->
        <div class="app-wrapper-footer">
            <div class="app-footer">
                <div class="app-footer__inner">


                </div>
            </div>
        </div>
        <!-- Footer end  -->

  </div>
  <!-- Main Body End  -->
  </div>
</div>
<div class="app-drawer-overlay d-none animated fadeIn"></div><script type="text/javascript" src="./assets/scripts/main.8d288f825d8dffbbe55e.js"></script>
</body>
</html>
