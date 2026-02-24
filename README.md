## Note
Run `php artisan serve --port=8001`

## Project Overview
This repository contains solutions for two tasks:
1. Multi Login System (Ecommerce + Foodpanda)


## Task 1: Multi-Login System
### Features
- Separate Laravel applications for Ecommerce and Foodpanda
- Single sign-on across both applications
- Token-based authentication using Laravel Sanctum

### How it Works
1. User logs into Ecommerce app
2. System generates authentication token
3. Token is shared via session
4. Foodpanda verifies token via API call
5. User automatically logged into Foodpanda

### Setup Instructions
1. Clone both repositories
2. Run `composer install` in each
3. Configure database in `.env`
4. Run `php artisan migrate:fresh --seed`
5. Run `php artisan serve --port=8001`

## Credentials
- Email: info@zavisoft.com
- Password: zavisoft

## Live Demo Links
- Task 1 (Ecommerce + Foodpanda): [https://www.youtube.com/watch?v=Y7Y_FwhcpdE]

