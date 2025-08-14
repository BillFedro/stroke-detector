<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrokePrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'age',
        'gender',
        'hypertension',
        'heart_disease',
        'ever_married',
        'work_type',
        'residence_type',
        'avg_glucose_level',
        'bmi',
        'smoking_status',
        'stroke_risk_percentage',
        'risk_level'
    ];

    protected $casts = [
        'hypertension' => 'boolean',
        'heart_disease' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
