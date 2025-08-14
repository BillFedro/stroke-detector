<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StrokePrediction;
use App\Models\FastTest;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // Get latest prediction for risk status
        $latestPrediction = StrokePrediction::where('user_id', $user->id)->latest()->first();

        // Get recent vital signs (simulasi data)
        $vitals = $this->getVitalSigns();

        // Get recent assessments
        $recentAssessments = StrokePrediction::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('latestPrediction', 'vitals', 'recentAssessments'));
    }

    public function submitFastTest(Request $request)
    {
        $request->validate([
            'face_test' => 'required|in:normal,abnormal',
            'arms_test' => 'required|in:normal,abnormal',
            'speech_test' => 'required|in:normal,abnormal',
            'notes' => 'nullable|string'
        ]);

        $abnormalCount = collect([$request->face_test, $request->arms_test, $request->speech_test])
            ->filter(fn($test) => $test === 'abnormal')
            ->count();

        $riskLevel = $abnormalCount >= 2 ? 'high' : ($abnormalCount === 1 ? 'medium' : 'low');

        FastTest::create([
            'user_id' => auth()->id(),
            'face_test' => $request->face_test,
            'arms_test' => $request->arms_test,
            'speech_test' => $request->speech_test,
            'risk_level' => $riskLevel,
            'notes' => $request->notes
        ]);

        return redirect()->route('dashboard')->with([
            'test_result' => $riskLevel,
            'success' => 'Test FAST berhasil disimpan!'
        ]);
    }

    public function education()
    {
        return view('user.education');
    }

    public function vitalSigns()
    {
        $vitals = $this->getVitalSigns();
        return view('user.vital-signs', compact('vitals'));
    }

    private function getVitalSigns()
    {
        // Simulasi data vital signs - bisa diganti dengan data real dari database
        return [
            'blood_pressure' => [
                'systolic' => rand(110, 140),
                'diastolic' => rand(70, 90),
                'status' => 'normal'
            ],
            'heart_rate' => [
                'value' => rand(60, 100),
                'status' => 'normal'
            ],
            'cholesterol' => [
                'value' => rand(150, 200),
                'status' => 'normal'
            ],
            'blood_sugar' => [
                'value' => rand(80, 120),
                'status' => 'normal'
            ]
        ];
    }
}
