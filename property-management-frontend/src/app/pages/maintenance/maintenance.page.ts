import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api';
import { LoadingController, ToastController } from '@ionic/angular';

@Component({
  selector: 'app-maintenance',
  templateUrl: './maintenance.page.html',
  styleUrls: ['./maintenance.page.scss'],
  standalone: false,
})
export class MaintenancePage implements OnInit {
  title = '';
  description = '';
  requests: any[] = [];

  constructor(
    private apiService: ApiService,
    private loadingCtrl: LoadingController,
    private toastCtrl: ToastController
  ) {}

  activeUnitId: any = null;

  ngOnInit() {
    this.checkActiveUnit();
    this.loadRequests();
  }

  checkActiveUnit() {
    this.apiService.getBookings().subscribe({
      next: (res) => {
        // Find an active booking or just get the first one's unit_id
        if (res && res.length > 0) {
          this.activeUnitId = res[0].unit_id;
        }
      },
      error: (err) => console.error('Failed to load active unit:', err)
    });
  }

  loadRequests() {
    this.apiService.getMaintenance().subscribe({
      next: (res) => {
        this.requests = res;
      },
      error: (err) => {
        console.error('Failed to load maintenance requests:', err);
      }
    });
  }

  async submit() {
    if (!this.title || !this.description) {
      this.showToast('Please fill in all fields', 'warning');
      return;
    }

    if (!this.activeUnitId) {
      this.showToast('Anda belum memiliki unit aktif untuk mengajukan layanan.', 'danger');
      return;
    }

    const loading = await this.loadingCtrl.create({ message: 'Mengirim permintaan...' });
    await loading.present();

    this.apiService.createMaintenance({ 
      unit_id: this.activeUnitId, 
      title: this.title, 
      description: this.description 
    }).subscribe({
      next: (res) => {
        loading.dismiss();
        this.showToast('Permintaan berhasil dikirim!', 'success');
        this.title = '';
        this.description = '';
        this.loadRequests();
      },
      error: (err) => {
        loading.dismiss();
        console.error('Maintenance API Error:', err);
        const msg = err?.error?.message || 'Gagal mengirim permintaan. Silakan coba lagi.';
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
