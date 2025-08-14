@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Emergency Button (Always Visible) -->
    <div class="position-fixed" style="bottom: 20px; right: 20px; z-index: 1000;">
        <button class="btn btn-danger btn-lg rounded-circle shadow" data-bs-toggle="modal" data-bs-target="#emergencyModal">
            <i class="fas fa-phone fa-2x"></i>
        </button>
    </div>

    <!-- Header dengan Status Risiko -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Selamat datang, {{ auth()->user()->name }}!</h3>
                            <p class="mb-0">Monitor kesehatan Anda dan cegah risiko stroke</p>
                        </div>
                        <div class="col-md-4 text-center">
                            @if($latestPrediction)
                                <div class="position-relative d-inline-flex">
                                    <svg class="progress-ring" width="120" height="120">
                                        <circle class="progress-ring-circle" stroke="white" stroke-width="4" fill="transparent" r="52" cx="60" cy="60"/>
                                        <circle class="progress-ring-circle"
                                            stroke="{{ $latestPrediction->risk_level == 'High' ? '#dc3545' : ($latestPrediction->risk_level == 'Medium' ? '#ffc107' : '#28a745') }}"
                                            stroke-width="6" fill="transparent" r="52" cx="60" cy="60"
                                            stroke-dasharray="327" stroke-dashoffset="{{ 327 - (327 * $latestPrediction->stroke_risk_percentage / 100) }}"/>
                                    </svg>
                                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                                        <div class="h4 mb-0">{{ $latestPrediction->stroke_risk_percentage }}%</div>
                                        <small>Risiko</small>
                                    </div>
                                </div>
                            @else
                                <div class="text-center">
                                    <i class="fas fa-heartbeat fa-3x mb-2"></i>
                                    <p>Belum ada assessment</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content with Sidebar -->
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="sidebar-navigation">
                <div class="nav-item active" data-target="overview">
                    <div class="nav-icon bg-primary">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="nav-content">
                        <h6>Overview</h6>
                        <p>Dashboard utama</p>
                    </div>
                    <div class="nav-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>

                <div class="nav-item" data-target="fast-test">
                    <div class="nav-icon bg-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="nav-content">
                        <h6>Test FAST</h6>
                        <p>Deteksi cepat stroke</p>
                    </div>
                    <div class="nav-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>

                <div class="nav-item" data-target="assessment">
                    <div class="nav-icon bg-info">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="nav-content">
                        <h6>Assessment</h6>
                        <p>Penilaian risiko</p>
                    </div>
                    <div class="nav-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>

                <div class="nav-item" data-target="education">
                    <div class="nav-icon bg-success">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="nav-content">
                        <h6>Edukasi</h6>
                        <p>Informasi & tips</p>
                    </div>
                    <div class="nav-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="col-lg-9">
            <!-- Overview Content -->
            <div class="content-section active" id="overview">
                <div class="row">
                    <!-- Vital Signs Monitoring -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5><i class="fas fa-heartbeat text-danger"></i> Monitoring Vital Signs</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-tint text-danger fa-2x mb-2"></i>
                                            <h6>Tekanan Darah</h6>
                                            <span class="h5">{{ $vitals['blood_pressure']['systolic'] }}/{{ $vitals['blood_pressure']['diastolic'] }}</span>
                                            <div><small class="text-success">Normal</small></div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-heartbeat text-primary fa-2x mb-2"></i>
                                            <h6>Detak Jantung</h6>
                                            <span class="h5">{{ $vitals['heart_rate']['value'] }}</span>
                                            <div><small class="text-success">Normal</small></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-flask text-warning fa-2x mb-2"></i>
                                            <h6>Kolesterol</h6>
                                            <span class="h5">{{ $vitals['cholesterol']['value'] }}</span>
                                            <div><small class="text-success">Normal</small></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-cube text-info fa-2x mb-2"></i>
                                            <h6>Gula Darah</h6>
                                            <span class="h5">{{ $vitals['blood_sugar']['value'] }}</span>
                                            <div><small class="text-success">Normal</small></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions & Timeline -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5><i class="fas fa-history"></i> Riwayat Assessment</h5>
                            </div>
                            <div class="card-body">
                                @if($recentAssessments->count() > 0)
                                    <div class="timeline">
                                        @foreach($recentAssessments as $assessment)
                                        <div class="timeline-item mb-3">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <span class="badge bg-{{ $assessment->risk_level == 'High' ? 'danger' : ($assessment->risk_level == 'Medium' ? 'warning' : 'success') }} rounded-pill">
                                                        {{ $assessment->risk_level }}
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1">{{ $assessment->name }}</h6>
                                                    <p class="mb-1">Risiko: {{ $assessment->stroke_risk_percentage }}%</p>
                                                    <small class="text-muted">{{ $assessment->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                                        <p>Belum ada riwayat assessment</p>
                                        <a href="{{ route('stroke.index') }}" class="btn btn-primary">Mulai Assessment</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAST Test Content -->
            <div class="content-section" id="fast-test">
                <div class="content-card">
                    @include('user.partials.fast-test')
                </div>
            </div>

            <!-- Assessment Content -->
            <div class="content-section" id="assessment">
                <div class="content-card">
                    @include('user.partials.assessment')
                </div>
            </div>

            <!-- Education Content -->
            <div class="content-section" id="education">
                <div class="content-card">
                    @include('user.partials.education')
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Modal -->
@include('user.modals.emergency')

<style>
.progress-ring-circle {
    transition: stroke-dashoffset 0.35s;
    transform: rotate(-90deg);
    transform-origin: 50% 50%;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

/* Sidebar Navigation */
.sidebar-navigation {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
    position: sticky;
    top: 20px;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 20px;
    margin-bottom: 12px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 1px solid transparent;
    background: #f8f9fa;
}

.nav-item:hover {
    background: white;
    border-color: #e5e7eb;
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.nav-item.active {
    background: #3b82f6;
    color: white;
    transform: translateX(8px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
}

.nav-item.active .nav-content h6,
.nav-item.active .nav-content p,
.nav-item.active .nav-arrow {
    color: white;
}

.nav-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    margin-right: 16px;
    flex-shrink: 0;
}

.nav-content {
    flex: 1;
}

.nav-content h6 {
    margin: 0 0 4px 0;
    font-weight: 600;
    color: #1f2937;
    font-size: 14px;
}

.nav-content p {
    margin: 0;
    font-size: 12px;
    color: #6b7280;
}

.nav-arrow {
    color: #9ca3af;
    font-size: 12px;
    transition: transform 0.3s ease;
}

.nav-item:hover .nav-arrow {
    transform: translateX(4px);
}

/* Content Sections */
.content-section {
    display: none;
    animation: fadeIn 0.3s ease-in-out;
}

.content-section.active {
    display: block;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.content-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
    min-height: 500px;
}

/* Responsive */
@media (max-width: 991px) {
    .sidebar-navigation {
        position: static;
        margin-bottom: 20px;
        display: flex;
        overflow-x: auto;
        padding: 15px;
        gap: 15px;
    }

    .nav-item {
        min-width: 200px;
        margin-bottom: 0;
        flex-shrink: 0;
    }
}

@media (max-width: 768px) {
    .nav-item {
        min-width: 160px;
        padding: 15px;
    }

    .nav-content h6 {
        font-size: 13px;
    }

    .nav-content p {
        font-size: 11px;
    }

    .nav-icon {
        width: 40px;
        height: 40px;
        font-size: 16px;
        margin-right: 12px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Navigation functionality
    const navItems = document.querySelectorAll('.nav-item');
    const contentSections = document.querySelectorAll('.content-section');

    navItems.forEach(item => {
        item.addEventListener('click', function() {
            const target = this.getAttribute('data-target');

            // Remove active class from all nav items
            navItems.forEach(nav => nav.classList.remove('active'));

            // Add active class to clicked item
            this.classList.add('active');

            // Hide all content sections
            contentSections.forEach(section => section.classList.remove('active'));

            // Show target content section
            document.getElementById(target).classList.add('active');
        });
    });

    // Set first item as active by default
    navItems[0].classList.add('active');
});

// Alert untuk hasil FAST test
@if(session('test_result'))
    @if(session('test_result') == 'high')
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Test FAST menunjukkan risiko tinggi. Segera hubungi tenaga medis!',
            confirmButtonColor: '#dc3545'
        });
    @endif
@endif
</script>
@endsection
