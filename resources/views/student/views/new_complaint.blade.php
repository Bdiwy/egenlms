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
                                <form  class="col-md-10 mx-auto" method="post" action="">

                                <input type="hidden" name="pteacher0" size="20" value="Hassan Yacop">
                                <input type="hidden" name="pteacher" size="20" value="18">
                                <input type="hidden" name="pstudent" size="20" value="Eesa">
                                <input type="hidden" name="pname" size="20" value="6">
                                <input type="hidden" name="date" size="20" value="2023-01-08">
                                <input type="hidden" name="time" size="20" value="04:04 am">
                                <input type="hidden" name="ppp" size="20" value="36">
                                <input type="hidden" name="pname1" size="20" value="Emmanuel">
                                <div class="form-group">
                                            <label>Teacher Name</label>
                                                    <div>
                                                    <input type="text" name="tname" id="tname" class="form-control" value="Hassan Yacop" readonly>
                                                    </div>
                                        </div>
                                <div class="form-group">
                                            <label>Student Name</label>
                                            <div>
                                                <input type="text" name="psn" id="psn" class="form-control" value="Eesa" readonly>
                                            </div>
                                        </div>
                                <div class="form-group">
                                            <label>Your Email*</label>
                                            <div>
                                                <input type="email" name="pemail" id="pemail" class="form-control" value="mohamed@student.com" required>
                                            </div>
                                        </div>
                                <div class="form-group">
                                            <label>Complaint*</label>
                                            <div>
                                                <textarea class="form-control" placeholder="Enter your complaint" name="S1" id="S1" required style="height: 73px; width: 375px"></textarea>													</div>
                                        </div>
                                    <div class="form-group">
                            <input type="submit" class="btn btn-primary" name="cmdSubmit" value="Submit">
                        </div>
                    </form>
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
