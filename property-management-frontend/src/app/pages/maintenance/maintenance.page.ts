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

  ngOnInit() {
    this.loadRequests();
  }

  loadRequests() {
    this.apiService.getMaintenance().subscribe({
      next: (res) => {
        this.requests = res;
      },
      error: (err) => {
        this.loadMockData();
      }
    });
  }

  loadMockData() {
    this.requests = [
      { id: 1, title: 'AC Filter Cleaning', status: 'scheduled', created_at: new Date(Date.now() - 86400000) },
      { id: 2, title: 'Bathroom Leak', status: 'completed', created_at: new Date(Date.now() - 86400000 * 5) }
    ];
  }

  async submit() {
    if (!this.title || !this.description) {
      this.showToast('Please fill in all fields', 'warning');
      return;
    }

    const loading = await this.loadingCtrl.create({ message: 'Submitting request...' });
    await loading.present();

    this.apiService.createMaintenance({ 
      unit_id: 1, // Defaulting to 1 for simulation
      title: this.title, 
      description: this.description 
    }).subscribe({
      next: (res) => {
        loading.dismiss();
        this.showToast('Request submitted successfully!', 'success');
        this.title = '';
        this.description = '';
        this.loadRequests();
      },
      error: (err) => {
        loading.dismiss();
        // Simulation success
        this.requests.unshift({
          title: this.title,
          status: 'pending',
          created_at: new Date()
        });
        this.showToast('Request submitted (Simulation)!', 'success');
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
