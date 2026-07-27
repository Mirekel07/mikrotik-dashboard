# MikroTik Dashboard

A web-based inventory management system designed to streamline the administration and monitoring of MikroTik network devices. This application replaces manual spreadsheet-based inventory tracking with a centralized dashboard, enabling efficient asset management, real-time monitoring, and improved operational workflows.

## 📌 Overview

MikroTik Dashboard was developed during my internship at **PT Telkom Infrastruktur Indonesia** to support the Regional Access Management (RAM) team in managing network device inventory. The system provides a centralized platform for recording, tracking, and monitoring MikroTik assets while reducing manual administrative tasks.

## ✨ Features

- User authentication and role-based access
- Dashboard with real-time inventory statistics
- Device inventory management
- Asset check-in and check-out management
- Inventory transaction history
- CSV import and export
- Search, filter, and sorting
- Audit logging
- Responsive interface
- Inventory status monitoring

## 🖥️ Technology Stack

### Frontend
- HTML5
- Tailwind CSS
- JavaScript

### Backend
- PHP (Native)

### Database
- MySQL

## 📂 Project Structure

```
mikrotik-dashboard/
│
├── assets/
├── config/
├── controllers/
├── database/
├── helpers/
├── models/
├── views/
├── uploads/
├── index.php
└── README.md
```

> *The folder structure may vary depending on your implementation.*

## 🚀 Main Modules

### Authentication
Secure login system for authorized users.

### Inventory Management
Manage MikroTik devices including:

- Device information
- Asset code
- Serial number
- Location
- Status
- Device category

### Transaction Management

Supports:

- Device deployment
- Device return
- Inventory updates
- Asset history

### Dashboard

Displays:

- Total assets
- Available assets
- Deployed assets
- Returned assets
- Recent activities

## 🎯 Objectives

- Digitize inventory management processes
- Reduce manual recording errors
- Improve operational efficiency
- Centralize inventory information
- Simplify monitoring and reporting

## 📈 Benefits

- Faster inventory lookup
- Better asset visibility
- Improved documentation
- Easier report generation
- More efficient operational workflow

## 📷 Screenshots

Add screenshots here.

Example:

```
/screenshots
├── login.png
├── dashboard.png
├── inventory.png
├── transaction.png
```

## ⚙️ Installation

Clone the repository.

```bash
git clone https://github.com/yourusername/mikrotik-dashboard.git
```

Move the project into your web server directory.

Example:

```
xampp/htdocs/
```

Import the database.

```
database.sql
```

Configure database credentials.

```
config/database.php
```

Run the application.

```
http://localhost/mikrotik-dashboard
```

## 👨‍💻 My Contributions

During this project, I was responsible for:

- Designing the system architecture
- Developing backend functionalities using PHP
- Designing the MySQL database
- Implementing inventory management features
- Building responsive user interfaces
- Developing authentication and authorization
- Implementing CSV import/export
- Creating inventory reports
- Testing and debugging the application
- Maintaining project documentation

## 💡 Future Improvements

- Barcode/QR Code support
- REST API integration
- Multi-role permission management
- Email notifications
- Dashboard analytics
- Device lifecycle reporting
- Automatic inventory backup
- Activity visualization
- Export to PDF
- Dark mode

## 📄 License

This project is intended for educational and portfolio purposes.

---

Developed as part of the MBKM Internship Program at **PT Telkom Infrastruktur Indonesia**.
