@extends('layouts.admin')

@section('content')
<div class="mb-4 d-flex align-items-center">
    <a href="/admin/units" class="btn btn-light border rounded-circle me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h3 class="fw-bold mb-0">Edit Unit: {{ $unit->name }}</h3>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <form action="/admin/units/{{ $unit->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Unit Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $unit->name }}" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Unit Type</label>
                        <select name="type" class="form-select" required>
                            <option value="Kost" {{ $unit->type == 'Kost' ? 'selected' : '' }}>Kost</option>
                            <option value="Apartment" {{ $unit->type == 'Apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="House" {{ $unit->type == 'House' ? 'selected' : '' }}>House</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Price per Month (IDR)</label>
                        <input type="number" name="price" class="form-control" value="{{ $unit->price }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="available" {{ $unit->status == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="occupied" {{ $unit->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image URL</label>
                        <input type="url" name="image_url" class="form-control" value="{{ $unit->image_url }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ $unit->description }}</textarea>
                    </div>

                    <div class="col-md-12 mt-4">
                        <button type="submit" class="btn btn-primary px-5 rounded-pill">
                            Update Unit
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        @if($unit->image_url)
        <div class="card overflow-hidden">
            <img src="{{ $unit->image_url }}" alt="Preview" class="w-100" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <p class="text-muted small mb-0">Current Image Preview</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
