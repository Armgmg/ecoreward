# 📱 EcoRewards API Documentation

## Base URL
```
http://localhost:8000/api
```

---

## 🔐 Authentication

### 1. Register User
**Endpoint:** `POST /register`

**No Authentication Required**

**Request Body:**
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
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "token": "123|abcdefghijklmnopqrstuvwxyz..."
    }
}
```

---

### 2. Login User
**Endpoint:** `POST /login`

**No Authentication Required**

**Request Body:**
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
        "token": "123|abcdefghijklmnopqrstuvwxyz...",
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user",
            "poin": 250
        }
    }
}
```

---

### 3. Get Current User
**Endpoint:** `GET /me`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "user",
        "poin": 250
    }
}
```

---

### 4. Logout
**Endpoint:** `POST /logout`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
```

**Response (200):**
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

---

## 📸 Scan Sampah (Waste Scan)

### 5. Upload Scan Sampah
**Endpoint:** `POST /scan`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
Content-Type: multipart/form-data
```

**Request Parameters:**
- `image` (required, file): Gambar sampah (max 5MB, format: jpg, jpeg, png, gif, webp)
- `ai_result` (optional, JSON string): Hasil analisis AI
- `detected_items` (optional, JSON string): Item yang terdeteksi

**Example with cURL:**
```bash
curl -X POST http://localhost:8000/api/scan \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@/path/to/image.jpg" \
  -F "detected_items={\"items\":[{\"type\":\"plastic\",\"weight\":0.5}]}"
```

**Example with JavaScript Fetch:**
```javascript
const formData = new FormData();
formData.append('image', imageFile); // File object from input
formData.append('detected_items', JSON.stringify({
    items: [
        { type: 'plastic', weight: 0.5 },
        { type: 'paper', weight: 1.2 }
    ]
}));

fetch('/api/scan', {
    method: 'POST',
    headers: {
        'Authorization': `Bearer ${token}`
    },
    body: formData
})
.then(res => res.json())
.then(data => console.log(data));
```

**Response (201):**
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

**Status Code: 422 (Validation Error):**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "image": [
            "The image field is required."
        ]
    }
}
```

---

### 6. Get Scan Status
**Endpoint:** `GET /scan/{scan_id}`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 15,
        "status": "approved",
        "total_weight": 3.5,
        "poin_earned": 350,
        "admin_notes": "Scan bagus, diterima dengan nilai tinggi"
    }
}
```

---

## 💰 Points System

### 7. Get User Points
**Endpoint:** `GET /points`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "total_poin": 1250,
        "breakdown": {
            "from_scans": 1000,
            "from_transactions": 250
        }
    }
}
```

---

## 📋 History

### 8. Get Transaction & Scan History
**Endpoint:** `GET /history`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "scans": [
            {
                "id": 15,
                "image_path": "storage/scans/abc123.jpg",
                "detected_items": {
                    "items": [
                        { "type": "plastic", "weight": 2.0 }
                    ]
                },
                "status": "approved",
                "poin_earned": 200,
                "created_at": "2026-01-04T10:30:00Z"
            }
        ],
        "transactions": [
            {
                "id": 8,
                "jenis_sampah": "Plastik Botol",
                "berat": 2.5,
                "poin": 250,
                "status": "approved",
                "created_at": "2026-01-03T15:45:00Z"
            }
        ]
    }
}
```

---

## 🎁 Rewards

### 9. Get Available Rewards
**Endpoint:** `GET /rewards`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
```

**Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Voucher Belanja Rp 50.000",
            "description": "Voucher belanja online senilai Rp 50.000",
            "poin_required": 500,
            "image": "storage/rewards/voucher1.jpg",
            "stock": 100
        },
        {
            "id": 2,
            "name": "Tas Ramah Lingkungan",
            "description": "Tas eksklusif dari bahan daur ulang",
            "poin_required": 1000,
            "image": "storage/rewards/tas1.jpg",
            "stock": 25
        }
    ]
}
```

---

### 10. Redeem Reward
**Endpoint:** `POST /redeem`

**Authentication:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Request Body:**
```json
{
    "reward_id": 1
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Reward berhasil ditukar",
    "data": {
        "reward_name": "Voucher Belanja Rp 50.000",
        "poin_used": 500,
        "remaining_poin": 750
    }
}
```

**Response (400 - Insufficient Points):**
```json
{
    "success": false,
    "message": "Poin tidak cukup untuk menukar reward ini",
    "data": {
        "poin_required": 500,
        "poin_current": 300
    }
}
```

---

## 📊 Complete Workflow Example

### User Journey:

**1. Register:**
```bash
POST /api/register
{
    "name": "Budi",
    "email": "budi@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```
→ Get token

**2. Upload Scan:**
```bash
POST /api/scan
Authorization: Bearer <token>
Body: FormData with image + detected_items
```
→ Scan created with status "pending"

**3. Admin approves the scan** (from web dashboard)
→ User poin automatically increased

**4. Check User Points:**
```bash
GET /api/points
Authorization: Bearer <token>
```
→ See updated poin total

**5. Check History:**
```bash
GET /api/history
Authorization: Bearer <token>
```
→ See all scans and transactions

**6. Redeem Reward:**
```bash
POST /api/redeem
Authorization: Bearer <token>
{
    "reward_id": 1
}
```
→ Reward redeemed, poin deducted

---

## ⚠️ Error Handling

### Common Error Codes:

**401 Unauthorized:**
```json
{
    "message": "Unauthenticated"
}
```

**403 Forbidden:**
```json
{
    "error": "Unauthorized"
}
```

**404 Not Found:**
```json
{
    "message": "Model not found"
}
```

**422 Unprocessable Entity (Validation):**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "field_name": ["Error message"]
    }
}
```

---

## 🔄 Token Management

- Token is provided after **login** or **register**
- Include token in `Authorization: Bearer <token>` header for protected routes
- Token is stored in `personal_access_tokens` table
- Call `/api/logout` to invalidate token

---

## 📝 Notes

- All timestamps are in ISO 8601 format (UTC)
- Image files must be max 5MB
- Supported image formats: jpg, jpeg, png, gif, webp
- JSON fields should be sent as stringified JSON in FormData

---

## 🧪 Testing with Postman/Thunder Client

**Headers to add:**
```
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json
```

**For file upload (multipart):**
```
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: multipart/form-data
```

---

Last Updated: January 4, 2026
