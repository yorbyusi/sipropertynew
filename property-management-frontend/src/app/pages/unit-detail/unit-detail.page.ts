import { Component, OnInit } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../services/api';
import { ToastController, AlertController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-unit-detail',
  templateUrl: './unit-detail.page.html',
  styleUrls: ['./unit-detail.page.scss'],
  standalone: false,
})
export class UnitDetailPage implements OnInit {
  unit: any;

  constructor(
    private route: ActivatedRoute,
    private apiService: ApiService,
    private router: Router,
    private toastCtrl: ToastController,
    private alertCtrl: AlertController,
    private loadingCtrl: LoadingController
  ) {}

  ngOnInit() {
    this.route.queryParams.subscribe(params => {
      if (params['id']) {
        this.loadUnit(params['id']);
      }
    });
  }

  loadUnit(id: any) {
    this.apiService.getUnit(id).subscribe({
      next: (res) => {
        this.unit = res;
      },
      error: (err) => {
        console.error('API error:', err);
        this.showToast('Gagal memuat data unit dari database. Pastikan unit dengan ID tersebut ada.', 'danger');
      }
    });
  }

  loadMockData(id: any) {
    const mockUnits = [
      { id: 1, name: 'Deluxe Kost A1', type: 'Kost', price: 1500000, status: 'available', description: 'Exclusive room with private bathroom, AC, and high-speed WiFi.', image_url: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80&w=800' },
      { id: 2, name: 'Premium Room B2', type: 'Kost', price: 2000000, status: 'occupied', description: 'Premium large room with balcony view.', image_url: 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&q=80&w=800' },
      { id: 3, name: 'Studio Apartment 101', type: 'Apartment', price: 4500000, status: 'available', description: 'Modern studio apartment with kitchen set and luxury interior.', image_url: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&q=80&w=800' },
      { id: 4, name: 'Family House C-12', type: 'House', price: 8000000, status: 'available', description: 'Spacious 3-bedroom house perfect for families.', image_url: 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&q=80&w=800' },
    ];
    this.unit = mockUnits.find(u => u.id == id);
  }

  async bookNow() {
    const alert = await this.alertCtrl.create({
      header: 'Confirm Booking',
      message: `Do you want to book ${this.unit.name}? This will be sent to the admin for approval.`,
      buttons: [
        { text: 'Cancel', role: 'cancel' },
        {
          text: 'Confirm',
          handler: () => {
            this.processBooking();
          }
        }
      ]
    });
    await alert.present();
  }

  async processBooking() {
    const loading = await this.loadingCtrl.create({ message: 'Processing booking...' });
    await loading.present();

    // Pastikan format tanggal adalah YYYY-MM-DD
    const bookingDate = new Date().toISOString().split('T')[0];

    this.apiService.createBooking({ unit_id: this.unit.id, booking_date: bookingDate }).subscribe({
      next: (res) => {
        loading.dismiss();
        this.showToast('Booking submitted successfully! Waiting for admin approval.', 'success');
        this.router.navigate(['/pages/booking']);
      },
      error: (err) => {
        loading.dismiss();
        console.error('Booking Error:', err);
        const msg = err?.error?.message || 'Booking gagal. Silakan coba lagi.';
        this.showToast(msg, 'danger');
      }
    });
  }

  async showToast(message: string, color: string = 'primary') {
    const toast = await this.toastCtrl.create({
      message,
      duration: 2000,
      position: 'bottom',
      color
    });
    await toast.present();
  }
}
