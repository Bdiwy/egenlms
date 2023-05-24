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
									#
								</th>
								<th>
									 Teacher
								</th>
								<th>
									 Student
								</th>
								<th>
									 Name
								</th>
								<th>
									 Course
								</th>
								<th>
									 History
								</th>
								<th>
									 Status
								</th>
								<th>
									 &nbsp;
								</th>
								</tr>
								</thead>
								<tbody>
																<tr>
									<td colspan="9">

									</td>
								</tr>

								<tr bgcolor="#fffff">
								<td>
									1								</td>
								<td>
									 <b>12:30 pm - 1:00 pm</b>
								</td>
								<td>
									 <b>10:30 am (00:30)</b>
								</td>
								<td>
									 <b>Student test</b>
								</td>
								<td>
									 <b>Reading Quran</b>
								</td>
								<td>
									 <a href="history_course?Course_ID=NjEy"><b>History</b></a>
								</td>
								<td>
								<div class="alert alert-success">Regular</div>								</td>
								<td><a href='time-check?history_id=4997&timezone=Africa/Cairo&Sid=612&Tid=18&Pid=1&TTS=12:30:00&TTE=13:00:00&y=1672243669'' target='_blank'><button class='mb-2 mr-2 btn btn-info'>Activate</button></a> <a href='time-check-leave?history_id=4997&timezone=Africa/Cairo&TTS=12:30:00&TTE=13:00:00''><button class='mb-2 mr-2 btn btn-info'>Leave</button></a>																																 								</td>
							</tr>

								<tr bgcolor="#fffff">
								<td>
									2								</td>
								<td>
									 <b>3:30 pm - 4:00 pm</b>
								</td>
								<td>
									 <b>1:30 pm (00:30)</b>
								</td>
								<td>
									 <b>Student test</b>
								</td>
								<td>
									 <b>Reading Quran</b>
								</td>
								<td>
									 <a href="history_course?Course_ID=NjEy"><b>History</b></a>
								</td>
								<td>
								<div class="alert alert-success">Regular</div>								</td>
								<td><a href='time-check?history_id=4998&timezone=Africa/Cairo&Sid=612&Tid=18&Pid=1&TTS=15:30:00&TTE=16:00:00&y=1672243669'' target='_blank'><button class='mb-2 mr-2 btn btn-info'>Activate</button></a> <a href='time-check-leave?history_id=4998&timezone=Africa/Cairo&TTS=15:30:00&TTE=16:00:00''><button class='mb-2 mr-2 btn btn-info'>Leave</button></a>																																 								</td>
							</tr>
							</tbody>
								</table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    </div>
</div>

@endsection

