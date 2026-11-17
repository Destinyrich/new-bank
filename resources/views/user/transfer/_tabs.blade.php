<div class="pills">
    <a href="{{ route('user.transfer.own') }}" @class(['on' => request()->routeIs('user.transfer.own')])>{{ __('Within :b', ['b' => setting('site_name', 'Online Bank')]) }}</a>
    <a href="{{ route('user.transfer.other') }}" @class(['on' => request()->routeIs('user.transfer.other')])>{{ __('Other banks') }}</a>
    <a href="{{ route('user.transfer.wire') }}" @class(['on' => request()->routeIs('user.transfer.wire')])>{{ __('Wire transfer') }}</a>
    <a href="{{ route('user.transfer.history') }}" @class(['on' => request()->routeIs('user.transfer.history')])>{{ __('History') }}</a>
</div>
