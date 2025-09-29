@extends('admin.layouts.default')
@section('content')
<h1>Withdraw Request</h1>
<br>
<ol class="breadcrumb">
    <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="active">Withdraw Request</li>
</ol>
<section class="content">
    <div class="box">
        <div class="box-body">
            <div class="box-header with-border pd-custom col-md-12">
                <h1 class="box-title">Withdraw Request's List</h1>
            </div>
            <div class="">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th width="5%">{{ trans('Sr.') }}</th>
                            <th>
                                {{trans("Username")}}
                            </th>
                            <th>
                                {{trans("Email")}}
                            </th>
                            <th>
                                {{trans("Withdrawal Amount") }}
                            </th>
                            <th>
                                {{ trans('Action') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody id="powerwidgets">
                        @if (!$all_data->isEmpty())
                        <?php $number = 1;
                        $page = $all_data->currentPage();
                        $pagelimit = Config::get('Reading.records_per_page');
                        $number = $page * $pagelimit - $pagelimit;
                        $number++;
                        ?>
                        @foreach ($all_data as $result)
                        <tr class="items-inner">
                            <td data-th='Name'>{{ $number++ }}</td>
                            <td data-th='Name'>{{ $result->User->username }}</td>
                            <td data-th='Name'>{{ $result->email}}</td>
                            <td data-th='Name'>{{ $result->requested_amount}}</td>
                            <td data-th='Name'>
                                <a title="Click To Cancel" href="{{route('payment.withdraw_request_status',array($result->id,3))}}" data-confirm="Are you sure?" class="btn btn-danger btn-small status_cancel"><span class="fa fa-times"></span></a>
                                <a title="Click To Approved" href="{{route('payment.withdraw_request_status',array($result->id,2))}}" data-confirm='Are you sure?' class="btn btn-success btn-small status_any_item"><span class="fa fa-check"></span></a>

                                <a title="Click To Rejected" href="{{route('payment.withdraw_request_status',array($result->id,4))}}" data-confirm="Are you sure?" class="btn btn-success btn-small status_reject"><span class="fa fa-ban"></span>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="8" class="alignCenterClass"> {{ trans('Record not found.') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box-footer clearfix">
            <div class="col-md-3 col-sm-4 "></div>
            <div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $all_data])</div>
        </div>
    </div>
</section>
<script>
    $(document).on('click', '.status_any_item', function(e) {
        e.stopImmediatePropagation();
        url = $(this).attr('href');
        bootbox.confirm("Are you sure you want to approve the withdrawal request?",
            function(result) {
                if (result) {
                    window.location.replace(url);
                }
            });
        e.preventDefault();
    });

    $(document).on('click', '.status_cancel', function(e) {
        e.stopImmediatePropagation();
        url = $(this).attr('href');
        bootbox.confirm("Are you sure you want to cancel the withdrawal request",
            function(result) {
                if (result) {
                    window.location.replace(url);
                }
            });
        e.preventDefault();
    });

    $(document).on('click', '.status_reject', function(e) {
        e.stopImmediatePropagation();
        url = $(this).attr('href');
        bootbox.confirm("Are you sure you want to reject the withdrawal request",
            function(result) {
                if (result) {
                    window.location.replace(url);
                }
            });
        e.preventDefault();
    });
</script>
@stop