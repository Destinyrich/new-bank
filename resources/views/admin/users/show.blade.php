@extends('layouts.admin', ['title' => $user->name])
@section('content')
<div class="page-h"><div class="flex items-center gap-2"><span class="avatar lg">@if ($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="">@else{{ $user->initials }}@endif</span>
    <div><h1>{{ $user->name }} {!! badge('user', $user->status) !!}</h1><p>{{ $user->username }} · {{ $user->account_number }} · joined {{ fmt_date($user->created_at) }}</p></div></div>
    <div class="flex gap-1 wrap">
        <form method="POST" action="{{ route('admin.users.login', $user) }}" target="_blank">@csrf<button class="btn btn-ghost" type="submit"><i class="bi bi-box-arrow-in-right"></i>Sign in as customer</button></form>
        <form method="POST" action="{{ route('admin.users.status', $user) }}" onsubmit="return confirm('{{ $user->status ? 'Ban this customer and sign them out?' : 'Unban this customer?' }}')">@csrf<button class="btn {{ $user->status ? 'btn-danger' : 'btn-ok' }}" type="submit">{{ $user->status ? 'Ban' : 'Unban' }}</button></form>
    </div></div>

<div class="kpi-row">
    <div class="card stat"><div class="k">Balance</div><div class="v">{{ money($user->balance) }}</div></div>
    <div class="card stat"><div class="k">Deposited</div><div class="v">{{ money($counts['deposits']) }}</div></div>
    <div class="card stat"><div class="k">Withdrawn</div><div class="v">{{ money($counts['withdrawals']) }}</div></div>
    <div class="card stat"><div class="k">Running FDR / DPS / loans</div><div class="v">{{ $counts['fdr'] }} / {{ $counts['dps'] }} / {{ $counts['loans'] }}</div></div>
    <div class="card stat"><div class="k">Referrals</div><div class="v">{{ $counts['referrals'] }}</div></div>
</div>

<div class="split" x-data="{ act: 'add' }">
    <form class="card" method="POST" action="{{ route('admin.users.update', $user) }}">@csrf
        <div class="card-h"><h3>Profile</h3></div>
        <div class="card-b"><div class="form-grid">
            <x-field name="firstname" label="First name" :value="$user->firstname" required /><x-field name="lastname" label="Last name" :value="$user->lastname" required />
            <x-field name="email" type="email" label="Email" :value="$user->email" required /><x-field name="mobile" label="Mobile" :value="$user->mobile" />
            <x-field name="country" label="Country" :value="$user->country" /><x-field name="national_id" label="National ID" :value="$user->national_id" />
            <x-field name="state" label="State" :value="$user->state" /><x-field name="city" label="City" :value="$user->city" />
            <x-field name="zip" label="Postal code" :value="$user->zip" /><x-field name="address" label="Address" :value="$user->address" />
        </div>
        <div class="flex gap-2 wrap mb-2"><label class="check"><input type="checkbox" name="ev" value="1" @checked($user->ev)>Email verified</label><label class="check"><input type="checkbox" name="sv" value="1" @checked($user->sv)>Mobile verified</label><label class="check"><input type="checkbox" name="kyc_verified" value="1" @checked($user->kyc_verified)>Identity verified</label></div>
        <button class="btn" type="submit">Save changes</button></div>
    </form>
    <div class="grid">
        <form class="card" method="POST" action="{{ route('admin.users.balance', $user) }}">@csrf
            <div class="card-h"><h3>Adjust balance</h3></div>
            <div class="card-b"><div class="seg mb-2"><label><input type="radio" name="act" value="add" x-model="act" checked><span>Add</span></label><label><input type="radio" name="act" value="sub" x-model="act"><span>Subtract</span></label></div>
                <x-field name="amount" type="number" step="0.01" min="0" label="Amount" :prefix="cur_sym()" required /><x-field name="note" label="Note (appears on the customer’s statement)" />
                <button class="btn" :class="act === 'sub' && 'btn-danger'" type="submit" x-text="act === 'add' ? 'Add funds' : 'Subtract funds'"></button></div></form>
        <form class="card" method="POST" action="{{ route('admin.users.email', $user) }}">@csrf
            <div class="card-h"><h3>Send email</h3></div><div class="card-b"><x-field name="subject" label="Subject" required /><x-textarea name="message" label="Message" rows="4" required /><button class="btn btn-ghost" type="submit">Send</button></div></form>
    </div>
</div>

<div class="split mt-2" style="grid-template-columns:minmax(0,1.5fr) minmax(0,1fr)">
    <div class="card"><div class="card-h"><h3>Recent transactions</h3><a class="small" href="{{ route('admin.transactions', ['search' => $user->username]) }}">All</a></div>
        <div class="table-wrap"><table class="table"><tbody>
        @forelse ($transactions as $t)<tr><td><b>{{ $t->details }}</b><div class="small muted">{{ $t->trx }} · {{ fmt_dt($t->created_at) }}</div></td><td class="num amount {{ $t->trx_type === '+' ? 'ledger-in' : 'ledger-out' }}">{{ $t->trx_type }}{{ money($t->amount) }}</td><td class="num amount">{{ money($t->post_balance) }}</td></tr>
        @empty<tr><td><x-empty icon="bi-receipt" text="No transactions yet" /></td></tr>@endforelse</tbody></table></div></div>
    <div class="card"><div class="card-h"><h3>Recent sign-ins</h3></div>
        <div class="table-wrap"><table class="table"><tbody>
        @forelse ($logins as $l)<tr><td>{{ $l->ip }}<div class="small muted">{{ $l->browser }} · {{ $l->os }}</div></td><td class="small nowrap">{{ fmt_dt($l->created_at) }}</td></tr>
        @empty<tr><td><x-empty icon="bi-clock-history" text="No sign-ins recorded" /></td></tr>@endforelse</tbody></table></div></div>
</div>
@endsection
