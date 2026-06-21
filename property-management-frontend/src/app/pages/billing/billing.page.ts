import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api';
import { AuthService } from '../../services/auth';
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
    private authService: AuthService,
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
        // Backend might return wrapped data like { data: [...] } or direct array
        this.billings = res?.data ? res.data : (Array.isArray(res) ? res : []);
        this.calculateTotal();
      },
      error: (err) => {
        console.error('Failed to load billings', err);
        this.billings = [];
        this.calculateTotal();
      }
    });
  }

  isPaid(bill: any): boolean {
    const status = bill.status?.toLowerCase();
    return status === 'paid' || status === 'lunas' || (bill.paid_at !== undefined && bill.paid_at !== null);
  }

  calculateTotal() {
    this.totalUnpaid = this.billings
      .filter(b => !this.isPaid(b))
      .reduce((sum, b) => sum + (parseFloat(b.amount) || 0), 0);
  }

  async payBill(bill: any) {
    if (this.isPaid(bill)) return;
    const alert = await this.alertCtrl.create({
      header: 'Konfirmasi Pembayaran',
      message: `Anda akan membayar tagihan sebesar Rp ${(parseFloat(bill.amount) || 0).toLocaleString()} untuk ${bill.period}.`,
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Bayar Sekarang',
          handler: () => {
            this.processPayment(bill);
          }
        }
      ]
    });
    await alert.present();
  }

  async processPayment(bill: any) {
    if (this.isPaid(bill)) return;

    console.log('--- Initiating Payment ---');
    console.log('Current User ID:', this.authService.currentUserValue?.id);
    console.log('Current User Role:', this.authService.getRole());
    console.log('Billing ID:', bill.id);
    console.log('Billing User ID:', bill.user_id);
    console.log('Billing Status:', bill.status);

    const loading = await this.loadingCtrl.create({ message: 'Processing payment...' });
    await loading.present();

    this.apiService.payBilling(bill.id).subscribe({
      next: (res) => {
        loading.dismiss();
        this.showToast('Payment successful!', 'success');
        this.loadBillings();
      },
      error: (err) => {
        loading.dismiss();
        console.error('Payment failed:', {
          billingId: bill.id,
          statusCode: err.status,
          response: err.error
        });

        if (err.status === 403) {
          this.showToast('Tagihan ini tidak bisa dibayar. Data tagihan mungkin bukan milik akun login saat ini.', 'danger');
        } else {
          this.showToast(err.error?.message || 'Payment failed.', 'danger');
        }
      }
    });
  }

  async showToast(message: string, color: string = 'primary') {
    const toast = await this.toastCtrl.create({
      message,
      duration: 3000,
      position: 'bottom',
      color
    });
    await toast.present();
  }
}
