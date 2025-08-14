<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FastTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'face_test',
        'arms_test',
        'speech_test',
        'risk_level',
        'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
