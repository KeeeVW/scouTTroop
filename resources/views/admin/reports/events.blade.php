@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-2">User Activity Reports</h1>
                <p class="text-muted">Engagement, attendance, and recent activity analysis</p>
            </div>
            <a href="{{ route('admin.reports') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Reports
            </a>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2"><small>Total Users</small></p>
                    <h2 class="mb-2">{{ $totalUsers }}</h2>
                    <p class="text-success mb-0">
                        <small><i class="fas fa-check-circle me-1"></i>{{ $activeUsers }} Active</small>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2"><small>Inactive Users</small></p>
                    <h2 class="mb-2">{{ $inactiveUsers }}</h2>
                    <p class="text-danger mb-0">
                        <small><i class="fas fa-times-circle me-1"></i>{{ round(($inactiveUsers/$totalUsers)*100, 1) }}% of total</small>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2"><small>Users with Attendance</small></p>
                    <h2 class="mb-2">{{ $usersWithAttendance }}</h2>
                    <p class="text-info mb-0">
                        <small><i class="fas fa-database me-1"></i>{{ $totalAttendanceRecords }} records</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Activity (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded">
                                <p class="text-muted mb-1"><small>Attendance Records</small></p>
                                <h3 class="mb-0">{{ $recentActivity['last_7_days_attendance'] }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded">
                                <p class="text-muted mb-1"><small>Badges Awarded</small></p>
                                <h3 class="mb-0">{{ $recentActivity['last_7_days_badges'] }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded">
                                <p class="text-muted mb-1"><small>Points Earned</small></p>
                                <h3 class="mb-0">{{ $recentActivity['last_7_days_points'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Last Logins -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h5 class="mb-0"><i class="fas fa-sign-in-alt me-2"></i>Last 10 User Logins</h5>
                </div>
                <div class="card-body">
                    @if($lastLoginUsers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Last Login</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lastLoginUsers as $user)
                                    <tr>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </td>
                                        <td>
                                            @if($user->last_login_at)
                                                {{ $user->last_login_at->format('Y-m-d H:i') }}
                                                <br>
                                                <small class="text-muted">{{ $user->last_login_at->diffForHumans() }}</small>
                                            @else
                                                <span class="text-muted">Never</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->scoutProfile->is_active)
                                                <span class="badge bg-success"><i class="fas fa-circle me-1"></i>Active</span>
                                            @else
                                                <span class="badge bg-danger"><i class="fas fa-circle me-1"></i>Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.scout.profiles.show', $user->id) }}" class="btn btn-sm btn-outline-primary" title="View Profile">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>No login records found
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="mb-3"><strong>Related Reports:</strong></p>
                    <div class="btn-group flex-wrap gap-2" role="group">
                        <a href="{{ route('admin.scout.attendance') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar me-1"></i>Attendance Records
                        </a>
                        <a href="{{ route('admin.reports.custom_query') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-1"></i>Rankings
                        </a>
                        <a href="{{ route('admin.reports.charts') }}" class="btn btn-outline-warning">
                            <i class="fas fa-chart-line me-1"></i>Trends
                        </a>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-danger">
                            <i class="fas fa-users me-1"></i>User Management
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection