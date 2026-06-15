<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Unit;
use App\Models\Booking;
use App\Models\Billing;
use App\Models\Complaint;
use App\Models\MaintenanceRequest;
use App\Models\ActivityHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin ───────────────────────────────────────────────────────────────
        User::create([
            'name'     => 'Admin SiProperti',
            'email'    => 'admin@pms.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '081200000000',
        ]);

        // ─── Tenants ─────────────────────────────────────────────────────────────
        $tenant1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'tenant@pms.com',
            'password' => Hash::make('password'),
            'role'     => 'tenant',
            'phone'    => '082111111111',
        ]);

        $tenant2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@pms.com',
            'password' => Hash::make('password'),
            'role'     => 'tenant',
            'phone'    => '083222222222',
        ]);

        $tenant3 = User::create([
            'name'     => 'Ahmad Fauzi',
            'email'    => 'ahmad@pms.com',
            'password' => Hash::make('password'),
            'role'     => 'tenant',
            'phone'    => '084333333333',
        ]);

        // ─── Units ───────────────────────────────────────────────────────────────
        $unit1 = Unit::create([
            'name'        => 'Deluxe Kost A1',
            'type'        => 'Kost',
            'price'       => 1500000,
            'status'      => 'available',
            'description' => 'Kamar eksklusif dengan kamar mandi dalam, AC, dan WiFi kecepatan tinggi. Cocok untuk mahasiswa dan profesional muda.',
            'image_url'   => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80&w=800',
        ]);

        $unit2 = Unit::create([
            'name'        => 'Premium Room B2',
            'type'        => 'Kost',
            'price'       => 2000000,
            'status'      => 'occupied',
            'description' => 'Kamar premium luas dengan pemandangan balkon dan fasilitas lengkap. Termasuk tempat tidur queen dan lemari besar.',
            'image_url'   => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&q=80&w=800',
        ]);

        $unit3 = Unit::create([
            'name'        => 'Studio Apartment 101',
            'type'        => 'Apartment',
            'price'       => 4500000,
            'status'      => 'available',
            'description' => 'Studio apartment modern dengan dapur set dan interior mewah. Dilengkapi AC 2 PK dan TV 43 inch.',
            'image_url'   => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&q=80&w=800',
        ]);

        $unit4 = Unit::create([
            'name'        => 'Kontrakan Nyaman C3',
            'type'        => 'Kontrakan',
            'price'       => 3000000,
            'status'      => 'occupied',
            'description' => 'Rumah kontrakan 2 kamar tidur dengan halaman. Cocok untuk keluarga kecil. Area tenang dan aman.',
            'image_url'   => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&q=80&w=800',
        ]);

        $unit5 = Unit::create([
            'name'        => 'Executive Suite D5',
            'type'        => 'Apartment',
            'price'       => 7500000,
            'status'      => 'available',
            'description' => 'Suite eksekutif 2 kamar tidur dengan view kota. Fasilitas premium termasuk jacuzzi dan ruang kerja.',
            'image_url'   => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&q=80&w=800',
        ]);

        // ─── Bookings ────────────────────────────────────────────────────────────
        $booking1 = Booking::create([
            'user_id'      => $tenant1->id,
            'unit_id'      => $unit2->id,
            'booking_date' => now()->subMonths(2)->toDateString(),
            'start_date'   => now()->subMonths(2)->toDateString(),
            'end_date'     => now()->addMonths(10)->toDateString(),
            'status'       => 'approved',
            'notes'        => 'Booking telah dikonfirmasi.',
        ]);

        $booking2 = Booking::create([
            'user_id'      => $tenant2->id,
            'unit_id'      => $unit4->id,
            'booking_date' => now()->subMonth()->toDateString(),
            'start_date'   => now()->subMonth()->toDateString(),
            'end_date'     => now()->addMonths(11)->toDateString(),
            'status'       => 'approved',
            'notes'        => 'Booking telah dikonfirmasi.',
        ]);

        $booking3 = Booking::create([
            'user_id'      => $tenant3->id,
            'unit_id'      => $unit1->id,
            'booking_date' => now()->toDateString(),
            'start_date'   => now()->toDateString(),
            'end_date'     => now()->addYear()->toDateString(),
            'status'       => 'pending',
            'notes'        => 'Menunggu konfirmasi admin.',
        ]);

        // ─── Billings ────────────────────────────────────────────────────────────
        Billing::create([
            'user_id'  => $tenant1->id,
            'unit_id'  => $unit2->id,
            'amount'   => 2000000,
            'period'   => 'April 2026',
            'due_date' => now()->subDays(5)->toDateString(),
            'status'   => 'paid',
        ]);

        Billing::create([
            'user_id'  => $tenant1->id,
            'unit_id'  => $unit2->id,
            'amount'   => 2000000,
            'period'   => 'May 2026',
            'due_date' => now()->addDays(10)->toDateString(),
            'status'   => 'paid',
        ]);

        Billing::create([
            'user_id'  => $tenant1->id,
            'unit_id'  => $unit2->id,
            'amount'   => 2000000,
            'period'   => 'June 2026',
            'due_date' => now()->addDays(7)->toDateString(),
            'status'   => 'unpaid',
        ]);

        Billing::create([
            'user_id'  => $tenant2->id,
            'unit_id'  => $unit4->id,
            'amount'   => 3000000,
            'period'   => 'June 2026',
            'due_date' => now()->addDays(5)->toDateString(),
            'status'   => 'unpaid',
        ]);

        // ─── Complaints ──────────────────────────────────────────────────────────
        Complaint::create([
            'user_id'     => $tenant1->id,
            'title'       => 'AC Tidak Dingin',
            'description' => 'AC di kamar saya sudah 3 hari tidak berfungsi dengan baik. Sudah coba di-reset tapi tetap tidak dingin. Mohon segera diperbaiki.',
            'status'      => 'in_progress',
        ]);

        Complaint::create([
            'user_id'     => $tenant2->id,
            'title'       => 'Kunci Pintu Rusak',
            'description' => 'Kunci pintu depan kontrakan susah dibuka, harus dipaksa beberapa kali. Khawatir keamanan terganggu.',
            'status'      => 'pending',
        ]);

        Complaint::create([
            'user_id'     => $tenant1->id,
            'title'       => 'WiFi Sering Putus',
            'description' => 'Koneksi internet sering terputus terutama malam hari antara pukul 20.00-23.00.',
            'status'      => 'resolved',
        ]);

        // ─── Maintenance Requests ────────────────────────────────────────────────
        MaintenanceRequest::create([
            'user_id'     => $tenant1->id,
            'unit_id'     => $unit2->id,
            'title'       => 'Perbaikan AC',
            'description' => 'AC unit kamar perlu diservis, freon habis dan filter kotor.',
            'status'      => 'scheduled',
        ]);

        MaintenanceRequest::create([
            'user_id'     => $tenant2->id,
            'unit_id'     => $unit4->id,
            'title'       => 'Kebocoran Atap',
            'description' => 'Atap kamar bocor ketika hujan deras. Air menetes di pojok kanan ruang tamu.',
            'status'      => 'pending',
        ]);

        MaintenanceRequest::create([
            'user_id'     => $tenant1->id,
            'unit_id'     => $unit2->id,
            'title'       => 'Penggantian Lampu',
            'description' => 'Lampu kamar mandi mati dan perlu diganti.',
            'status'      => 'completed',
        ]);

        // ─── Activity History ────────────────────────────────────────────────────
        $histories = [
            ['user_id' => $tenant1->id, 'activity_type' => 'booking',     'description' => 'Budi melakukan booking unit Premium Room B2'],
            ['user_id' => $tenant1->id, 'activity_type' => 'booking',     'description' => 'Booking unit Premium Room B2 disetujui admin'],
            ['user_id' => $tenant1->id, 'activity_type' => 'billing',     'description' => 'Pembayaran tagihan April 2026 berhasil — Rp 2.000.000'],
            ['user_id' => $tenant1->id, 'activity_type' => 'billing',     'description' => 'Pembayaran tagihan May 2026 berhasil — Rp 2.000.000'],
            ['user_id' => $tenant1->id, 'activity_type' => 'complaint',   'description' => 'Mengajukan komplain: AC Tidak Dingin'],
            ['user_id' => $tenant1->id, 'activity_type' => 'maintenance', 'description' => 'Mengajukan permintaan maintenance: Perbaikan AC'],
            ['user_id' => $tenant2->id, 'activity_type' => 'booking',     'description' => 'Siti melakukan booking unit Kontrakan Nyaman C3'],
            ['user_id' => $tenant2->id, 'activity_type' => 'complaint',   'description' => 'Mengajukan komplain: Kunci Pintu Rusak'],
            ['user_id' => $tenant3->id, 'activity_type' => 'booking',     'description' => 'Ahmad mengajukan booking unit Deluxe Kost A1 — menunggu approval'],
        ];

        foreach ($histories as $h) {
            ActivityHistory::create($h);
        }
    }
}
