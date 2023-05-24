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
                                <form id="signupForm" class="col-md-10 mx-auto" method="post" action="class-report-definer">
                                <div class="form-group">
                                                    <label>From</label>
                                                    <div>
                                                    <input type="date" name="date1" id="date1" max="2022-12-29" class="form-control" required>															</div>
                                        </div>
                                        <div class="form-group">
                                                    <label>To</label>
                                                    <div>
                                                    <input type="date" name="date2" id="date2" max="2022-12-29" class="form-control" required>															</div>
                                        </div>
                                        <div class="form-group">
                                                    <label>Report Type</label>
                                                    <div>
                                                    <select required class="form-control" name="type"  id="type" onchange="javascript: return optionList49_SelectedIndex()">
                                          <option value="1">Group by Student</option>
                                        <option value="2">Group by Date</option>
                                          </select>
                                                    </div>
                                        </div>
                                        <input type="hidden" name="pteacher" id="pteacher" value="18" class="form-control" required>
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
