<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User_232183;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image',
        'expires_at',
    ];

    public function user()
    {
        return $this->belongsTo(
            User_232183::class,
            'user_id'
        );
    }
}