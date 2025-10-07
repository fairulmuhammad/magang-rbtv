import { describe, it, expect, beforeEach } from 'vitest';
import { JSDOM } from 'jsdom';
import fs from 'fs';
import path from 'path';

describe('News Homepage', () => {
  let dom;
  let document;

  beforeEach(() => {
    const html = fs.readFileSync(path.resolve(__dirname, 'index.html'), 'utf8');
    dom = new JSDOM(html);
    document = dom.window.document;
  });

  describe('Header Section', () => {
    it('should display the site logo', () => {
      const logo = document.querySelector('h1');
      expect(logo).toBeTruthy();
      expect(logo.textContent).toBe('Kabar Jogja');
    });

    it('should have a search input field', () => {
      const searchInput = document.querySelector('input[type="text"]');
      expect(searchInput).toBeTruthy();
      expect(searchInput.placeholder).toBe('Cari berita');
    });

    it('should have a search button', () => {
      const searchButton = document.querySelector('button img[alt="Search"]');
      expect(searchButton).toBeTruthy();
    });

    it('should have a login button', () => {
      const loginButton = document.querySelector('button');
      const loginText = Array.from(document.querySelectorAll('button')).find(
        button => button.textContent.trim() === 'Login'
      );
      expect(loginText).toBeTruthy();
    });
  });

  describe('Navigation Section', () => {
    it('should display all navigation categories', () => {
      const navLinks = document.querySelectorAll('nav a');
      const expectedCategories = ['Politik', 'Hukum', 'Ekonomi', 'Lingkungan', 'Olahraga', 'Info Publik', 'Lifestyle'];

      expect(navLinks.length).toBe(expectedCategories.length);

      navLinks.forEach((link, index) => {
        expect(link.textContent.trim()).toBe(expectedCategories[index]);
      });
    });

    it('should have hover effects on navigation links', () => {
      const navLinks = document.querySelectorAll('nav a');
      navLinks.forEach(link => {
        expect(link.className).toContain('hover:bg-white');
        expect(link.className).toContain('hover:bg-opacity-20');
      });
    });
  });

  describe('Main Content Section', () => {
    it('should display the featured article', () => {
      const featuredArticle = document.querySelector('article h2');
      expect(featuredArticle).toBeTruthy();
      expect(featuredArticle.textContent).toContain('4 Negara Barat Akui Palestina');
    });

    it('should have a featured article image', () => {
      const featuredImage = document.querySelector('article img[alt="Featured news image"]');
      expect(featuredImage).toBeTruthy();
    });

    it('should display the "TERBARU" section', () => {
      const terbaruSection = document.querySelector('h2');
      const terbaruHeading = Array.from(document.querySelectorAll('h2')).find(
        h2 => h2.textContent.trim() === 'TERBARU'
      );
      expect(terbaruHeading).toBeTruthy();
    });

    it('should display multiple news articles in the latest section', () => {
      const newsArticles = document.querySelectorAll('time');
      expect(newsArticles.length).toBeGreaterThan(0);
    });
  });

  describe('Sidebar Section', () => {
    it('should display ad banners', () => {
      const adBanners = document.querySelectorAll('div:contains("Ad Banner")');
      const adElements = Array.from(document.querySelectorAll('div')).filter(
        div => div.textContent.includes('Ad Banner')
      );
      expect(adElements.length).toBeGreaterThan(0);
    });

    it('should display the "TERPOPULER" section', () => {
      const terpopulerHeading = Array.from(document.querySelectorAll('h2')).find(
        h2 => h2.textContent.trim() === 'TERPOPULER'
      );
      expect(terpopulerHeading).toBeTruthy();
    });

    it('should display popular news articles with thumbnails', () => {
      const popularNewsImages = document.querySelectorAll('img[alt="News thumbnail"]');
      expect(popularNewsImages.length).toBe(5);
    });
  });

  describe('Other News Section', () => {
    it('should display the "LAINNYA" section', () => {
      const lainnyaHeading = Array.from(document.querySelectorAll('h2')).find(
        h2 => h2.textContent.trim() === 'LAINNYA'
      );
      expect(lainnyaHeading).toBeTruthy();
    });

    it('should display news articles in a grid layout', () => {
      const newsImages = document.querySelectorAll('img[alt="News image"]');
      expect(newsImages.length).toBeGreaterThan(6);
    });

    it('should display the "TERKAIT" section with numbered items', () => {
      const terkaitHeading = Array.from(document.querySelectorAll('h2')).find(
        h2 => h2.textContent.trim() === 'TERKAIT'
      );
      expect(terkaitHeading).toBeTruthy();

      const numberedItems = document.querySelectorAll('span.text-yellow-600');
      expect(numberedItems.length).toBe(5);
    });
  });

  describe('Footer Section', () => {
    it('should display copyright information', () => {
      const copyright = document.querySelector('footer p');
      expect(copyright).toBeTruthy();
      expect(copyright.textContent).toContain('© 2025 Kabar Jogja');
    });

    it('should display footer navigation links', () => {
      const footerLinks = document.querySelectorAll('footer a');
      const expectedLinks = ['Tentang Kami', 'Siaran', 'Streaming'];

      const footerLinkTexts = Array.from(footerLinks).map(link => link.textContent.trim());
      expectedLinks.forEach(expectedLink => {
        expect(footerLinkTexts).toContain(expectedLink);
      });
    });

    it('should have the Kabar Jogja logo in footer', () => {
      const footerLogo = document.querySelector('footer img[alt="Kabar Jogja Logo"]');
      expect(footerLogo).toBeTruthy();
    });
  });

  describe('Accessibility', () => {
    it('should use semantic HTML elements', () => {
      expect(document.querySelector('header')).toBeTruthy();
      expect(document.querySelector('nav')).toBeTruthy();
      expect(document.querySelector('main')).toBeTruthy();
      expect(document.querySelector('footer')).toBeTruthy();
      expect(document.querySelectorAll('article').length).toBeGreaterThan(0);
      expect(document.querySelectorAll('section').length).toBeGreaterThan(0);
    });

    it('should have proper alt attributes for images', () => {
      const images = document.querySelectorAll('img');
      images.forEach(img => {
        expect(img.hasAttribute('alt')).toBe(true);
      });
    });

    it('should use proper heading hierarchy', () => {
      const h1 = document.querySelector('h1');
      const h2s = document.querySelectorAll('h2');
      const h3s = document.querySelectorAll('h3');

      expect(h1).toBeTruthy();
      expect(h2s.length).toBeGreaterThan(0);
      expect(h3s.length).toBeGreaterThan(0);
    });
  });

  describe('Responsive Design', () => {
    it('should have responsive classes for mobile devices', () => {
      const responsiveElements = document.querySelectorAll('[class*="max-md:"]');
      expect(responsiveElements.length).toBeGreaterThan(0);
    });

    it('should have flexible grid layouts', () => {
      const flexElements = document.querySelectorAll('[class*="flex"]');
      expect(flexElements.length).toBeGreaterThan(0);
    });
  });
});
