import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../services/auth';
import { HttpClient } from '@angular/common/http';
import { environment } from 'src/environments/environment';
import { ToastController } from '@ionic/angular';

@Component({
  selector: 'app-verify-email',
  templateUrl: './verify-email.page.html',
  styleUrls: ['./verify-email.page.scss'],
  standalone: false,
})
export class VerifyEmailPage implements OnInit {
  isResending = false;

  constructor(
    private authService: AuthService,
    private router: Router,
    private http: HttpClient,
    private toastCtrl: ToastController
  ) { }

  ngOnInit() {
  }

  async resendEmail() {
    this.isResending = true;
    this.authService.resendEmailVerification().subscribe({
      next: async () => {
        this.isResending = false;
        const toast = await this.toastCtrl.create({
          message: 'Email verifikasi telah dikirim ulang!',
          duration: 3000,
          color: 'success',
          position: 'bottom'
        });
        toast.present();
      },
      error: async (err) => {
        this.isResending = false;
        const msg = err.error?.message || 'Gagal mengirim ulang email';
        const toast = await this.toastCtrl.create({
          message: msg,
          duration: 3000,
          color: 'danger',
          position: 'bottom'
        });
        toast.present();
      }
    });
  }

  openEmailApp() {
    window.location.href = 'mailto:';
  }

  checkStatus() {
    const token = localStorage.getItem('token');
    if (!token) {
      this.router.navigateByUrl('/login');
      return;
    }

    this.http.get<any>(`${environment.apiUrl}/profile`, {
      headers: { Authorization: `Bearer ${token}` }
    }).subscribe({
      next: async (user) => {
        if (user.email_verified_at) {
          localStorage.setItem('currentUser', JSON.stringify(user));
          const toast = await this.toastCtrl.create({
            message: 'Email berhasil diverifikasi! Selamat datang.',
            duration: 3000,
            color: 'success'
          });
          toast.present();
          this.router.navigateByUrl('/home', { replaceUrl: true });
        } else {
          const toast = await this.toastCtrl.create({
            message: 'Email Anda belum diverifikasi.',
            duration: 3000,
            color: 'warning'
          });
          toast.present();
        }
      },
      error: () => {
        this.router.navigateByUrl('/login');
      }
    });
  }
}
