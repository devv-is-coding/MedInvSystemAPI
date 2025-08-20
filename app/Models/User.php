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
        'username',
        'role',
        'is_active',
        'email',
        'password',
        'last_login_at',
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
            'password' => 'hashed',
        ];
    }

    public function auditCreatedBy()
    {
        return $this->hasMany(Audit::class, 'created_by');
    }
    public function auditDeletedBy()
    {
        return $this->hasMany(Audit::class, 'deleted_by');
    }

    public function stocksCreatedBy()
    {
        return $this->hasMany(Stock::class, 'created_by');
    }
    public function stocksDeletedBy()
    {
        return $this->hasMany(Stock::class, 'deleted_by');
    }

    public function batchesCreatedBy()
    {
        return $this->hasMany(Batch::class, 'created_by');
    }
    public function batchesDeletedBy()
    {
        return $this->hasMany(Batch::class, 'deleted_by');
    }
}
