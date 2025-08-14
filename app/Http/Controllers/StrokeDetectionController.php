<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StrokePrediction;

class StrokeDetectionController extends Controller
{
    public function index()
    {
        return view('stroke-detection.index');
    }

    public function predict(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:Male,Female',
            'hypertension' => 'nullable|in:0,1',
            'heart_disease' => 'nullable|in:0,1',
            'ever_married' => 'required|in:Yes,No',
            'work_type' => 'required|in:Private,Self-employed,Govt_job,children,Never_worked',
            'residence_type' => 'required|in:Urban,Rural',
            'avg_glucose_level' => 'required|numeric|min:0',
            'bmi' => 'required|numeric|min:0',
            'smoking_status' => 'required|in:formerly smoked,never smoked,smokes,Unknown'
        ]);

        $riskPercentage = $this->calculateStrokeRisk($request->all());
        $riskLevel = $this->determineRiskLevel($riskPercentage);

        $prediction = StrokePrediction::create([
            'user_id' => auth()->id(), // Tambahkan user_id
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'hypertension' => $request->input('hypertension', 0) == 1,
            'heart_disease' => $request->input('heart_disease', 0) == 1,
            'ever_married' => $request->ever_married,
            'work_type' => $request->work_type,
            'residence_type' => $request->residence_type,
            'avg_glucose_level' => $request->avg_glucose_level,
            'bmi' => $request->bmi,
            'smoking_status' => $request->smoking_status,
            'stroke_risk_percentage' => $riskPercentage,
            'risk_level' => $riskLevel
        ]);

        return view('stroke-detection.result', compact('prediction'));
    }

    private function calculateStrokeRisk($data)
    {
        $risk = 0;

        // Age factor
        if ($data['age'] > 60) $risk += 30;
        elseif ($data['age'] > 45) $risk += 20;
        elseif ($data['age'] > 30) $risk += 10;

        // Medical conditions
        if (($data['hypertension'] ?? 0) == 1) $risk += 25;
        if (($data['heart_disease'] ?? 0) == 1) $risk += 25;

        // Glucose level
        if ($data['avg_glucose_level'] > 200) $risk += 20;
        elseif ($data['avg_glucose_level'] > 140) $risk += 15;

        // BMI
        if ($data['bmi'] > 30) $risk += 15;
        elseif ($data['bmi'] > 25) $risk += 10;

        // Smoking
        if ($data['smoking_status'] === 'smokes') $risk += 20;
        elseif ($data['smoking_status'] === 'formerly smoked') $risk += 10;

        return min($risk, 100);
    }

    private function determineRiskLevel($percentage)
    {
        if ($percentage >= 70) return 'High';
        if ($percentage >= 40) return 'Medium';
        return 'Low';
    }

    public function history()
    {
        $assessments = StrokePrediction::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('stroke-detection.history', compact('assessments'));
    }
}
