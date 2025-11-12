# Laravel Developer Task - Event, Listener, and Relationships

## Overview
This project demonstrates user registration, Laravel events, queued listeners, and Eloquent relationships.

### Features
- User registration API
- Event `UserCreated` triggered on new user creation
- Listener `SendWelcomeEmail` sends a welcome email
- One-to-One: User → Profile
- One-to-Many: User → Addresses
- BelongsTo: Address → User
- API endpoint to fetch a user with profile and addresses

### API Routes
| Method | Endpoint | Description |
|--------|-----------|-------------|
| POST | /api/register | Register a new user |
| GET | /api/users | Get all users with their profiles and addresses. If you provide a user ID as /api/users/{id}, it returns data for that specific user. |
| GET | /api/user/{id} | Get a single user with their profile and addresses |

### Queue
- If `.env` file has `QUEUE_CONNECTION=database`, the listener will run through the queue.
- Command to process the queue: `php artisan queue:work`
- If .env has QUEUE_CONNECTION=sync, the listener executes immediately without starting the queue worker.

### How to Test
1. Run inside this project terminal this command - `composer install`
2. Update your `.env` file with the correct database details:  
   - `DB_DATABASE=your_database_name`  
   - `DB_USERNAME=your_database_username` (default: `root`)  
   - `DB_PASSWORD=your_database_password` (default: empty)
3. Run migrations: `php artisan migrate`
4. Start queue worker: `php artisan queue:work` (if queue connection: database)
5. Test registration via Postman using: POST http://127.0.0.1:8000/api/register
6. Check job table or mail log for welcome message.


### Developer
**Prakash Singh**
