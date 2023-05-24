@extends('teacher.layouts.app')
@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
        @include('teacher.includes.sidemenu')
        <div class="layout-top-spacing">
            <div class="layout-spacing">
                               <!-- Page Title Start-->
                <div class="app-main__inner">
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                <h5 class="card-title">
                                <form action="date_definer" method="post" class="form-horizontal form-row-seperated">
										<div class="form-group col-md-12">
															<label class="control-label col-md-6">
															<strong>List of Classes on: </strong></label>
															<div class="col-md-4">
															<input type="date" name="date" id="date" value="2022-12-28" class="form-control" onchange="this.form.submit()"></div>
												</div>
												<input type="hidden" name="pteacher" id="pteacher" value="" class="form-control" required>
										</form>
								</h5>
                                    <div class="table-responsive">
                                        <table class="align-middle mb-0 table table-striped table-hover">
								<table class="table">
                    <thead>
                    <tr>
                    <th>
                         Student Name
                    </th>
                    <th>
                         Parent
                    </th>
                    <th>
                         Country
                    </th>
                    <th>
                         Language
                    </th>
                    <th>
                         Gender
                    </th>
                    <th>
                         Age
                    </th>
                    <th>
                         History
                    </th>
                    <th>
                         Course
                    </th>
                    <th>
                    </th>
                    <th>
                    </th>
                    <th>
                    </th>
                    <!--<th>-->
                    <!--</th>-->
                    <!--<th>-->

                    <!--</th>-->
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                    <td>Subhan</td>
                    <td>test again</td>
                    <td>
                         UK			</td>
                    <td>
                         English			</td>

                    <td>
                         Female			</td>
                    <td>
                         9			</td>
                    <td>

                         <a href="history_course?Course_ID=MzQ=">History</a>

                    </td>
                    <td>
                         <a href="change-student-course?student_id=MzQ=&d_id=Mg==&ad_id=MTI4&name=U3ViaGFu">Reading Quran</a>
                    </td>
                    <!--<td>-->
                    <!--	<a href="student_results?Course_ID=MzQ=&name=U3ViaGFu"><button type="button" title="Test Results" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-note2"></i></button></a>-->
                    <!--</td>-->
                    <td>
                        <a href="comment-timeline-teacher?studentid=34"><button type="button" title="Note History" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-chat"></i></button></a>
                    </td>
                    <td>
                        <a href="list-of-reports?course=34"><button type="button" title="All Reports" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-notebook"></i></button></a>
                    </td>
                    <td>
                         <a href="add-note?sid=34&sname=Subhan&tid=18&tname=Hassan Yacop&pid=5"><button type="button" class="mb-2 mr-2 btn btn-success">Add Note</button></a>
                    </td>
                    <td>
                         <a href="submit-report?sid=34&sname=Subhan&tid=18&dept=2"><button type="button" class="mb-2 mr-2 btn btn-danger">Add Report</button></a>								</td>
                    <!--<td>-->
                    <!--	 <a class="allocation" href="#allocation-c" data-toggle="modal" data-target="#allocation-c" data-id="MzQ="><button type="button" class="mb-2 mr-2 btn btn-danger">Create</button></a>-->
                    <!--	 </td>-->
                </tr>
                                                <tr>
                    <td>
                         Abdullah								</td>
                    <td>
                         test again								</td>
                    <td>
                         UK								</td>
                    <td>
                         English								</td>

                    <td>
                         Female								</td>
                    <td>
                         7								</td>
                    <td>

                         <a href="history_course?Course_ID=MzU=">History</a>

                    </td>
                    <td>
                         <a href="change-student-course?student_id=MzU=&d_id=Mg==&ad_id=MTI4&name=QWJkdWxsYWg=">Reading Quran</a>
                    </td>
                    <!--<td>-->
                    <!--	<a href="student_results?Course_ID=MzU=&name=QWJkdWxsYWg="><button type="button" title="Test Results" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-note2"></i></button></a>-->
                    <!--</td>-->
                    <td>
                        <a href="comment-timeline-teacher?studentid=35"><button type="button" title="Note History" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-chat"></i></button></a>
                    </td>
                    <td>
                        <a href="list-of-reports?course=35"><button type="button" title="All Reports" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-notebook"></i></button></a>
                    </td>
                    <td>
                         <a href="add-note?sid=35&sname=Abdullah&tid=18&tname=Hassan Yacop&pid=5"><button type="button" class="mb-2 mr-2 btn btn-success">Add Note</button></a>
                    </td>
                    <td>
                         <a href="submit-report?sid=35&sname=Abdullah&tid=18&dept=2"><button type="button" class="mb-2 mr-2 btn btn-danger">Add Report</button></a>								</td>
                    <!--<td>-->
                    <!--	 <a class="allocation" href="#allocation-c" data-toggle="modal" data-target="#allocation-c" data-id="MzU="><button type="button" class="mb-2 mr-2 btn btn-danger">Create</button></a>-->
                    <!--	 </td>-->
                </tr>
                                                <tr>
                    <td>
                         Halima								</td>
                    <td>
                         test again								</td>
                    <td>
                         UK								</td>
                    <td>
                         English								</td>

                    <td>
                         Female								</td>
                    <td>
                         5								</td>
                    <td>

                         <a href="history_course?Course_ID=Mjkx">History</a>

                    </td>
                    <td>
                         <a href="change-student-course?student_id=Mjkx&d_id=MTI1&ad_id=MTI4&name=SGFsaW1h">Noorani Qaida</a>
                    </td>
                    <!--<td>-->
                    <!--	<a href="student_results?Course_ID=Mjkx&name=SGFsaW1h"><button type="button" title="Test Results" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-note2"></i></button></a>-->
                    <!--</td>-->
                    <td>
                        <a href="comment-timeline-teacher?studentid=291"><button type="button" title="Note History" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-chat"></i></button></a>
                    </td>
                    <td>
                        <a href="list-of-reports?course=291"><button type="button" title="All Reports" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-notebook"></i></button></a>
                    </td>
                    <td>
                         <a href="add-note?sid=291&sname=Halima&tid=18&tname=Hassan Yacop&pid=5"><button type="button" class="mb-2 mr-2 btn btn-success">Add Note</button></a>
                    </td>
                    <td>
                         <a href="submit-report?sid=291&sname=Halima&tid=18&dept=125"><button type="button" class="mb-2 mr-2 btn btn-danger">Add Report</button></a>								</td>
                    <!--<td>-->
                    <!--	 <a class="allocation" href="#allocation-c" data-toggle="modal" data-target="#allocation-c" data-id="Mjkx"><button type="button" class="mb-2 mr-2 btn btn-danger">Create</button></a>-->
                    <!--	 </td>-->
                </tr>
                                                <tr>
                    <td>
                         Student test								</td>
                    <td>
                         Family account								</td>
                    <td>
                         UK								</td>
                    <td>
                         English								</td>

                    <td>
                         Female								</td>
                    <td>
                         10								</td>
                    <td>

                         <a href="history_course?Course_ID=NjEy">History</a>

                    </td>
                    <td>
                         <a href="change-student-course?student_id=NjEy&d_id=Mg==&ad_id=MTIz&name=U3R1ZGVudCB0ZXN0">Reading Quran</a>
                    </td>
                    <!--<td>-->
                    <!--	<a href="student_results?Course_ID=NjEy&name=U3R1ZGVudCB0ZXN0"><button type="button" title="Test Results" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-note2"></i></button></a>-->
                    <!--</td>-->
                    <td>
                        <a href="comment-timeline-teacher?studentid=612"><button type="button" title="Note History" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-chat"></i></button></a>
                    </td>
                    <td>
                        <a href="list-of-reports?course=612"><button type="button" title="All Reports" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-notebook"></i></button></a>
                    </td>
                    <td>
                         <a href="add-note?sid=612&sname=Student test&tid=18&tname=Hassan Yacop&pid=1"><button type="button" class="mb-2 mr-2 btn btn-success">Add Note</button></a>
                    </td>
                    <td>
                         <a href="submit-report?sid=612&sname=Student test&tid=18&dept=2"></a><button type="button" class="mb-2 mr-2 btn btn-warning">Created</button>								</td>
                    <!--<td>-->
                    <!--	 <a class="allocation" href="#allocation-c" data-toggle="modal" data-target="#allocation-c" data-id="NjEy"><button type="button" class="mb-2 mr-2 btn btn-danger">Create</button></a>-->
                    <!--	 </td>-->
                </tr>
                                                <tr>
                    <td>
                         Labore a dolor								</td>
                    <td>
                         Sayed Khaled								</td>
                    <td>
                         UK								</td>
                    <td>
                         Pushto								</td>

                    <td>
                         Female								</td>
                    <td>
                         54								</td>
                    <td>

                         <a href="history_course?Course_ID=NjE1">History</a>

                    </td>
                    <td>
                         <a href="change-student-course?student_id=NjE1&d_id=MQ==&ad_id=MTE3&name=TGFib3JlIGEgZG9sb3I=">Quraan Ijaza</a>
                    </td>
                    <!--<td>-->
                    <!--	<a href="student_results?Course_ID=NjE1&name=TGFib3JlIGEgZG9sb3I="><button type="button" title="Test Results" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-note2"></i></button></a>-->
                    <!--</td>-->
                    <td>
                        <a href="comment-timeline-teacher?studentid=615"><button type="button" title="Note History" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-chat"></i></button></a>
                    </td>
                    <td>
                        <a href="list-of-reports?course=615"><button type="button" title="All Reports" class="mb-2 mr-2 btn btn-info"><i class="pe-7s-notebook"></i></button></a>
                    </td>
                    <td>
                         <a href="add-note?sid=615&sname=Labore a dolor&tid=18&tname=Hassan Yacop&pid=2"><button type="button" class="mb-2 mr-2 btn btn-success">Add Note</button></a>
                    </td>
                    <td>
                         <a href="submit-report?sid=615&sname=Labore a dolor&tid=18&dept=1"><button type="button" class="mb-2 mr-2 btn btn-danger">Add Report</button></a>								</td>
                    <!--<td>-->
                    <!--	 <a class="allocation" href="#allocation-c" data-toggle="modal" data-target="#allocation-c" data-id="NjE1"><button type="button" class="mb-2 mr-2 btn btn-danger">Create</button></a>-->
                    <!--	 </td>-->
                </tr>
                                                </tbody>
                    </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Table Row End -->

    </div>
    <!-- App inner end -->
<!-- Footer Start  -->
    <div class="app-wrapper-footer">
        <div class="app-footer">
            <div class="app-footer__inner">
                <div class="app-footer-left">
                </div>
                <div class="app-footer-right">
                </div>
            </div>
        </div>
    </div>    </div>
</div>
</div>
<div class="app-drawer-wrapper">
<div class="drawer-nav-btn">
<button type="button" class="hamburger hamburger--elastic is-active">
<span class="hamburger-box"><span class="hamburger-inner"></span></span></button>
</div>
<div class="drawer-content-wrapper">
<div class="scrollbar-container">
<div class="drawer-section">
</div>
</div>
</div>
</div>
<div class="app-drawer-overlay d-none animated fadeIn"></div><script type="text/javascript" src="./assets/scripts/main.8d288f825d8dffbbe55e.js"></script></body>
@endsection
</html>

