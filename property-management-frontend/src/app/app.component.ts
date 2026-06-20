import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from './services/auth';

@Component({
  selector: 'app-root',
  templateUrl: 'app.component.html',
  styleUrls: ['app.component.scss'],
  standalone: false,
})
export class AppComponent {
  constructor(private authService: AuthService, private router: Router) {
    this.initializeApp();
  }

  initializeApp() {
    // Kita biarkan splash screen yang mengatur routing awal (Splash -> Home / Welcome).
    // Jangan langsung force ke /login di sini agar splash dan welcome bisa tampil.
  }
}
