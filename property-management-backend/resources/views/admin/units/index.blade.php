@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Unit Management</h3>
    <a href="/admin/units/create" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-2"></i> Add New Unit
    </a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Unit Name</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($units as $unit)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <img src="{{ $unit->image_url }}" alt="" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <span class="fw-semibold">{{ $unit->name }}</span>
                        </div>
                    </td>
                    <td><span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2">{{ $unit->type }}</span></td>
                    <td><span class="fw-bold">Rp {{ number_format($unit->price) }}</span><span class="text-muted small">/mo</span></td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 {{ $unit->status == 'available' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($unit->status) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <a href="/admin/units/{{ $unit->id }}/edit" class="btn btn-sm btn-light border rounded-3 me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="/admin/units/{{ $unit->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border rounded-3 text-danger" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
