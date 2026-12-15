@extends('layouts.app')
@section('title', __('messages.my_returns') . ' — ÉCLORIA')

@section('content')
<div class="container py-5">
    <div class="section-title"><h2>{{ __('messages.my_returns') }}</h2></div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    @if($returns->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-arrow-return-left" style="font-size: 4rem; color: var(--ecloria-gray);"></i>
            <h3 class="mt-4">{{ __('messages.no_returns') }}</h3>
            <p class="text-muted">{{ __('messages.no_returns_hint') }}</p>
            <a href="{{ route('orders.index') }}" class="btn btn-ecloria-primary mt-3">{{ __('messages.view_my_orders') }}</a>
        </div>
    @else
        <div class="orders-list">
            @foreach($returns as $ret)
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <h5 class="mb-1">{{ $ret->return_number }}</h5>
                            <small class="text-muted">{{ __('messages.order') }}: {{ $ret->order->order_number }}</small>
                        </div>
                        <span class="badge
                            @if($ret->return_status === 'refunded') bg-success
                            @elseif($ret->return_status === 'rejected' || $ret->return_status === 'cancelled') bg-danger
                            @else bg-warning text-dark @endif">
                            {{ __('messages.return_status_' . $ret->return_status) }}
                        </span>
                    </div>
                    <div class="order-body">
                        <p class="mb-2 small"><strong>{{ __('messages.reason') }}:</strong> {{ $ret->reason }}</p>
                        <p class="mb-0 small text-muted">{{ $ret->items->count() }} {{ __('messages.items') }} — {{ __('messages.total_refund') }}: {{ number_format($ret->items->sum('refund_amount'), 2) }} DH</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $returns->links() }}</div>
    @endif
</div>
@endsection
