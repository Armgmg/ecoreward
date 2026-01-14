# API Documentation - Scan AI Integration

## Upload Scan dengan AI Detection

### Endpoint
```
POST /api/scan
Content-Type: multipart/form-data
Authorization: Bearer {token}
```

### Request Parameters
- **image** (required, file): Image file sampah (max 5MB)
- **ai_result** (optional, JSON): Hasil dari AI model
- **detected_items** (optional, JSON): Daftar item yang terdeteksi

### Example Request (cURL)
```bash
curl -X POST http://localhost/api/scan \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@path/to/image.jpg" \
  -F 'ai_result={"model":"YOLOv8","version":"1.0"}' \
  -F 'detected_items=[
    {"name":"plastic_bottle","confidence":0.95},
    {"name":"aluminum_can","confidence":0.87}
  ]'
```

### Success Response (201)
```json
{
  "success": true,
  "message": "Scan berhasil diupload. Menunggu konfirmasi admin.",
  "data": {
    "id": 1,
    "status": "pending"
  }
}
```

### Error Response (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "image": ["The image field is required."]
  }
}
```

---

## Check Scan Status

### Endpoint
```
GET /api/scans/{scan_id}
Authorization: Bearer {token}
```

### Success Response (200)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "status": "approved|pending|rejected",
    "total_weight": 2.5,
    "poin_earned": 250,
    "admin_notes": "Good quality scan"
  }
}
```

---

## Admin API Endpoints

### List Pending Scans
```
GET /admin/scans
Content-Type: application/json
```

### Show Scan Detail
```
GET /admin/scans/{scan_id}
```

### Approve Scan
```
POST /admin/scans/{scan_id}/approve
Content-Type: application/json

{
  "weight": 2.5,
  "poin": 250,
  "notes": "Good quality"
}
```

### Reject Scan
```
POST /admin/scans/{scan_id}/reject
Content-Type: application/json

{
  "reason": "Image is blurry and cannot determine items clearly"
}
```

---

## Detected Items Format

```json
[
  {
    "name": "plastic_bottle",
    "confidence": 0.95,
    "bounding_box": {
      "x": 100,
      "y": 50,
      "width": 150,
      "height": 200
    }
  },
  {
    "name": "aluminum_can",
    "confidence": 0.87,
    "bounding_box": {
      "x": 300,
      "y": 100,
      "width": 100,
      "height": 150
    }
  }
]
```

---

## Workflow

1. **User Upload** → POST /api/scan dengan image + AI results
2. **Scan Created** → Status = "pending"
3. **Admin Review** → Admin melihat scan di /admin/scans
4. **Admin Approve/Reject** → POST /admin/scans/{id}/approve or /reject
5. **User Check Status** → GET /api/scans/{id}
6. **Poin Added** → Jika approved, poin langsung diberikan ke user

---

## Scan Status

- **pending**: Menunggu konfirmasi admin
- **approved**: Disetujui, poin sudah diberikan
- **rejected**: Ditolak, alasan ada di admin_notes
