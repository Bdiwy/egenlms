    {{-- <script src="https://www.paypal.com/sdk/js?client-id=ARxPZuqelGvrubLpGyw3BTs1XOW-_8pjxiAq3ECBif547SAlaI5BnC1jbX-Jd_ztYzRRpmDwWF3Wlhhx&currency=USD"></script> --}}
    <script src="https://www.paypal.com/sdk/js?client-id=AaKtgwhOxUxgdoVWYdoXWFHVyewnCXF0Fd8qFpw6Ozj7xpjgu5fZJ2g3MT-l8JmmG-LE-PuiHJ6KUF4R&currency={{ $data->currency }}"></script>
    <!-- Set up a container element for the button -->
    <script>
        
      var total ={{$data->price}};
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
            var time = orderData.create_time;
            var amount = orderData.purchase_units[0].amount.value;
            var currency = orderData.purchase_units[0].amount.currency_code;
            var payerName = orderData.payer.name.given_name + " " + orderData.payer.name.surname;
            var payerEmail = orderData.payer.email_address;

            $.ajax({
              url: "",
              type: 'post',
              data: {
                'payee_address':payee_address,
                'orderStatus':orderStatus,
                'transactionId':transactionId,
                'time':time,
                'amount':amount,
                'currency':currency,
                'payerName':payerName,
                'payerEmail':payerEmail,
                '_token': '{{csrf_token()}}'
              },
              dataType: "JSON",
              beforeSend: function () {
                let timerInterval
                Swal.fire({
                  title: 'Auto close alert!',
                  html: 'I will close in <b></b> milliseconds.',
                  timer: 2000,
                  timerProgressBar: true,
                  didOpen: () => {
                    Swal.showLoading()
                    const b = Swal.getHtmlContainer().querySelector('b')
                    timerInterval = setInterval(() => {
                      b.textContent = Swal.getTimerLeft()
                    }, 60000)
                  },
                  willClose: () => {
                    clearInterval(timerInterval)
                  }
                }).then((result) => {
                  /* Read more about handling dismissals below */
                  if (result.dismiss === Swal.DismissReason.timer) {
                    console.log('I was closed by the timer')
                  }
                })
              }, // before
              success: function (data) {
                if (data.status == "1") {
                    Swal.fire({
                      title: 'Done !',
                      text: data.msg,
                      icon: 'success',
                      padding: '2em'
                    })
                  }  else {
                    console.log(data)
                    Swal.fire({
                      title: 'Error',
                      text: data.msg,
                      icon: 'error',
                      padding: '2em'
                    })

                  }
              }, // success
              error: function (data) {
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