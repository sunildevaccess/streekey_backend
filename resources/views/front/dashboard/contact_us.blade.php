@extends('front.layouts.default')
@section('content')
<div class="wraper-inner space-home">
   <div class="inner-banner-main">
      <div class="container">
         <span class="shape-1"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-right.png"></span>
         <span class="shape-2"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-right.png"></span>
         <div class="inner-banner-box">
            <div class="inner-banner-box-L">
               <h2>{!!$contact_us->title!!}</h2>
               <P>{!! $contact_us->description !!}</P>
            </div>
            <div class="inner-banner-box-R">
               <img src="{{CMS_IMAGE_URL.$contact_us->image}}" />
            </div>
         </div>
      </div>
   </div>
   <div class="contact-us-main space-inner-top">
      <div class="container">
         <div class="contact-us">
            <div class="contact-us-left">
               <span class="shape-3"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-contact-us.png"></span>
               <span class="shape-4"><img src="{{WEBSITE_FRONT_IMG_URL}}circle-shape.png"></span>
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
            <div class="contact-us-right">
               <h3 class="contact-title">Contact With Us </h3>

               {{ Form::open(['role' => 'form','url' => '','class' => '', 'files' => true,"autocomplete"=>"off" ,'id'=>'contact_form','name'=>'contact_form']) }}
               <!-- <form class="contact-form">
 -->                  <div class="combine-box-input">
                     <div class="combine-group">
                        <div class="form-group">
                           {{ Form::text('first_name','', ['class' => 'form-control','placeholder'=>"First name"]) }}
                             <div class="error-message help-inline">
                                 <?php echo $errors->first('first_name'); ?>
                             </div>
                         <!--   <input type="text" name="" placeholder="First name" class="form-control"> -->
                        </div>
                        <div class="form-group">
                           {{ Form::text('last_name','', ['class' => 'form-control','placeholder'=>"Last name"]) }}
                             <div class="error-message help-inline">
                                 <?php echo $errors->first('last_name'); ?>
                             </div>
                          <!--  <input type="text" name="" placeholder="Last name" class="form-control"> -->
                        </div>
                     </div>
                     <div class="combine-group">
                        <div class="form-group">
                           {{ Form::text('email','', ['class' => 'form-control','placeholder'=>"Email Address"]) }}
                              <div class="error-message help-inline">
                                  <?php echo $errors->first('email'); ?>
                              </div>
<!--                            <input type="email" name="" placeholder="Email address" class="form-control">
 -->                        </div>
                           <div class="form-group">
                           {{ Form::text('subject','', ['class' => 'form-control','placeholder'=>"Subject"]) }}
                              <div class="error-message help-inline">
                                  <?php echo $errors->first('subject'); ?>
                              </div>
<!--                            
 -->                        </div>
                        <!-- <div class="form-group">
                           <select class="form-control">
                              <option>Subject</option>
                           </select>
                        </div> -->
                     </div>
                  </div>
                  <div class="form-group textare-box">
                     {{ Form::textarea('message','', ['class' => 'form-control','placeholder'=>"Message"]) }}
                            <div class="error-message help-inline">
                                <?php echo $errors->first('message'); ?>
                            </div>
                    <!--  <textarea placeholder="Message" class="form-control"></textarea> -->
                  </div>
                  <button type="button" onclick="contact_form_submit();" class="btn common-btn green-btn hvr-sweep-to-right mt-1">Submit</button>
               {{ Form::close() }} 
            </div>
         </div>
      </div>
   </div>
   <div class="map-box-main">
      <div class="container-fluid">
         <div class="map-box">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3354.087433543813!2d-117.16974774901676!3d32.78994088087473!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80d955516221f3ef%3A0x1313443aa10bc67e!2sTechno%20Bili%C5%9Fim!5e0!3m2!1sen!2sin!4v1638784444391!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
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
        url: '{{ route("User.ContactUsSubmit") }}',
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
            }
       }
       
    });
}
    </script>



@stop