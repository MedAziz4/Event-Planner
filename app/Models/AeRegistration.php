<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AeRegistration extends Model
{
    use HasFactory;

    protected $table = 'ae_registrations';

    protected $fillable = [
        'user_id',
        'event_id',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(AeEvent::class, 'event_id');
    }
}