@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h2>
        <p class="text-muted">Monitoring Sistem Deteksi Stroke</p>
    </div>
</div>

<!-- Statistik Umum -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalUsers }}</h4>
                        <p class="mb-0">Total Pengguna</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalPredictions }}</h4>
                        <p class="mb-0">Total Prediksi</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $highRiskCount }}</h4>
                        <p class="mb-0">Risiko Tinggi</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $lowRiskCount }}</h4>
                        <p class="mb-0">Risiko Rendah</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Grafik Tren -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar"></i> Tren Prediksi Mingguan</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyTrendChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Distribusi Risiko -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-pie-chart"></i> Distribusi Tingkat Risiko</h5>
            </div>
            <div class="card-body">
                <canvas id="riskDistributionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Alert Risiko Tinggi -->
@if($highRiskPatients->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-danger">
            <h5><i class="fas fa-bell"></i> Alert: Pasien Risiko Tinggi (7 Hari Terakhir)</h5>
            <div class="row">
                @foreach($highRiskPatients->take(6) as $patient)
                <div class="col-md-4">
                    <small>
                        <strong>{{ $patient->name }}</strong> ({{ $patient->age }} thn)<br>
                        Risiko: {{ $patient->stroke_risk_percentage }}% |
                        {{ $patient->created_at->diffForHumans() }}
                    </small>
                </div>
                @endforeach
            </div>
            @if($highRiskPatients->count() > 6)
                <small class="text-muted">Dan {{ $highRiskPatients->count() - 6 }} pasien lainnya...</small>
            @endif
        </div>
    </div>
</div>
@endif

<!-- Data Pasien Terbaru & Faktor Risiko -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5><i class="fas fa-users"></i> Pasien Terbaru</h5>
                <a href="{{ route('admin.patients') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Usia</th>
                                <th>Risiko</th>
                                <th>Persentase</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPatients as $patient)
                            <tr>
                                <td>{{ $patient->name }}</td>
                                <td>{{ $patient->age }} thn</td>
                                <td>
                                    <span class="badge bg-{{ $patient->risk_level == 'High' ? 'danger' : ($patient->risk_level == 'Medium' ? 'warning' : 'success') }}">
                                        {{ $patient->risk_level }}
                                    </span>
                                </td>
                                <td>{{ $patient->stroke_risk_percentage }}%</td>
                                <td>{{ $patient->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-pie"></i> Faktor Risiko</h5>
            </div>
            <div class="card-body">
                <canvas id="riskFactorsChart"></canvas>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5><i class="fas fa-birthday-cake"></i> Distribusi Usia</h5>
            </div>
            <div class="card-body">
                <div class="small">
                    <div class="d-flex justify-content-between mb-1">
                        <span>&lt; 30 tahun</span>
                        <span>{{ $ageDistribution['young'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>30-50 tahun</span>
                        <span>{{ $ageDistribution['adult'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>51-65 tahun</span>
                        <span>{{ $ageDistribution['middle'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>&gt; 65 tahun</span>
                        <span>{{ $ageDistribution['elderly'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Grafik Tren Mingguan
const weeklyCtx = document.getElementById('weeklyTrendChart').getContext('2d');
new Chart(weeklyCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($weeklyTrend, 'week')) !!},
        datasets: [{
            label: 'Total Prediksi',
            data: {!! json_encode(array_column($weeklyTrend, 'count')) !!},
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }, {
            label: 'Risiko Tinggi',
            data: {!! json_encode(array_column($weeklyTrend, 'high_risk')) !!},
            borderColor: 'rgb(255, 99, 132)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Distribusi Risiko
const riskCtx = document.getElementById('riskDistributionChart').getContext('2d');
new Chart(riskCtx, {
    type: 'doughnut',
    data: {
        labels: ['Tinggi', 'Sedang', 'Rendah'],
        datasets: [{
            data: [{{ $highRiskCount }}, {{ $mediumRiskCount }}, {{ $lowRiskCount }}],
            backgroundColor: ['#dc3545', '#ffc107', '#28a745']
        }]
    }
});

// Faktor Risiko
const factorsCtx = document.getElementById('riskFactorsChart').getContext('2d');
new Chart(factorsCtx, {
    type: 'bar',
    data: {
        labels: ['Hipertensi', 'Jantung', 'Merokok', 'Glukosa Tinggi', 'Obesitas'],
        datasets: [{
            data: [
                {{ $riskFactors['hypertension'] }},
                {{ $riskFactors['heart_disease'] }},
                {{ $riskFactors['smoking'] }},
                {{ $riskFactors['high_glucose'] }},
                {{ $riskFactors['obesity'] }}
            ],
            backgroundColor: ['#007bff', '#28a745', '#dc3545', '#ffc107', '#6f42c1']
        }]
    },
    options: {
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
