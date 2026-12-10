@extends('frontend.layouts.app')

@section('content')
<section class="py-5" style="background: #f7f9fc; min-height: 75vh;">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    {{-- Success Header --}}
                    <div class="text-center px-4 pt-5 pb-4">
                        <div class="d-flex justify-content-center mb-4">
                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle"
                                style="
                                    width: 90px;
                                    height: 90px;
                                    background: #e9f9ef;
                                "
                            >
                                <i
                                    class="las la-check"
                                    style="font-size: 52px; color: #28a745;"
                                ></i>
                            </div>
                        </div>

                        <h3 class="fw-bold mb-2">
                            {{ translate('Payment Successful!') }}
                        </h3>

                        <p class="text-muted mb-0">
                            {{ translate('Your payment has been successfully processed.') }}
                        </p>
                    </div>

                    {{-- Transaction Details --}}
                    <div class="px-4 px-md-5 pb-4">

                        <div
                            class="rounded-3 p-4"
                            style="background: #f8f9fb;"
                        >
                            <h6 class="fw-bold mb-3">
                                {{ translate('Payment Details') }}
                            </h6>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">
                                    {{ translate('Transaction ID') }}
                                </span>

                                <span class="fw-semibold text-dark text-break ms-3 text-end">
                                    {{ $tran_id }}
                                </span>
                            </div>

                            @if($order)
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">
                                        {{ translate('Order ID') }}
                                    </span>

                                    <span class="fw-semibold">
                                        #{{ $order->id }}
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">
                                        {{ translate('Payment Status') }}
                                    </span>

                                    <span
                                        class="badge rounded-pill px-3 py-2"
                                        style="background: #e9f9ef; color: #198754;"
                                    >
                                        <i class="las la-check-circle me-1"></i>
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Message --}}
                        <div class="text-center mt-4 mb-4">
                            <p class="text-muted small mb-0">
                                <i class="las la-info-circle me-1"></i>
                                {{ translate('Thank you for your purchase. Your order is now being processed.') }}
                            </p>
                        </div>

                        {{-- Action --}}
                        <a
                            href="{{ route('order_confirmed') }}"
                            class="btn btn-primary w-100 py-3 rounded-3 fw-semibold"
                        >
                            <i class="las la-shopping-bag me-2"></i>
                            {{ translate('View Order Details') }}
                        </a>

                        <a
                            href="{{ url('/') }}"
                            class="btn btn-light w-100 py-3 rounded-3 fw-semibold mt-2"
                        >
                            <i class="las la-home me-2"></i>
                            {{ translate('Continue Shopping') }}
                        </a>

                    </div>
                </div>

                {{-- Security Note --}}
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i class="las la-shield-alt me-1"></i>
                        {{ translate('Your payment information is securely processed.') }}
                    </small>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection