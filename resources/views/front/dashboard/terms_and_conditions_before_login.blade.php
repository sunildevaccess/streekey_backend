@extends('front.layouts.default_before_login')
@section('content')
<div class="wraper-inner space-home">
   <div class="inner-banner-main">
      <div class="container">
         <span class="shape-1"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-right.png"></span>
         <span class="shape-2"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-right.png"></span>
         <div class="inner-banner-box">
            <div class="inner-banner-box-L">
               <h2>{{$terms->title}}</h2>
               <P>{{$terms->name}}</P>
            </div>
            <div class="inner-banner-box-R">
               <img src="{{CMS_IMAGE_URL.$terms->image}}" />
            </div>
         </div>
      </div>
   </div>
   <section class="terms-policy mt-5">
      <div class="container">
         <div class="terms-policy-content">
              {!!$terms->description!!}
            <!-- <div class="terms-policy-content-head">
               <p>
                  There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable. 
               </p>
               <p>
                  It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using ‘Content here, content here’, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for ‘lorem ipsum’ will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose
               </p>
               <p>
                  Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. 
               </p>
            </div>
            <div class="terms-policy-content-body">
               <div class="terms-policy-content-body-box">
                  <h4>There are many variations of passages</h4>
                  <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour,</p>
                  <ul class="terms-policy-content-list">
                     <li>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, </li>
                     <li>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s </li>
                     <li>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</li>
                     <li>It is a long established fact that a reader will be distracted by the readable content of a page .</li>
                     <li>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, </li>
                  </ul>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>Lorem Ipsum is simply dummy text</h4>
                  <p>
                     Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using ‘Content here, content here’, making it look like readable English.
                  </p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>There are many variations</h4>
                  <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old.</p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>Lorem Ipsum </h4>
                  <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, </p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>There are many variations of passages of Lorem Ipsum available</h4>
                  <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using ‘Content here, content here’, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for ‘lorem ipsum’ will uncover many web sites still in their infancy. Various versions have evolved over the years, </p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>Lorem Ipsum is simply dummy text</h4>
                  <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn’t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.</p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>Ownership of Intellectual Property</h4>
                  <p>All Intellectual Property and related material (the “Intellectual Property”) that is developed or produced under this Agreement, will be the property of the Contractor. The Client is granted a non-exclusive limited-use license of this Intellectual Property. Title, copyright, intellectual property rights, and distribution rights of the Intellectual Property remain exclusively with the Contractor.</p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>Lorem Ipsum </h4>
                  <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, </p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>There are many variations of passages of Lorem Ipsum available</h4>
                  <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using ‘Content here, content here’, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for ‘lorem ipsum’ will uncover many web sites still in their infancy. Various versions have evolved over the years, </p>
               </div>
               <div class="terms-policy-content-body-box">
                  <h4>Lorem Ipsum is simply dummy text</h4>
                  <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn’t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.</p>
               </div>
            </div> -->
         </div>
      </div>
   </section>
</div>
@stop