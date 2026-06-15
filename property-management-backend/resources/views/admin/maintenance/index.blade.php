@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Maintenance Requests</h3>
    <p class="text-muted">Track and process tenant maintenance requests.</p>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Issue</th>
                    <th>Unit</th>
                    <th>Requested By</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td class="ps-4">
                        <div class="fw-semibold">{{ $request->title }}</div>
                        <div class="text-muted small text-truncate" style="max-width:200px;">{{ $request->description }}</div>
                    </td>
                    <td>{{ $request->unit->name ?? '—' }}</td>
                    <td>{{ $request->user->name ?? '—' }}</td>
                    <td class="text-muted small">{{ $request->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge px-3 py-2
                            {{ $request->status == 'pending' ? 'bg-warning text-dark' :
                               ($request->status == 'scheduled' ? 'bg-info text-white' : 'bg-success') }}">
                            {{ ucfirst($request->status) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex gap-2 justify-content-end">
                            @if($request->status == 'pending')
                            <form action="/admin/maintenance/{{ $request->id }}/status" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="scheduled">
                                <button type="submit" class="btn btn-sm btn-info text-white rounded-3">
                                    <i class="bi bi-calendar-check me-1"></i>Schedule
                                </button>
                            </form>
                            @endif
                            @if($request->status != 'completed')
                            <form action="/admin/maintenance/{{ $request->id }}/status" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-sm btn-success rounded-3">
                                    <i class="bi bi-check-circle me-1"></i>Complete
                                </button>
                            </form>
                            @endif
                            @if($request->status == 'completed')
                            <span class="text-muted small">Done</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-5">
                        <i class="bi bi-tools" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0">No maintenance requests yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
