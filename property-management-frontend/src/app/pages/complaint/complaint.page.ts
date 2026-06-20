import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api';
import { LoadingController, ToastController } from '@ionic/angular';

@Component({
  selector: 'app-complaint',
  templateUrl: './complaint.page.html',
  styleUrls: ['./complaint.page.scss'],
  standalone: false,
})
export class ComplaintPage implements OnInit {
  title = '';
  description = '';
  complaints: any[] = [];

  constructor(
    private apiService: ApiService,
    private loadingCtrl: LoadingController,
    private toastCtrl: ToastController
  ) {}

  ngOnInit() {
    this.loadComplaints();
  }

  loadComplaints() {
    this.apiService.getComplaints().subscribe({
      next: (res) => {
        this.complaints = res;
      },
      error: (err) => {
        console.error('Failed to load complaints:', err);
      }
    });
  }

  async submit() {
    if (!this.title || !this.description) {
      this.showToast('Please fill in all fields', 'warning');
      return;
    }

    const loading = await this.loadingCtrl.create({ message: 'Submitting complaint...' });
    await loading.present();

    this.apiService.createComplaint({ 
      title: this.title, 
      description: this.description 
    }).subscribe({
      next: (res) => {
        loading.dismiss();
        this.showToast('Komplain berhasil dikirim!', 'success');
        this.title = '';
        this.description = '';
        this.loadComplaints();
      },
      error: (err) => {
        loading.dismiss();
        console.error('Complaint API Error:', err);
        const msg = err?.error?.message || 'Gagal mengirim komplain. Silakan coba lagi.';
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
