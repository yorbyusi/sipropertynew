import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { BehaviorSubject, Observable } from 'rxjs';
import { map } from 'rxjs/operators';
import { Router } from '@angular/router';
import { environment } from 'src/environments/environment';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private apiUrl = environment.apiUrl;
  private currentUserSubject = new BehaviorSubject<any>(JSON.parse(localStorage.getItem('currentUser') || '{}'));

  constructor(private http: HttpClient, private router: Router) {}

  public get currentUserValue(): any {
    return this.currentUserSubject.value;
  }

  private extractToken(res: any): string | null {
    return res?.token || res?.access_token || res?.data?.token || res?.data?.access_token || res?.authorization?.token || null;
  }

  private handleAuthResponse = (res: any) => {
    const token = this.extractToken(res);
    const user = res?.user || res?.data?.user || res;

    if (token) {
      localStorage.setItem('token', token);
      localStorage.setItem('currentUser', JSON.stringify(user));
      this.currentUserSubject.next(user);
    }
    return res;
  };

  login(credentials: any): Observable<any> {
    return this.http.post<any>(`${this.apiUrl}/login`, credentials)
      .pipe(map(this.handleAuthResponse));
  }

  register(userData: any): Observable<any> {
    return this.http.post<any>(`${this.apiUrl}/register`, userData)
      .pipe(map(this.handleAuthResponse));
  }

  getToken(): string | null {
    return localStorage.getItem('token');
  }

  resendEmailVerification(): Observable<any> {
    const token = localStorage.getItem('token');
    return this.http.post<any>(`${this.apiUrl}/email/resend-verification`, {}, {
      headers: { Authorization: `Bearer ${token}` }
    });
  }

  logout() {
    localStorage.removeItem('token');
    localStorage.removeItem('currentUser');
    this.currentUserSubject.next(null);
    this.router.navigate(['/login']);
  }

  isAuthenticated(): boolean {
    return !!localStorage.getItem('token');
  }

  getRole(): string {
    return this.currentUserSubject.value?.role || '';
  }

  isAdmin(): boolean {
    return this.getRole() === 'admin';
  }
}
