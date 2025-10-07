# 📰 Kabar Jogja - News Portal

A comprehensive news portal built with Laravel and Filament admin panel, designed for RBTV (Radio Republik Televisi) internship project.

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)
![Filament](https://img.shields.io/badge/Filament-3.x-FFAA00?style=flat)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?style=flat&logo=tailwindcss)

## ✨ Features

### 🎯 Frontend Features
- **Responsive Design** - Mobile-first responsive layout
- **Article Display System** - Featured, popular, and trending sections
- **Advanced Search** - Multi-field search with suggestions
- **Category Navigation** - Dynamic category-based navigation
- **Tag System** - Article tagging and tag-based filtering
- **Social Sharing** - Facebook, Twitter, WhatsApp integration
- **Image Optimization** - Automatic image fallbacks and optimization

### ⚡ Admin Panel (Filament)
- **Complete Article Management** - CRUD operations with rich editor
- **Category Management** - Color-coded categories with article counts
- **Tag Management** - Tag system with usage analytics
- **User Management** - Role-based user administration
- **Content Control** - Featured/Popular/Trending article flags
- **Priority System** - Display priority management (0-100)
- **Analytics Integration** - View tracking and performance metrics

### 🔧 Technical Features
- **Admin-Controlled Display** - Toggle featured, popular, trending sections
- **Smart Fallbacks** - Graceful handling of missing data/images
- **SEO Optimized** - Meta tags, Open Graph, Twitter Cards
- **Performance Optimized** - Query optimization and caching
- **Modern Tech Stack** - Laravel 11, Filament 3, TailwindCSS

## 🚀 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Git

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/fairulmuhammad/magang-rbtv.git
   cd magang-rbtv
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=magang_rbtv
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Create storage symlink**
   ```bash
   php artisan storage:link
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Start development server**
   ```bash
   php artisan serve
   ```

## 👤 Default Admin Access

After running seeders, use these credentials:
- **Email**: `admin@example.com`
- **Password**: `password`
- **Admin URL**: `/admin`

## 📋 Project Structure

```
├── 📁 app/
│   ├── 📁 Filament/Resources/     # Filament admin resources
│   │   ├── 📁 Articles/           # Article management
│   │   ├── 📁 Categories/         # Category management  
│   │   ├── 📁 Tags/              # Tag management
│   │   └── 📁 Users/             # User management
│   ├── 📁 Http/Controllers/       # Application controllers
│   └── 📁 Models/                # Eloquent models
├── 📁 resources/
│   ├── 📁 views/pages/           # Frontend pages
│   └── 📁 css/                   # Stylesheets
├── 📁 database/
│   ├── 📁 migrations/            # Database schema
│   └── 📁 seeders/               # Sample data
└── 📁 routes/                    # Application routes
```

## 🎨 Key Components

### Frontend Pages
- **Homepage** (`/`) - Main news portal with sections
- **Article Detail** (`/article/{slug}`) - Individual article pages  
- **Category Archive** (`/category/{slug}`) - Category-filtered articles
- **Search Results** (`/search`) - Search functionality
- **Tag Archive** (`/tag/{slug}`) - Tag-filtered articles

### Admin Resources
- **Articles** - Full CRUD with priority and display controls
- **Categories** - Manage news categories with colors
- **Tags** - Tag management with usage analytics
- **Users** - User administration and roles
- **Analytics** - Content performance tracking

## 🔧 Configuration

### Admin Control Features
Configure content display through Filament admin:

1. **Featured Articles** - Mark articles for hero section
2. **Popular Articles** - Control popular sidebar content
3. **Trending Articles** - Manage trending content sections
4. **Display Priority** - Set article display order (0-100)
5. **Category Management** - Organize content by topics
6. **Tag System** - Enhanced content categorization

### Environment Variables
```env
# Application
APP_NAME="Kabar Jogja"
APP_ENV=local
APP_DEBUG=true

# Database
DB_DATABASE=magang_rbtv

# File Storage
FILESYSTEM_DISK=public
```

## 🌟 Highlights

### Modern Admin Experience
- **Intuitive Interface** - Clean, modern Filament admin panel
- **Visual Indicators** - Color-coded status and priority systems
- **Bulk Operations** - Efficient content management workflows
- **Real-time Updates** - Live preview and instant feedback

### Content Management
- **WYSIWYG Editor** - Rich text editing with media embedding
- **Image Management** - Drag-and-drop uploads with optimization
- **SEO Tools** - Built-in meta tags and social media integration
- **Content Scheduling** - Publish date management

### Performance Features
- **Query Optimization** - Efficient database queries with eager loading
- **Image Optimization** - Automatic resizing and fallback handling
- **Caching Strategy** - Smart caching for improved performance
- **Responsive Design** - Mobile-optimized layouts

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Developer

**Fairul Muhammad**
- GitHub: [@fairulmuhammad](https://github.com/fairulmuhammad)
- Project: [magang-rbtv](https://github.com/fairulmuhammad/magang-rbtv)

## 🏢 Organization

**RBTV (Radio Republik Televisi)**  
Internship Project - News Portal Development

---

<p align="center">
  <i>Built with ❤️ during internship at RBTV</i>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
