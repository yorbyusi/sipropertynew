import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../services/auth';

@Component({
  selector: 'app-splash',
  templateUrl: './splash.page.html',
  styleUrls: ['./splash.page.scss'],
  standalone: false,
})
export class SplashPage implements OnInit {
  logoVisible = false;
  progress = 0;

  constructor(
    private router: Router,
    private authService: AuthService
  ) {}

  ngOnInit() {
    // Trigger animation after a tiny delay
    setTimeout(() => {
      this.logoVisible = true;
    }, 100);

    // Simulate loading progress
    this.startProgress();
  }

  startProgress() {
    const interval = setInterval(() => {
      this.progress += 4;
      if (this.progress >= 100) {
        this.progress = 100;
        clearInterval(interval);
        this.navigate();
      }
    }, 100); // 100ms * 25 steps = ~2.5 seconds total
  }

  navigate() {
    setTimeout(() => {
      // Pengecekan auth yang benar
      if (this.authService.isAuthenticated()) {
        this.router.navigateByUrl('/home', { replaceUrl: true });
      } else {
        this.router.navigateByUrl('/welcome', { replaceUrl: true });
      }
    }, 300);
  }
}
