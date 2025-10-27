**Tourism Experience API**

A clean, modular REST API for managing tourism experiences and bookings — built with Symfony 7 and API Platform.
This project follows a Domain-Driven Design (DDD) architecture and integrates validation, analytics, and automatic user assignment for experiences.

Overview

**Core Features**

**Experience Management**

- CRUD endpoints via API Platform

- Automatic host assignment (logged-in user is saved as host)

- Field validation for price, rating, location, max participants, etc.

- Filters: search by title, type, duration, and price range

**Bookings**

- Booking creation with validation (e.g. number of participants)

- Linked with both User and Experience

**Analytics**

- Real-time and cached insights:

  - User activity (active users, bookings, group size)
  
  - Revenue summary (total, average price, total bookings)
  
  - Popular experience types
  
  - Top hosts and most-booked experiences
  
**Authentication & Security**

- JWT authentication via LexikJWTAuthenticationBundle
  
- Access control using Symfony voters
  
- Fixtures
  - Preloaded demo data for users, experiences, and bookings

**Architecture**

Follows a DDD + Hexagonal pattern for clarity and separation of concerns.

**Installation**

_1. Clone the repository_

git clone https://github.com/yourusername/tourism-exp-api.git

cd tourism-exp-api

_2. Install dependencies_
composer install

_3. Configure environment_

Copy .env and adjust database credentials:

cp .env .env.local

_4. Run migrations_

php bin/console doctrine:database:create

php bin/console doctrine:migrations:migrate

_5. Load fixtures (optional)_
php bin/console doctrine:fixtures:load

_6. Generate JWT keys_
php bin/console lexik:jwt:generate-keypair
