@extends('layouts.admin')

@section('title', 'Data Pasien')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-users"></i> Data Pasien & Prediksi</h5>
            </div>
            <div class="card-body">
                <!-- Filter & Pencarian -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="search" placeholder="Cari nama/usia..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="risk_level">
                            <option value="">Semua Risiko</option>
                            <option value="High" {{ request('risk_level') == 'High' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Medium" {{ request('risk_level') == 'Medium' ? 'selected' : '' }}>Sedang</option>
                            <option value="Low" {{ request('risk_level') == 'Low' ? 'selected' : '' }}>Rendah</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.patients') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pasien</th>
                                <th>User</th>
                                <th>Usia</th>
                                <th>Gender</th>
                                <th>Risiko</th>
                                <th>Persentase</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($patients as $patient)
                            <tr>
                                <td>{{ $patient->id }}</td>
                                <td>{{ $patient->name }}</td>
                                <td>{{ $patient->user->name ?? 'N/A' }}</td>
                                <td>{{ $patient->age }}</td>
                                <td>{{ $patient->gender == 'Male' ? 'L' : 'P' }}</td>
                                <td>
                                    <span class="badge bg-{{ $patient->risk_level == 'High' ? 'danger' : ($patient->risk_level == 'Medium' ? 'warning' : 'success') }}">
                                        {{ $patient->risk_level }}
                                    </span>
                                </td>
                                <td>{{ $patient->stroke_risk_percentage }}%</td>
                                <td>{{ $patient->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.patient.detail', $patient->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                {{ $patients->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
