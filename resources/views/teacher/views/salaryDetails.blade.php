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
                        <tr>
                        <th>
                             <div class="label label-info">Hassan Yacop</div>
                        </th>
                        <th colspan="5" class="auto-style1">
                             EARNED INCOME
                        </th>
                        <th colspan="2" class="auto-style1">
                             DIRECT INCOME
                        </th>
                        <th rowspan="2" class="auto-style2 success">
                            TOTAL
                        </th>
                        <th colspan="4" class="auto-style1">
                             FINES &amp; DEDUCTIONS
                        </th>
                        <th rowspan="2" class="auto-style2 danger">
                             TOTAL
                        </th>
                        <th rowspan="2" class="auto-style2 warning">
                             PAID
                        </th>
                        </tr>
                        <tr>
                        <th>
                            Month-Year
                        </th>
                        <th class="auto-style2 success">
                             Fixed
                        </th>
                        <th class="auto-style2 success">
                             Class
                        </th>
                        <th class="auto-style2 success">
                             Hour
                        </th>
                        <th class="auto-style2 success">
                             Slot
                        </th>
                        <th class="auto-style2 success">
                             CSR
                        </th>
                        <th class="auto-style2 success">
                             <span title="Salary Adjustment Additions">ADJ</span>
                        </th>
                        <th class="auto-style2 success">
                             <span title="All Types of Allowance">ALW</span>
                        </th>
                        <th class="auto-style2 danger">
                             <span title="Salary Adjustment Deductions">ADJ</span>
                        </th>
                        <th class="auto-style2 danger">
                             Leave
                        </th>
                        <th class="auto-style2 danger">
                             Eobi
                        </th>
                        <th class="auto-style2 danger">
                             Tax
                        </th>
                        </tr>
                        </thead>
                        <tbody>
                                                        <tr>
                        <td>
                             <b><a href="salary-details-employees?sal_id=75&month=November-2022&teach_id=18">November-2022</a></b>
                        </td>
                        <td class="auto-style2 success">
                             0								</td>
                        <td class="auto-style2 success">
                             <span title="Class Rate = 0&#13;Total Classes = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <span title="Hour Rate = 3.5&#13;Total Hours = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <span title="Slab Rate = 3.5&#13;Total Hours = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <span title="CSR Rate = 0&#13;Total Students = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <a class="fine" href="#fine-d" data-toggle="modal" data-target="#fine-d" data-id="18" data-month="2022-11-01" data-year="2022-11-30" data-type="2,4,5,6,7" data-name="All Additions (Bonus, Gift, Arrears, Reduction in Fine, Others)">0</a>
                        </td>
                        <td class="auto-style2 success">
                             <span title="Residence Allowance = 0&#13;Medical Allowance = 0&#13;Entertainment Allowance = 0&#13;Miscellaneous Allowance = 0">0</span>
                        </td>
                        <td class="auto-style2 success">
                            <b>0</b>
                        </td>
                        <td class="auto-style2 danger">
                             <a class="fine" href="#fine-d" data-toggle="modal" data-target="#fine-d" data-id="18" data-month="2022-11-01" data-year="2022-11-30" data-type="1,3,8" data-name="All Deductions (Fines, Advance, Others)">0</a>
                        </td>
                        <td class="auto-style2 danger">
                             <a class="leaves" href="#leaves-d" data-toggle="modal" data-target="#leaves-d" data-id="18" data-month="" data-year="" data-amu="0">0</a>
                        </td>
                        <td class="auto-style2 danger">
                             0								</td>
                        <td class="auto-style2 danger">
                             0								</td>
                        <td class="auto-style2 danger">
                             <b>0</b>
                        </td>
                        <td class="auto-style2 warning">
                             <b>0</b>(USD)
                        </td>
                    </tr>
                                                    <tr>
                        <td>
                             <b><a href="salary-details-employees?sal_id=41&month=October-2022&teach_id=18">October-2022</a></b>
                        </td>
                        <td class="auto-style2 success">
                             0								</td>
                        <td class="auto-style2 success">
                             <span title="Class Rate = 0&#13;Total Classes = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <span title="Hour Rate = 3.5&#13;Total Hours = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <span title="Slab Rate = 3.5&#13;Total Hours = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <span title="CSR Rate = 0&#13;Total Students = ">0</span>
                        </td>
                        <td class="auto-style2 success">
                             <a class="fine" href="#fine-d" data-toggle="modal" data-target="#fine-d" data-id="18" data-month="2022-10-01" data-year="2022-10-31" data-type="2,4,5,6,7" data-name="All Additions (Bonus, Gift, Arrears, Reduction in Fine, Others)">0</a>
                        </td>
                        <td class="auto-style2 success">
                             <span title="Residence Allowance = 0&#13;Medical Allowance = 0&#13;Entertainment Allowance = 0&#13;Miscellaneous Allowance = 0">0</span>
                        </td>
                        <td class="auto-style2 success">
                            <b>0</b>
                        </td>
                        <td class="auto-style2 danger">
                             <a class="fine" href="#fine-d" data-toggle="modal" data-target="#fine-d" data-id="18" data-month="2022-10-01" data-year="2022-10-31" data-type="1,3,8" data-name="All Deductions (Fines, Advance, Others)">0</a>
                        </td>
                        <td class="auto-style2 danger">
                             <a class="leaves" href="#leaves-d" data-toggle="modal" data-target="#leaves-d" data-id="18" data-month="" data-year="" data-amu="0">0</a>
                        </td>
                        <td class="auto-style2 danger">
                             0								</td>
                        <td class="auto-style2 danger">
                             0								</td>
                        <td class="auto-style2 danger">
                             <b>0</b>
                        </td>
                        <td class="auto-style2 warning">
                             <b>0</b>(USD)
                        </td>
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
</html><!-- Large modal start -->
