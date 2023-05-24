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
                              <form action="payment-paypal?&yyyyy=1673143904" method="POST">
                <input type='hidden' name='cur_m' value='GBP' />
                <input type='hidden' name='cur_n' value='2' />
                <h5><b><span class="label label-warning"><b>Please select one or more invoices to pay by click on PAY NOW BUTTON</b></span></b></h5>
                <h3><button class="mb-2 mr-2 btn btn-outline-success">Pay Now (Monthly)</button></h3>
                <div class="portlet-body">
                    <div id="mytable" class="table-responsive">
                        <table class="table table-hover">
                        <thead>
                        <tr>
                        <th>
                            #
                        </th>
                        <th>
                            Month
                        </th>
                        <th class="hidden-xs">
                            Issue date
                        </th>
                        <th>
                            Due Date
                        </th>
                        <th>
                            Paid Date
                        </th>
                        <th>
                            Amount
                        </th>
                        <th>
                            Status
                        </th>
                        </tr>
                                                </thead>
                                                <tbody>
                                                        </tbody>
                        </table>
                    </div>
                </div>
                </form>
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
</html><script language="javascript" >
var form = document.forms[0];
//purpose?: to retrieve what users last input on the field..
form.pdept.value = ("10");
//alert (form.pCityM.value);
</script>
