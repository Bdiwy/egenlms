@extends('student.layouts.app')
@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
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
              <!-- Menu Section end  -->
              <!-- Main Body Start  --><div class="app-main__outer">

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
                                  <div>List of Classes Today                                    <div class="page-title-subheading">Below is the list of classes scheduled on <b>Saturday 7th January 2023</b>                                    </div>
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
                                          <!--
                                  <form action="search-lesson-new-sa.php" method="get" class="form-horizontal form-row-seperated">
                                          <div class="form-group col-md-12">
                                                              <label class="control-label col-md-6">
                                                              <strong>List of Classes on: </strong></label>
                                                              <div class="col-md-4">
                                                              <input type="date" name="date" id="date" value="2023-01-07" class="form-control" onchange="this.form.submit()"></div>
                                                  </div>
                                                  <input type="hidden" name="pteacher" id="pteacher" value="6" class="form-control" required>
                                          </form>
                                          -->
                                  </h5>


                                      <div class="table-responsive">
                                          <table class="align-middle mb-0 table table-striped table-hover">
                                  <thead>
                                  <tr>
                                  <th>
                                      #
                                  </th>
                                  <th>
                                       Class Time
                                  </th>
                                  <th>
                                       Student Name
                                  </th>
                                  <th>
                                       Teacher Name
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

                                  <tr bgcolor="#fffff">
                                  <td>
                                      1								</td>
                                  <td>
                                       <b>12:00 pm (00:30)</b>
                                  </td>
                                  <td>
                                       <b>Eesa </b>
                                  </td>
                                  <td>
                                       <b>Hassan Yacop</b>
                                  </td>
                                  <td>
                                       <b>Reading Quran</b>
                                  </td>
                                  <td>
                                       <a href="history_course?Course_ID=MzY="><b>History</b></a>
                                  </td>
                                  <td>
                                  <div class="ml-auto badge badge-success"><p class="alert alert-info"> Regular</div>								</td>
                                  <td><a class="invoicelink" href="#invoice" data-toggle="modal" data-target="#invoice" history-id=5778 teacher-id=18><button class="mb-2 mr-2 btn btn-outline-info">Meeting Room</button></a>																</td>
                              </tr>

                                  <tr bgcolor="#fffff">
                                  <td>
                                      2								</td>
                                  <td>
                                       <b>7:00 pm (00:30)</b>
                                  </td>
                                  <td>
                                       <b>Eesa </b>
                                  </td>
                                  <td>
                                       <b>Hassan Yacop</b>
                                  </td>
                                  <td>
                                       <b>Reading Quran</b>
                                  </td>
                                  <td>
                                       <a href="history_course?Course_ID=MzY="><b>History</b></a>
                                  </td>
                                  <td>
                                  <div class="ml-auto badge badge-warning"><p class="alert alert-info">Extra</div>								</td>
                                  <td><a class="invoicelink" href="#invoice" data-toggle="modal" data-target="#invoice" history-id=5782 teacher-id=18><button class="mb-2 mr-2 btn btn-outline-info">Meeting Room</button></a>																</td>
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


                          </div>
                      </div>
                  </div>
                  <!-- Footer end  -->

            </div>
            <!-- Main Body End  -->
            </div>
  </div>


  </body>
  </html>
  @endsection
