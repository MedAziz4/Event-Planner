<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AeCategory extends Model
{
    use HasFactory;

    protected $table = 'ae_categories';

    protected $fillable = [
        'name',
    ];

    // Relations
    public function events()
    {
        return $this->hasMany(AeEvent::class, 'category_id');
    }
}