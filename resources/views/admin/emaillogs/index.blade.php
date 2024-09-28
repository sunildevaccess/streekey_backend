@extends('admin.layouts.default')
@section('content')

<!--pop js start here-->
<script>
	
	/* For open Email detail popup */
	function getPopupClient(id){
		$.ajax({
			url: '<?php echo URL::to('/admin/email-logs/email_details')?>/'+id,
			type: "POST",
			headers: {
					'X-CSRF-TOKEN': "{{ csrf_token() }}"
					},

			success : function(r){
				$("#getting_basic_list_popover").html(r);
				$("#getting_basic_list_popover").modal('show');
			}
		});
	}
	
</script>
<!--pop js end here-->

<!--pop div start here-->
<div aria-hidden="false" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="getting_basic_list_popover" class="modal fade in" style="display: none;">
</div>
<!-- popup div end here-->
<section class="content-header">
	<h1>
	  {{ trans("Email Logs") }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{URL::to('/admin/dashboard')}}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
		<li class="active"> {{ trans("Email Logs") }}</li>
	</ol>
</section>
<section class="content"> 
    <div class="box search-panel collapsed-box">
		
		<div class="box-body">
		   {{ Form::open(['method' => 'get','role' => 'form','url' => '/admin/email-logs','class' => 'row mws-form']) }}
			{{ Form::hidden('display') }}
			<?php
				$email_to	=	Request::get('email_to'); 
				$subject	=	Request::get('subject'); 
			?>
				<div class="col-md-3 col-sm-3">
					<div class="form-group ">  
					{!! Html::decode( Form::label('email_to',trans("Email To").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
						{{ Form::text(
								'email_to', 
								 isset($email_to) ? Request::get('email_to') :'', 
								 ['class' =>'form-control','id'=>'country','placeholder'=>'Email']) 
						}}
					</div>
				</div>
				<div class="col-md-3 col-sm-3">
					<div class="form-group ">  
					{!! Html::decode( Form::label('subject',trans("Subject").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
						{{ Form::text(
								'subject', 
								 isset($subject) ? $subject :'', 
								 ['class' =>'form-control','id'=>'country','placeholder'=>'Subject']) 
						}}
					</div>
				</div>
				<div class="col-md-4 col-sm-4 padding" >
					<button class="btn btn-primary"><i class='fa fa-search '></i> {{ trans('Search') }}</button>
					<a href="{{URL::to('/admin/email-logs')}}"  class="btn btn-primary"><i class="fa fa-refresh "></i> {{ trans('Clear Search') }}</a>
				</div>
			{{ Form::close() }}
		</div>
	</div>
	<div class="box-body">
                    {{ Form::open(['method' => 'get','role' => 'form','url' => "admin/email-logs",'class' => 'pagging_form mws-form']) }}
                        <select name="paging" class="pagging">
                            <option value="">Per Page</option>
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="20">20</option>
                            <option value="25">25</option>
                            <option value="30">30</option>

                        </select>
                    {{ Form::close() }}
                </div>
	<div class="box">
		<div class="box-body ">
			<table class="table table-hover table-striped">
				<thead>
					<tr>
						<th width="5%">{{ trans("Sr.") }}</th>
						<th width="20%">
							{{ trans('Email To') }}
						</th>
						<th width="20%">
							{{ trans('Email From') }}
						</th>
						<th width="20%">
							{{ trans('Subject') }}
						</th>
						<th width="20%">
							{{
								link_to_route(
									'EmailLogs.listEmail',
									'Mail Sent On',
									array(
										'sortBy' => 'created_at',
										'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc',
										$query_string
									),
								   array('class' => (($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'created_at' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}} 
						</th>
						<th width="10%">
							{{ trans('Action') }}
						</th>
					</tr>
				</thead>
				<tbody>
					<?php  $number  =  1;  ?> 
						@if(!$result->isEmpty())
							<?php
							$page = $result->currentPage();
                            $pagelimit = Config::get("Reading.records_per_page");
                            $number = ($page * $pagelimit) - ($pagelimit);
                            $number++;
                            ?>
							@foreach($result as $data)
						<tr class="items-inner">
							<td data-th='Name'>{{ $number++ }}</td>
							<td data-th="{{ trans('Email To') }}">{{ $data->email_to }}</td>
							<td data-th="{{ trans('Email From') }}">{{ $data->email_from }}</td>
							<td data-th="{{ trans('Subject') }}">{{ $data->subject}}</td>
							<td data-th="{{ trans('messages.system_management.created') }}">{{ date(Config::get("Reading.date_format"),strtotime($data->created_at)) }}</td>
							<td data-th="{{ trans('Action') }}">
								<a href='javascript:void(0);' class="btn btn-info" title='{{ trans("View") }}' onclick="getPopupClient({{ $data->id }})"> <i class="fa fa-eye" ></i> </a>
							</td>
						</tr>
					@endforeach
					@else
						<tr>
							<td colspan="5" style="text-align:center;font-weight:bold;">
								{{ trans("Record not found.") }}
							</td>
						</tr>
					@endif 
				</tbody>
			</table>
		</div>
		<div class="box-footer clearfix">	
			<div class="col-md-3 col-sm-4 "></div>
			<div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $result])</div>
		</div>
	</div>
</section> 

@stop
