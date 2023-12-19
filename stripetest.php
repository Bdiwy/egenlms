<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
require ("../includes/dbconnection.php");
include("../includes/main-var.php");
$pnid =base64_decode($_GET["py_id"]);
$sql = "SELECT `invoice`.*, `month`.`month_name`, `statusp`.`status_name`, `currency`.`abv`, `school_yr`.`school_year` FROM `invoice`,`month`,`statusp`,`currency`,`school_yr` WHERE invoice.mon_id=month.month_id and invoice.status=statusp.s_id and invoice.currency_id=currency.currency_id and invoice.y_id=school_yr.year_id HAVING py_id = '$pnid'";
$result = mysqli_query($conn, $sql);
$numberOfRows = mysqli_num_rows($result);
		if ($numberOfRows == 0){
			echo '';
			}
		elseif ($numberOfRows > 0)
			{
			while ($row = mysqli_fetch_assoc($result)){
			$pidy = $row['py_id'];
			$prid = $row['parent_id'];
			$iss = $row['issue'];
			$du = $row['due'];
			$email = $row['email'];
			$fe = $row['fee'];
			$fe_add = $row['invoice_add'];
			$sts = $row['status_name'];
			$mon = $row['month_name'];
			$s = $row['status'];
			$cuan = $row['abv'];
			$cuanid = $row['currency_id'];
			$order = $row['order_num'];
			$anote = $row['add_note'];
			$ayear = $row['school_year'];
			$aname = $row['parent_name'];

			}
			}
$famID=$pidy;
$famAmu=$fe+$fe_add;
$famAcc=$cuan;
$fammon=$mon.'-'.$ayear;
$famEmail=$email;
//require_once('stripe-php/init.php');
require 'stripe/Stripe.php';

// old value
// $publishable_key 	= "pk_live_51MOpYzKZNATFHdjlpHjW1j2xXSQZgf8tefJnapw34nP4SLXX9DBi6yQoyjXkXuEEAxPMbG2CnUuUzOxaHXsuWdqn00JV5l1qi2";
// $secret_key			= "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";

$publishable_key 	= "pk_live_51OBsmTAE9SwSlnUEceXQadITCIVSg60OPL99f0LttTmqeDSmr9z3Ug1uImiyavr0smS0fFltvERf39b203gW8Zj900JJ4HfQWk";
$secret_key			= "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";

if(isset($_POST['stripeToken'])){
	Stripe::setApiKey($secret_key);
	$description 	= $_POST['itemName'];
	$amount_cents 	= $_POST['itemPrice'];
	$tokenid		= $_POST['stripeToken'];



	try {
	    $customer = Stripe_Customer::create(array(
        'name' => $_POST['holdername'],
        'email' => $_POST['email'],
        'source'  => $tokenid
    ));
		$charge 		= Stripe_Charge::create(array(
		"customer" => $customer->id,
		"amount" 		=> $amount_cents,
		"currency" 		=> $cuan,
		"description" 	=> $description)
		);

		$id			= $charge['id'];
		$amount 	= $charge['amount'];
        $balance_transaction = $charge['balance_transaction'];
        $currency 	= $charge['currency'];
        $status 	= $charge['status'];
        $date 	= date("Y-m-d H:i:s");

		$result = "succeeded";

		/* You can save the above response in DB */
		header("location: https://system.quranspirit.com/accounts/confirm.php?py_id=".$_POST['orderID']."&refno=".$balance_transaction."");
		exit;

		}catch(Stripe_CardError $e) {
			$error = $e->getMessage();
			$result = "declined";
			header("location: https://system.quranspirit.com/accounts/declined-stripe.php?py_id=".$error."&refno=".$result."");
		}
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title><?php echo $title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no"
    />
    <meta name="description" content="Tables are the backbone of almost all web applications.">

    <!-- Disable tap highlight on IE -->
    <meta name="msapplication-tap-highlight" content="no">

<link href="./main.8d288f825d8dffbbe55e.css" rel="stylesheet">

</head>
<body>

                <div class="scrollbar-sidebar">
                    <div class="app-sidebar__inner">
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
                                <div>Payment Page (Direct Payment Link)!
                                    <div class="page-title-subheading">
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
                                <div class="card-body"><h5 class="card-title">Total Payment Amount for the selected invoice(s) <b><?php echo $cuan; ?> <?php echo $fe+$fe_add; ?>/-</b></h5>
                                	<form class="col-md-10 mx-auto" action="" method="post" name="cardpayment" id="payment-form">
                            <input type="hidden" name="p_id" size="20" value="<?php echo $prid; ?>">
										<input type="hidden" name="p_name" size="20" value="<?php echo $aname; ?>">
										<div class="form-group">
															<label>Cardholder Name*</label>
															<div>
															<input class="form-control" type="text" name="holdername" id="name" value="<?php echo $aname; ?>">															</div>
												</div>
												<div class="form-group">
															<label>Email*</label>
															<div>
															<input class="form-control" type="email" name="email" id="email" value="<?php echo $email; ?>">															</div>
												</div>
												<div class="form-group">
															<label>Card Number*</label>
															<div>
															<input name="cardnumber" id="card" class="form-control" type="text" maxlength="16" data-stripe="number" required />														</div>
												</div>
												<div class="form-group">
															<label>Expiry Month / Year & CVV*</label>
															<div>
															<div class="col-md-2">
														<select name="month" id="month" class="form-control" data-stripe="exp_month">
									<option value="01">01</option>
									<option value="02">02</option>
									<option value="03">03</option>
									<option value="04">04</option>
									<option value="05">05</option>
									<option value="06">06</option>
									<option value="07">07</option>
									<option value="08">08</option>
									<option value="09">09</option>
									<option value="10">10</option>
									<option value="11">11</option>
									<option value="12">12</option>
								</select>
								<select name="year" id="year" class="form-control" data-stripe="exp_year">
									<option value="19">2019</option>
									<option value="20">2020</option>
									<option value="21">2021</option>
									<option value="22">2022</option>
									<option value="23">2023</option>
									<option value="24">2024</option>
									<option value="25">2025</option>
									<option value="26">2026</option>
									<option value="27">2027</option>
									<option value="28">2028</option>
									<option value="29">2029</option>
									<option value="30">2030</option>
								</select>
								<input name="cvv" id="cvv" class="form-control" type="text" placeholder="CVV" data-stripe="cvc" required />
													</div>

													</div>
												</div>
												<div class="form-group">
                                  <b><font style="color:red; font-size:30px;"><div class="payment-errors"></div></font></b>
                                </div>

												<input type="hidden" name="itemName" value="<?php echo $aname; ?>-<?php echo $email; ?> for <?php echo $fammon; ?>" class="form-control" />
                                                <input type="hidden" name="itemNumber" value="<?php echo $site_nameC; ?> Month Fee" class="form-control" />
                                                <input type="hidden" name="itemPrice" value="<?php echo round($famAmu, 0); ?>00" class="form-control" />
                                                <input type="hidden" name="currency" value="<?php echo $cuan; ?>" class="form-control" />
                                                <input type="hidden" name="orderID" value="<?php echo $famID; ?>" class="form-control" />
											<div class="form-group">
                                    <button type="submit" class="btn btn-primary submit" id="makePayment" value="Make Payment">Make Payment</button>
                                </div>
										</form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Table Row End -->

                </div>
                <!-- App inner end -->
          </div>
          <!-- Main Body End  -->
          </div>
</div>


<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script type="text/javascript">
	Stripe.setPublishableKey('<?php print $publishable_key; ?>');

	$(function() {
	  var $form = $('#payment-form');
	  $form.submit(function(event) {
		// Disable the submit button to prevent repeated clicks:
		$form.find('.submit').prop('disabled', true);

		// Request a token from Stripe:
		Stripe.card.createToken($form, stripeResponseHandler);

		// Prevent the form from being submitted:
		return false;
	  });
	});

	function stripeResponseHandler(status, response) {
	  // Grab the form:
	  var $form = $('#payment-form');

	  if (response.error) { // Problem!

		// Show the errors on the form:
		$form.find('.payment-errors').text(response.error.message);
		$form.find('.submit').prop('disabled', false); // Re-enable submission

	  } else { // Token was created!

		// Get the token ID:
		var token = response.id;

		// Insert the token ID into the form so it gets submitted to the server:
		$form.append($('<input type="hidden" name="stripeToken">').val(token));

		// Submit the form:
		$form.get(0).submit();
	  }
	};

</script>
</body>
</html>
