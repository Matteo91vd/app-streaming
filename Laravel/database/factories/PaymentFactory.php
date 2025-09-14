<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subscriptionDuration = fake()->randomElement(['1 month', '3 month', '12 month']);
        $amount = match($subscriptionDuration) {
            '1 month' => fake()->randomFloat(2, 9.99, 14.99),
            '3 month' => fake()->randomFloat(2, 24.99, 39.99),
            '12 month' => fake()->randomFloat(2, 89.99, 119.99),
            default => 9.99
        };

        return [
            'subscription_duration' => $subscriptionDuration,
            'amount' => $amount,
            'user_id' => User::factory(),
            'transaction_id' => fake()->uuid(),
            'subscription_starts_at' => now(),
            'subscription_ends_at' => now()->addMonths(match($subscriptionDuration) {
                '1 month' => 1,
                '3 month' => 3,
                '12 month' => 12,
                default => 1
            }),
            'payment_completed_at' => null, // Pending per default

            // Campi PayPal
            // 'payments' => fake()->uuid(),
            'paypal_order_id' => 'ORDER-' . fake()->bothify('##??##??##??##??'),
            'status' => 'pending',
            'paypal_payer_email' => fake()->safeEmail(),
            'paypal_fees' => fake()->randomFloat(2, 0.30, 2.50),
            'paypal_net_amount' => $amount - fake()->randomFloat(2, 0.30, 2.50),
        ];
    }

    /**
     * Create a completed payment.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'payment_completed_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    /**
     * Create a pending payment.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'payment_completed_at' => null,
        ]);
    }
}
