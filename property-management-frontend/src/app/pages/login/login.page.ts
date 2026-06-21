import { Component, OnInit } from '@angular/core';
import { Router, ActivatedRoute } from '@angular/router';
import { AuthService } from '../../services/auth';
import { LoadingController, ToastController } from '@ionic/angular';

@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: false,
})
export class LoginPage implements OnInit {
  email = '';
  password = '';

  constructor(
    private authService: AuthService,
    private router: Router,
    private route: ActivatedRoute,
    private loadingCtrl: LoadingController,
    private toastCtrl: ToastController
  ) {}

  ngOnInit() {
    this.route.queryParams.subscribe(async params => {
      if (params['verified'] === 'true') {
        const toast = await this.toastCtrl.create({
          message: 'Email berhasil diverifikasi! Silakan login.',
          duration: 3000,
          color: 'success'
        });
        toast.present();
      } else if (params['verified'] === 'false') {
        const toast = await this.toastCtrl.create({
          message: 'Link verifikasi tidak valid atau sudah kadaluarsa.',
          duration: 3000,
          color: 'danger'
        });
        toast.present();
      }
    });
  }

  async login() {
    if (!this.email || !this.password) {
      this.showToast('Please enter both email and password');
      return;
    }

    const loading = await this.loadingCtrl.create({
      message: 'Signing in...',
      spinner: 'circles'
    });
    await loading.present();

    this.authService.login({ email: this.email, password: this.password }).subscribe({
      next: (res) => {
        loading.dismiss();
        if (res.user && !res.user.email_verified_at) {
          this.router.navigate(['/verify-email']);
        } else {
          this.router.navigate(['/home']);
        }
      },
      error: (err) => {
        loading.dismiss();
        const msg = err?.error?.message || 'Login failed. Please check your credentials.';
        this.showToast(msg);
        console.error(err);
      }
    });
  }

  async showToast(message: string) {
    const toast = await this.toastCtrl.create({
      message,
      duration: 2000,
      position: 'bottom',
      color: 'danger'
    });
    await toast.present();
  }

  forgotPassword() {
    this.showToast('Layanan lupa kata sandi akan segera hadir.');
  }

  contactAdmin() {
    this.showToast('Silakan hubungi administrator di (021) 123456 untuk bantuan.');
  }

  goToRegister() {
    this.router.navigate(['/register']);
  }
}
