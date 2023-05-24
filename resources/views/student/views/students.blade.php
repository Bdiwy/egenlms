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
            <div class="row">
                <div class="col-lg-12">
                    <div class="main-card mb-3 card">
                        <div class="card-body"><h5 class="card-title"></h5>
                            <div class="table-responsive">
                                <table class="align-middle mb-0 table table-striped table-hover">
                        <thead>
                        <tr>
                        <th>
                             #
                        </th>
                        <th>
                             Student Name
                        </th>
                        <th>
                             Course
                        </th>
                        <th>
                             Class History
                        </th>
                        <th>
                             Progress
                        </th>
                        <th>
                             Schedule
                        </th>
                        <th>
                             Status
                        </th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr bgcolor="">
                        <td>
                             1								</td>
                        <td>
                             <i class="fa fa-check font-green"></i> Eesa								</td>
                        <td>
                             <a href='course-material-lesson?c_id=2'>Reading Quran</a>
                        </td>
                        <td>
                             <a href="{{ route('student.history_course') }}"><button class="mb-2 mr-2 btn btn-info">History</button></a>
                        </td>
                        <td>
                             <a href="{{ route('student.reports') }}"><button class="mb-2 mr-2 btn btn-warning">See Reports</button></a>
                        </td>
                        <td>
                             <a href="{{ route('student.student_schedule') }}"><button class="mb-2 mr-2 btn btn-danger">Schedule</button></a>
                        </td>
                        <td><div class="ml-auto badge badge-success"><p class="alert alert-info">Regular</div>								</td>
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

</body>
</html>

