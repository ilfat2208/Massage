@extends('front.app_page')

@section('content')

<script src="https://www.paypalobjects.com/api/checkout.js"></script>
@php $final_price = 0; @endphp


<div class="page-banner" >

	<nav>
		<ol class="breadcrumb
			<li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
			<li class="breadcrumb-item active">{{ PAYMENT }}</li>
		</ol>
	</nav>
</div>

<div class="page-content">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<div class="user-sidebar">
					@include('front.customer_sidebar')
				</div>
			</div>
			<div class="col-md-9">

				<div class="row">

                    <div class="col-md-7">
                        <h5>{{ PAY_NOW }}</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                 <tr>
                                    <td>По вопросам оплаты пишите на почту</td>
                                    <td>info@bodykiz.kz</td>
                                </tr>
                             


                            </table>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <h5>{{ SELECTED_PACKAGE }}</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td class="w-200">{{ PACKAGE_NAME }} </td>
                                    <td>{{ session()->get('package_name') }}</td>
                                </tr>
                                <tr>
                                    <td class="w-200">{{ PACKAGE_PRICE }} </td>
                                    <td>{{ session()->get('package_price')*session()->get('currency_value') }} {{ session()->get('currency_symbol') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>


@php
    $paypal_mode = $g_setting->paypal_environment;
    $client = $g_setting->paypal_client_id;
    $secret = $g_setting->paypal_secret_key;
@endphp

@if($paypal_mode == 'sandbox')
    @php
        $paypal_url = 'https://api.sandbox.paypal.com/v1/';
        $env_type = 'sandbox';
    @endphp
@elseif($paypal_mode == 'production')
    @php
        $paypal_url = 'https://api.paypal.com/v1/';
        $env_type = 'production';
    @endphp
@endif

<script>
    paypal.Button.render({
        env: '{{ $env_type }}',
        client: {
            sandbox: '{{ $client }}',
            production: '{{ $client }}'
        },
        locale: 'en_US',
        style: {
            size: 'medium',
            color: 'blue',
            shape: 'rect',
        },

        // Set up a payment
        payment: function (data, actions) {
            return actions.payment.create({

                redirect_urls:{
                    return_url: '{{ url("customer/payment/paypal") }}'
                },

                transactions: [{
                    amount: {
                        total: '{{ $final_price }}',
                        currency: '{{ session()->get("currency_name") }}'
                    }
                }]
          });
        },

        // Execute the payment
        onAuthorize: function (data, actions) {
            return actions.redirect();
        }
    }, '#paypal-button');
</script>


<script src="https://checkout.flutterwave.com/v3.js"></script>
<script>
    function makePayment() {
        FlutterwaveCheckout({
            public_key: "{{ $g_setting->flutterwave_public_key }}",
            tx_ref: "RX1",
            amount: {{ $final_price }},
            currency: "{{ session()->get('currency_name') }}",
            country: "{{ $g_setting->flutterwave_country }}",
            payment_options: " ",
            customer: {
                email: "{{ Auth::user()->email }}",
                phone_number: "{{ Auth::user()->phone }}",
                name: "{{ Auth::user()->name }}",
            },
            callback: function (data) {
                var tnx_id = data.transaction_id;
                var _token = "{{ csrf_token() }}";
                var package_id = '{{ session()->get('package_id') }}';
                $.ajax({
                    type: 'post',
                    data : {tnx_id,_token,package_id},
                    url: "{{ route('customer_payment_flutterwave') }}",
                    success: function (response) {
                        window.location.href = "{{ URL::to('customer/package/purchase/history') }}";
                    },
                    error: function(err) {}
                });
            },
            customizations: {
                title: "{{ env('APP_NAME') }}",
                logo: "{{ asset('uploads/payment_gateway_icons/flutterwave.png') }}",
            },
        });
    }
</script>

@endsection
