@extends('layouts.user', ['title' => __('Referrals')])
@section('content')
<div class="page-h"><div><h1>{{ __('Referrals') }}</h1><p>{{ __('Invite people and earn commission on their deposits.') }}</p></div></div>
<div class="grid g2">
    <div class="card card-b" x-data="{ copied: false }"><h3>{{ __('Your link') }}</h3>
        <div class="copy"><input class="input" readonly x-ref="r" value="{{ route('register', ['reference' => auth()->user()->username]) }}"><button class="btn btn-ghost" type="button" @click="navigator.clipboard.writeText($refs.r.value); copied = true; setTimeout(() => copied = false, 1800)"><i class="bi" :class="copied ? 'bi-check2' : 'bi-clipboard'"></i></button></div>
        <p class="small muted mt-1 mb-0">{{ __('Commission: :a% on level 1, :b% on level 2, :c% on level 3.', ['a' => (float) setting('referral_1', 0), 'b' => (float) setting('referral_2', 0), 'c' => (float) setting('referral_3', 0)]) }}</p></div>
    <div class="card stat"><div class="k"><i class="bi bi-gift"></i>{{ __('Total commission earned') }}</div><div class="v" style="color:var(--brass)">{{ money($earned) }}</div></div>
</div>
<div class="card mt-2"><div class="card-h"><h3>{{ __('People you invited') }}</h3></div>
    <div class="table-wrap"><table class="table"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Username') }}</th><th>{{ __('Joined') }}</th></tr></thead><tbody>
    @forelse ($referrals as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->username }}</td><td>{{ fmt_date($r->created_at) }}</td></tr>
    @empty<tr><td colspan="3"><x-empty icon="bi-people" text="Nobody has joined with your link yet" /></td></tr>@endforelse</tbody></table></div>
    {{ $referrals->links() }}</div>
@endsection
