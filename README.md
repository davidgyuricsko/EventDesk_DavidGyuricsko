# EventDesk – Event Management System

Full-stack event management system built with **Laravel (backend)** and **Vue.js (frontend)**.

## Features

- User authentication (Laravel Sanctum)
- Secure REST API
- Create events
- List events
- Update event descriptions
- Delete events
- Role-based access (user / helpdesk agent)
- Helpdesk chat system (in progress)

## Tech Stack

Backend:
- Laravel
- PHP
- Sanctum Authentication
- SQLite / MySQL

Frontend:
- Vue.js (planned)

## API Endpoints

Authentication:
POST /api/login  
POST /api/logout  
GET /api/me  

Events:
GET /api/events  
POST /api/events  
PUT /api/events/{id}  
DELETE /api/events/{id}

## Author

David Gyuricsko
