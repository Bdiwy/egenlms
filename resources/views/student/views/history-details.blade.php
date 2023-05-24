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
                        <div>Lesson History                                    <div class="page-title-subheading">History Detail of                                     </div>
                        </div>
                    </div>
                    </div>
            </div>
            <!-- Page Title End-->
            <!-- Table Row Start-->
            <div class="row">
                <div class="col-lg-12">
                    <div class="main-card mb-3 card">
                        <div class="card-body"><h5 class="card-title"></h5>
                                                <div class="row">
            <div class="col-md-6">
            <div class="portlet light">
                            <h4>
                            <font color="#44B6AE"> <b>Class Details:</b></font>
                            </h4>
                            <div id="mytable" class="table-responsive">
                        <table class="table table-hover">
                        <tbody>
                        <tr>
                        <td>Student:</td>
                        <td> <b><a href="parent-accounts-profile?parent_id=Ng==">Eesa</a></b></td>
                        </tr>
                        <tr>
                        <td>Teacher:</td>
                        <td> <b><a href="teacher-accounts-profile?profile_no=MTg=">Hassan Yacop</a></b></td>
                        </tr>
                        <tr>
                        <td>Date:</td>
                        <td> <b>2023-01-07</b></td>
                        </tr>
                        <tr>
                        <td>Start:</td>
                        <td> <b>02:19:53 am</b></td>
                        </tr>
                        <tr>
                        <td>End:</td>
                        <td> <b>02:19:53 am</b></td>
                        </tr>
                        <tr>
                        <td>Duration:</td>
                        <td> <b>0 hours, 0 mins, 0 sec </b></td>
                        </tr>
                        <tr>
                        <td>Class Status:</td>
                        <td><b><span class="label label-sm label-success">Regular</span>
                        <span class="label label-sm label-success">Pending</span>
                        <span class="label label-sm label-danger">{Re-Scheduled on (2023-01-08)}</span>
                        </b> </td>
                        </tr>
                        <tr>
                        </tr>
                        <tr>
                        <td>Remarks:</td>
                        <td> <b>N-A</b></td>
                        </tr>
                        </tbody>
                        </table>
                        <h4>
                            <font color="#44B6AE"> <b>Regular Lesson Details:</b></font>
                            </h4>
                        <table class="table table-hover">
                        <tbody>
                        <tr>
                        <td>Course:</td>
                        <td><b>Reading Quran</b></td>
                        </tr>
                        <tr>
                        <td>Lesson Page:</td>
                        <td><b>N-A</b>&nbsp;&nbsp;<a href="lesson-page?c_id=100&did=2"></a></td>
                        </tr>
                        <tr>
                        <td>Discription:</td>
                        <td>
                        <b></b>								</td>
                        </tr>
                        <tr>
                        <td>Home Work:</td>
                        <td>
                        <b></b>								</td>
                        </tr>
                        </tbody>
                        </table>
                        <h4>
                            <font color="#44B6AE"> <b>Additional Lesson Details:</b></font>
                            </h4>
                        <table class="table table-hover">
                        <tbody>
                        <tr>
                        <td>Course:</td>
                        <td><b>Hifz-E-Quran</b></td>
                        </tr>
                        <tr>
                        <td>Lesson Page:</td>
                        <td><b>N-A</b>&nbsp;&nbsp;<a href="lesson-page?c_id=100&did=128"></a></td>
                        </tr>
                        <tr>
                        <td>Discription:</td>
                        <td>
                        <b>N/A</b>
                        </td>
                        </tr>
                        </tbody>
                        </table>
                        </div>
            <!-- END SAMPLE TABLE PORTLET-->
    </div>
    </div>
                                            <div class="row">
            <div class="col-md-6">
            <div class="portlet light">
                            <h4>
                            <font color="#44B6AE"> <b>Class Details:</b></font>
                            </h4>
                            <div id="mytable" class="table-responsive">
                        <table class="table table-hover">
                        <tbody>
                        <tr>
                        <td>Student:</td>
                        <td> <b><a href="parent-accounts-profile?parent_id=Ng==">Eesa</a></b></td>
                        </tr>
                        <tr>
                        <td>Teacher:</td>
                        <td> <b><a href="teacher-accounts-profile?profile_no=MTg=">Hassan Yacop</a></b></td>
                        </tr>
                        <tr>
                        <td>Date:</td>
                        <td> <b>2023-01-07</b></td>
                        </tr>
                        <tr>
                        <td>Start:</td>
                        <td> <b>02:19:53 am</b></td>
                        </tr>
                        <tr>
                        <td>End:</td>
                        <td> <b>02:19:53 am</b></td>
                        </tr>
                        <tr>
                        <td>Duration:</td>
                        <td> <b>0 hours, 0 mins, 0 sec </b></td>
                        </tr>
                        <tr>
                        <td>Class Status:</td>
                        <td><b><span class="label label-sm label-success">Regular</span>
                        <span class="label label-sm label-success">Pending</span>
                        <span class="label label-sm label-danger"></span>
                        </b> </td>
                        </tr>
                        <tr>
                        </tr>
                        <tr>
                        <td>Remarks:</td>
                        <td> <b>N-A</b></td>
                        </tr>
                        </tbody>
                        </table>
                        <h4>
                            <font color="#44B6AE"> <b>Regular Lesson Details:</b></font>
                            </h4>
                        <table class="table table-hover">
                        <tbody>
                        <tr>
                        <td>Course:</td>
                        <td><b>Reading Quran</b></td>
                        </tr>
                        <tr>
                        <td>Lesson Page:</td>
                        <td><b>N-A</b>&nbsp;&nbsp;<a href="lesson-page?c_id=100&did=2"></a></td>
                        </tr>
                        <tr>
                        <td>Discription:</td>
                        <td>
                        <b></b>								</td>
                        </tr>
                        <tr>
                        <td>Home Work:</td>
                        <td>
                        <b></b>								</td>
                        </tr>
                        </tbody>
                        </table>
                        <h4>
                            <font color="#44B6AE"> <b>Additional Lesson Details:</b></font>
                            </h4>
                        <table class="table table-hover">
                        <tbody>
                        <tr>
                        <td>Course:</td>
                        <td><b>Hifz-E-Quran</b></td>
                        </tr>
                        <tr>
                        <td>Lesson Page:</td>
                        <td><b>N-A</b>&nbsp;&nbsp;<a href="lesson-page?c_id=100&did=128"></a></td>
                        </tr>
                        <tr>
                        <td>Discription:</td>
                        <td>
                        <b>N/A</b>
                        </td>
                        </tr>
                        </tbody>
                        </table>
                        </div>
            <!-- END SAMPLE TABLE PORTLET-->
    </div>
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
        @endsection
        <!-- Footer end  -->

  </div>
  <!-- Main Body End  -->
  </div>
</div>
<div class="app-drawer-overlay d-none animated fadeIn"></div><script type="text/javascript" src="./assets/scripts/main.8d288f825d8dffbbe55e.js"></script>
</body>
</html>
