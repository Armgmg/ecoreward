# 📱 Flutter API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication
Semua endpoint (kecuali login & register) memerlukan header:
```
Authorization: Bearer {access_token}
```

---

## 🔓 Public Endpoints

### 1. POST /register
**Daftar akun baru**

**Request:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "poin": 0,
      "created_at": "2025-01-04T10:00:00Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer"
  }
}
```

---

### 2. POST /login
**Login user**

**Request:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "poin": 150,
      "created_at": "2025-01-04T10:00:00Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer"
  }
}
```

---

## 🔐 Protected Endpoints (Memerlukan Authentication)

### 3. POST /scan
**Simpan hasil scan sampah**

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "jenis_sampah": "Plastik",
  "berat": 2.5,
  "reward": "optional"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Scan berhasil disimpan",
  "data": {
    "transaction": {
      "id": 1,
      "user_id": 1,
      "tipe_transaksi": "setor",
      "jenis_sampah": "Plastik",
      "berat": 2.5,
      "poin": 25,
      "status": "completed",
      "created_at": "2025-01-04T10:30:00Z"
    },
    "total_poin": 175
  }
}
```

**Catatan:** Kalkulasi poin = berat / 0.1 (contoh: 2.5 kg = 25 poin)

---

### 4. GET /points
**Melihat total poin dan statistik**

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_poin": 175,
    "total_scan": 5,
    "total_berat": 12.3,
    "total_redeem": 1
  }
}
```

---

### 5. GET /history
**Riwayat scan (setor sampah)**

**Headers:**
```
Authorization: Bearer {access_token}
```

**Query Parameters:**
- `page` (optional): halaman, default = 1

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 5,
        "user_id": 1,
        "tipe_transaksi": "setor",
        "jenis_sampah": "Kertas",
        "berat": 1.2,
        "poin": 12,
        "status": "completed",
        "created_at": "2025-01-04T10:30:00Z"
      },
      {
        "id": 4,
        "user_id": 1,
        "tipe_transaksi": "setor",
        "jenis_sampah": "Plastik",
        "berat": 2.5,
        "poin": 25,
        "status": "completed",
        "created_at": "2025-01-04T09:15:00Z"
      }
    ],
    "first_page_url": "http://localhost:8000/api/history?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/history?page=1",
    "next_page_url": null,
    "path": "http://localhost:8000/api/history",
    "per_page": 20,
    "prev_page_url": null,
    "to": 2,
    "total": 2
  }
}
```

---

### 6. GET /rewards
**Daftar reward yang tersedia**

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Voucher Belanja Rp 50.000",
      "description": "Voucher belanja untuk membeli produk ramah lingkungan",
      "poin_required": 100,
      "image": "voucher-50k.jpg",
      "status": true,
      "created_at": "2025-01-04T10:00:00Z"
    },
    {
      "id": 2,
      "name": "Voucher Belanja Rp 100.000",
      "description": "Voucher belanja dengan nilai lebih besar",
      "poin_required": 200,
      "image": "voucher-100k.jpg",
      "status": true,
      "created_at": "2025-01-04T10:00:00Z"
    },
    {
      "id": 3,
      "name": "Tas Eco-Friendly",
      "description": "Tas belanja ramah lingkungan terbuat dari bahan daur ulang",
      "poin_required": 150,
      "image": "tas-eco.jpg",
      "status": true,
      "created_at": "2025-01-04T10:00:00Z"
    }
  ]
}
```

---

### 7. POST /redeem
**Tukar reward dengan poin**

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "reward_id": 1
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Reward berhasil ditukar",
  "data": {
    "transaction": {
      "id": 6,
      "user_id": 1,
      "tipe_transaksi": "tukar",
      "jenis_sampah": "Voucher Belanja Rp 50.000",
      "berat": 0,
      "poin": -100,
      "status": "completed",
      "created_at": "2025-01-04T10:45:00Z"
    },
    "reward": {
      "id": 1,
      "name": "Voucher Belanja Rp 50.000",
      "description": "Voucher belanja untuk membeli produk ramah lingkungan",
      "poin_required": 100,
      "image": "voucher-50k.jpg",
      "status": true
    },
    "remaining_poin": 75
  }
}
```

**Response Error (400):**
```json
{
  "success": false,
  "message": "Poin tidak cukup untuk menukar reward ini",
  "data": {
    "current_poin": 50,
    "required_poin": 100
  }
}
```

---

## 🚀 Setup & Migration

Sebelum menggunakan API, jalankan perintah berikut:

```bash
# Jalankan migration
php artisan migrate

# Jalankan seeder untuk data reward awal
php artisan db:seed --class=RewardSeeder

# (Optional) Jalankan semua seeder
php artisan db:seed
```

---

## 📊 Database Schema

### Users Table
```
id | name | email | password | poin | role | created_at | updated_at
```

### Transactions Table
```
id | user_id | tipe_transaksi | jenis_sampah | berat | reward | poin | status | created_at | updated_at
```

### Rewards Table
```
id | name | description | poin_required | image | status | created_at | updated_at
```

---

## 💡 Tips untuk Flutter Developer

1. **Simpan Token:** Simpan `access_token` di local storage setelah login
2. **Refresh Token:** Di request berikutnya, gunakan token tersebut di header Authorization
3. **Error Handling:** Jika response status 401, redirect ke login
4. **Poin Realtime:** Tampilkan total poin dari endpoint `/points`
5. **Pagination:** Endpoint `/history` mendukung pagination, gunakan `?page=1`

---

## 🔗 Contoh Request dengan Flutter

```dart
// Login Example
final response = await http.post(
  Uri.parse('http://localhost:8000/api/login'),
  headers: {'Content-Type': 'application/json'},
  body: jsonEncode({
    'email': 'john@example.com',
    'password': 'password123'
  }),
);

String token = jsonDecode(response.body)['data']['access_token'];

// Scan dengan Token
final scanResponse = await http.post(
  Uri.parse('http://localhost:8000/api/scan'),
  headers: {
    'Content-Type': 'application/json',
    'Authorization': 'Bearer $token',
  },
  body: jsonEncode({
    'jenis_sampah': 'Plastik',
    'berat': 2.5,
  }),
);
```

---

## 📝 Catatan

- Semua request harus dalam format JSON
- Gunakan HTTPS di production
- Implementasikan rate limiting
- Validate input di client dan server
- Log semua aktivitas untuk monitoring

