@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Operational Dashboard</h2>
        <p class="text-secondary mb-0">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

{{-- Stats Row 1 --}}
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-building"></i>
            </div>
            <h6 class="text-secondary mb-1">Total Units</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_units'] }}</h3>
            <small class="text-success"><i class="bi bi-check-circle me-1"></i>{{ $stats['available_units'] }} Available</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-calendar-check"></i>
            </div>
            <h6 class="text-secondary mb-1">Bookings</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_bookings'] }}</h3>
            <small class="text-warning"><i class="bi bi-clock me-1"></i>{{ $stats['pending_bookings'] }} Pending</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-receipt"></i>
            </div>
            <h6 class="text-secondary mb-1">Billings</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_billings'] }}</h3>
            <small class="text-danger"><i class="bi bi-exclamation-circle me-1"></i>{{ $stats['unpaid_billings'] }} Unpaid</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-people"></i>
            </div>
            <h6 class="text-secondary mb-1">Total Tenants</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_tenants'] }}</h3>
            <small class="text-muted"><i class="bi bi-house me-1"></i>{{ $stats['occupied_units'] }} Occupied</small>
        </div>
    </div>
</div>

{{-- Stats Row 2 --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-megaphone"></i>
            </div>
            <h6 class="text-secondary mb-1">Complaints</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_complaints'] }}</h3>
            <small class="text-danger"><i class="bi bi-clock me-1"></i>{{ $stats['active_complaints'] }} Pending</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                <i class="bi bi-tools"></i>
            </div>
            <h6 class="text-secondary mb-1">Maintenance</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_maintenance'] }}</h3>
            <small class="text-warning"><i class="bi bi-clock me-1"></i>{{ $stats['pending_maintenance'] }} Pending</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card d-flex flex-row align-items-center gap-3">
            <div>
                <h6 class="text-secondary mb-1">Quick Actions</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="/admin/units/create" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i>Add Unit
                    </a>
                    <a href="/admin/billings/create" class="btn btn-success btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i>New Bill
                    </a>
                    <a href="/admin/bookings" class="btn btn-warning btn-sm rounded-pill px-3 text-dark">
                        <i class="bi bi-calendar me-1"></i>Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Bookings --}}
    <div class="col-md-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recent Bookings</h5>
                <a href="/admin/bookings" class="btn btn-sm btn-light border rounded-pill px-3">View All</a>
            </div>
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tenant</th><th>Unit</th><th>Date</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_bookings ?? [] as $booking)
                    <tr>
                        <td class="fw-semibold">{{ $booking->user->name }}</td>
                        <td>{{ $booking->unit->name }}</td>
                        <td class="text-muted small">{{ $booking->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge rounded-pill px-3
                                {{ $booking->status == 'pending' ? 'bg-warning text-dark' :
                                   ($booking->status == 'approved' ? 'bg-success' : 'bg-secondary') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            @if($booking->status == 'pending')
                            <form action="/admin/bookings/{{ $booking->id }}/approve" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-xs btn-success rounded-2" style="font-size:11px;padding:2px 8px">✓ Approve</button>
                            </form>
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">No bookings yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="col-md-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Recent Activities</h5>
            <div class="d-flex flex-column gap-3">
                @forelse($recent_activities ?? [] as $activity)
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;background:#f3f4f6;">
                        <i class="bi bi-{{ $activity->activity_type == 'booking' ? 'calendar-check' :
                            ($activity->activity_type == 'payment' ? 'credit-card' :
                            ($activity->activity_type == 'complaint' ? 'megaphone' :
                            ($activity->activity_type == 'maintenance' ? 'tools' : 'activity'))) }}
                            text-primary" style="font-size:1rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 small fw-semibold">{{ $activity->description }}</p>
                        <span class="text-muted" style="font-size:11px;">
                            {{ $activity->user->name ?? 'System' }} · {{ $activity->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-center text-muted py-3">No recent activities</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
