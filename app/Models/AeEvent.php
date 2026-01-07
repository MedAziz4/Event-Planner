<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AeEvent extends Model
{
    use HasFactory;

    protected $table = 'ae_events';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'place',
        'price',
        'is_free',
        'category_id',
        'capacity',
        'image',
        'created_by',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_free' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Relations
    public function category()
    {
        return $this->belongsTo(AeCategory::class, 'category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(AeRegistration::class, 'event_id');
    }

    public function registeredUsers()
    {
        return $this->belongsToMany(User::class, 'ae_registrations', 'event_id', 'user_id')
                    ->withTimestamps();
    }

    // Helper methods
    public function availableSeats()
    {
        return $this->capacity - $this->registrations()->count();
    }

    public function isFull()
    {
        return $this->availableSeats() <= 0;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}