import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api';

@Component({
  selector: 'app-booking',
  templateUrl: './booking.page.html',
  styleUrls: ['./booking.page.scss'],
  standalone: false,
})
export class BookingPage implements OnInit {
  bookings: any[] = [];

  constructor(private apiService: ApiService) {}

  ngOnInit() {
    this.loadBookings();
  }

  loadBookings() {
    this.apiService.getBookings().subscribe({
      next: (res) => {
        this.bookings = res;
      },
      error: (err) => {
        console.error('Failed to load bookings from API:', err);
      }
    });
  }

  loadMockData() {
    this.bookings = [
      {
        id: 1,
        booking_date: new Date().toISOString(),
        status: 'pending',
        notes: 'Mohon info mengenai ketersediaan parkir mobil.',
        unit: {
          name: 'Deluxe Kost A1',
          type: 'Kost',
          price: 1500000,
          image_url: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80&w=800'
        }
      },
      {
        id: 2,
        booking_date: new Date(Date.now() - 86400000 * 5).toISOString(),
        status: 'rejected',
        notes: 'Membutuhkan akses sewa harian/mingguan.',
        unit: {
          name: 'Premium Room B2',
          type: 'Kost',
          price: 2000000,
          image_url: 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&q=80&w=800'
        }
      }
    ];
  }
}
