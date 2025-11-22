# Q-Lite Pro - Project Restructuring Plan

## Current Structure Issues:
1. ❌ PHP files scattered in root directory
2. ❌ No clear separation between public and application files
3. ❌ Mixed concerns (views, controllers, logic in same files)
4. ❌ No proper routing system
5. ❌ Direct file access (security risk)
6. ❌ No environment configuration
7. ❌ No autoloading

## New Professional Structure:

```
Q-Lite/
├── app/                          # Application logic
│   ├── Controllers/              # All controllers
│   │   ├── AuthController.php
│   │   ├── QueueController.php
│   │   ├── AdminController.php
│   │   ├── SettingsController.php
│   │   ├── FeedbackController.php
│   │   ├── VirtualQueueController.php
│   │   └── PerformanceController.php
│   │
│   ├── Models/                   # Database models (NEW)
│   │   ├── User.php
│   │   ├── Queue.php
│   │   ├── Counter.php
│   │   └── Priority.php
│   │
│   ├── Middleware/               # Middleware (NEW)
│   │   ├── AuthMiddleware.php
│   │   └── RoleMiddleware.php
│   │
│   └── Services/                 # Business logic services (NEW)
│       ├── NotificationService.php
│       └── QRCodeService.php
│
├── config/                       # Configuration
│   ├── database.php
│   ├── app.php                   # App settings (NEW)
│   └── routes.php                # Route definitions (NEW)
│
├── public/                       # Public accessible files ONLY
│   ├── index.php                 # Entry point
│   ├── css/
│   ├── js/
│   └── uploads/                  # QR codes, etc
│
├── resources/                    # Resources (NEW)
│   └── views/                    # All view files
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── dashboard/
│       │   ├── admin.php
│       │   └── operator.php
│       ├── kiosk/
│       │   └── index.php
│       ├── customer/
│       │   ├── portal.php
│       │   └── virtual-ticket.php
│       ├── partials/
│       │   ├── header.php
│       │   ├── sidebar.php
│       │   └── footer.php
│       └── layouts/
│           ├── app.php           # Main layout
│           └── guest.php         # Guest layout
│
├── routes/                       # Route files (NEW)
│   ├── web.php                   # Web routes
│   └── api.php                   # API routes
│
├── database/                     # Database files
│   ├── migrations/               # Migration files
│   │   ├── 001_initial_schema.sql
│   │   ├── 002_feedback.sql
│   │   └── 003_virtual_queue.sql
│   └── seeds/                    # Seed data
│       └── default_data.sql
│
├── storage/                      # Storage (NEW)
│   ├── logs/                     # Application logs
│   ├── cache/                    # Cache files
│   └── sessions/                 # Session files
│
├── vendor/                       # Composer dependencies (future)
│
├── .env                          # Environment variables (NEW)
├── .env.example                  # Example env file
├── .gitignore
├── composer.json                 # Composer config (future)
├── README.md
└── bootstrap.php                 # Bootstrap file (NEW)
```

## Key Improvements:

### 1. **Single Entry Point**
- All requests go through `public/index.php`
- Proper routing system
- Better security (app files not directly accessible)

### 2. **MVC Pattern**
- Models for database interaction
- Controllers for business logic
- Views for presentation

### 3. **Autoloading**
- PSR-4 autoloading
- No more `require_once` everywhere

### 4. **Environment Configuration**
- `.env` file for sensitive data
- Different configs for dev/production

### 5. **Better Organization**
- Clear separation of concerns
- Easy to find files
- Scalable structure

### 6. **Security**
- App files outside public directory
- CSRF protection
- Input validation layer

### 7. **Modern PHP Practices**
- Namespaces
- Dependency injection
- Service container (optional)

## Migration Steps:

1. Create new directory structure
2. Move controllers to `app/Controllers/`
3. Move views to `resources/views/`
4. Create routing system
5. Implement autoloading
6. Update all file paths
7. Add environment configuration
8. Test all features

## Estimated Time: 2-3 hours
