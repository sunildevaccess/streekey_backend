@extends('front.layouts.default_landing_page')
@section('content')
<div class="wraper-inner">
   <div class="main-banner">
      
      <div class="download-app win-streeks">
         <div class="container">
            <div class="row">
               <div class="col-6 download-app-R">
                  <div class="common-heading text-left">
                     <h2 class="text-white">{{$data->title}}</h2>
                     <p><?= $data->description?>
                     </p>
                  
               </div>
            </div>
         </div>
      </div>



   </div>
</div>
@stop