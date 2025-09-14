<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'subscription_type', // free, premium
        'subscription_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'subscription_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // controlla se user è premium
    public function isPremium () : bool {
        if ($this->subscription_type === 'premium') {
            return true;
        }
        else return false;
    }

    // check abbonamento premium
    public function checkSubscriptionExpiry () : void {
        // verifica se abbonamento è scaduto
        if ($this->subscription_expires_at && $this->subscription_expires_at->isPast()){
            $this->update([
                'subscription_type' => 'free',
                'subscription_expires_at' => null
            ]);
        }
    }
}
