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
                    <div class="alert alert-danger"><strong>Note!</strong> Each friend/family referred by you will be your contribution to spreading Words of Allah. At EduSystem.app you will get a discount of 20% in your next invoice.</div>                                <div class="card-body"><h5 class="card-title"></h5>
                                <form id="form1" class="col-md-10 mx-auto" method="post" action="submit-refferal">
                                <input type="hidden" name="p_id" size="20" value="6">
                                <input type="hidden" name="p_name" size="20" value="Emmanuel">
                                <div class="form-group">
                                            <label>Name*</label>
                                            <div>
                                                <input type="text" name="name" id="name" class="form-control" required>
                                            </div>
                                        </div>
                                <div class="form-group">
                                            <label>Email*</label>
                                            <div>
                                                <input type="email" name="email" id="email" class="form-control" required>
                                            </div>
                                        </div>
                                <div class="form-group">
                                            <label>Phone*</label>
                                            <div>
                                                <input type="text" name="phone" id="phone" class="form-control" required>
                                            </div>
                                        </div>

                                <div class="form-group">
                                            <label>Your Relation</label>
                                            <div>
                                                <input type="text" name="relation" id="relation" class="form-control">
                                            </div>
                                        </div>
                                <div class="form-group">
                                            <label>Any Comment</label>
                                            <div>
                                                <textarea class="form-control" name="comments" id="comments"></textarea>													</div>
                                        </div>
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-9">
                                                <button type="submit" class="btn btn-primary" name="cmdSubmit" value="Sign up">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                </div>
                    </div>
                </div>
            </div>
            @endsection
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
</html>
