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
                             Date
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
                             See Report
                        </th>
                        </tr>
                        </thead>
                        <tbody>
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
        @endsection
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
<div class="modal fade bd-example-modal-lg" id="allocation-c" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">

</div>
</div>
</div>
<!-- Large modal end  -->
<script>
$('.allocation').click(function(){
var famID=$(this).attr('data-id');

$.ajax({url:"allocate-test.php?famID="+famID,cache:false,success:function(result){
$(".modal-content").html(result);
}});
});
</script>
