# Laravel GIS API (Activity 22)

## Description

This project is a Laravel API connected to a MySQL database. It implements:

* User Registration
* Login and Logout
* CRUD operations for GIS (Location, Latitude, Longitude)

---

## Requirements

* XAMPP (Apache & MySQL)
* PHP
* Composer
* Postman

---

## Setup Instructions

### 1. Download the project

Download or clone this repository.

```bash
git clone https://github.com/HexAllain-Guirigay-NMSC/Act22.git
```

---

### 2. Navigate to the project folder

```bash
cd Laravel
```

---

### 3. Install dependencies

```bash
composer install
```

---

### 4. Create `.env` file

Create a file named `.env` in the root directory and paste the following:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gis_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### 5. Import database

1. Open phpMyAdmin (XAMPP)
2. Create a database named:

```bash
gis_db
```

3. Import the file:

```bash
gis_db.sql
```

---

### 6. Run the Laravel server

```bash
php artisan serve
```

Open in browser:

```bash
http://localhost:8000
```

---

## API Endpoints

POST   /api/register
POST   /api/login
POST   /api/logout

POST   /api/locations
GET    /api/locations
GET    /api/locations/{id}
PUT    /api/locations
DELETE /api/locations

---

## Postman Testing Guide

### 1. Register

POST
http://localhost:8000/api/register

Body (JSON):

```json
{
  "username": "gisuser1",
  "password": "123456",
  "fullname": "GIS User One"
}
```

---

### 2. Login

POST
http://localhost:8000/api/login

Body (JSON):

```json
{
  "username": "gisuser1",
  "password": "123456"
}
```

Response:

```json
{
  "token": "YOUR_TOKEN"
}
```

Copy the token.

---

### 3. Create Location

POST
http://localhost:8000/api/locations

Headers:

```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

Body:

```json
{
  "location": "Ozamis City",
  "latitude": 8.1481,
  "longitude": 123.8405
}
```

---

### 4. Get All Locations

GET
http://localhost:8000/api/locations

Headers:

```
Authorization: Bearer YOUR_TOKEN
```

---

### 5. Get Location by ID

GET
http://localhost:8000/api/locations/1

Headers:

```
Authorization: Bearer YOUR_TOKEN
```

---

### 6. Update Location

PUT
http://localhost:8000/api/locations

Headers:

```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

Body:

```json
{
  "location_id": 1,
  "location": "Tangub City",
  "latitude": 8.0611,
  "longitude": 123.7477
}
```

---

### 7. Delete Location

DELETE
http://localhost:8000/api/locations

Headers:

```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

Body:

```json
{
  "location_id": 1
}
```

---

### 8. Logout

POST
http://localhost:8000/api/logout

Headers:

```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

Body:

```json
{
  "token": "YOUR_TOKEN"
}
```

---

## Notes

* Do not include `.env` in the repository.
* Always run `composer install` before running the project.
* Make sure MySQL is running in XAMPP.
* Use Postman for testing all endpoints.
