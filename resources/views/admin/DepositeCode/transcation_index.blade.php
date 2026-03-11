@extends('admin.layouts.default')

@section('content')

<h1>{{ trans('Deposit Transaction History') }}</h1>
<br>

<ol class="breadcrumb">
    <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li><a href="{{ route('Deposite.list')}}">{{ $sectionName }}</a></li>
    <li class="active">{{ trans('Deposit Transaction History') }}</li>
</ol>

<section class="content">

<div class="box">
<div class="box-body">

<div class="box-header with-border pd-custom">
    <h3 class="box-title">{{ trans('Deposit Transaction History') }}</h3>
</div>

<table class="table table-hover table-striped">
<thead>
<tr>
    <th width="5%">{{ trans('Sr.') }}</th>

    <th>
        {{
            link_to_route(
                "Deposite.transaction",
                trans("User Name"),
                [
                    $id,
                    'sortBy' => 'used_by_user_id',
                    'order' => ($sortBy == 'used_by_user_id' && $order == 'desc') ? 'asc' : 'desc'
                ],
                ['class' => ($sortBy == 'used_by_user_id' && $order == 'desc') ? 'sorting desc' : 'sorting']
            )
        }}
    </th>


    <th>
        {{
            link_to_route(
                "Deposite.transaction",
                trans("Deposit Amount"),
                [
                    $id,
                    'sortBy' => 'deposit_amount',
                    'order' => ($sortBy == 'deposit_amount' && $order == 'desc') ? 'asc' : 'desc'
                ],
                ['class' => ($sortBy == 'deposit_amount' && $order == 'desc') ? 'sorting desc' : 'sorting']
            )
        }}
    </th>

    <th>
        {{
            link_to_route(
                "Deposite.transaction",
                trans("User Bonus"),
                [
                    $id,
                    'sortBy' => 'user_bonus',
                    'order' => ($sortBy == 'user_bonus' && $order == 'desc') ? 'asc' : 'desc'
                ],
                ['class' => ($sortBy == 'user_bonus' && $order == 'desc') ? 'sorting desc' : 'sorting']
            )
        }}
    </th>


    <th>
        {{
            link_to_route(
                "Deposite.transaction",
                trans("Transaction Date"),
                [
                    $id,
                    'sortBy' => 'created_at',
                    'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc'
                ],
                ['class' => ($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : 'sorting']
            )
        }}
    </th>

</tr>
</thead>

<tbody>

@php
$page = $results->currentPage();
$pagelimit = Config::get('Reading.records_per_page');
$number = ($page - 1) * $pagelimit + 1;
@endphp

@if(!$results->isEmpty())

@foreach ($results as $result)

<tr>
    <td>{{ $number++ }}</td>

    <td>{{ $result->usedByUser->username ?? 'N/A' }}</td>

    <td>$ {{ number_format($result->deposit_amount, 2) }}</td>

    <td><i class="fa fa-coins"></i> {{ number_format($result->user_bonus, 2) }}</td>

    <td>
        {{ date(Config::get('Reading.date_format'), strtotime($result->created_at)) }}
    </td>

</tr>

@endforeach

@else

<tr>
    <td colspan="7" class="text-center">
        {{ trans('Record not found.') }}
    </td>
</tr>

@endif

</tbody>
</table>

</div>

<div class="box-footer clearfix">
    <div class="text-right">
        @include('pagination.default', ['paginator' => $results])
    </div>
</div>

</div>
</section>

@stop