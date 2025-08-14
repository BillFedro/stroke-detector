@extends('layouts.app')

@section('title', 'Hasil Deteksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-chart-line"></i> Hasil Deteksi Risiko Stroke</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-{{ $prediction->risk_level == 'High' ? 'danger' : ($prediction->risk_level == 'Medium' ? 'warning' : 'success') }}">
                    <h5>Hasil untuk: {{ $prediction->name }}</h5>
                    <p class="mb-0">
                        <strong>Tingkat Risiko: {{ $prediction->risk_level }}</strong><br>
                        <strong>Persentase Risiko: {{ $prediction->stroke_risk_percentage }}%</strong>
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Data Pasien:</h6>
                        <ul class="list-unstyled">
                            <li><strong>Usia:</strong> {{ $prediction->age }} tahun</li>
                            <li><strong>Jenis Kelamin:</strong> {{ $prediction->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }}</li>
                            <li><strong>BMI:</strong> {{ $prediction->bmi }}</li>
                            <li><strong>Glukosa:</strong> {{ $prediction->avg_glucose_level }} mg/dL</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Kondisi Medis:</h6>
                        <ul class="list-unstyled">
                            <li><strong>Hipertensi:</strong> {{ $prediction->hypertension ? 'Ya' : 'Tidak' }}</li>
                            <li><strong>Penyakit Jantung:</strong> {{ $prediction->heart_disease ? 'Ya' : 'Tidak' }}</li>
                            <li><strong>Status Merokok:</strong> {{ $prediction->smoking_status }}</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4">
                    <h6>Rekomendasi:</h6>
                    @if($prediction->risk_level == 'High')
                        <div class="alert alert-danger">
                            <strong>Risiko Tinggi!</strong> Segera konsultasi dengan dokter untuk pemeriksaan lebih lanjut.
                        </div>
                    @elseif($prediction->risk_level == 'Medium')
                        <div class="alert alert-warning">
                            <strong>Risiko Sedang.</strong> Disarankan untuk menjaga pola hidup sehat dan konsultasi rutin dengan dokter.
                        </div>
                    @else
                        <div class="alert alert-success">
                            <strong>Risiko Rendah.</strong> Tetap jaga pola hidup sehat dan lakukan pemeriksaan rutin.
                        </div>
                    @endif
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('stroke.index') }}" class="btn btn-primary">Deteksi Lagi</a>
                    <a href="{{ route('stroke.history') }}" class="btn btn-outline-secondary">Lihat Riwayat</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
