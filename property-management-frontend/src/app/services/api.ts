import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from 'src/environments/environment';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) {}

  private getHeaders() {
    const token = localStorage.getItem('token');
    return new HttpHeaders({
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    });
  }

  // ─── Auth / Profile ─────────────────────────────────────────────────────────

  getProfile(): Observable<any> {
    return this.http.get(`${this.apiUrl}/profile`, { headers: this.getHeaders() });
  }

  updateProfile(data: { name?: string; phone?: string }): Observable<any> {
    return this.http.put(`${this.apiUrl}/profile`, data, { headers: this.getHeaders() });
  }

  changePassword(data: { current_password: string; new_password: string; new_password_confirmation: string }): Observable<any> {
    return this.http.post(`${this.apiUrl}/profile/change-password`, data, { headers: this.getHeaders() });
  }

  // ─── Units ──────────────────────────────────────────────────────────────────

  getUnits(): Observable<any> {
    return this.http.get(`${this.apiUrl}/units`, { headers: this.getHeaders() });
  }

  getUnit(id: any): Observable<any> {
    return this.http.get(`${this.apiUrl}/units/${id}`, { headers: this.getHeaders() });
  }

  // ─── Bookings ───────────────────────────────────────────────────────────────

  createBooking(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/bookings`, data, { headers: this.getHeaders() });
  }

  getBookings(): Observable<any> {
    return this.http.get(`${this.apiUrl}/bookings`, { headers: this.getHeaders() });
  }

  // ─── Billings ───────────────────────────────────────────────────────────────

  getBillings(): Observable<any> {
    return this.http.get(`${this.apiUrl}/billings`, { headers: this.getHeaders() });
  }

  payBilling(id: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/billings/${id}/pay`, {}, { headers: this.getHeaders() });
  }

  // ─── Complaints ─────────────────────────────────────────────────────────────

  createComplaint(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/complaints`, data, { headers: this.getHeaders() });
  }

  getComplaints(): Observable<any> {
    return this.http.get(`${this.apiUrl}/complaints`, { headers: this.getHeaders() });
  }

  // ─── Maintenance ────────────────────────────────────────────────────────────

  createMaintenance(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/maintenance`, data, { headers: this.getHeaders() });
  }

  getMaintenance(): Observable<any> {
    return this.http.get(`${this.apiUrl}/maintenance`, { headers: this.getHeaders() });
  }

  // ─── History ────────────────────────────────────────────────────────────────

  getHistory(): Observable<any> {
    return this.http.get(`${this.apiUrl}/history`, { headers: this.getHeaders() });
  }
}
