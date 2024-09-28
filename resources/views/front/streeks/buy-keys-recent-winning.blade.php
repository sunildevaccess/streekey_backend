@extends('front.layouts.default')
@section('content')
<script src="https://www.paypal.com/sdk/js?client-id=ATiGTxy50GyIAKNxjHH3_4z3UpA0dNWVFVc4ZxipdDMiI4gKQ6ziWIxhSX0pqFC8dce0VavX4sho2iFr"></script>

<div class="wraper-inner bg-grey space-home">
   <div class="">
      <div class="header-tabs header-tabs-space">
         <div class="container">
            <h2 class="inner-title text-center">Buy Keys</h2>
            <div class="current-total-bal">
               <h4 class="cureent-title">Current Total Balance: <b class="text-green">$136.00</b></h4>
               <a class="common-btn green-btn hvr-sweep-to-right" data-toggle="modal" data-target="#add-key">Add Keys</a>
            </div>
            <div class="tabs-comm">
               <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item">
                     <a class="nav-link active" id="tab-1" data-toggle="tab" href="#tab1" role="tab" aria-controls="home" aria-selected="true">Recent Winning</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" id="tab-2" data-toggle="tab" href="#tab2" role="tab" aria-controls="profile" aria-selected="false">Withdraw to bank account</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" id="tab-3" data-toggle="tab" href="#tab3" role="tab" aria-controls="profile" aria-selected="false">Withdraw to Transaction History</a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
      <div class="container">
         <div class="tab-content mt-5 pt-4" id="myTabContent">
            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-1">
               <div class="row">
                  <div class="col-md-6">
                     <div class="upcoming-box-main">
                        <div class="upcoming-box">
                           <div class="upcoming-box-L">
                              <figure><img src="{{WEBSITE_FRONT_IMG_URL}}upcoming-2.png"></figure>
                           </div>
                           <div class="upcoming-box-R">
                              <div class="upcoming-box-R-top">
                                 <div class="upcoming-box-R-top-left">
                                    <small class="tag-no">#12345</small>
                                    <h4 class="title-name-up">Streeks Name</h4>
                                 </div>
                                 <div class="upcoming-box-R-top-right">
                                    <span class="price small-price">$20.00</span>
                                    <small class="paid-position">Paid Position: 5</small>
                                 </div>
                              </div>
                              <div class="upcoming-text mt-2">
                                 <span class="user-registarion">Winning Amount : $100 | Users Registered: 10/100</span>
                              </div>
                              <div class="upcoming-box-R-middle">
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>publish</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>START/registration closed</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="upcoming-box-main">
                        <div class="upcoming-box">
                           <div class="upcoming-box-L">
                              <figure><img src="{{WEBSITE_FRONT_IMG_URL}}upcoming-1.png"></figure>
                           </div>
                           <div class="upcoming-box-R">
                              <div class="upcoming-box-R-top">
                                 <div class="upcoming-box-R-top-left">
                                    <small class="tag-no">#12345</small>
                                    <h4 class="title-name-up">Streeks Name</h4>
                                 </div>
                                 <div class="upcoming-box-R-top-right">
                                    <span class="price small-price">$20.00</span>
                                    <small class="paid-position">Paid Position: 5</small>
                                 </div>
                              </div>
                              <div class="upcoming-text mt-2">
                                 <span class="user-registarion">Winning Amount : $100 | Users Registered: 10/100</span>
                              </div>
                              <div class="upcoming-box-R-middle">
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>publish</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>START/registration closed</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="upcoming-box-main">
                        <div class="upcoming-box">
                           <div class="upcoming-box-L">
                              <figure><img src="{{WEBSITE_FRONT_IMG_URL}}upcoming-3.png"></figure>
                           </div>
                           <div class="upcoming-box-R">
                              <div class="upcoming-box-R-top">
                                 <div class="upcoming-box-R-top-left">
                                    <small class="tag-no">#12345</small>
                                    <h4 class="title-name-up">Streeks Name</h4>
                                 </div>
                                 <div class="upcoming-box-R-top-right">
                                    <span class="price small-price">$20.00</span>
                                    <small class="paid-position">Paid Position: 5</small>
                                 </div>
                              </div>
                              <div class="upcoming-text mt-2">
                                 <span class="user-registarion">Winning Amount : $100 | Users Registered: 10/100</span>
                              </div>
                              <div class="upcoming-box-R-middle">
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>publish</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>START/registration closed</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="upcoming-box-main">
                        <div class="upcoming-box">
                           <div class="upcoming-box-L">
                              <figure><img src="{{WEBSITE_FRONT_IMG_URL}}upcoming-4.png"></figure>
                           </div>
                           <div class="upcoming-box-R">
                              <div class="upcoming-box-R-top">
                                 <div class="upcoming-box-R-top-left">
                                    <small class="tag-no">#12345</small>
                                    <h4 class="title-name-up">Streeks Name</h4>
                                 </div>
                                 <div class="upcoming-box-R-top-right">
                                    <span class="price small-price">$20.00</span>
                                    <small class="paid-position">Paid Position: 5</small>
                                 </div>
                              </div>
                              <div class="upcoming-text mt-2">
                                 <span class="user-registarion">Winning Amount : $100 | Users Registered: 10/100</span>
                              </div>
                              <div class="upcoming-box-R-middle">
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>publish</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                                 <div class="calander-box">
                                    <figure><i class="ri-calendar-line"></i></figure>
                                    <figcaption>
                                       <h6>START/registration closed</h6>
                                       <p>01-11-2021 &amp; 11:00 AM</p>
                                    </figcaption>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab-2">
               <div class="enter-key-withdraw">
                  <div class="form-group">
                     <h4 class="text-center withdraw-title pb-4 pt-5">Enter Key to withdraw</h4>
                     <form class="withdraw-form">
                        <div class="form-group">
                           <input type="text" name="" placeholder="$20.00" class="form-control">
                        </div>
                        <button class="btn common-btn green-btn mt-4 full-btn">Withdraw</button>
                     </form>
                  </div>
               </div>
            </div>
            <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab-3">
               <div class="row">
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small>Deposit</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small>Deposit</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small class="withdraw-text">Witdrawal</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small class="withdraw-text">Witdrawal</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small class="withdraw-text">Witdrawal</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small class="Winning-text">Winning</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small class="Winning-text">Winning</small>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="transaction-history-box">
                        <div class="transaction-history-box-L">
                           <h4>Cashing out</h4>
                           <small>01-11-2021 | 12:56 PM</small>
                        </div>
                        <div class="transaction-history-box-R">
                           <h5>$11</h5>
                           <small class="failed-text">Failed</small>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<!-- Modal-add-key -->
<div class="modal fade common-modal" id="add-key" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-head">
            <h5 class="modal-title">Add Keys</h5>
         </div>
         <div class="modal-body">
            <form>
               <div class="form-group">
                  <label>Enter keys to add</label>
                  <input type="text" name="" placeholder="Enter Keys add " class="form-control">
               </div>
               <ul class="key-list mt-4 mb-4">
                  <li><span>$10.00</span></li>
                  <li><span>$50.00</span></li>
                  <li><span>$100.00</span></li>
               </ul>
               <?php $total = 10 ?>
               <div class="btn-box"><button class="btn common-btn green-btn big-btn m-auto yallow-btn hvr-sweep-to-right">Add {{$total}} </button>
                  <button class="btn pay-pal-btn mt-2">
               </div>
               {{-- <img src="{{WEBSITE_FRONT_IMG_URL}}paypal-btn.png"></button> --}}
               <div id="paypal-button-container"><?php $total ?></div>
               
            </form>
         </div>
      </div>
   </div>
</div>
<script>
      paypal.Buttons({

        // Sets up the transaction when a payment button is clicked
        createOrder: function(data, actions) {
          return actions.order.create({
            purchase_units: [{
              amount: {
                value: '{{$total}}' // Can reference variables or functions. Example: `value: document.getElementById('...').value`
              }
            }]
          });
        },

        // Finalize the transaction after payer approval
        onApprove: function(data, actions) {
          return actions.order.capture().then(function(orderData) {
            // Successful capture! For dev/demo purposes:
                console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                var transaction = orderData.purchase_units[0].payments.captures[0];
                alert('Transaction '+ transaction.status + ': ' + transaction.id + '\n\nSee console for all available details');

            // When ready to go live, remove the alert and show a success message within this page. For example:
            // var element = document.getElementById('paypal-button-container');
            // element.innerHTML = '';
            // element.innerHTML = '<h3>Thank you for your payment!</h3>';
            // Or go to another URL:  actions.redirect('thank_you.html');
          });
        }
      }).render('#paypal-button-container');

    </script>
@stop