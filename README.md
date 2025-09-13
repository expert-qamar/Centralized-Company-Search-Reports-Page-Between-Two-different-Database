# Company Search & Reports Application

A centralized Laravel application for searching companies across multiple country databases (Singapore and Mexico) and managing company reports with country-specific pricing logic.

## 🚀 Features

- **Unified Company Search**: Search across Singapore and Mexico company databases simultaneously
- **Country-Specific Logic**: 
  - Singapore: All reports available to all companies with fixed pricing
  - Mexico: State-based report availability with variable pricing per state
- **Shopping Cart**: Add/remove reports with dynamic pricing calculations
- **Responsive UI**: Modern interface built with Tailwind CSS
- **Performance Optimized**: Full-text search indexes for handling millions of records
- **Multi-Database Architecture**: Separate databases for each country with proper connection management

## 🏗️ Architecture & Approach

### Database Design

#### Singapore Database (`companies_house_sg`)
```sql
- companies: id, name, slug, registration_number, address, former_names
- reports: id, name, amount, info, is_active, default, order
```

#### Mexico Database (`companies_house_mx`)
```sql
- companies: id, state_id, name, slug, brand_name, address
- states: id, name
- reports: id, name, info, order, default, status
- report_state: id, report_id, state_id, amount (pricing per state)
```

### Key Design Decisions

1. **Service Layer Pattern**: Business logic separated into `CompanySearchService` and `CartService`
2. **Multi-Database Connections**: Laravel's multiple database connections for country separation
3. **Unified Search Interface**: Single search endpoint that queries both databases
4. **Session-Based Cart**: Simple cart implementation using Laravel sessions
5. **Country-Specific Models**: Separate model namespaces for each country's data structure

### Search Performance Optimizations

- **Full-text indexes** on company names and brand names
- **Regular indexes** on frequently searched fields (registration numbers, slugs)
- **Composite indexes** on foreign key relationships
- **Fallback search strategy**: Full-text search first, then LIKE search for broader results

## 📋 Requirements

- PHP 8.1+
- Laravel 11.x
- MySQL 8.0+
- Node.js 18+ (for asset compilation)
- Composer

## ⚙️ Installation & Setup

### 1. Clone Repository
```bash
git clone <repository-url>
cd company-search-app
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
Create `.env` file:
```bash
cp .env.example .env
```

Configure your `.env` file with database connections:
```env
# Main Laravel Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=

# Singapore Database
DB_SG_HOST=127.0.0.1
DB_SG_PORT=3306
DB_SG_DATABASE=companies_house_sg
DB_SG_USERNAME=root
DB_SG_PASSWORD=

# Mexico Database
DB_MX_HOST=127.0.0.1
DB_MX_PORT=3306
DB_MX_DATABASE=companies_house_mx
DB_MX_USERNAME=root
DB_MX_PASSWORD=
```

### 4. Database Setup
```bash
# Create databases
mysql -u root -p -e "CREATE DATABASE companies_house_sg; CREATE DATABASE companies_house_mx;"

# Import provided SQL files
mysql -u root -p companies_house_sg < path/to/companies_house_sg.sql
mysql -u root -p companies_house_mx < path/to/companies_house_mx.sql

# Run Laravel migrations (for search indexes)
php artisan migrate
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Compile Assets
```bash
npm run build
# or for development
npm run dev
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## 🔧 Usage

### Company Search
1. Navigate to the home page
2. Enter company name, registration number, or brand name in the search box
3. Results will display companies from both Singapore and Mexico databases
4. Click "View Details" to see company information and available reports

### Company Details & Reports
- **Singapore Companies**: All reports from the reports table are available
- **Mexico Companies**: Only reports available in their specific state (via report_state table)
- Pricing is displayed according to each country's rules

### Shopping Cart
1. Add reports to cart from company detail pages
2. View cart summary in the navigation
3. Manage cart items from the cart page
4. Pricing is calculated dynamically based on country-specific rules

## 🏛️ Project Structure

```
app/
├── Http/Controllers/
│   ├── CompanyController.php    # Company search and details
│   └── CartController.php       # Cart management
├── Models/
│   ├── Singapore/              # Singapore-specific models
│   │   ├── Company.php
│   │   └── Report.php
│   └── Mexico/                 # Mexico-specific models
│       ├── Company.php
│       ├── State.php
│       ├── Report.php
│       └── ReportState.php
└── Services/
    ├── CompanySearchService.php # Unified search logic
    └── CartService.php         # Cart management logic

resources/views/
├── layouts/
│   └── app.blade.php           # Main layout
├── companies/
│   ├── index.blade.php         # Search page
│   └── show.blade.php          # Company details
└── cart/
    └── index.blade.php         # Shopping cart
```

## 🔍 API Endpoints

### Company Search
- `GET /companies/search?q={query}` - Search companies (AJAX)
- `GET /companies/{country}/{id}` - Company details page

### Cart Management
- `POST /cart/add` - Add report to cart
- `DELETE /cart/remove` - Remove report from cart
- `DELETE /cart/clear` - Clear entire cart
- `GET /cart/summary` - Get cart summary (AJAX)

## 🚀 Scalability Features

### Adding New Countries
1. Create new database connection in `config/database.php`
2. Add country-specific models in `app/Models/{Country}/`
3. Extend `CompanySearchService` with new search methods
4. Update views to handle new country data structure

### Performance Considerations
- Database indexes optimize search queries for millions of records
- Full-text search provides fast text-based searching
- Service layer allows for easy caching implementation
- Separate databases prevent cross-country data conflicts

## 🧪 Testing

### Manual Testing Checklist
- [ ] Search functionality across both databases
- [ ] Company details page loads correctly for both countries
- [ ] Reports display according to country-specific rules
- [ ] Cart add/remove functionality works
- [ ] Pricing calculations are correct
- [ ] Responsive design works on mobile/tablet

### Running Tests
```bash
php artisan test
```

## 🚀 Deployment

### Recommended Free Hosting Options
1. **Railway**: Easy Laravel deployment with database support
2. **Heroku**: Classic platform with MySQL add-ons
3. **DigitalOcean App Platform**: Modern deployment platform
4. **PlanetScale + Vercel**: Serverless database + frontend hosting

### Deployment Steps (Railway Example)
1. Create Railway account
2. Connect GitHub repository
3. Add MySQL plugin
4. Set environment variables
5. Deploy automatically on push

### Environment Variables for Production
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
# ... database configurations
```

## 🔒 Security Considerations

- CSRF protection enabled on all forms
- SQL injection prevention through Eloquent ORM
- Input validation on all user inputs
- Session-based cart (no sensitive data stored client-side)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📄 License

This project is open-source software licensed under the MIT license.

## 🆘 Support

For issues and questions:
1. Check the troubleshooting section below
2. Review the Laravel documentation
3. Create an issue in the repository

## 🔧 Troubleshooting

### Common Issues

**Database Connection Errors**
- Verify database credentials in `.env`
- Ensure databases exist and are accessible
- Check MySQL service is running

**Search Not Working**
- Run the search index migration: `php artisan migrate`
- Verify full-text indexes are created
- Check database connections are properly configured

**Assets Not Loading**
- Run `npm run build` to compile assets
- Clear Laravel cache: `php artisan cache:clear`
- Ensure Vite is configured correctly

**Cart Issues**
- Clear sessions: `php artisan session:flush`
- Verify CSRF token is included in AJAX requests
- Check browser console for JavaScript errors

---

Built with ❤️ using Laravel, Tailwind CSS, and modern web technologies.