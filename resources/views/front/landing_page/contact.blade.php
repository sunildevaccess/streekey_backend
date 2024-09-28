@extends('front.layouts.default_landing_page')
@section('content')

{{-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<style type="text/css">
    .green-btn {
    background: #0da22c;
    }
 </style>
 <div class="wraper-inner">
    <div class="main-banner inner-top-space faq-page">
       <div class="common-heading text-center mb-5">
          <h2 class="text-white">Contact Us
          </h2>
       </div>
       <div class="artboard-main">
          <span class="shape-9"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}images/shape-arrow-2.png"></span>
          <span class="shape-10"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}images/shape-3.png"></span>
          <span class="shape-11"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}images/shape-3.png"></span>
          <div class="container">
             <div class="artboard-main-head mb-5">
                <div class="artboard-main-head-L">
                   <h4>{!! $contact_us->title !!}</h4>
                   <p>{!! $contact_us->description !!}</p>
                </div>
                <div class="artboard-main-head-R">
                   <figure>
                      <span class="shape-7"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}images/shape-small-img-1.png"></span>
                      <span class="shape-8"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}images/shape-small-img-1.png"></span>
                      <img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}images/contact.png">
                   </figure>
                </div>
             </div>
             <div class="contact-us">
                <div class="contact-us-left">
                   <h3 class="contact-title">{!! $contact_info->title !!}</h3>
                   <p>{!! $contact_info->description !!}</p>
                   <ul class="contact-info-list">
                      <li>
                         <span> <i class="ri-phone-line"></i></span>
                         <div class="contact-info">
                           <a href="<?php echo Config::get("Contact.phone_number"); ?>"><?php echo Config::get("Contact.phone_number"); ?></a>
                         </div>
                      </li>
                      <li>
                         <span> <i class="ri-mail-line"></i></span>
                         <div class="contact-info">
                           <a href="mailto:<?php echo Config::get("Contact.email"); ?>"><?php echo Config::get("Contact.email"); ?></a>
                         </div>
                      </li>
                      <li>
                         <span><i class="ri-map-pin-line"></i></span>
                         <div class="contact-info">
                           <a>  <?php echo Config::get("Contact.address"); ?></a>
                         </div>
                      </li>
                   </ul>
                </div>
                <div class="contact-us-right ">
                   <h3 class="contact-title">Contact With Us </h3>
                   {{ Form::open(['role' => 'form', 'url' => '', 'class' => '', 'files' => true, 'autocomplete' => 'off', 'id' => 'contact_form', 'name' => 'contact_form']) }}
                   <div class="combine-box-input">
                    <div class="combine-group">
                        <div class="mb-3">
                            {{ Form::text('first_name', '', ['class' => 'form-control', 'placeholder' => 'First name']) }}
                            <div class="error-message help-inline">
                                <?php echo $errors->first('first_name'); ?>
                            </div>
                            <!--   <input type="text" name="" placeholder="First name" class="form-control"> -->
                        </div>
                        <div class="mb-3">
                            {{ Form::text('last_name', '', ['class' => 'form-control', 'placeholder' => 'Last name']) }}
                            <div class="error-message help-inline">
                                <?php echo $errors->first('last_name'); ?>
                            </div>
                            <!--  <input type="text" name="" placeholder="Last name" class="form-control"> -->
                        </div>
                    </div>
                    <div class="combine-group">
                        <div class="mb-3">
                            {{ Form::text('email', '', ['class' => 'form-control', 'placeholder' => 'Email Address']) }}
                            <div class="error-message help-inline">
                                <?php echo $errors->first('email'); ?>
                            </div>
                            <!--                            <input type="email" name="" placeholder="Email address" class="form-control">
                                -->
                        </div>
                        <div class="mb-3">
                            {{ Form::text('subject', '', ['class' => 'form-control', 'placeholder' => 'Subject']) }}
                            <div class="error-message help-inline">
                                <?php echo $errors->first('subject'); ?>
                            </div>
                            <!--
                                -->
                        </div>
                        <!-- <div class="form-group">
                            <select class="form-control">
                               <option>Subject</option>
                            </select>
                            </div> -->
                    </div>
                </div>
                <div class="form-group textare-box">
                    {{ Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Message']) }}
                    <div class="error-message help-inline">
                        <?php echo $errors->first('message'); ?>
                    </div>
                    <!--  <textarea placeholder="Message" class="form-control"></textarea> -->
                </div>
                      <button  onclick="contact_form_submit();"  type="button"  class="btn green-btn submit-btn mt-4 black-btn ">Submit</button>
                      {{ Form::close() }}
                </div>
             </div>
          </div>
       </div>
    </div>
 </div>

 <script>

    function contact_form_submit(){
      
        $("#loader_img").show();
        $('.help-inline').removeClass('error');
        $('.help-inline').html('');
        var dataString = $("#contact_form").serialize();
        $.ajax({
            url: '{{ route("User.ContactSubmit") }}',
            type:'post',
            data: dataString,
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(r){
                error_array    =  JSON.stringify(r);
                data        =  JSON.parse(error_array);
                if(data['success'] == 1) {
                    $.each(data['errors'],function(index,html){
                        $("input[name = "+index+"]").next().addClass('error');
                        $("input[name = "+index+"]").next().html(html);
                        $("textarea[name = "+index+"]").next().addClass('error');
                        $("textarea[name = "+index+"]").next().html(html);
                    });
                    $("#loader_img").hide();
                 }else{
                     window.location.reload()
                     $("#loader_img").hide();
                     //toastr.success('Message has been send successfully.');
                }
           }
           
        });
    }
        </script>

<style>
    .error-message{
       color:red;
    }
    </style>
@stop
