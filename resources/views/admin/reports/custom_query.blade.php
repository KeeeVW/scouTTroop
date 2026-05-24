@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-2">Rankings & Analytics</h1>
                <p class="text-muted">User distribution, top performers, and detailed statistics</p>
            </div>
            <a href="{{ route('admin.reports') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Reports
            </a>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>User Distribution</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="bg-success bg-opacity-10 p-3 rounded mb-3">
                                <p class="text-muted mb-1"><small>Active Users</small></p>
                                <h3 class="mb-1">{{ $usersByStatus['active'] }}</h3>
                                <small class="text-success"><i class="fas fa-arrow-up me-1"></i>Online</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-danger bg-opacity-10 p-3 rounded mb-3">
                                <p class="text-muted mb-1"><small>Inactive Users</small></p>
                                <h3 class="mb-1">{{ $usersByStatus['inactive'] }}</h3>
                                <small class="text-danger"><i class="fas fa-arrow-down me-1"></i>Offline</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0"><i class="fas fa-database me-2"></i>Record Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                                <small class="text-muted">Attendance</small>
                                <strong>{{ $recordCounts['attendance'] }}</strong>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                                <small class="text-muted">Badges</small>
                                <strong>{{ $recordCounts['badges'] }}</strong>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                                <small class="text-muted">Points</small>
                                <strong>{{ $recordCounts['points'] }}</strong>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                                <small class="text-muted">Korasa</small>
                                <strong>{{ $recordCounts['korasa'] }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                                <small class="text-muted">Uniform</small>
                                <strong>{{ $recordCounts['uniform'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Badge Receivers -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-medal text-warning me-2"></i>Top Badge Receivers
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($topBadgeReceivers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50%;">Scout</th>
                                        <th style="width: 50%; text-align: right;">Badges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topBadgeReceivers as $index => $user)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary me-2">{{ $index + 1 }}</span>
                                            {{ $user->name }}
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="badge bg-warning text-dark">{{ $user->badge_records_count }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>No badge records found
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Point Earners -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-star text-success me-2"></i>Top Point Earners
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($topPointEarners->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50%;">Scout</th>
                                        <th style="width: 50%; text-align: right;">Points</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topPointEarners as $index => $user)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary me-2">{{ $index + 1 }}</span>
                                            {{ $user->name }}
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="badge bg-success">{{ $user->total_points }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>No point records found
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Reports -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="mb-3"><strong>Related Reports:</strong></p>
                    <div class="btn-group flex-wrap gap-2" role="group">
                        <a href="{{ route('admin.reports.events') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-check me-1"></i>Activity
                        </a>
                        <a href="{{ route('admin.reports.charts') }}" class="btn btn-outline-warning">
                            <i class="fas fa-chart-line me-1"></i>Visualizations
                        </a>
                        <a href="{{ route('admin.scout.badges') }}" class="btn btn-outline-info">
                            <i class="fas fa-medal me-1"></i>Badges
                        </a>
                        <a href="{{ route('admin.scout.points') }}" class="btn btn-outline-success">
                            <i class="fas fa-star me-1"></i>Points
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection