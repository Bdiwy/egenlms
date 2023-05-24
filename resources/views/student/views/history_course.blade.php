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
                        <div>Class History of Eesa for January-2023                                    <div class="page-title-subheading">History Details                                    </div>
                        </div>
                    </div>
                    <div class="page-title-actions">
                        <div class="d-inline-block dropdown">
                        <a href="#invoice" data-toggle="modal" data-target="#invoice"><button class="mb-2 mr-2 btn btn-shadow btn-danger">Search for Previous Month</button></a>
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
                                <table class="mb-0 table">
                        <thead>
                        <tr>
                        <th>
                             Date/Day
                        </th>
                        <th>
                             Classes
                        </th>
                        <th>
                             Details
                        </th>
                        </tr>
                        </thead>

                        <tbody>

                        <tr bgcolor="#fff">
                        <td>2023-01-01 - Sun</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-02 - Mon</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-03 - Tue</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-04 - Wed</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-05 - Thu</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-06 - Fri</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#BCF5A9">
                        <td>2023-01-07 - Sat</td>
                        <td><div class="ml-auto badge badge-danger"><i class="fa fa-check"></i> 0:0:0  (Hassan Yacop)</div> </td>
                        <td><a href="{{ route('student.history_details') }}"><button class="mb-2 mr-2 btn btn-outline-info">See Details</button></a><a href="{{ route('student.history_details') }}"><button class="mb-2 mr-2 btn btn-outline-info">See Details</button></a></td>
                        </tr>

                        <tr bgcolor="#BCF5A9">
                        <td>2023-01-08 - Sun</td>
                        <td><div class="ml-auto badge badge-danger"> 0:0:0  (Hassan Yacop)</div> </td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-09 - Mon</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-10 - Tue</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-11 - Wed</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-12 - Thu</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-13 - Fri</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-14 - Sat</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-15 - Sun</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-16 - Mon</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-17 - Tue</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-18 - Wed</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-19 - Thu</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-20 - Fri</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-21 - Sat</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-22 - Sun</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-23 - Mon</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-24 - Tue</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-25 - Wed</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-26 - Thu</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-27 - Fri</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-28 - Sat</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-29 - Sun</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-30 - Mon</td>
                        <td></td>
                        <td></td>
                        </tr>

                        <tr bgcolor="#fff">
                        <td>2023-01-31 - Tue</td>
                        <td></td>
                        <td></td>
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
<div class="app-drawer-overlay d-none animated fadeIn"></div><script type="text/javascript" src="./assets/scripts/main.8d288f825d8dffbbe55e.js"></script>
</body>
</html><!-- Large modal start -->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js"></script>
<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery-throttle-debounce/1.1/jquery.ba-throttle-debounce.min.js"></script>
<div class="modal fade bd-example-modal-lg" id="invoice" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Search for Previous Month</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form id="signupForm" class="col-md-10 mx-auto" method="post" action="history_course_search">
        <input type="hidden" id="Course_ID" name="Course_ID"  value="36" />
                        <div class="form-group">
                            <label for="lastname">Month</label>
                            <div>
                                <select required class="form-control" name="month_id"  id="month_id">

                                                              <option value="1">January </option>
<option value="2">February </option>
<option value="3">March </option>
<option value="4">April </option>
<option value="5">May </option>
<option value="6">June </option>
<option value="7">July </option>
<option value="8">August </option>
<option value="9">September </option>
<option value="10">October </option>
<option value="11">November </option>
<option value="12">December </option>
</select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="lastname">Year</label>
                            <div>
                                <select required class="form-control" name="year_id"  id="year_id">
                                                          <option value="2014">2014 </option>
<option value="2015">2015 </option>
<option value="2016">2016 </option>
<option value="2017">2017 </option>
<option value="2018">2018 </option>
<option value="2019">2019 </option>
<option value="2020">2020 </option>
<option value="2021">2021 </option>
<option value="2022">2022 </option>
<option value="2023">2023 </option>
<option value="2024">2024 </option>
<option value="2025">2025 </option>
</select>
                            </div>
                        </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name ="submit" class="btn btn-primary">Search</button>
    </div>
    </form>
</div>
</div>
</div>
<!-- Large modal end  -->
@endsection
