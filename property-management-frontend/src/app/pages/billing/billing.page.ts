import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api';
import { AlertController, LoadingController, ToastController } from '@ionic/angular';

@Component({
  selector: 'app-billing',
  templateUrl: './billing.page.html',
  styleUrls: ['./billing.page.scss'],
  standalone: false,
})
export class BillingPage implements OnInit {
  billings: any[] = [];
  totalUnpaid = 0;

  constructor(
    private apiService: ApiService,
    private alertCtrl: AlertController,
    private loadingCtrl: LoadingController,
    private toastCtrl: ToastController
  ) {}

  ngOnInit() {
    this.loadBillings();
  }

  loadBillings() {
    this.apiService.getBillings().subscribe({
      next: (res) => {
        this.billings = res;
        this.calculateTotal();
      },
      error: (err) => {
        this.loadMockData();
      }
    });
  }

  loadMockData() {
    this.billings = [
      { id: 101, period: 'April 2026', amount: 1500000, due_date: '2026-04-25', status: 'unpaid', unit_name: 'Apartment A-101' },
      { id: 100, period: 'March 2026', amount: 1500000, due_date: '2026-03-25', status: 'paid', unit_name: 'Apartment A-101' }
    ];
    this.calculateTotal();
  }

  calculateTotal() {
    this.totalUnpaid = this.billings
      .filter(b => b.status === 'unpaid')
      .reduce((sum, b) => sum + b.amount, 0);
  }

  async payBill(bill: any) {
    const alert = await this.alertCtrl.create({
      header: 'Simulate Payment',
      message: `You are about to pay Rp ${bill.amount.toLocaleString()} for ${bill.period}. This is a simulation.`,
      buttons: [
        { text: 'Cancel', role: 'cancel' },
        {
          text: 'Pay Now',
          handler: () => {
            this.processPayment(bill);
          }
        }
      ]
    });
    await alert.present();
  }

  async processPayment(bill: any) {
    const loading = await this.loadingCtrl.create({ message: 'Processing payment simulation...' });
    await loading.present();

    this.apiService.payBilling(bill.id).subscribe({
      next: (res) => {
        loading.dismiss();
        this.showToast('Payment successful!', 'success');
        this.loadBillings();
      },
      error: (err) => {
        loading.dismiss();
        // Simulation success
        bill.status = 'paid';
        this.calculateTotal();
        this.showToast('Payment successful (Simulation)!', 'success');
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
