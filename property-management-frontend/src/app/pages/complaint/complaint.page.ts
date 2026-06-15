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
        this.loadMockData();
      }
    });
  }

  loadMockData() {
    this.complaints = [
      { id: 1, title: 'Late Night Noise', status: 'pending', created_at: new Date(Date.now() - 86400000 * 2) },
      { id: 2, title: 'Trash Collection Issue', status: 'resolved', created_at: new Date(Date.now() - 86400000 * 10) }
    ];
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
        this.showToast('Complaint submitted successfully!', 'success');
        this.title = '';
        this.description = '';
        this.loadComplaints();
      },
      error: (err) => {
        loading.dismiss();
        // Simulation success
        this.complaints.unshift({
          title: this.title,
          status: 'pending',
          created_at: new Date()
        });
        this.showToast('Complaint submitted (Simulation)!', 'success');
        this.title = '';
        this.description = '';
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
