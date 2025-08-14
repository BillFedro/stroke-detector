<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5><i class="fas fa-clipboard-check"></i> Assessment Risiko Stroke</h5>
                <p class="mb-0">Lakukan penilaian risiko stroke berdasarkan faktor-faktor kesehatan Anda</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <form action="{{ route('stroke.predict') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" value="{{ auth()->user()->name }}" required>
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
                                        <small class="text-muted">Normal: 70-140 mg/dL</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">BMI (Body Mass Index)</label>
                                        <input type="number" step="0.01" class="form-control" name="bmi" required>
                                        <small class="text-muted">Normal: 18.5-24.9</small>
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
                                        <input type="hidden" name="hypertension" value="0">
                                        <input type="checkbox" class="form-check-input" name="hypertension" value="1">
                                        <label class="form-check-label">Hipertensi (Tekanan Darah Tinggi)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-3">
                                        <input type="hidden" name="heart_disease" value="0">
                                        <input type="checkbox" class="form-check-input" name="heart_disease" value="1">
                                        <label class="form-check-label">Penyakit Jantung</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-info btn-lg">
                                    <i class="fas fa-calculator"></i> Hitung Risiko Stroke
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6><i class="fas fa-info-circle"></i> Panduan Assessment</h6>
                            </div>
                            <div class="card-body">
                                <h6>Faktor Risiko Utama:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-danger"></i> Usia > 55 tahun</li>
                                    <li><i class="fas fa-check text-danger"></i> Hipertensi</li>
                                    <li><i class="fas fa-check text-danger"></i> Penyakit Jantung</li>
                                    <li><i class="fas fa-check text-danger"></i> Diabetes (Glukosa > 140)</li>
                                    <li><i class="fas fa-check text-danger"></i> Merokok</li>
                                    <li><i class="fas fa-check text-danger"></i> Obesitas (BMI > 30)</li>
                                </ul>

                                <div class="alert alert-warning mt-3">
                                    <small><strong>Catatan:</strong> Assessment ini hanya untuk skrining awal. Konsultasikan dengan dokter untuk diagnosis yang akurat.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
