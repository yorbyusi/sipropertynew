import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from 'src/environments/environment';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) {}

  // ─── Auth / Profile ─────────────────────────────────────────────────────────

  getProfile(): Observable<any> {
    return this.http.get(`${this.apiUrl}/profile`);
  }

  updateProfile(data: { name?: string; phone?: string }): Observable<any> {
    return this.http.put(`${this.apiUrl}/profile`, data);
  }

  changePassword(data: { current_password: string; new_password: string; new_password_confirmation: string }): Observable<any> {
    return this.http.post(`${this.apiUrl}/profile/change-password`, data);
  }

  // ─── Units ──────────────────────────────────────────────────────────────────

  getUnits(): Observable<any> {
    return this.http.get(`${this.apiUrl}/units`);
  }

  getUnit(id: any): Observable<any> {
    return this.http.get(`${this.apiUrl}/units/${id}`);
  }

  // ─── Bookings ───────────────────────────────────────────────────────────────

  createBooking(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/bookings`, data);
  }

  getBookings(): Observable<any> {
    return this.http.get(`${this.apiUrl}/bookings`);
  }

  approveBooking(id: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/bookings/${id}/approve`, {});
  }

  rejectBooking(id: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/bookings/${id}/reject`, {});
  }

  // ─── Billings ───────────────────────────────────────────────────────────────

  getBillings(): Observable<any> {
    return this.http.get(`${this.apiUrl}/billings`);
  }

  payBilling(id: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/billings/${id}/pay`, {});
  }

  // ─── Complaints ─────────────────────────────────────────────────────────────

  createComplaint(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/complaints`, data);
  }

  getComplaints(): Observable<any> {
    return this.http.get(`${this.apiUrl}/complaints`);
  }

  // ─── Maintenance ────────────────────────────────────────────────────────────

  createMaintenance(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/maintenance`, data);
  }

  getMaintenance(): Observable<any> {
    return this.http.get(`${this.apiUrl}/maintenance`);
  }

  // ─── History ────────────────────────────────────────────────────────────────

  getHistory(): Observable<any> {
    return this.http.get(`${this.apiUrl}/history`);
  }
}
