import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api';

@Component({
  selector: 'app-unit-list',
  templateUrl: './unit-list.page.html',
  styleUrls: ['./unit-list.page.scss'],
  standalone: false,
})
export class UnitListPage implements OnInit {
  units: any[] = [];
  filteredUnits: any[] = [];
  selectedType = 'All';
  searchQuery = '';

  constructor(private apiService: ApiService, private router: Router) {}

  ngOnInit() {
    this.loadUnits();
  }

  loadUnits() {
    this.apiService.getUnits().subscribe({
      next: (res) => {
        this.units = res;
        this.applyFilters();
      },
      error: (err) => {
        this.loadMockData();
      }
    });
  }

  loadMockData() {
    this.units = [
      { id: 1, name: 'Deluxe Kost A1', type: 'Kost', price: 1500000, status: 'available', image_url: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80&w=800' },
      { id: 2, name: 'Premium Room B2', type: 'Kost', price: 2000000, status: 'occupied', image_url: 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&q=80&w=800' },
      { id: 3, name: 'Studio Apartment 101', type: 'Apartment', price: 4500000, status: 'available', image_url: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&q=80&w=800' },
      { id: 4, name: 'Family House C-12', type: 'House', price: 8000000, status: 'available', image_url: 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&q=80&w=800' },
    ];
    this.applyFilters();
  }

  setType(type: string) {
    this.selectedType = type;
    this.applyFilters();
  }

  filterUnits(event: any) {
    this.searchQuery = event.target.value.toLowerCase();
    this.applyFilters();
  }

  applyFilters() {
    this.filteredUnits = this.units.filter(unit => {
      const matchesType = this.selectedType === 'All' || unit.type === this.selectedType;
      const matchesSearch = unit.name.toLowerCase().includes(this.searchQuery) || 
                            unit.type.toLowerCase().includes(this.searchQuery);
      return matchesType && matchesSearch;
    });
  }

  viewDetail(unit: any) {
    this.router.navigate(['/unit-detail'], { queryParams: { id: unit.id } });
  }
}
