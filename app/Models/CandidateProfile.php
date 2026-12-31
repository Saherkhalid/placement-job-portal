# Placement Job Portal API Documentation

## API Version
Version 1

## Base URL
http://127.0.0.1:8001/api/v1

## Authentication
Laravel Sanctum Bearer Token Authentication.

## 1. Authentication Endpoints

POST /auth/login
POST /auth/logout

## 2. Opportunities Endpoints

GET /opportunities
POST /opportunities
GET /opportunities/{opportunity}
PUT /opportunities/{opportunity}
PATCH /opportunities/{opportunity}
DELETE /opportunities/{opportunity}

## 3. Candidate Profile Endpoints

GET /candidate/profile
PUT /candidate/profile

## 4. Applications Endpoints

POST /opportunities/{id}/apply
GET /applications

## HTTP Status Codes

200 - Successful request
201 - Resource created
401 - Unauthorized
403 - Forbidden
404 - Resource not found
409 - Duplicate application or conflict
422 - Validation error

## Security

Protected endpoints require a valid
Laravel Sanctum Bearer Token.

Passwords and private user fields
are excluded from API responses.

## Response Format

All API responses use JSON.
Laravel API Resources structure the
returned resource data.