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
                                <form  class="col-md-10 mx-auto" method="GET" action="{{ route('student.new_complaint') }}">
                                <div class="form-group">
                                                    <label>Select Student</label>
                                                    <div>
                                                    <select required class="form-control" name="pdept"  id="pdept" >

              <option value="36">Eesa </option>
</select>															</div>
                                        </div>
                                    <div class="form-group">
                            <button type="submit" class="btn btn-primary" name="cmdSubmit" value="Sign up">Submit</button>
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
