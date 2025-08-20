<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Batch extends Model
{
    use SoftDeletes;
    protected $table = 'batches';
    protected $fillable = [
        'stocks_id',
        'batch_code',
        'quantity',
        'status',
        'exp_date',
        'created_by',
    ];

    protected $hidden = [
        'is_deleted'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'is_deleted' => 'boolean',
    ];

    public function stock()
    {
        return $this->belongsTo(Stock::class, 'stocks_id');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function audit()
    {
        return $this->hasMany(Audit::class, 'batch_id');
    }

     protected static function booted()
    {
        static::deleting(function($model){
            if (in_array(SoftDeletes::class, class_uses_recursive($model))){
                $model->forceFill([
                'is_deleted' => true,
                'is_active' => false,
                'deleted_by' => Auth::id(),
            ])->saveQuietly();
            }
        });

        static::restored(function($model){
            $model->forceFill([
                'is_deleted' => false,
                'is_active' => true,
                'deleted_by' => null,
            ])->saveQuietly();
        });
    }
}
