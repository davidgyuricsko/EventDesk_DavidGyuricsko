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
=======
# UCC Event Manager and Helpdesk System

## Project Overview
This project is a web application built for the UCC project task.  
It allows authenticated users to manage events and contact support through an integrated helpdesk system.

The application uses a separate frontend and backend architecture:
- **Frontend:** Vue.js
- **Backend:** Laravel
- **Database:** MySQL

## Main Features
- Secure login system
- Password reset option
- Event creation
- Event listing
- Event update
- Event deletion
- Helpdesk chat
- Human support request
- Agent interface for viewing and responding to chats

## Event Structure
Each event contains:
- **Title** (mandatory)
- **Occurrence date and time** (mandatory)
- **Description** (optional)

## Technologies Used
- Vue.js
- Laravel
- PHP
- JavaScript
- MySQL
- Node.js
- npm
- Composer
- Git / GitHub

## How to Run the Project

### Backend
Open a terminal in the backend folder and run:

```bash
php artisan serve
```

### Frontend
Open a terminal in the frontend folder and run:

```bash
npm run dev
```

## Author
David Gyuricsko
