import { Component, OnInit } from '@angular/core';

@Component({
  selector: 'app-welcome',
  templateUrl: './welcome.page.html',
  styleUrls: ['./welcome.page.scss'],
  standalone: false,
})
export class WelcomePage implements OnInit {
  isScrolled = false;
  menuOpen = false;

  properties = [
    {name: 'Resinda Hotel Karawang', type: 'hotel', loc: 'Telukjambe Timur', price: 'Rp 950.000', rating: 4.8, img: 'https://picsum.photos/id/1076/600/400'},
    {name: 'Mercure Karawang', type: 'hotel', loc: 'Galuh Mas', price: 'Rp 850.000', rating: 4.6, img: 'https://picsum.photos/id/164/600/400'},
    {name: 'Novotel Karawang', type: 'hotel', loc: 'Telukjambe Barat', price: 'Rp 880.000', rating: 4.6, img: 'https://picsum.photos/id/209/600/400'},
    {name: 'Tamansari Mahogany', type: 'apt', loc: 'Telukjambe Barat', price: 'Rp 450.000', rating: 4.5, img: 'https://picsum.photos/id/453/600/400'},
    {name: 'Grand Sentraland', type: 'apt', loc: 'Telukjambe Timur', price: 'Rp 350.000', rating: 4.2, img: 'https://picsum.photos/id/431/600/400'},
    {name: 'Treepark Serviced', type: 'apt', loc: 'Telukjambe Timur', price: 'Rp 950.000', rating: 4.8, img: 'https://picsum.photos/id/1060/600/400'}
  ];

  constructor() { }

  ngOnInit() {
  }

  onScroll(event: any) {
    this.isScrolled = event.detail.scrollTop > 50;
  }

  toggleMenu() {
    this.menuOpen = !this.menuOpen;
  }

  scrollTo(elementId: string) {
    this.menuOpen = false;
    const el = document.getElementById(elementId);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
}
