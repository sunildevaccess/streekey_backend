@extends('admin.layouts.default')
@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
	jQuery(document).ready(function() {
		$('#start_from').datetimepicker({
			format: 'YYYY-MM-DD'
		});
		$('#start_to').datetimepicker({
			format: 'YYYY-MM-DD'
		});

	});
</script>
<h1>
	{{ $sectionName }}
</h1>
<br>
<ol class="breadcrumb">
	<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active"> {{ $sectionName }}</li>
</ol>
<section class="content">
	<div class="box search-panel ">
		<div class="box-body form-dash-box">

			{{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.index",'class' => 'row mws-form']) }}
			{{ Form::hidden('display') }}
			<div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('Select Status', trans("Select Status").'<span class="requireRed">
					</span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::select('status',array(''=>trans('All'),1=>trans('Released'),0=>trans('Waiting'),3=>trans('Released Asnwer'),2=>trans('Started')),((isset($searchVariable['status'])) ? $searchVariable['status'] : ''), ['class' => 'form-control']) }}
				</div>
			</div>
			<div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('id', trans("Question Id").'<span class="requireRed"> </span>',
					['class' => 'mws-form-label'])) !!}
					{{ Form::text('id',((isset($searchVariable['id'])) ? $searchVariable['id'] : ''), ['class' => 'form-control','id'=>'id','placeholder'=>trans('Question Id')]) }}
				</div>
			</div>
			<!-- <div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> </span>', ['class' =>
					'mws-form-label'])) !!}
					{{ Form::text('name',((isset($searchVariable['name'])) ? $searchVariable['name'] : ''), ['class' => 'form-control','id'=>'name','placeholder'=>trans('Name')]) }}
				</div>
			</div> -->
			<div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('question', trans("Question").'<span class="requireRed"> </span>',
					['class' => 'mws-form-label'])) !!}
					{{ Form::text('question',((isset($searchVariable['question'])) ? $searchVariable['question'] : ''), ['class' => 'form-control','id'=>'question','placeholder'=>trans('Question')]) }}
				</div>
			</div>
			<div class="col-md-3 col-sm-3 paddingtop btn-dash-group">
				<button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
				<a href='{{ route("$modelName.index")}}' class="btn btn-primary"> <i class="fa fa-refresh "></i>
					{{ trans('Clear Search') }}</a>
			</div>
			{{ Form::close() }}
		</div>
	</div>
	<br>
	<div class="box">
		<div class="box-header with-border pd-custom">
			<h1 class="box-title">{{ $sectionName }}'s List</h1>
			<div class="listing-btns">
				<a href='{{route("$modelName.add")}}' class="btn btn-success btn-small pull-right">
					{{ trans("Add New ") }}{{ $sectionNameSingular }} </a>
			</div>
		</div>
		<div class="box-body">
			{{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.index",'class' => 'pagging_form mws-form']) }}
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
		<div class="table-responsive table-res-common">
			<table class="table table-hover table-striped">
				<thead>
					<tr>
						<th width="5%">{{ trans("Sr.") }}</th>
						<th width="10%">
							{{
							link_to_route(
							"$modelName.index",
							trans("Question Id"),
							array(
							'sortBy' => 'id',
							'order' => ($sortBy == 'id' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'id' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'id' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}
						</th>
						<th>
							{{
							link_to_route(
							"$modelName.index",
							trans("Question"),
							array(
							'sortBy' => 'question',
							'order' => ($sortBy == 'question' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'question' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'question' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}
						</th>
						<th width="15%">{{
							link_to_route(
							"$modelName.index",
							trans("Option 1"),
							array(
							'sortBy' => 'option_one',
							'order' => ($sortBy == 'option_one' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'option_one' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'option_one' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}
						</th>
						<th width="15%">{{
							link_to_route(
							"$modelName.index",
							trans("Option 2"),
							array(
							'sortBy' => 'option_two',
							'order' => ($sortBy == 'option_two' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'option_two' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'option_two' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}
						</th>
						<th width="15%">

							{{
							link_to_route(
							"$modelName.index",
							trans("Game Released Time"),
							array(
							'sortBy' => 'start_time',
							'order' => ($sortBy == 'start_time' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'start_time' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'start_time' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}
						</th>
						<th width="15%">
							{{
							link_to_route(
							"$modelName.index",
							trans("Game Start Time"),
							array(
							'sortBy' => 'end_time',
							'order' => ($sortBy == 'end_time' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'end_time' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'end_time' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}

						</th>
						<th width="15%">
							{{
							link_to_route(
							"$modelName.index",
							trans("Registered On"),
							array(
							'sortBy' => 'created_at',
							'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc',
							$query_string
							),
							array('class' => (($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'created_at' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
							}}
						</th>
						<th class="action-th">
							{{
							
							trans("Status"),
							
							}}
						</th>
						<th width="15%">{{ trans("Action") }}</th>
					</tr>
				</thead>
				<tbody id="powerwidgets">
					<?php $number  =  1;  ?>
					@if(!$results->isEmpty())
					<?php
					$page = $results->currentPage();
					$pagelimit = Config::get("Reading.records_per_page");
					$number = ($page * $pagelimit) - ($pagelimit);
					$number++;
					?>
					@foreach($results as $result)
					<tr class="items-inner">
						<td data-th='Name'>{{ $number++ }}</td>
						<td data-th='Name'>{{ $result->id }}</td>
						<!-- <td data-th='Email'>{{ substr($result->name,0,50) }}</td> -->
						<td data-th='Email'>{{ $result->question}}</td>
						<td>{{$result->option_one}}</td>
						<td>{{$result->option_two}}</td>
						<td>{{ date(Config::get("Reading.date_format"),strtotime( $result->start_time )) }}</td>
						<td>{{ date(Config::get("Reading.date_format"),strtotime($result->end_time )) }}</td>
						<td>{{ date(Config::get("Reading.date_format"),strtotime($result->created_at)) }}</td>
						<td data-th='' style="font-weight: bolder;color:black;">
							{{ Game_status[$result->status] }}
						</td>
						{{--
						<td  data-th=''>
							@if($result->is_active	== 1)
							<span class="label label-success" >{{ trans("Activated") }}</span>
						@else
						<span class="label label-warning">{{ trans("Deactivated") }}</span>
						@endif
						</td>
						--}}
						<td data-th='' class="action-td">
							<!-- @if($result->is_active == 1)
								<a  title="Click To Deactivate" href='{{route("$modelName.status",array($result->id,0))}}' data-confirm = 'Are you sure?' class="btn btn-success btn-small status_any_item "><span class="fa fa-ban"></span>
								</a>
								@else
								<a title="Click To Activate" href='{{route("$modelName.status",array($result->id,1))}}' data-confirm = 'Are you sure?' class="btn btn-warning btn-small status_any_item"><span class="fa fa-check"></span>
								</a> 
								@endif  -->
							<a href='{{route("$modelName.edit","$result->id")}}' class="btn btn-primary" title="Edit">
								<span class="fas fa-edit"> </span></a>
							<a href='{{route("$modelName.view","$result->id")}}' class="btn btn-info" title="View">
								<span class="fa fa-eye"></span></a>
							<?php
							$Games = DB::table('streeks_games')->where('game_id', $result->id)->first();
							if ($Games == null) { // && 
							?>
								<a href='{{route("$modelName.delete","$result->id")}}' data-delete="delete"
									class="delete_any_item btn btn-danger" title="Delete" data-confirm='Are you sure?'>
									<span class="fas fa-trash-alt   "></span>
								</a>
							<?php
							} else {
							}
							?>
								

								@if($result->status == 0 )
							<a href="javascript:void(0)" class="btn btn-primary add-game" title="Add Game Into Streek" data-toggle="tooltip" data-game-id="{{ $result->id }}">
								<span class="fas fa-plus"></span>
							</a>
							@endif
							@if($result->status == 0 )
							<a title="Click To Release Game" idd="{{$result->id}}" data-confirm='Are you sure?' class="btn btn-success btn-small status_any_item_game_start"><span class="fa fa-check"></span>
							</a>
							@endif

							@if($result->status == 1)
							<a title="Click To Activate Game" href='{{route("Games.status",array($result->id,2))}}' idd="{{$result->id}}" data-confirm='Are you sure?' class="btn btn-danger btn-small status_any_item"><span class="fa fa-check"></span>
							</a>
							@endif

							@if($result->status == 2 && $result->status != 3)
							<button id="answerRelease" onclick="answerRelease({{ $result->id }}, '{{ $result->option_one }}', '{{ $result->option_two }}')" class="btn btn-success" title="Release Answer"><span class="fa fa-ban"> </span></button>
							@endif
						</td>
					</tr>
					@endforeach
					@else
					<tr>
						<td colspan="10" class="alignCenterClass"> {{ trans("Record not found.") }}</td>
					</tr>
					@endif
				</tbody>
			</table>
		</div>
	</div>
	<div class="box-footer clearfix">
		<div class="col-md-3 col-sm-4 "></div>
		<div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $results])</div>
	</div>
	</div>


	<div class="appendModal"></div>


	<div id="AnswerRelease" class="modal fade" role="dialog">
		<div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title"><b>Release Answer</h4>
				</div>
				<div class="modal-body">
					<div class="box-body">
						{{ Form::open(['role' => 'form','url' => '','class' => 'mws-form','id'=>'releaseAnswerForm','files' => true,"autocomplete"=>"off"]) }}
						<div class="row">
							<div class="col-md-12">
								<div class="form-group <?php echo ($errors->first('answer') ? 'has-error' : ''); ?>">
									{{ Form::hidden('game_id','',  ['class' => 'form-control','id'=>'gameid']) }}
									<div class="mws-form-row">
										{!! Html::decode( Form::label('answer', trans("Release Answer").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
										<br>
										<label class="radio-inline">
											<input type="radio" id="option_one" name="answer" value="option_one" onchange="answerSelect()"><b id="option_one_label"></b></label>
										<label class="radio-inline">
											<input type="radio" id="option_two" name="answer" value="option_two" onchange="answerSelect()"><b id="option_two_label"></b></label>
									</div>
									<div id="answer_val"></div>

								</div>
							</div>
						</div>
						<div class="mws-button-row">
							<input type="button" value="{{ trans('Save') }}" onclick="storeReleaseAnswer();" class="btn btn-danger" id="answer_submit">
							<div class="loader" style="display:none;"><img src="<?php echo WEBSITE_IMG_URL . 'loderimage.gif'; ?>"></div>
						</div>
						{{ Form::close() }}
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
	
</section>
<style>
	.paddingtop {
		padding-top: 22px;
	}
</style>
<script>
	// $('.confirm').on('click', function (e) {
	//         if (confirm($(this).data('confirm'))) {
	//             return true;
	//         }
	//         else {
	//             return false;
	//         }
	//     });


	function answerRelease(game_id,option_one,option_two){
		$('#gameid').val(game_id);
		$("#option_one_label").text(option_one);
    	$("#option_two_label").text(option_two);
		$("#AnswerRelease").modal('show');
	}

	function answerSelect(){
		$("#answer_val").hide();
	}
	// function storeReleaseAnswer(){
	// 	$(".error").hide();
    //     var hasError = false;
	// 	var answer = $("input[name='answer']:checked").val();
	// 	if(answer == undefined){
			
    //         $("#answer_val").html('<span class="error" style="color:red;">Please select answer.</span>');

    //         hasError = true;

	// 	}else{
			
	// 		$('#answer_submit').prop('disabled', true);
	// 		$(".loader").css("display", "block");
	// 		var dataString = $("#releaseAnswerForm").serialize();
	// 		$.ajax({
	// 			url: '{{ url("admin/games/release-answer") }}',
	// 			type:'post',
	// 			data: dataString,
	// 			headers: { 
	// 				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	// 			},
	// 			success: function(r){
					
	// 				error_array 	= 	JSON.stringify(r);
	// 				data			=	JSON.parse(error_array);
	// 				if(data['status'] == 'error') {
	// 					toastr.success('Invalid Request.');
	// 				}else{
	// 					var data = JSON.parse(r);
	// 					// socket.emit("answerRelease", data['message']);
	// 					location.reload();
	// 					$('#AnswerRelease').modal('hide');
	// 					toastr.success('Answer has been Released successfully');
	// 				}
	// 			}
	// 	 	});
	// 	}
    //     if(hasError == true) { return false; }
		
	// }


	function storeReleaseAnswer() {
		$(".error").hide();
		var hasError = false;
		var answer = $("input[name='answer']:checked").val();
		if(answer == undefined) {
			$("#answer_val").html('<span class="error" style="color:red;">Please select answer.</span>');
			hasError = true;
		} else {
			swal({
				title: "Are you sure?",
				text: "Are you sure you want to release the answer?",
				icon: "warning",
				buttons: {
					cancel: {
						text: "No",
						value: false,
						visible: true,
						className: "btn btn-danger",  // Red button for No
						closeModal: true,
					},
					confirm: {
						text: "Yes",
						value: true,
						visible: true,
						className: "btn btn-success",  // Green button for Yes
						closeModal: true,
					}
				},
				dangerMode: true,
			}).then(function(isConfirmed){
				if(isConfirmed) {
					$('#answer_submit').prop('disabled', true);
					$(".loader").css("display", "block");
					var dataString = $("#releaseAnswerForm").serialize();
					$.ajax({
						url: '{{ url("admin/games/release-answer") }}',
						type:'post',
						data: dataString,
						headers: { 
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						success: function(r){
							
							error_array 	= 	JSON.stringify(r);
							data			=	JSON.parse(error_array);
							if(data['status'] == 'error') {
								toastr.success('Invalid Request.');
							}else{
								var data = JSON.parse(r);
								// socket.emit("answerRelease", data['message']);
								location.reload();
								$('#AnswerRelease').modal('hide');
								toastr.success('Answer has been Released successfully');
							}
						}
					});
				} else {
					$('#AnswerRelease').modal('hide');
				}
			});
		}
		if(hasError == true) { return false; }
	}

	$(function() {
		$(document).on('click', '.delete_any_item', function(e) {
			e.stopImmediatePropagation();
			url = $(this).attr('href');
			bootbox.confirm("Are you sure want to delete this ?",
				function(result) {
					if (result) {
						window.location.replace(url);
					}
				});
			e.preventDefault();
		});

		/**
		 * Function to change status
		 *
		 * @param null
		 *
		 * @return void
		 */
		$(document).on('click', '.status_any_item', function(e) {
			e.stopImmediatePropagation();
			url = $(this).attr('href');
			bootbox.confirm("Are you sure want to change status ?",
				function(result) {
					if (result) {
						window.location.replace(url);
					}
				});
			e.preventDefault();
		});
	});
	$(document).on('click','.add-game', function(){
		var gameId = $(this).data('game-id');
		$.ajax({
			url: '{{ URL("admin/get-add-game-modal") }}',
			method: 'POST',
			data: { 
				"_token": "{{ csrf_token() }}",
				game_id: gameId },
			success: function (response) {
				// Clear any existing modal
				$('.appendModal').html('');

				// Append new modal content
				$('.appendModal').html(response);

				// Show the modal (Bootstrap)
				$('#addGameIntoStreekModal').modal('show');
			},
			error: function (xhr) {
				console.error("Something went wrong:", xhr.responseText);
			}
    	});
	})


	$(document).on('click', '.status_any_item_game_start', function(e) {
		e.stopImmediatePropagation();
		url = $(this).attr('href');
		var game_id = $(this).attr('idd');

		bootbox.confirm("Are you sure want to release this game?",
			function(result) {
				if (result) {
					$.ajax({
						url: "{{url('admin/games/gameReleased')}}",
						type: 'get',
						data: {
							'game_id': game_id,
							'status': 1
						},
						success: function(result) {
							// socket.emit("releaseGame", game_id);
							window.location.reload();
							toastr.success('Game has been Released successfully');

						}
					});
				}
			});
		e.preventDefault();
	});
</script>




<script>
	function autocomplete(inp, arr) {
		/*the autocomplete function takes two arguments,
		the text field element and an array of possible autocompleted values:*/
		var currentFocus;
		/*execute a function when someone writes in the text field:*/
		inp.addEventListener("input", function(e) {
			var a, b, i, val = this.value;
			/*close any already open lists of autocompleted values*/
			closeAllLists();
			if (!val) {
				return false;
			}
			currentFocus = -1;
			/*create a DIV element that will contain the items (values):*/
			a = document.createElement("DIV");
			a.setAttribute("id", this.id + "autocomplete-list");
			a.setAttribute("class", "autocomplete-items");
			/*append the DIV element as a child of the autocomplete container:*/
			this.parentNode.appendChild(a);
			/*for each item in the array...*/
			for (i = 0; i < arr.length; i++) {
				/*check if the item starts with the same letters as the text field value:*/
				if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
					/*create a DIV element for each matching element:*/
					b = document.createElement("DIV");
					/*make the matching letters bold:*/
					b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
					b.innerHTML += arr[i].substr(val.length);
					/*insert a input field that will hold the current array item's value:*/
					b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
					/*execute a function when someone clicks on the item value (DIV element):*/
					b.addEventListener("click", function(e) {
						/*insert the value for the autocomplete text field:*/
						inp.value = this.getElementsByTagName("input")[0].value;
						/*close the list of autocompleted values,
						(or any other open lists of autocompleted values:*/
						closeAllLists();
					});
					a.appendChild(b);
				}
			}
		});
		/*execute a function presses a key on the keyboard:*/
		inp.addEventListener("keydown", function(e) {
			var x = document.getElementById(this.id + "autocomplete-list");
			if (x) x = x.getElementsByTagName("div");
			if (e.keyCode == 40) {
				/*If the arrow DOWN key is pressed,
				increase the currentFocus variable:*/
				currentFocus++;
				/*and and make the current item more visible:*/
				addActive(x);
			} else if (e.keyCode == 38) { //up
				/*If the arrow UP key is pressed,
				decrease the currentFocus variable:*/
				currentFocus--;
				/*and and make the current item more visible:*/
				addActive(x);
			} else if (e.keyCode == 13) {
				/*If the ENTER key is pressed, prevent the form from being submitted,*/
				e.preventDefault();
				if (currentFocus > -1) {
					/*and simulate a click on the "active" item:*/
					if (x) x[currentFocus].click();
				}
			}
		});

		function addActive(x) {
			/*a function to classify an item as "active":*/
			if (!x) return false;
			/*start by removing the "active" class on all items:*/
			removeActive(x);
			if (currentFocus >= x.length) currentFocus = 0;
			if (currentFocus < 0) currentFocus = (x.length - 1);
			/*add class "autocomplete-active":*/
			x[currentFocus].classList.add("autocomplete-active");
		}

		function removeActive(x) {
			/*a function to remove the "active" class from all autocomplete items:*/
			for (var i = 0; i < x.length; i++) {
				x[i].classList.remove("autocomplete-active");
			}
		}

		function closeAllLists(elmnt) {
			/*close all autocomplete lists in the document,
			except the one passed as an argument:*/
			var x = document.getElementsByClassName("autocomplete-items");
			for (var i = 0; i < x.length; i++) {
				if (elmnt != x[i] && elmnt != inp) {
					x[i].parentNode.removeChild(x[i]);
				}
			}
		}
		/*execute a function when someone clicks in the document:*/
		document.addEventListener("click", function(e) {
			closeAllLists(e.target);
		});
	}

	/*An array containing all the country names in the world:*/
	// var countries = ["Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "test is on ok", "Antigua & Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia & Herzegovina", "Botswana", "Brazil", "British Virgin Islands", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central Arfrican Republic", "Chad", "Chile", "China", "Colombia", "Congo", "Cook Islands", "Costa Rica", "Cote D Ivoire", "Croatia", "Cuba", "Curacao", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands", "Faroe Islands", "Fiji", "Finland", "France", "French Polynesia", "French West Indies", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guam", "Guatemala", "Guernsey", "Guinea", "Guinea Bissau", "Guyana", "Haiti", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Isle of Man", "Israel", "Italy", "Jamaica", "Japan", "Jersey", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kosovo", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauro", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Korea", "Norway", "Oman", "Pakistan", "Palau", "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russia", "Rwanda", "Saint Pierre & Miquelon", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "St Kitts & Nevis", "St Lucia", "St Vincent", "Sudan", "Suriname", "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Timor L'Este", "Togo", "Tonga", "Trinidad & Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks & Caicos", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States of America", "Uruguay", "Uzbekistan", "Vanuatu", "Vatican City", "Venezuela", "Vietnam", "Virgin Islands (US)", "Yemen", "Zambia", "Zimbabwe"];

	/*initiate the autocomplete function on the "myInput" element, and pass along the countries array as possible autocomplete values:*/
	// autocomplete(document.getElementById("question"), countries);


	function addGame() {
        let checkedStreeks = document.querySelectorAll('input[name="streek_ids[]"]:checked');
        let errorMsg = document.getElementById('streek-error');

        if (checkedStreeks.length === 0) {
            errorMsg.style.display = 'block';
            return false;
        } else {
            errorMsg.style.display = 'none';
            document.getElementById('addGameIntoStreek').submit();
        }
    }


	
</script>
<style>
	* {
		box-sizing: border-box;
	}

	body {
		font: 16px Arial;
	}

	/*the container must be positioned relative:*/
	.autocomplete {
		position: relative;
		display: inline-block;
	}

	input {
		border: 1px solid transparent;
		background-color: #f1f1f1;
		padding: 10px;
		font-size: 16px;
	}

	input[type=text] {
		background-color: #f1f1f1;
		width: 100%;
	}

	input[type=submit] {
		background-color: DodgerBlue;
		color: #fff;
		cursor: pointer;
	}

	.autocomplete-items {
		position: absolute;
		border: 1px solid #d4d4d4;
		border-bottom: none;
		border-top: none;
		z-index: 99;
		/*position the autocomplete items to be the same width as the container:*/
		top: 100%;
		left: 0;
		right: 0;
	}

	.autocomplete-items div {
		padding: 10px;
		cursor: pointer;
		background-color: #fff;
		border-bottom: 1px solid #d4d4d4;
	}

	/*when hovering an item:*/
	.autocomplete-items div:hover {
		background-color: #e9e9e9;
	}

	/*when navigating through the items using the arrow keys:*/
	.autocomplete-active {
		background-color: DodgerBlue !important;
		color: #ffffff;
	}
</style>
@stop