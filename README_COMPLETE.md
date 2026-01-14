# 🌍 EcoRewards - Digital Waste Bank Platform

**Status: ✅ PRODUCTION READY**

Sistem Perbankan Sampah Digital dengan AI Detection, Mobile App, dan Admin Dashboard.

---

## 📋 Table of Contents

1. [Fitur Utama](#fitur-utama)
2. [Teknologi](#teknologi)
3. [Setup & Installation](#setup--installation)
4. [Project Structure](#project-structure)
5. [API Documentation](#api-documentation)
6. [Database Schema](#database-schema)
7. [Deployment](#deployment)

---

## ✨ Fitur Utama

### 👤 User Features
- ✅ **Register & Login** - Dengan Sanctum token authentication
- ✅ **Scan Sampah** - Upload foto + AI detection
- ✅ **Riwayat Scan** - Lihat semua scan dengan status
- ✅ **Poin System** - Kumpulkan poin dari setiap scan
- ✅ **Rewards** - Tukar poin dengan hadiah
- ✅ **Transaksi** - Manual input sampah dengan admin approval
- ✅ **Riwayat Transaksi** - Track semua aktivitas

### 👨‍💼 Admin Features
- ✅ **Dashboard** - Statistik user, scan, transaksi
- ✅ **Manajemen User** - CRUD user, set role
- ✅ **Konfirmasi Scan** - Review & approve/reject AI scan
- ✅ **Manajemen Transaksi** - Approve/reject user transaction
- ✅ **Riwayat Transaksi** - Filter by status (approved, pending, rejected)
- ✅ **Settings** - Konfigurasi sistem

### 🔧 System Features
- ✅ **Bearer Token Auth** - Secure API endpoints
- ✅ **File Upload** - Storage & serving images
- ✅ **Email Validation** - User registration
- ✅ **Error Handling** - Proper HTTP status codes
- ✅ **Database Migration** - All tables created

---

## 🛠️ Teknologi

| Layer | Technology | Version |
|-------|-----------|---------|
| **Backend** | Laravel | 12.40.2 |
| **Database** | SQLite | - |
| **Frontend** | Blade + Tailwind CSS | v3.0 |
| **Build Tool** | Vite | v6.4.1 |
| **Authentication** | Laravel Sanctum | Latest |
| **API Testing** | Postman/Thunder Client | - |

---

## 🚀 Setup & Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- NPM/Yarn

### Installation Steps

```bash
# 1. Clone & setup directory
cd "your-project-path"

# 2. Install PHP dependencies
composer install

# 3. Create environment file
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Setup database
php artisan migrate
php artisan db:seed

# 6. Create storage symlink
php artisan storage:link

# 7. Install JS dependencies
npm install

# 8. Build assets
npm run build
# Or for development with watch mode:
npm run dev

# 9. Start Laravel server
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`

---

## 📁 Project Structure

```
project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── ScanConfirmationController.php
│   │   │   │   ├── TransactionController.php
│   │   │   │   └── UserController.php
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── ScanController.php
│   │   │   │   ├── PointsController.php
│   │   │   │   ├── HistoryController.php
│   │   │   │   └── RewardController.php
│   │   │   ├── User/
│   │   │   │   └── ScanController.php
│   │   │   └── ...
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Scan.php
│   │   ├── Transaction.php
│   │   └── Reward.php
│   └── ...
├── database/
│   ├── migrations/ (All table migrations)
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── AdminSeeder.php
│   │   └── RewardSeeder.php
│   └── ...
├── resources/
│   ├── views/
│   │   ├── admin/ (Admin dashboard)
│   │   ├── user/ (User pages)
│   │   ├── layouts/ (Master layout)
│   │   └── ...
│   ├── css/
│   └── js/
├── routes/
│   ├── api.php (API endpoints)
│   ├── web.php (Web routes)
│   └── console.php
├── storage/ (Uploaded files)
├── public/
│   └── storage/ (Symlink to storage/app/public)
└── ...
```

---

## 📡 API Documentation

### Complete API References:
1. **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)** - Semua endpoint dengan contoh request/response
2. **[SCAN_API_GUIDE.md](SCAN_API_GUIDE.md)** - Detail khusus untuk scan sampah API
3. **[FLUTTER_IMPLEMENTATION.md](FLUTTER_IMPLEMENTATION.md)** - Contoh kode Flutter

### API Endpoints Overview:

**Authentication:**
```
POST   /api/register              Register user baru
POST   /api/login                 Login & get token
GET    /api/me                    Get current user
POST   /api/logout                Logout
```

**Scan Sampah:**
```
POST   /api/scan                  Upload scan
GET    /api/scans                 List all user scans
GET    /api/scan/{id}             Get scan detail
```

**Points & Rewards:**
```
GET    /api/points                Get user points
GET    /api/rewards               List available rewards
POST   /api/redeem                Redeem reward
```

**History:**
```
GET    /api/history               Get scan & transaction history
```

### Testing dengan Postman:
1. Import: `EcoRewards_API_Collection.json`
2. Set token dari login response
3. Run requests

---

## 🗄️ Database Schema

### Key Tables:

**users**
```sql
id, name, email, password, role (user/admin), poin, created_at
```

**scans**
```sql
id, user_id, image_path, detected_items (JSON), 
total_weight, poin_earned, status (pending/approved/rejected),
admin_notes, confirmed_by, created_at
```

**transactions**
```sql
id, user_id, jenis_sampah, berat, poin,
status (pending/approved/rejected), created_at
```

**rewards**
```sql
id, name, description, poin_required, image, stock, created_at
```

**personal_access_tokens** (Sanctum)
```sql
id, tokenable_type, tokenable_id, name, token, abilities, created_at
```

### Run Migrations:
```bash
php artisan migrate
php artisan db:seed  # Seed dengan data contoh
```

---

## 🌐 Web Routes

### User Routes:
```
GET  /dashboard              Dashboard user
GET  /scan-sampah            Upload scan sampah
GET  /marketplace            Marketplace rewards
GET  /profile                Profile user
GET  /riwayat-transaksi      Transaction history
```

### Admin Routes:
```
GET  /admin/dashboard        Admin dashboard
GET  /admin/users            Manajemen user
GET  /admin/scans            Konfirmasi scan
GET  /admin/transaksi        Approval transaksi
GET  /admin/riwayat-transaksi History transaksi
GET  /admin/settings         Settings
```

---

## 🔒 Authentication

### Bearer Token:
```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password"}'

# Response
{
    "data": {
        "token": "123|abcdefghijklmnop..."
    }
}

# Use token for protected routes
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer 123|abcdefghijklmnop..."
```

### Token Storage:
- Mobile: SharedPreferences (Flutter)
- Web: localStorage
- Auto-removed on logout

---

## 📱 Mobile Integration

### Flutter App:
```dart
// Upload scan
await apiService.uploadScan(
    imageFile: imageFile,
    detectedItems: { 'items': [...] }
);

// Get scans
final scans = await apiService.getUserScans();

// Redeem reward
await apiService.redeemReward(rewardId);
```

See **[FLUTTER_IMPLEMENTATION.md](FLUTTER_IMPLEMENTATION.md)** for complete guide.

---

## ⚙️ Configuration

### Environment Variables (.env):
```
APP_NAME=EcoRewards
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

MAIL_FROM_ADDRESS=admin@ecorewards.local
MAIL_FROM_NAME=EcoRewards

SANCTUM_STATELESS_AUTHENTICATION=true
```

### Tailwind CSS Configuration:
```javascript
// tailwind.config.js
export default {
  content: [
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.vue",
  ],
  theme: { extend: {} },
  plugins: [],
}
```

---

## 🚀 Deployment

### Production Checklist:
```
☐ Set APP_DEBUG=false in .env
☐ Run: php artisan config:cache
☐ Run: php artisan route:cache
☐ Set DATABASE_URL for production DB
☐ Configure MAIL settings
☐ Set CORS allowed origins
☐ Enable HTTPS
☐ Setup storage symlink
☐ Configure CI/CD pipeline
```

### Deployment Command:
```bash
composer install --no-dev
npm run build
php artisan migrate --force
php artisan storage:link
php artisan cache:clear
```

---

## 🐛 Troubleshooting

**Migration Error:**
```bash
php artisan migrate:reset
php artisan migrate
```

**Cache Issue:**
```bash
php artisan cache:clear
php artisan config:clear
```

**File Upload Issue:**
```bash
php artisan storage:link
chmod -R 755 storage/
```

**Token Issue:**
```bash
# Clear all tokens
php artisan tinker
PersonalAccessToken::truncate()
```

---

## 📚 Documentation Files

| File | Deskripsi |
|------|-----------|
| [API_DOCUMENTATION.md](API_DOCUMENTATION.md) | Complete API reference |
| [SCAN_API_GUIDE.md](SCAN_API_GUIDE.md) | Scan endpoint detail |
| [FLUTTER_IMPLEMENTATION.md](FLUTTER_IMPLEMENTATION.md) | Flutter code examples |
| [SCAN_API_SUMMARY.md](SCAN_API_SUMMARY.md) | Quick summary |
| [SETUP_SUMMARY.md](SETUP_SUMMARY.md) | Initial setup notes |
| [EcoRewards_API_Collection.json](EcoRewards_API_Collection.json) | Postman collection |

---

## 📞 Support & Issues

### Common Issues & Solutions:

1. **"Token not defined"**
   - Make sure to login first via `/api/login`
   - Check token format: `Bearer YOUR_TOKEN`

2. **"File not found"**
   - Run `php artisan storage:link`
   - Check file permissions

3. **"CORS error"**
   - For mobile, use PC IP: `http://192.168.x.x:8000`
   - Not `localhost` (emulator specific)

4. **"Database locked"**
   - Clear cache: `php artisan cache:clear`
   - Restart server

---

## 🎯 Future Enhancements

- [ ] Real-time notification (WebSocket)
- [ ] Advanced AI model integration
- [ ] Bulk file upload
- [ ] Analytics dashboard
- [ ] SMS verification
- [ ] Payment gateway integration
- [ ] Mobile app (APK/IPA)

---

## 📄 License

© 2026 EcoRewards - All Rights Reserved

---

## 👥 Contributors

- Development Team
- AI/ML Integration Team
- Mobile Development Team

---

## 📅 Last Updated

January 4, 2026

---

**Ready for production! 🚀**
