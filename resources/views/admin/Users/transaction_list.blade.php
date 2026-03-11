@foreach ($adminTranscationHistory as $txn)

@php
    // ✅ Proper Type Handling
    $isCredit = in_array($txn->type, ['Deposit', 'Credit']);
    $isDebit  = $txn->type === 'Debit';

    $user = $txn->users; 
    $streeks = $txn->streeks;
    $affiliate = $txn->affiliate;
@endphp

<div class="transaction-card {{ $isCredit ? 'credit' : 'debit' }}">

    {{-- ADMIN FIRST --}}
    <div class="user left admin">
        <img src="{{ asset('public/images/cydelogo.png') }}">
        <div>
            <strong>
                @if(empty($txn->admin_id))
                    {{ $user->fullname ?? 'Admin' }}
                @else 
                    Admin
                @endif
            </strong>
            <small>{{ $txn->type }}</small>
        </div>
    </div>

    {{-- ARROW + AMOUNT --}}
    <div class="transaction-middle">

        {{-- Arrow --}}
        <span class="arrow">
            {{ $isCredit ? '→' : '←' }}
        </span>

        {{-- Amount --}}
        <span class="amount {{ $isCredit ? 'positive' : 'negative' }}">
            {{ $isCredit ? '+' : '-' }}

            @if ($txn->amount != '')
                ${{ number_format($txn->amount, 2) }}

            @elseif ($txn->coins != '')
                <i class="fa fa-coins"></i> {{ $txn->coins }}

            @elseif ($txn->admin_deposite_coins != '')
                <i class="fa fa-coins"></i> {{ $txn->admin_deposite_coins }}
            @endif
        </span>

        {{-- Transaction ID --}}
        @if (!empty($txn->transaction_id))
            <small style="display: block;">
                Transaction ID : {{ $txn->transaction_id }}
            </small>
        @endif

        {{-- Time --}}
        <small class="time">
            {{ \Carbon\Carbon::parse($txn->created_at)->format('d M Y, h:i A') }}
        </small>

        {{-- Reason --}}
        <small class="reason">
            {{ $txn->reason }}
        </small>
    </div>

    {{-- USER / STREEK LAST --}}
    <div class="user right">

        @php
            $isStreek = !empty($streeks);
        @endphp

        {{-- IMAGE --}}
        @if ($isStreek)
            <img height="50" width="50"
                 src="{{ $streeks->image ?? asset('/public/avatar_images/default-avatar.png') }}">

        @elseif ($user && $user->image)
            <img height="50" width="50"
                 src="{{ AVATAR_IMAGE_URL . $user->image }}">

        @elseif ($user && $user->id == 1)
            <img src="{{ asset('public/images/cydelogo.png') }}">

        @else
            <img height="50" width="50"
                 src="{{ asset('/public/avatar_images/default-avatar.png') }}">
        @endif

        {{-- INFO --}}
        <div>
            @if ($isStreek)
                <strong>{{ $streeks->name }}</strong>
                <small>Streek ID: {{ $streeks->id }}</small>

            @elseif ($user)
                <strong>{{ $user->id == 1 ? 'Admin' : $user->fullname }}</strong>
                <small>ID: {{ $user->user_id ?? $user->id }}</small>

            @elseif ($affiliate)    
                <strong>{{ $affiliate->name }}</strong>
                <small>Affiliate Code: {{ $affiliate->code }}</small>

            @elseif ($txn->user_id == 0 && $txn->admin_id == 1)
                <strong>Admin</strong>
            @else
                <strong>Deleted User</strong>
                <small>ID: N/A</small>
            @endif
        </div>

    </div>

</div>

@endforeach
