# 🎫 Q-Lite Pro - Modern Queue Management System

<div align="center">

![Q-Lite Pro](https://img.shields.io/badge/Q--Lite-Pro-blueviolet?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**A comprehensive, modern queue management system built with PHP and MySQL**

[Features](#-features) • [Installation](#-installation) • [Usage](#-usage) • [Documentation](#-documentation) • [Contributing](#-contributing)

</div>

---

## 📋 Table of Contents

- [About](#-about)
- [Features](#-features)
- [Screenshots](#-screenshots)
- [Tech Stack](#-tech-stack)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [API Documentation](#-api-documentation)
- [Project Structure](#-project-structure)
- [Contributing](#-contributing)
- [License](#-license)
- [Support](#-support)

---

## 🎯 About

**Q-Lite Pro** is a comprehensive queue management system designed for businesses that need to manage customer flow efficiently. Built with modern PHP practices and a beautiful, responsive UI, it provides real-time queue tracking, operator performance analytics, and virtual queue capabilities.

### Why Q-Lite Pro?

- ✅ **Real-time Updates** - Long polling for instant queue status updates
- ✅ **Virtual Queue** - Customers can get tickets remotely and arrive when ready
- ✅ **Performance Analytics** - Track operator efficiency with detailed metrics
- ✅ **Customer Feedback** - Built-in feedback system with NPS scoring
- ✅ **Modern UI** - Beautiful gradient design with smooth animations
- ✅ **Multi-role Support** - Admin and Operator dashboards
- ✅ **Text-to-Speech** - Voice announcements on display board
- ✅ **Mobile Friendly** - Responsive design works on all devices

---

## ✨ Features

### 🎫 Core Queue Management
- **Ticket Generation** - Physical kiosk and virtual ticket options
- **Priority Queuing** - Multiple priority levels with color coding
- **Counter Management** - Assign operators to counters dynamically
- **Transfer System** - Transfer tickets between counters
- **Auto-cancellation** - Virtual tickets auto-cancel if not checked in

### 📊 Admin Dashboard
- **Real-time Statistics** - Total tickets, waiting, serving, completed
- **Counter Overview** - Live status of all counters and operators
- **Ticket Management** - View and manage all active tickets
- **Performance Dashboard** - Operator leaderboard and analytics
- **Advanced Reports** - Charts and graphs with Chart.js

### 👨‍💼 Operator Dashboard
- **Call Next** - Call the next ticket in queue
- **Ticket Actions** - Hold, resume, skip, complete tickets
- **Waiting List** - View all waiting tickets for your counter
- **Transfer Tickets** - Transfer to other counters
- **Session Management** - Track your current serving ticket

### 🌐 Virtual Queue System
- **Remote Ticket Generation** - Get tickets from anywhere
- **Check-in Codes** - Unique 6-character codes for check-in
- **Estimated Arrival** - Set when you'll arrive
- **QR Code Support** - QR data for quick check-in
- **Notification Queue** - Email/SMS notifications (ready for integration)

### 👥 Customer Portal
- **Track Tickets** - Real-time position in queue
- **Estimated Wait Time** - Smart wait time calculation
- **Ticket History** - View past tickets
- **Check-in** - Check in for virtual tickets
- **Feedback** - Rate your experience

### 📺 Display Board
- **Large Display** - Big, clear ticket numbers
- **Text-to-Speech** - Voice announcements in English
- **Now Calling** - Highlighted current ticket
- **Currently Serving** - List of all active tickets
- **Recently Called** - History of last 5 tickets
- **Animations** - Smooth pop-in and pulse effects

### 🏆 Performance Analytics
- **Operator Leaderboard** - Ranked by performance score
- **Metrics Tracking** - Tickets served, avg service time, ratings
- **Period Filters** - Today, week, month views
- **Detailed Stats** - Total time, feedback count, idle time
- **Performance Scoring** - Algorithm-based scoring system

### ⭐ Feedback System
- **Star Ratings** - 5-star rating system
- **Multiple Categories** - Overall, wait time, service quality
- **Comments** - Optional text feedback
- **NPS Calculation** - Net Promoter Score tracking
- **Operator Ratings** - Track individual operator performance

### 🔐 Security & Authentication
- **Role-based Access** - Admin and Operator roles
- **Session Management** - Secure session handling
- **Password Hashing** - bcrypt password encryption
- **CSRF Protection** - Built-in CSRF token system
- **Input Validation** - Server-side validation

---

## 📸 Screenshots

### Landing Page
Modern gradient design with clear call-to-action buttons for all user types.

### Admin Dashboard
Comprehensive overview with real-time statistics and counter management.

### Operator Dashboard
Clean interface for efficient queue management and ticket processing.

### Display Board
Large, clear display with animations and voice announcements.

### Customer Portal
Track your ticket status and position in real-time.

### Performance Dashboard
Gamified leaderboard with detailed operator analytics.

---

## 🛠️ Tech Stack

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 8.0+** - Database management
- **PDO** - Database abstraction layer

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with gradients and animations
- **Vanilla JavaScript** - No framework dependencies
- **Chart.js** - Data visualization
- **Web Speech API** - Text-to-speech

### Architecture
- **MVC Pattern** - Model-View-Controller architecture
- **PSR-4 Autoloading** - Modern PHP autoloading
- **RESTful API** - JSON-based API endpoints
- **Long Polling** - Real-time updates without WebSockets

---

## 📦 Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- Composer (optional, for future dependencies)

### Step 1: Clone Repository

```bash
git clone https://github.com/yourusername/q-lite-pro.git
cd q-lite-pro
```

### Step 2: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Edit .env with your database credentials
nano .env
```

### Step 3: Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE queue_lite;
exit;

# Import schema
mysql -u root -p queue_lite < database/migrations/001_initial_schema.sql
```

Or use the web installer:
1. Navigate to `http://localhost/Q-Lite/scripts/database.sql`
2. Run the SQL script in phpMyAdmin

### Step 4: Configure Web Server

#### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### Step 5: Set Permissions

```bash
chmod -R 755 storage/
chmod -R 755 public/uploads/
```

### Step 6: Access Application

Navigate to `http://localhost/Q-Lite`

**Default Admin Credentials:**
- Username: `admin`
- Password: `admin123`

**⚠️ Change default password immediately!**

---

## ⚙️ Configuration

### Environment Variables

Edit `.env` file:

```ini
# Application
APP_NAME="Q-Lite Pro"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=queue_lite
DB_USERNAME=root
DB_PASSWORD=your_password

# Session
SESSION_LIFETIME=120

# Queue Settings
AUTO_CANCEL_VIRTUAL_MINUTES=15
```

### Application Settings

Edit `config/app.php`:

```php
'timezone' => 'Asia/Jakarta',
'session' => [
    'lifetime' => 120,
],
'queue' => [
    'auto_cancel_virtual_minutes' => 15,
],
```

---

## 🚀 Usage

### For Customers

#### Get a Ticket (Kiosk)
1. Go to kiosk page
2. Select service
3. Select priority
4. Receive ticket number

#### Get Virtual Ticket
1. Visit virtual ticket page
2. Fill in your details (name, phone, email)
3. Select service and priority
4. Set estimated arrival time
5. Receive check-in code
6. Check in when you arrive

#### Track Your Ticket
1. Visit customer portal
2. Enter ticket code or email
3. View real-time position
4. Get estimated wait time

### For Operators

#### Login
1. Go to staff login
2. Enter credentials
3. Select/join a counter

#### Manage Queue
1. **Call Next** - Call the next ticket
2. **Hold** - Temporarily hold current ticket
3. **Resume** - Resume held ticket
4. **Skip** - Skip current ticket
5. **Complete** - Mark ticket as done
6. **Transfer** - Transfer to another counter

### For Administrators

#### Dashboard Overview
- View real-time statistics
- Monitor all counters
- Manage active tickets
- Transfer tickets between counters

#### Settings Management
- **Users** - Add/edit/delete operators and admins
- **Counters** - Manage service counters
- **Priorities** - Configure priority levels

#### Reports & Analytics
- View traffic charts (last 7 days)
- Counter load distribution
- Export reports (future feature)

#### Performance Monitoring
- View operator leaderboard
- Track individual performance
- Monitor service times
- Review customer feedback

---

## 📡 API Documentation

### Authentication Required
All API endpoints require authentication via session.

### Endpoints

#### Queue Management

**Call Next Ticket**
```http
POST /api/action.php
Content-Type: application/json

{
  "action": "call_next",
  "counter_id": 1
}
```

**Update Ticket Status**
```http
POST /api/action.php
Content-Type: application/json

{
  "action": "update_status",
  "queue_id": 123,
  "status": "SERVING"
}
```

**Transfer Ticket**
```http
POST /api/action.php
Content-Type: application/json

{
  "action": "transfer",
  "queue_id": 123,
  "target_counter_id": 2
}
```

#### Virtual Queue

**Generate Virtual Ticket**
```http
POST /api/virtual_queue_action.php
Content-Type: application/json

{
  "action": "generate_virtual",
  "name": "John Doe",
  "phone": "+6281234567890",
  "email": "john@example.com",
  "counter_id": 1,
  "priority_id": 1,
  "estimated_arrival": "2025-11-22 15:00:00"
}
```

**Check In**
```http
POST /api/virtual_queue_action.php
Content-Type: application/json

{
  "action": "checkin",
  "code": "ABC123"
}
```

#### Display Board

**Long Polling**
```http
GET /api/long_poll.php?timestamp=2025-11-22T14:00:00

Response:
{
  "success": true,
  "timestamp": "2025-11-22T14:05:00",
  "data": {
    "serving": [...],
    "latest": {...},
    "history": [...]
  }
}
```

---

## 📂 Project Structure

```
Q-Lite/
├── app/
│   ├── Controllers/           # Business logic controllers
│   ├── Models/               # Database models
│   ├── Middleware/           # Authentication & authorization
│   ├── Services/             # Business services
│   └── helpers.php           # Helper functions
│
├── config/
│   ├── database.php          # Database configuration
│   └── app.php               # Application settings
│
├── public/
│   ├── css/                  # Stylesheets
│   ├── js/                   # JavaScript files
│   └── uploads/              # User uploads
│
├── resources/
│   └── views/                # View templates
│       ├── auth/             # Login, register
│       ├── dashboard/        # Admin & operator dashboards
│       ├── kiosk/            # Kiosk interface
│       ├── customer/         # Customer portal
│       ├── partials/         # Reusable components
│       └── layouts/          # Layout templates
│
├── routes/
│   ├── web.php               # Web routes
│   └── api.php               # API routes
│
├── database/
│   ├── migrations/           # Database migrations
│   └── seeds/                # Seed data
│
├── storage/
│   ├── logs/                 # Application logs
│   ├── cache/                # Cache files
│   └── sessions/             # Session storage
│
├── docs/                     # Documentation
├── bootstrap.php             # Application bootstrap
├── .env                      # Environment configuration
└── README.md                 # This file
```

---

## 🤝 Contributing

We welcome contributions! Please follow these steps:

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/amazing-feature
   ```
3. **Commit your changes**
   ```bash
   git commit -m 'Add amazing feature'
   ```
4. **Push to the branch**
   ```bash
   git push origin feature/amazing-feature
   ```
5. **Open a Pull Request**

### Coding Standards
- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add comments for complex logic
- Update documentation as needed

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🆘 Support

### Documentation
- [Installation Guide](docs/installation.md)
- [User Manual](docs/user-manual.md)
- [API Reference](docs/api-reference.md)
- [FAQ](docs/faq.md)

### Community
- **Issues**: [GitHub Issues](https://github.com/yourusername/q-lite-pro/issues)
- **Discussions**: [GitHub Discussions](https://github.com/yourusername/q-lite-pro/discussions)
- **Email**: support@qlitepro.com

### Commercial Support
For enterprise support, custom development, or consulting:
- Email: enterprise@qlitepro.com
- Website: https://qlitepro.com

---

## 🙏 Acknowledgments

- **Chart.js** - Beautiful charts
- **Inter Font** - Modern typography
- **Web Speech API** - Text-to-speech functionality
- **Community Contributors** - Thank you!

---

## 🗺️ Roadmap

### Version 2.0 (Planned)
- [ ] WhatsApp Integration
- [ ] SMS Notifications
- [ ] Email Notifications
- [ ] Mobile App (React Native)
- [ ] Multi-branch Support
- [ ] Advanced Scheduling
- [ ] Appointment Booking
- [ ] Payment Integration

### Version 1.5 (In Progress)
- [x] Virtual Queue System
- [x] Customer Portal
- [x] Performance Dashboard
- [x] Feedback System
- [ ] Multi-language Support
- [ ] Dark Mode
- [ ] PWA Support

---

## 📊 Statistics

- **Total Lines of Code**: ~15,000+
- **Controllers**: 7
- **Database Tables**: 15+
- **API Endpoints**: 20+
- **Features**: 50+
- **Development Time**: 100+ hours

---

<div align="center">

**Made with ❤️ by the Q-Lite Pro Team**

⭐ Star us on GitHub — it motivates us a lot!

[Website](https://qlitepro.com) • [Documentation](https://docs.qlitepro.com) • [Demo](https://demo.qlitepro.com)

</div>
