import { Component, OnInit } from '@angular/core';
import { AuthService } from '../services/auth';
import { ApiService } from '../services/api';

@Component({
  selector: 'app-home',
  templateUrl: 'home.page.html',
  styleUrls: ['home.page.scss'],
  standalone: false,
})
export class HomePage implements OnInit {
  userName = '';
  currentUnit = '';
  unpaidBillsCount = 0;
  recentActivities: any[] = [];

  constructor(
    private authService: AuthService,
    private apiService: ApiService
  ) {}

  ngOnInit() {
    const user = this.authService.currentUserValue;
    this.userName = user?.name || 'Guest';
    this.loadData();
  }

  loadData() {
    // Fetch History
    this.apiService.getHistory().subscribe({
      next: (res) => {
        this.recentActivities = res.slice(0, 5).map((item: any) => ({
          title: item.description,
          date: new Date(item.created_at).toLocaleDateString(),
          status: 'Success',
          icon: this.getIcon(item.activity_type),
          color: this.getColor(item.activity_type)
        }));
      }
    });

    // Fetch Billings Count
    this.apiService.getBillings().subscribe({
      next: (res) => {
        this.unpaidBillsCount = res.filter((b: any) => b.status === 'unpaid').length;
      }
    });

    // Fetch Active Unit
    this.apiService.getBookings().subscribe({
      next: (res) => {
        const activeBooking = res.find((b: any) => b.status === 'approved');
        if (activeBooking) {
          this.currentUnit = activeBooking.unit.name;
        }
      }
    });
  }

  getIcon(type: string) {
    switch (type) {
      case 'booking': return 'business-outline';
      case 'payment': return 'card-outline';
      default: return 'notifications-outline';
    }
  }

  getColor(type: string) {
    switch (type) {
      case 'booking': return 'primary';
      case 'payment': return 'success';
      default: return 'medium';
    }
  }

  loadMockData() {
    this.currentUnit = 'Apartment A-101';
    this.unpaidBillsCount = 1;
    this.recentActivities = [
      {
        title: 'Booking Approved',
        date: 'Today, 10:00 AM',
        status: 'Success',
        icon: 'checkmark-circle-outline',
        color: 'success'
      },
      {
        title: 'Monthly Rent',
        date: 'Yesterday',
        status: 'Unpaid',
        icon: 'receipt-outline',
        color: 'warning'
      },
      {
        title: 'Maintenance Request',
        date: '2 days ago',
        status: 'Pending',
        icon: 'build-outline',
        color: 'danger'
      }
    ];
  }

  logout() {
    this.authService.logout();
  }
}
