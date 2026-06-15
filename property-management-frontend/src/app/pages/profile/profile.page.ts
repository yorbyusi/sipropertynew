import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, Validators } from '@angular/forms';
import { Router } from '@angular/router';
import { LoadingController, ToastController, AlertController } from '@ionic/angular';
import { ApiService } from '../../services/api';
import { AuthService } from '../../services/auth';

@Component({
  selector: 'app-profile',
  templateUrl: './profile.page.html',
  styleUrls: ['./profile.page.scss'],
  standalone: false,
})
export class ProfilePage implements OnInit {
  user: any = null;
  editForm: FormGroup;
  passwordForm: FormGroup;

  activeSegment: 'info' | 'password' = 'info';
  isEditing = false;

  constructor(
    private api: ApiService,
    private auth: AuthService,
    private fb: FormBuilder,
    private router: Router,
    private loadingCtrl: LoadingController,
    private toastCtrl: ToastController,
    private alertCtrl: AlertController,
  ) {
    this.editForm = this.fb.group({
      name:  ['', [Validators.required, Validators.minLength(2)]],
      phone: [''],
    });

    this.passwordForm = this.fb.group({
      current_password:          ['', Validators.required],
      new_password:              ['', [Validators.required, Validators.minLength(6)]],
      new_password_confirmation: ['', Validators.required],
    });
  }

  ngOnInit() {
    this.loadProfile();
  }

  async loadProfile() {
    const loading = await this.loadingCtrl.create({ message: 'Loading profile...', spinner: 'crescent' });
    await loading.present();
    try {
      // Try API first
      this.api.getProfile().subscribe({
        next: (data: any) => {
          this.user = data;
          this.editForm.patchValue({ name: data.name, phone: data.phone || '' });
          loading.dismiss();
        },
        error: () => {
          // Fallback to local storage
          const stored = localStorage.getItem('user');
          if (stored) {
            this.user = JSON.parse(stored);
            this.editForm.patchValue({ name: this.user.name, phone: this.user.phone || '' });
          }
          loading.dismiss();
        },
      });
    } catch {
      loading.dismiss();
    }
  }

  async saveProfile() {
    if (this.editForm.invalid) return;
    const loading = await this.loadingCtrl.create({ message: 'Saving...', spinner: 'crescent' });
    await loading.present();
    this.api.updateProfile(this.editForm.value).subscribe({
      next: async (res: any) => {
        this.user = res.user;
        localStorage.setItem('user', JSON.stringify(res.user));
        this.isEditing = false;
        loading.dismiss();
        this.showToast('Profile updated successfully', 'success');
      },
      error: async () => {
        loading.dismiss();
        this.showToast('Failed to update profile', 'danger');
      },
    });
  }

  async changePassword() {
    const f = this.passwordForm.value;
    if (f.new_password !== f.new_password_confirmation) {
      this.showToast('Passwords do not match', 'warning');
      return;
    }
    if (this.passwordForm.invalid) return;

    const loading = await this.loadingCtrl.create({ message: 'Changing password...', spinner: 'crescent' });
    await loading.present();
    this.api.changePassword(f).subscribe({
      next: async () => {
        loading.dismiss();
        this.passwordForm.reset();
        this.showToast('Password changed successfully!', 'success');
      },
      error: async (err: any) => {
        loading.dismiss();
        const msg = err?.error?.message || 'Failed to change password';
        this.showToast(msg, 'danger');
      },
    });
  }

  async confirmLogout() {
    const alert = await this.alertCtrl.create({
      header: 'Logout',
      message: 'Are you sure you want to logout?',
      buttons: [
        { text: 'Cancel', role: 'cancel' },
        {
          text: 'Logout',
          role: 'destructive',
          handler: () => {
            this.auth.logout();
            this.router.navigateByUrl('/login', { replaceUrl: true });
          },
        },
      ],
    });
    await alert.present();
  }

  async showToast(message: string, color: string) {
    const toast = await this.toastCtrl.create({
      message,
      duration: 3000,
      color,
      position: 'bottom',
    });
    await toast.present();
  }

  getInitials(name: string): string {
    if (!name) return '?';
    return name.split(' ').map(w => w[0]).join('').toUpperCase().substring(0, 2);
  }

  goBack() {
    this.router.navigateByUrl('/home');
  }
}
