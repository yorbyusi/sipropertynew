import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../../services/auth';
import { LoadingController, ToastController } from '@ionic/angular';

@Component({
  selector: 'app-register',
  templateUrl: './register.page.html',
  styleUrls: ['./register.page.scss'],
  standalone: false,
})
export class RegisterPage {
  name     = '';
  email    = '';
  phone    = '';
  password = '';
  confirmPassword = '';

  constructor(
    private authService: AuthService,
    private router: Router,
    private loadingCtrl: LoadingController,
    private toastCtrl: ToastController,
  ) {}

  async register() {
    if (!this.name || !this.email || !this.password) {
      this.showToast('Nama, email, dan kata sandi wajib diisi', 'warning');
      return;
    }
    if (this.password !== this.confirmPassword) {
      this.showToast('Konfirmasi kata sandi tidak cocok', 'danger');
      return;
    }
    if (this.password.length < 6) {
      this.showToast('Kata sandi minimal 6 karakter', 'warning');
      return;
    }

    const loading = await this.loadingCtrl.create({
      message: 'Mendaftarkan akun...',
      spinner: 'crescent',
    });
    await loading.present();

    this.authService.register({
      name: this.name,
      email: this.email,
      phone: this.phone,
      password: this.password,
      password_confirmation: this.confirmPassword,
    }).subscribe({
      next: async (res: any) => {
        loading.dismiss();
        this.showToast('Registrasi berhasil! Silakan cek email kamu.', 'success');
        setTimeout(() => this.router.navigateByUrl('/verify-email', { replaceUrl: true }), 1000);
      },
      error: async (err: any) => {
        loading.dismiss();
        const msg = err?.error?.message || 'Pendaftaran gagal. Email mungkin sudah digunakan.';
        this.showToast(msg, 'danger');
      },
    });
  }

  async showToast(message: string, color: string = 'primary') {
    const toast = await this.toastCtrl.create({
      message,
      duration: 3000,
      position: 'bottom',
      color,
    });
    await toast.present();
  }

  goToLogin() {
    this.router.navigateByUrl('/login');
  }
}
