import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api';

@Component({
  selector: 'app-history',
  templateUrl: './history.page.html',
  styleUrls: ['./history.page.scss'],
  standalone: false,
})
export class HistoryPage implements OnInit {
  historyGroups: any[] = [];

  constructor(private apiService: ApiService) {}

  ngOnInit() {
    this.loadHistory();
  }

  loadHistory() {
    this.apiService.getHistory().subscribe({
      next: (res) => {
        this.groupHistory(res);
      },
      error: (err) => {
        this.loadMockData();
      }
    });
  }

  loadMockData() {
    const mockData = [
      { activity_type: 'booking', description: 'Created booking for Deluxe Kost A1', created_at: new Date() },
      { activity_type: 'payment', description: 'Paid bill for March 2026', created_at: new Date(Date.now() - 86400000) },
      { activity_type: 'login', description: 'Tenant logged into the system', created_at: new Date(Date.now() - 86400000 * 2) },
    ];
    this.groupHistory(mockData);
  }

  groupHistory(data: any[]) {
    const groups: any = {};
    data.forEach(item => {
      const date = new Date(item.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' });
      if (!groups[date]) {
        groups[date] = [];
      }
      groups[date].push(item);
    });

    this.historyGroups = Object.keys(groups).map(date => ({
      date,
      items: groups[date]
    }));
  }

  getIcon(type: string) {
    switch (type) {
      case 'booking': return 'business-outline';
      case 'payment': return 'card-outline';
      case 'complaint': return 'megaphone-outline';
      case 'maintenance': return 'build-outline';
      case 'login': return 'log-in-outline';
      default: return 'notifications-outline';
    }
  }
}
