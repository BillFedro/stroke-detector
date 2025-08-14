@extends('layouts.app')

@section('title', 'History Assessment')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-history"></i> Riwayat Assessment Stroke</h4>
                    <p class="mb-0">Lihat semua riwayat penilaian risiko stroke Anda</p>
                </div>
                <div class="card-body">
                    @if($assessments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Risiko (%)</th>
                                        <th>Level Risiko</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assessments as $index => $assessment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $assessment->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $assessment->risk_level == 'High' ? 'danger' : ($assessment->risk_level == 'Medium' ? 'warning' : 'success') }}">
                                                {{ $assessment->stroke_risk_percentage }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $assessment->risk_level == 'High' ? 'danger' : ($assessment->risk_level == 'Medium' ? 'warning' : 'success') }}">
                                                {{ $assessment->risk_level }}
                                            </span>
                                        </td>
                                        <td>{{ $assessment->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewDetail({{ $assessment->id }})">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        {{ $assessments->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5>Belum Ada Riwayat Assessment</h5>
                            <p class="text-muted">Anda belum melakukan assessment risiko stroke</p>
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Mulai Assessment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Assessment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function viewDetail(id) {
    // Simple detail view - you can enhance this
    document.getElementById('modalContent').innerHTML = `
        <p>Detail assessment dengan ID: ${id}</p>
        <p>Fitur detail akan dikembangkan lebih lanjut.</p>
    `;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}
</script>
@endsection
