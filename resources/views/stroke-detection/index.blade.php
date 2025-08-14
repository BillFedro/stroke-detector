@extends('layouts.app')

@section('title', 'Deteksi Stroke')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-stethoscope"></i> Deteksi Risiko Stroke</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('stroke.predict') }}" method="POST">
                    @csrf
                    <!-- Hidden inputs for checkboxes -->
                    <input type="hidden" name="hypertension" value="0">
                    <input type="hidden" name="heart_disease" value="0">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Usia</label>
                                <input type="number" class="form-control" name="age" min="1" max="120" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select class="form-select" name="gender" required>
                                    <option value="">Pilih...</option>
                                    <option value="Male">Laki-laki</option>
                                    <option value="Female">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Pernikahan</label>
                                <select class="form-select" name="ever_married" required>
                                    <option value="">Pilih...</option>
                                    <option value="Yes">Sudah Menikah</option>
                                    <option value="No">Belum Menikah</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Pekerjaan</label>
                                <select class="form-select" name="work_type" required>
                                    <option value="">Pilih...</option>
                                    <option value="Private">Swasta</option>
                                    <option value="Self-employed">Wiraswasta</option>
                                    <option value="Govt_job">PNS</option>
                                    <option value="children">Anak-anak</option>
                                    <option value="Never_worked">Tidak Bekerja</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipe Tempat Tinggal</label>
                                <select class="form-select" name="residence_type" required>
                                    <option value="">Pilih...</option>
                                    <option value="Urban">Kota</option>
                                    <option value="Rural">Desa</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kadar Glukosa Rata-rata (mg/dL)</label>
                                <input type="number" step="0.01" class="form-control" name="avg_glucose_level" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">BMI (Body Mass Index)</label>
                                <input type="number" step="0.01" class="form-control" name="bmi" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Merokok</label>
                                <select class="form-select" name="smoking_status" required>
                                    <option value="">Pilih...</option>
                                    <option value="never smoked">Tidak Pernah Merokok</option>
                                    <option value="formerly smoked">Pernah Merokok</option>
                                    <option value="smokes">Merokok</option>
                                    <option value="Unknown">Tidak Diketahui</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" name="hypertension" value="1">
                                <label class="form-check-label">Hipertensi</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" name="heart_disease" value="1">
                                <label class="form-check-label">Penyakit Jantung</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-search"></i> Deteksi Risiko Stroke
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
