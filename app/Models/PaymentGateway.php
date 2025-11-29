<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'provider',
        'paypal_sandbox_client_id',
        'paypal_sandbox_client_secret',
        'paypal_live_client_id',
        'paypal_live_client_secret',
        'paypal_mode',
        'stripe_sandbox_publishable_key',
        'stripe_sandbox_secret_key',
        'stripe_live_publishable_key',
        'stripe_live_secret_key',
        'stripe_mode',
    ];

    /**
     * Get the active credentials for a specific provider based on its mode.
     * Example usage: PaymentGateway::settings()->getCredentials('stripe')
     *
     * @param string $provider
     * @return array|null
     */
    public function getCredentials(string $provider): ?array
    {
        if ($provider === 'stripe') {
            $mode = $this->stripe_mode;
            if ($mode === 'live') {
                return [
                    'publishable_key' => $this->stripe_live_publishable_key,
                    'secret_key'      => $this->stripe_live_secret_key,
                ];
            }

            return [
                'publishable_key' => $this->stripe_sandbox_publishable_key,
                'secret_key'      => $this->stripe_sandbox_secret_key,
            ];
        }

        if ($provider === 'paypal') {
            $mode = $this->paypal_mode;
            if ($mode === 'live') {
                return [
                    'client_id'     => $this->paypal_live_client_id,
                    'client_secret' => $this->paypal_live_client_secret,
                ];
            }

            return [
                'client_id'     => $this->paypal_sandbox_client_id,
                'client_secret' => $this->paypal_sandbox_client_secret,
            ];
        }

        return null;
    }
}
