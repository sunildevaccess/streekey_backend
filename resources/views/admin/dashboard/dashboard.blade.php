
@extends('admin.layouts.default')

@section('content')
<!-- //market-->
        <div class="market-updates">
        	
			<a href="{{ route('Users.index')}}"  >
				<div class="col-md-4 market-update-gd">
					<div class="market-update-block clr-block-1">
						<div class="col-md-4 market-update-right">
							<i class="fa fa-users" ></i>
						</div>
						<div class="col-md-8 market-update-left">
						<h4>Total Users</h4>
							<h3>{{$totalCustomers}}</h3>
							<p>Other hand, we denounce</p>
						</div>
					  <div class="clearfix"> </div>
					</div>
				</div>
			</a>
			<a href="{{ route('Games.index')}}"  >
				<div class="col-md-4 market-update-gd">
					<div class="market-update-block clr-block-3">
						<div class="col-md-4 market-update-right">
							<i class="fas fa-gamepad" style="font-size: 3em;color: #fff;text-align: left;" ></i>
						</div>
						<div class="col-md-8 market-update-left">
						<h4>Total Games</h4>
							<h3>{{$totalGames}}</h3>
							<p>Other hand, we denounce</p>
						</div>
					  <div class="clearfix"> </div>
					</div>
				</div>
			</a>
			<a href="{{ route('Streeks.index')}}"  >
				<div class="col-md-4 market-update-gd">
					<div class="market-update-block clr-block-1">
						<div class="col-md-4 market-update-right">
							<i class="fa fa-gift" style="font-size: 3em;color: #fff;text-align: left;" ></i>
						</div>
						<div class="col-md-8 market-update-left">
						<h4>Total Streeks</h4>
							<h3>{{$totalStreeks}}</h3>
							<p>Other hand, we denounce</p>
						</div>
					  <div class="clearfix"> </div>
					</div>
				</div>
			</a>
		   <div class="clearfix"> </div>
		</div>	
		<div class="market-updates">
        	
			<a href="{{ route('Users.index')}}"  >
				<div class="col-md-4 market-update-gd">
					<div class="market-update-block clr-block-1">
						<div class="col-md-4 market-update-right">
							<i class="fa fa-users" ></i>
						</div>
						<div class="col-md-8 market-update-left">
						<h4>Total Wallet Balance</h4>
							<h3>{{$total_wallet_amount}}</h3>
							<!-- <p>Other hand, we denounce</p> -->
						</div>
					  <div class="clearfix"> </div>
					</div>
				</div>
			</a>
			<a href="{{ route('Games.index')}}"  >
				<div class="col-md-4 market-update-gd">
					<div class="market-update-block clr-block-3">
						<div class="col-md-4 market-update-right">
							<i class="fas fa-gamepad" style="font-size: 3em;color: #fff;text-align: left;" ></i>
						</div>
						<div class="col-md-8 market-update-left">
						<h4>Total Credit Payment</h4>
							<h3>{{$total_credit_amount}}</h3>
						</div>
					  <div class="clearfix"> </div>
					</div>
				</div>
			</a>
			<a href="{{ route('Streeks.index')}}"  >
				<div class="col-md-4 market-update-gd">
					<div class="market-update-block clr-block-1">
						<div class="col-md-4 market-update-right">
							<i class="fa fa-gift" style="font-size: 3em;color: #fff;text-align: left;" ></i>
						</div>
						<div class="col-md-8 market-update-left">
						<h4>Total Transaction</h4>
							<h3>{{$total_transaction}}</h3>
						</div>
					  <div class="clearfix"> </div>
					</div>
				</div>
			</a>
		   <div class="clearfix"> </div>
		</div>	
		<!-- //market-->
		<div class="row">
			<div class="panel-body">
				<div class="col-md-12 w3ls-graph">
					<!--agileinfo-grap-->
						<!-- <div class="agileinfo-grap">
							<div class="agileits-box">
								<header class="agileits-box-header clearfix">
									<h3>Visitor Statistics</h3>
										<div class="toolbar">
											
											
										</div>
								</header>
								<div class="agileits-box-body clearfix">
									<div id="hero-area"></div>
								</div>
							</div>
						</div> -->


						<div class="floatcharts_w3layouts_top">
							<header class="agileits-box-header clearfix">
										<h3>Users Statistics</h3>
										
							</header>
							<div class="floatcharts_w3layouts_bottom">
								<div id="graph6"></div>
								<script>
	
									let allUsers = ' <?= $allUsers ?>';
								// Use Morris.Bar
							
								Morris.Bar({
								element: 'graph6',
								data: JSON.parse(allUsers),
								xkey: 'month',
								ykeys: ['customer','games','streeks'],
								labels: ['customer','games','streeks'],
								
								barColors: function (row, series, type) {
									if (type === 'bar') {
									var red = Math.ceil(255 * row.y / this.ymax);
									return 'rgb(' + red + ',0,0)';
									}
									else {
									return '#000';
									}
								}
								});
								</script>
	
							</div>
						</div>
	<!--//agileinfo-grap-->

				</div>
			</div>
		</div>
		<div class="agil-info-calendar">
		
			<!-- tasks -->
			<!-- <div class="agile-last-grids">
				<div class="col-md-4 agile-last-left">
					<div class="agile-last-grid">
						<div class="area-grids-heading">
							<h3>Monthly</h3>
						</div>
						<div id="graph7"></div>
						<script>
						// This crosses a DST boundary in the UK.
						Morris.Area({
						  element: 'graph7',
						  data: [
							{x: '2013-03-30 22:00:00', y: 3, z: 3},
							{x: '2013-03-31 00:00:00', y: 2, z: 0},
							{x: '2013-03-31 02:00:00', y: 0, z: 2},
							{x: '2013-03-31 04:00:00', y: 4, z: 4}
						  ],
						  xkey: 'x',
						  ykeys: ['y', 'z'],
						  labels: ['Y', 'Z']
						});
						</script>

					</div>
				</div>
				<div class="col-md-4 agile-last-left agile-last-middle">
					<div class="agile-last-grid">
						<div class="area-grids-heading">
							<h3>Daily</h3>
						</div>
						<div id="graph8"></div>
						<script>
						/* data stolen from http://howmanyleft.co.uk/vehicle/jaguar_'e'_type */
						var day_data = [
						  {"period": "2016-10-01", "licensed": 3407, "sorned": 660},
						  {"period": "2016-09-30", "licensed": 3351, "sorned": 629},
						  {"period": "2016-09-29", "licensed": 3269, "sorned": 618},
						  {"period": "2016-09-20", "licensed": 3246, "sorned": 661},
						  {"period": "2016-09-19", "licensed": 3257, "sorned": 667},
						  {"period": "2016-09-18", "licensed": 3248, "sorned": 627},
						  {"period": "2016-09-17", "licensed": 3171, "sorned": 660},
						  {"period": "2016-09-16", "licensed": 3171, "sorned": 676},
						  {"period": "2016-09-15", "licensed": 3201, "sorned": 656},
						  {"period": "2016-09-10", "licensed": 3215, "sorned": 622}
						];
						Morris.Bar({
						  element: 'graph8',
						  data: day_data,
						  xkey: 'period',
						  ykeys: ['licensed', 'sorned'],
						  labels: ['Licensed', 'SORN'],
						  xLabelAngle: 60
						});
						</script>
					</div>
				</div>
				<div class="col-md-4 agile-last-left agile-last-right">
					<div class="agile-last-grid">
						<div class="area-grids-heading">
							<h3>Yearly</h3>
						</div>
						<div id="graph9"></div>
						<script>
						var day_data = [
						  {"elapsed": "I", "value": 34},
						  {"elapsed": "II", "value": 24},
						  {"elapsed": "III", "value": 3},
						  {"elapsed": "IV", "value": 12},
						  {"elapsed": "V", "value": 13},
						  {"elapsed": "VI", "value": 22},
						  {"elapsed": "VII", "value": 5},
						  {"elapsed": "VIII", "value": 26},
						  {"elapsed": "IX", "value": 12},
						  {"elapsed": "X", "value": 19}
						];
						Morris.Line({
						  element: 'graph9',
						  data: day_data,
						  xkey: 'elapsed',
						  ykeys: ['value'],
						  labels: ['value'],
						  parseTime: false
						});
						</script>

					</div>
				</div>
				<div class="clearfix"> </div>
			</div> -->
		</div>
		<!-- //tasks -->

        @endsection