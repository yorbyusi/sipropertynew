@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Tenant Management</h3>
        <p class="text-muted mb-0">Manage registered tenants in the system.</p>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $i => $tenant)
                <tr>
                    <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                 style="width:40px;height:40px;background:#1e3a8a;font-size:14px;">
                                {{ strtoupper(substr($tenant->name, 0, 1)) }}
                            </div>
                            <span class="fw-semibold">{{ $tenant->name }}</span>
                        </div>
                    </td>
                    <td>{{ $tenant->email }}</td>
                    <td>{{ $tenant->phone ?? '—' }}</td>
                    <td class="text-muted small">{{ $tenant->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                            Active
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-secondary">
                        <i class="bi bi-people" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0">No tenants registered yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
