@extends('layouts.admin')

@section('content')
<div class="mb-4 d-flex align-items-center">
    <a href="/admin/units" class="btn btn-light border rounded-circle me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h3 class="fw-bold mb-0">Add New Unit</h3>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <form action="/admin/units" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Unit Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Deluxe Kost A1" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Unit Type</label>
                        <select name="type" class="form-select" required>
                            <option value="Kost">Kost</option>
                            <option value="Apartment">Apartment</option>
                            <option value="House">House</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Price per Month (IDR)</label>
                        <input type="number" name="price" class="form-control" placeholder="1500000" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Initial Status</label>
                        <select name="status" class="form-select" required>
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image URL</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://unsplash.com/...">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Brief description of the unit..."></textarea>
                    </div>

                    <div class="col-md-12 mt-4">
                        <button type="submit" class="btn btn-primary px-5 rounded-pill">
                            Save Unit
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card p-4 bg-light border-0">
            <h5 class="fw-bold mb-3">Tips</h5>
            <ul class="text-secondary small">
                <li class="mb-2">Gunakan nama unit yang unik agar mudah dibedakan.</li>
                <li class="mb-2">Pastikan harga sudah sesuai dengan standar pasar.</li>
                <li>Link gambar bisa diambil dari layanan hosting gambar atau Unsplash.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
