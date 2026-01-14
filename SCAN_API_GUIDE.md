# 📱 EcoRewards - Sistem Scan Sampah API

## Ringkasan

API scan sampah EcoRewards memungkinkan user untuk:
1. ✅ Mengunggah foto sampah
2. ✅ Mendeteksi jenis sampah dengan AI
3. ✅ Menunggu konfirmasi dari admin
4. ✅ Menerima poin setelah disetujui
5. ✅ Melihat riwayat scan

---

## 🔗 Endpoint Scan

### 1. **POST** `/api/scan` - Upload Sampah

Mengunggah foto sampah untuk dianalisis.

**Headers:**
```
Authorization: Bearer <token>
Content-Type: multipart/form-data
```

**Parameters:**
| Parameter | Type | Required | Deskripsi |
|-----------|------|----------|-----------|
| image | file | ✅ | Foto sampah (max 5MB: jpg, jpeg, png, gif, webp) |
| detected_items | JSON | ❌ | Hasil deteksi AI (JSON string) |
| ai_result | JSON | ❌ | Hasil analisis AI (JSON string) |

**Request Example:**
```bash
curl -X POST http://localhost:8000/api/scan \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@image.jpg" \
  -F "detected_items={\"items\":[{\"type\":\"plastik\",\"weight\":0.5}]}"
```

**Response Success (201):**
```json
{
    "success": true,
    "message": "Scan berhasil diupload. Menunggu konfirmasi admin.",
    "data": {
        "id": 15,
        "status": "pending"
    }
}
```

**Response Error (422):**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "image": ["The image field is required."]
    }
}
```

---

### 2. **GET** `/api/scans` - Daftar Scan User

Melihat semua scan yang sudah di-upload.

**Headers:**
```
Authorization: Bearer <token>
```

**Response Success (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": 15,
            "image_path": "http://localhost:8000/storage/scans/abc123.jpg",
            "status": "approved",
            "total_weight": 2.5,
            "poin_earned": 250,
            "detected_items": {
                "items": [
                    {
                        "type": "plastik",
                        "weight": 1.5
                    },
                    {
                        "type": "kertas",
                        "weight": 1.0
                    }
                ]
            },
            "admin_notes": "Bagus! Deteksi akurat.",
            "created_at": "2026-01-04T10:30:00Z"
        },
        {
            "id": 14,
            "image_path": "http://localhost:8000/storage/scans/def456.jpg",
            "status": "pending",
            "total_weight": null,
            "poin_earned": null,
            "detected_items": [...],
            "admin_notes": null,
            "created_at": "2026-01-03T15:45:00Z"
        }
    ]
}
```

---

### 3. **GET** `/api/scan/{scan_id}` - Detail Scan

Melihat detail scan tertentu.

**Headers:**
```
Authorization: Bearer <token>
```

**URL Parameters:**
| Parameter | Type | Deskripsi |
|-----------|------|-----------|
| scan_id | integer | ID scan |

**Response Success (200):**
```json
{
    "success": true,
    "data": {
        "id": 15,
        "image_path": "http://localhost:8000/storage/scans/abc123.jpg",
        "status": "approved",
        "total_weight": 2.5,
        "poin_earned": 250,
        "detected_items": {
            "items": [
                { "type": "plastik", "weight": 1.5 },
                { "type": "kertas", "weight": 1.0 }
            ]
        },
        "admin_notes": "Bagus! Deteksi akurat.",
        "created_at": "2026-01-04T10:30:00Z",
        "confirmed_at": "2026-01-04T11:00:00Z"
    }
}
```

**Response Error (403):**
```json
{
    "error": "Unauthorized"
}
```

---

## 📊 Status Scan

Status scan dapat berupa:

| Status | Deskripsi | Poin | Aksi User |
|--------|-----------|------|-----------|
| `pending` | Menunggu konfirmasi admin | ❌ | Tunggu review |
| `approved` | Disetujui admin | ✅ Ditambahkan | Lihat poin |
| `rejected` | Ditolak admin | ❌ | Ulangi scan |

---

## 🔄 Alur Lengkap

```
1. User upload foto
   POST /api/scan (image + detected_items)
   ↓
   Status: PENDING
   
2. Admin review di web dashboard
   Admin melihat scan di: /admin/scans
   ↓
   
3. Admin approve/reject
   - Approve → Update status + berikan poin
   - Reject → Update status + admin notes
   ↓
   
4. User check status
   GET /api/scan/{id}
   Status: APPROVED atau REJECTED
   Jika approved: poin_earned sudah ditambah ke akun user
   ↓
   
5. User lihat poin
   GET /api/points
   total_poin sudah bertambah
```

---

## 💡 Contoh Implementasi JavaScript

```javascript
// 1. Register/Login dulu untuk dapat token
const loginRes = await fetch('/api/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        email: 'user@example.com',
        password: 'password123'
    })
});
const loginData = await loginRes.json();
const token = loginData.data.token;

// 2. Upload scan
const formData = new FormData();
const fileInput = document.querySelector('input[type="file"]');
formData.append('image', fileInput.files[0]);
formData.append('detected_items', JSON.stringify({
    items: [
        { type: 'plastik', weight: 0.5 }
    ]
}));

const uploadRes = await fetch('/api/scan', {
    method: 'POST',
    headers: {
        'Authorization': `Bearer ${token}`
    },
    body: formData
});
const uploadData = await uploadRes.json();
console.log('Scan uploaded:', uploadData.data.id);

// 3. Check scan status
const statusRes = await fetch(`/api/scan/${uploadData.data.id}`, {
    headers: {
        'Authorization': `Bearer ${token}`
    }
});
const statusData = await statusRes.json();
console.log('Status:', statusData.data.status);
console.log('Poin earned:', statusData.data.poin_earned);

// 4. Get all user scans
const scansRes = await fetch('/api/scans', {
    headers: {
        'Authorization': `Bearer ${token}`
    }
});
const scansData = await scansRes.json();
console.log('Total scans:', scansData.data.length);
```

---

## 🛡️ Error Handling

**Jika upload gagal:**
```javascript
if (!uploadRes.ok) {
    const error = await uploadRes.json();
    console.error('Upload failed:', error.errors);
    // Tampilkan error ke user
}
```

**Jika token expired:**
```
Response: 401 Unauthorized
Action: Redirect ke login page
```

**Jika file terlalu besar:**
```
Response: 422
Error: "The image field must not be greater than 5120 kilobytes"
```

---

## 📝 Database Schema

**Tabel: scans**
```sql
CREATE TABLE scans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    image_path VARCHAR(255),
    detected_items JSON,
    ai_result JSON,
    total_weight DECIMAL(10,2),
    poin_earned INT,
    status VARCHAR(50) DEFAULT 'pending', -- pending, approved, rejected
    admin_notes TEXT,
    confirmed_by INT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (confirmed_by) REFERENCES users(id)
);
```

---

## ⚙️ Konfigurasi Storage

File scan disimpan di: `storage/app/public/scans/`

Akses file: `http://localhost:8000/storage/scans/{filename}`

Pastikan symbolic link sudah di-setup:
```bash
php artisan storage:link
```

---

## 🚀 Tips Optimasi

✅ **Compress image sebelum upload**
- Gunakan library seperti `image_picker` (Flutter) dengan `imageQuality: 85`
- Ukuran target: 500-800KB

✅ **Batch upload untuk multiple scans**
```javascript
const scans = [...];
for (const scan of scans) {
    await uploadScan(scan);
}
```

✅ **Cache detected items**
- Jangan request `/api/scans` terlalu sering
- Update setiap 30 detik untuk real-time status

---

## 📚 Referensi Lengkap

- API Documentation: [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- Flutter Implementation: [FLUTTER_IMPLEMENTATION.md](FLUTTER_IMPLEMENTATION.md)
- Postman Collection: [EcoRewards_API_Collection.json](EcoRewards_API_Collection.json)

---

## 📞 Support

Jika ada error:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify token masih valid: `GET /api/me`
3. Check image format & size
4. Test dengan Postman dulu sebelum implement di mobile

---

Last Updated: January 4, 2026
