# AgriTrek REST API Documentation

## Authentication
All API requests (except `/api/login`) require a Bearer token in the `Authorization` header.

```http
Authorization: Bearer <your-token>
Accept: application/json
```

---

## 1. Auth Endpoints

### Login
`POST /api/login`

**Request Body:**
```json
{
  "email": "admin@agritrek.com",
  "password": "password"
}
```

**Response:**
```json
{
  "status": true,
  "message": "Login successful",
  "data": {
    "token": "1|abc123def456...",
    "user": {
      "id": 1,
      "name": "Admin User",
      "role": "admin"
    }
  }
}
```

### Logout
`POST /api/logout`

**Response:**
```json
{
  "status": true,
  "message": "Logged out successfully",
  "data": []
}
```

---

## 2. Farmers Endpoints

### List Farmers
`GET /api/farmers?page=1`

### Single Farmer
`GET /api/farmers/{id}`

### Create Farmer
`POST /api/farmers`

**Request Body:**
```json
{
  "name": "John Doe",
  "phone": "9876543210",
  "address": "Village XYZ",
  "state": "State",
  "district": "District",
  "pincode": "123456"
}
```

### Update Farmer
`PUT /api/farmers/{id}`

### Delete Farmer
`DELETE /api/farmers/{id}`

---

## 3. Lands Endpoints

### List Lands
`GET /api/lands`

### Single Land
`GET /api/lands/{id}`

### Create Land
`POST /api/lands`

**Request Body:**
```json
{
  "farmer_id": 1,
  "survey_number": "SV-123",
  "area": 5.5,
  "land_type": "Irrigated",
  "soil_type": "Black",
  "latitude": 12.345,
  "longitude": 67.890
}
```

### Update Land
`PUT /api/lands/{id}`

### Delete Land
`DELETE /api/lands/{id}`

---

## 4. Schemes Endpoints

### List Schemes
`GET /api/schemes`

### Single Scheme
`GET /api/schemes/{id}`

### Enroll Farmer in Scheme
`POST /api/schemes/{id}/enroll`

**Request Body:**
```json
{
  "farmer_id": 1
}
```

### Update Enrollment Status
`PUT /api/schemes/{scheme_id}/status`

**Request Body:**
```json
{
  "farmer_id": 1,
  "status": "Approved"
}
```

---

## 5. Map & Trajectory

### Get Lands for Map
`GET /api/map/lands`

### Get Clusters
`GET /api/map/clusters`

---

## 6. Dashboard

### Stats
`GET /api/dashboard/stats`

**Response:**
```json
{
  "status": true,
  "message": "Dashboard stats retrieved",
  "data": {
    "totalFarmers": 150,
    "totalLandArea": 500.5,
    "totalSchemes": 10,
    "activeBeneficiaries": 85
  }
}
```
