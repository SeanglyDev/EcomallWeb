<!--@extends('frontend.layouts.app')-->

<!--@section('content')-->
<!--<section class="py-5">-->
<!--    <div class="container">-->
<!--        <div class="row justify-content-center">-->
<!--            <div class="col-xl-5 col-md-8">-->
<!--                <div class="bg-white rounded shadow-sm p-4">-->
<!--                    <h1 class="h4 fw-700 mb-3">{{ translate('Verify your email') }}</h1>-->
<!--                    <p class="text-muted">-->
<!--                        {{ translate('We sent a 6-digit code to') }} <strong>{{ $email }}</strong>-->
<!--                    </p>-->

<!--                    <form method="POST" action="{{ route('otp.verify.submit') }}">-->
<!--                        @csrf-->
<!--                        <div class="form-group mb-3">-->
<!--                            <input type="text" name="code" class="form-control text-center"-->
<!--                                   maxlength="6" inputmode="numeric" autocomplete="one-time-code"-->
<!--                                   placeholder="------" required autofocus>-->
<!--                        </div>-->
<!--                        <button type="submit" class="btn btn-primary btn-block w-100">-->
<!--                            {{ translate('Verify') }}-->
<!--                        </button>-->
<!--                    </form>-->

<!--                    <form method="POST" action="{{ route('otp.resend') }}" class="mt-3 text-center">-->
<!--                        @csrf-->
<!--                        <button type="submit" class="btn btn-link">{{ translate('Resend code') }}</button>-->
<!--                    </form>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
<!--@endsection-->