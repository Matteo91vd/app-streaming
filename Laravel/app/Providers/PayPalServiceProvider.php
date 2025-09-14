<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use PaypalServerSdk\PaypalServerSdkClientBuilder;
use PaypalServerSdk\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdk\Environment;

class PayPalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('paypal.client', function ($app) {
            return PaypalServerSdkClientBuilder::init()
                ->clientCredentialsAuthCredentials(
                    ClientCredentialsAuthCredentialsBuilder::init(
                        env('PAYPAL_CLIENT_ID'),
                        env('PAYPAL_CLIENT_SECRET')
                    )
                )
                ->environment(env('PAYPAL_MODE', 'sandbox') === 'live' ? Environment::PRODUCTION : Environment::SANDBOX)
                ->build();
        });
    }

    public function boot(): void
    {
        //
    }
}





