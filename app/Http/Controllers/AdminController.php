<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StrokePrediction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Hapus constructor middleware, karena sudah dihandle di routes

    public function dashboard()
    {
        // Cek apakah user adalah admin (tambahan keamanan)
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        // Statistik umum
        $totalUsers = User::where('role', 'user')->count();
        $totalPredictions = StrokePrediction::count();
        $highRiskCount = StrokePrediction::where('risk_level', 'High')->count();
        $mediumRiskCount = StrokePrediction::where('risk_level', 'Medium')->count();
        $lowRiskCount = StrokePrediction::where('risk_level', 'Low')->count();

        // Tren mingguan (4 minggu terakhir)
        $weeklyTrend = [];
        for ($i = 3; $i >= 0; $i--) {
            $startDate = Carbon::now()->subWeeks($i)->startOfWeek();
            $endDate = Carbon::now()->subWeeks($i)->endOfWeek();
            
            $weeklyTrend[] = [
                'week' => $startDate->format('M d') . ' - ' . $endDate->format('M d'),
                'count' => StrokePrediction::whereBetween('created_at', [$startDate, $endDate])->count(),
                'high_risk' => StrokePrediction::whereBetween('created_at', [$startDate, $endDate])
                    ->where('risk_level', 'High')->count()
            ];
        }

        // Data pasien terbaru
        $recentPatients = StrokePrediction::with('user')
            ->latest()
            ->take(10)
            ->get();

        // Distribusi faktor risiko
        $riskFactors = [
            'hypertension' => StrokePrediction::where('hypertension', true)->count(),
            'heart_disease' => StrokePrediction::where('heart_disease', true)->count(),
            'smoking' => StrokePrediction::whereIn('smoking_status', ['smokes', 'formerly smoked'])->count(),
            'high_glucose' => StrokePrediction::where('avg_glucose_level', '>', 140)->count(),
            'obesity' => StrokePrediction::where('bmi', '>', 30)->count()
        ];

        // Distribusi usia
        $ageDistribution = [
            'young' => StrokePrediction::where('age', '<', 30)->count(),
            'adult' => StrokePrediction::whereBetween('age', [30, 50])->count(),
            'middle' => StrokePrediction::whereBetween('age', [51, 65])->count(),
            'elderly' => StrokePrediction::where('age', '>', 65)->count()
        ];

        // Pasien risiko tinggi untuk alert
        $highRiskPatients = StrokePrediction::with('user')
            ->where('risk_level', 'High')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalPredictions', 'highRiskCount', 'mediumRiskCount', 'lowRiskCount',
            'weeklyTrend', 'recentPatients', 'riskFactors', 'ageDistribution', 'highRiskPatients'
        ));
    }

    public function patients(Request $request)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $query = StrokePrediction::with('user');

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('age', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter hasil prediksi
        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        $patients = $query->latest()->paginate(15);

        return view('admin.patients', compact('patients'));
    }

    public function patientDetail($id)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $patient = StrokePrediction::with('user')->findOrFail($id);
        return view('admin.patient-detail', compact('patient'));
    }

    public function showCreateAdminForm()
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        return view('admin.create-admin');
    }

    public function createAdmin(Request $request)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Admin baru berhasil dibuat!');
    }
}
