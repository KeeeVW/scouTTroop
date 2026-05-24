@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="mb-2">Reports & Analytics Dashboard</h1>
        <p class="text-muted">Overview of system activity and scout performance</p>
    </div>

    <!-- Key Metrics Row -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-2"><small>Total Users</small></p>
                            <h3 class="mb-0">{{ $users->count() }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 1.5rem;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-2"><small>Active Scouts</small></p>
                            <h3 class="mb-0">{{ $users->where('scoutProfile.is_active', true)->count() }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 1.5rem;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-2"><small>Total Records</small></p>
                            <h3 class="mb-0">
                                @php
                                    $totalRecords = $users->sum(function($u) {
                                        return $u->attendanceRecords->count() + 
                                               $u->badgeRecords->count() + 
                                               $u->pointsRecords->count();
                                    });
                                @endphp
                                {{ $totalRecords }}
                            </h3>
                        </div>
                        <div class="text-info" style="font-size: 1.5rem;">
                            <i class="fas fa-database"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-2"><small>Total Points</small></p>
                            <h3 class="mb-0">
                                @php
                                    $totalPoints = $users->sum(function($u) {
                                        return $u->pointsRecords->sum('value');
                                    });
                                @endphp
                                {{ $totalPoints }}
                            </h3>
                        </div>
                        <div class="text-warning" style="font-size: 1.5rem;">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Cards Row -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-check text-primary me-2"></i>User Activity Reports
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Track attendance records, login history, and profile updates</p>
                    <a href="{{ route('admin.reports.events') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-right me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-medal text-success me-2"></i>Performance & Progress Reports
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Badge achievements, points summary, and uniform records</p>
                    <a href="{{ route('admin.scout.badges') }}" class="btn btn-success">
                        <i class="fas fa-arrow-right me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar text-info me-2"></i>Rankings & Analytics
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Top performers, distribution charts, and custom queries</p>
                    <a href="{{ route('admin.reports.custom_query') }}" class="btn btn-info">
                        <i class="fas fa-arrow-right me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-warning me-2"></i>Visualizations & Trends
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Charts, graphs, and monthly trend analysis</p>
                    <a href="{{ route('admin.reports.charts') }}" class="btn btn-warning">
                        <i class="fas fa-arrow-right me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-book text-secondary me-2"></i>Attendance Records
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Detailed attendance tracking and submission history</p>
                    <a href="{{ route('admin.scout.attendance') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-users-cog text-danger me-2"></i>User Management
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Manage users, export data, and system administration</p>
                    <a href="{{ route('admin.users') }}" class="btn btn-danger">
                        <i class="fas fa-arrow-right me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links Row -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0"><i class="fas fa-link me-2"></i>Quick Links</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group flex-wrap gap-2" role="group">
                        <a href="{{ route('admin.scout.attendance') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar me-1"></i>Attendance
                        </a>
                        <a href="{{ route('admin.scout.badges') }}" class="btn btn-outline-success">
                            <i class="fas fa-medal me-1"></i>Badges
                        </a>
                        <a href="{{ route('admin.scout.points') }}" class="btn btn-outline-warning">
                            <i class="fas fa-star me-1"></i>Points
                        </a>
                        <a href="{{ route('admin.scout.uniform') }}" class="btn btn-outline-info">
                            <i class="fas fa-shirt me-1"></i>Uniform
                        </a>
                        <a href="{{ route('admin.scout.korasa') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-book me-1"></i>Korasa
                        </a>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-danger">
                            <i class="fas fa-users me-1"></i>Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1) !important;
    }
</style>
@endsection