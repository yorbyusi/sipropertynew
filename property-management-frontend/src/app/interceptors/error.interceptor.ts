import { Injectable } from '@angular/core';
import {
  HttpRequest,
  HttpHandler,
  HttpEvent,
  HttpInterceptor,
  HttpErrorResponse
} from '@angular/common/http';
import { Observable, throwError } from 'rxjs';
import { catchError } from 'rxjs/operators';
import { AuthService } from '../services/auth';
import { ToastController } from '@ionic/angular';
import { Router } from '@angular/router';

@Injectable()
export class ErrorInterceptor implements HttpInterceptor {

  constructor(
    private authService: AuthService,
    private toastController: ToastController,
    private router: Router
  ) {}

  intercept(request: HttpRequest<unknown>, next: HttpHandler): Observable<HttpEvent<unknown>> {
    return next.handle(request).pipe(
      catchError((error: HttpErrorResponse) => {
        if (error.status === 401) {
          // Session expired
          this.authService.logout();
          this.showToast('Session expired. Please login again.', 'danger');
        } else if (error.status === 403) {
          // Forbidden
          this.showToast('You do not have permission.', 'danger');
        } else if (error.status === 422) {
          // Validation error
          let errorMessage = 'Validation error occurred.';
          if (error.error && error.error.message) {
            errorMessage = error.error.message;
          }
          this.showToast(errorMessage, 'warning');
        } else if (error.status === 500) {
          // Server error
          this.showToast('Server error. Please try again later.', 'danger');
        }

        return throwError(() => error);
      })
    );
  }

  async showToast(message: string, color: string) {
    const toast = await this.toastController.create({
      message: message,
      duration: 3000,
      color: color,
      position: 'bottom'
    });
    toast.present();
  }
}
