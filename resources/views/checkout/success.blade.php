@extends('layouts.app')

@section('title', __('messages.order_confirmed') . ' — ÉCLORIA')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <div class="success-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h1 class="mt-3">{{ __('messages.thank_you_order') }}</h1>
        <p class="text-muted">{{ __('messages.order_recorded') }}</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="checkout-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-1">{{ __('messages.order') }} {{ $order->order_number }}</h5>
                        <small class="text-muted">{{ $order->created_at->format('d/m/Y') }} {{ __('messages.at') }} {{ $order->created_at->format('H:i') }}</small>
                    </div>
                    <span class="badge bg-warning text-dark">{{ __('messages.status_' . $order->order_status) }}</span>
                </div>

                <h6 class="mb-3">{{ __('messages.ordered_items') }}</h6>
                @foreach($order->items as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>{{ number_format($item->line_total, 2) }} DH</span>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span>{{ __('messages.subtotal') }}</span>
                    <span>{{ number_format($order->subtotal, 2) }} DH</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ __('messages.shipping') }}</span>
                    <span>{{ number_format($order->shipping_fee, 2) }} DH</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>{{ __('messages.total') }}</span>
                    <span class="text-ecloria-rose">{{ number_format($order->total_amount, 2) }} DH</span>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-6">
                        <h6>{{ __('messages.delivery') }}</h6>
                        <p class="mb-0 small">
                            {{ $order->customer_name }}<br>
                            {{ $order->customer_phone }}<br>
                            @if($order->delivery_method === 'store_pickup')
                                <span class="badge bg-info">{{ __('messages.store_pickup') }}</span>
                            @else
                                {{ $order->shipping_address }}, {{ $order->shipping_city }}
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>{{ __('messages.payment') }}</h6>
                        <p class="mb-0 small">
                            @if($order->payment->payment_method === 'cash_on_delivery')
                                {{ __('messages.cash_on_delivery') }}
                            @else
                                {{ __('messages.payment_at_store') }}
                            @endif
                            <br>
                            <span class="badge bg-warning text-dark">{{ __('messages.payment_status_' . $order->payment->payment_status) }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-ecloria-outline">
                    {{ __('messages.continue_shopping') }}
                </a>
                <a href="{{ route('home') }}" class="btn btn-ecloria-primary ms-2">
                    {{ __('messages.back_to_home') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
