    <script
        src="https://www.paypal.com/sdk/js?client-id=AbwezBUX1Y50T_oMnLLA2651_JM7J8wtOPukCyr-GcaWKaEQbc3f2jyg8lCGSB7zF-5TK-ydUvyDlkBR&currency={{ $data->currency }}">
    </script>
    <script>
        var total = {{ $data->price }};
        paypal.Buttons({

            style: {
                shape: 'pill',
                color: 'silver',
                layout: 'vertical',
                label: 'checkout',

            },

            // Sets up the transaction when a payment button is clicked
            createOrder: (data, actions) => {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: total // Can also reference a variable or function
                        },
                    }]
                })
            },
            // Finalize the transaction after payer approval
            onApprove: (data, actions) => {
                return actions.order.capture().then(function(orderData) {
                        var payee_address = orderData.purchase_units[0].payee.email_address;
                        var orderStatus = orderData.status;
                        var transactionId = orderData.id;
                        var serial = "{{$data->serial}}";
                        var amount = orderData.purchase_units[0].amount.value;
                        var currency = orderData.purchase_units[0].amount.currency_code;
                        var route = "/student/invoices/status/success";
                        // Append the input element to the form
                        $.ajax({
                            url: link + route,
                            method: 'post',
                            data: {
                                'payee_address': payee_address,
                                'orderStatus': orderStatus,
                                'transactionId': transactionId,
                                'amount': amount,
                                'serial': serial,
                                'currency': currency,
                                '_token': "{{ csrf_token() }}"
                            },
                            dataType: "JSON",
                            beforeSend: function() {
                                Swal.fire({
                                    title: 'Progress',
                                    html: 'This will be closed automatically',
                                    // timer: 2000,
                                    timerProgressBar: true,
                                    didOpen: () => {
                                        Swal.showLoading()
                                    },
                                })
                            }, // before
                            success: function(data) {
                                if (data.status == "1") {
                                    Swal.fire({
                                        title: 'Done !',
                                        text: data.msg,
                                        icon: 'success',
                                        padding: '2em'
                                    })
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: data.msg,
                                        icon: 'error',
                                        padding: '2em'
                                    })

                                }
                            }, // success
                            error: function(data) {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.msg,
                                    icon: 'error',
                                    padding: '2em'
                                })
                            }
                        }); // ajax
                });
        },

        onError: function(err) {
            console.log(err);
        }
        }).render('#paypal-button-container');
    </script>
