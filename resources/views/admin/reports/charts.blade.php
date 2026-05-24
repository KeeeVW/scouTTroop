@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-2">Visualizations & Trends</h1>
                <p class="text-muted">Monthly activity trends and top performer rankings</p>
            </div>
            <a href="{{ route('admin.reports') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Reports
            </a>
        </div>
    </div>

    <!-- Activity Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-calendar-check" style="font-size: 2.5rem; color: #0d6efd;"></i>
                    </div>
                    <p class="text-muted mb-2"><small>Attendance Records</small></p>
                    <h3 class="mb-0">{{ count($attendanceMonthData) }}</h3>
                    <small class="text-muted">months tracked</small>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-medal" style="font-size: 2.5rem; color: #20c997;"></i>
                    </div>
                    <p class="text-muted mb-2"><small>Badge Awards</small></p>
                    <h3 class="mb-0">{{ count($badgesMonthData) }}</h3>
                    <small class="text-muted">months tracked</small>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-line" style="font-size: 2.5rem; color: #ffc107;"></i>
                    </div>
                    <p class="text-muted mb-2"><small>Top Performers</small></p>
                    <h3 class="mb-0">{{ $topUsers->count() }}</h3>
                    <small class="text-muted">highlighted</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Trends -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>Attendance Trend (Last 12 Months)
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($attendanceMonthData) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Month</th>
                                        <th style="text-align: right;">Records</th>
                                        <th style="width: 40%;">Chart</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $maxAttendance = collect($attendanceMonthData)->max('count') ?: 1;
                                    @endphp
                                    @foreach(array_reverse($attendanceMonthData) as $data)
                                    <tr>
                                        <td><small>{{ $data['month'] }}</small></td>
                                        <td style="text-align: right;"><strong>{{ $data['count'] }}</strong></td>
                                        <td>
                                            <div style="height: 25px; background: linear-gradient(to right, #0d6efd 0%, #0d6efd {{ ($data['count'] / $maxAttendance) * 100 }}%, #e9ecef {{ ($data['count'] / $maxAttendance) * 100 }}%, #e9ecef 100%); border-radius: 3px;"></div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>No attendance data available
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-success me-2"></i>Badge Trend (Last 12 Months)
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($badgesMonthData) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Month</th>
                                        <th style="text-align: right;">Awards</th>
                                        <th style="width: 40%;">Chart</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $maxBadges = collect($badgesMonthData)->max('count') ?: 1;
                                    @endphp
                                    @foreach(array_reverse($badgesMonthData) as $data)
                                    <tr>
                                        <td><small>{{ $data['month'] }}</small></td>
                                        <td style="text-align: right;"><strong>{{ $data['count'] }}</strong></td>
                                        <td>
                                            <div style="height: 25px; background: linear-gradient(to right, #20c997 0%, #20c997 {{ ($data['count'] / $maxBadges) * 100 }}%, #e9ecef {{ ($data['count'] / $maxBadges) * 100 }}%, #e9ecef 100%); border-radius: 3px;"></div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>No badge data available
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-trophy text-warning me-2"></i>Top 5 Performers (Overall)
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($topUsers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 45%;">Scout</th>
                                        <th style="width: 25%; text-align: right;">Badges</th>
                                        <th style="width: 25%; text-align: right;">Points</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topUsers as $index => $user)
                                    <tr>
                                        <td>
                                            @if($index === 0)
                                                <span class="badge bg-warning text-dark">🥇</span>
                                            @elseif($index === 1)
                                                <span class="badge bg-secondary">🥈</span>
                                            @elseif($index === 2)
                                                <span class="badge bg-danger">🥉</span>
                                            @else
                                                <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="badge bg-info">{{ $user->badge_count }}</span>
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
                            <i class="fas fa-info-circle me-2"></i>No performer data available
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Reports -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="mb-3"><strong>Related Reports:</strong></p>
                    <div class="btn-group flex-wrap gap-2" role="group">
                        <a href="{{ route('admin.reports.events') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-check me-1"></i>Activity
                        </a>
                        <a href="{{ route('admin.reports.custom_query') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-1"></i>Rankings
                        </a>
                        <a href="{{ route('admin.scout.badges') }}" class="btn btn-outline-warning">
                            <i class="fas fa-medal me-1"></i>All Badges
                        </a>
                        <a href="{{ route('admin.scout.points') }}" class="btn btn-outline-success">
                            <i class="fas fa-star me-1"></i>All Points
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection