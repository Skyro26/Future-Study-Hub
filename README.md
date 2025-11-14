# 🧠 Future Study Hub — IELTS Online Learning Platform

A fully functional, modern, scalable **IELTS learning platform** built using **PHP, MySQL, AJAX, Bootstrap, and jQuery** with dynamic content loading, student dashboard, PDF learning modules, and smooth UI/UX.

---

## 🚀 Overview

**Future Study Hub** is a complete online IELTS preparation system designed for students to learn, practice, and monitor progress efficiently.
The platform supports PDF study materials, category-wise organization, AJAX-powered search/filtering, and a clean student dashboard.

This project demonstrates **full-stack development**, **API-style backend**, and **modern AJAX-based front-end** without page reloads.

---

## ✨ Key Features

### 🔐 **Authentication**

* Student login & registration
* OTP support (session-based)
* Role-based access (Admin + Student)

### 📚 **Learning Modules**

* Upload PDFs for:

  * Listening
  * Reading
  * Writing
  * Speaking
* Category-wise organization
* Instantly view or download files
* PDF preview inside browser

### 🔍 **Smart Search & Filters (AJAX-based)**

* Search PDFs by title
* Filter by category
* Load results dynamically without page reload

### 🖥️ **Student Dashboard**

* Quick access to all modules
* Recently viewed materials
* Profile management
* Progress tracking (optional module placeholder)

### 🛠️ **Admin Panel**

* Add/edit/delete PDF materials
* Manage categories
* Upload documents securely
* View total users and statistics

### 🌐 **Fully Responsive UI**

* Built with **Bootstrap 5**
* Mobile-friendly layout
* Smooth UX animations

### ⚡ Backend Features

* Secure PHP backend
* Prepared SQL statements (prevent SQL Injection)
* API-like responses using JSON
* Optimized MySQL queries

---

## 🏗️ Tech Stack

### **Frontend**

* HTML5
* CSS3
* Bootstrap 5
* JavaScript
* jQuery + AJAX

### **Backend**

* PHP (Core PHP, OOP + Functions)
* MySQL (CRUD operations)
* Sessions for Auth + OTP handling

### **Tools**

* VS Code
* phpMyAdmin
* cPanel / Shared Hosting
* ByetHost Deployment

---

## 📂 Project Folder Structure

```plaintext
Future_Study_Hub/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── uploads/
│   └── pdf/
│
├── admin/
│   ├── dashboard.php
│   ├── add-material.php
│   ├── manage-material.php
│   └── categories.php
│
├── student/
│   ├── dashboard.php
│   ├── view-material.php
│   └── profile.php
│
├── backend/
│   ├── db.php
│   ├── login.php
│   ├── register.php
│   ├── otp-handler.php
│   ├── fetch-materials.php
│   ├── search.php
│   └── upload.php
│
├── index.php
├── login.php
├── register.php
└── README.md
```

---

## 🗃️ Database Structure (MySQL)

### **users table**

| Field    | Type                    | Description     |
| -------- | ----------------------- | --------------- |
| id       | INT                     | Primary Key     |
| name     | VARCHAR                 | Full Name       |
| email    | VARCHAR                 | Unique Email    |
| password | VARCHAR                 | Hashed Password |
| role     | ENUM('student','admin') | User Role       |

### **materials table**

| Field       | Type      | Description                              |
| ----------- | --------- | ---------------------------------------- |
| id          | INT       | Primary Key                              |
| title       | VARCHAR   | PDF Name                                 |
| file_path   | VARCHAR   | Upload Path                              |
| category    | VARCHAR   | Listening / Reading / Writing / Speaking |
| uploaded_at | TIMESTAMP | Timestamp                                |

---

## 🔧 Installation & Setup Guide

### **1️⃣ Clone the Repository**

```
git clone https://github.com/yourusername/Future_Study_Hub.git
```

### **2️⃣ Move to Localhost (XAMPP / WAMP / Laragon)**

```
htdocs/Future_Study_Hub
```

### **3️⃣ Import Database**

* Open **phpMyAdmin**
* Create DB: `omart1`
* Import `database.sql` (include your tables)

### **4️⃣ Update Database Credentials**

Edit `backend/db.php`

```php
$server = "localhost";
$username = "root";
$password = "";
$database = "omart1";
```

### **5️⃣ Start the Server**

Open in browser:

```
http://localhost/Future_Study_Hub/
```

---

## 📸 Screenshots (Add your images)

```
/screenshots/
   dashboard.png
   login.png
   student_modules.png
   admin_upload.png
```

---

## 🧪 API Endpoints (AJAX)

### **1. Login**

```
POST /backend/login.php
```

### **2. Register**

```
POST /backend/register.php
```

### **3. Search PDFs**

```
POST /backend/search.php
```

### **4. Fetch Category Materials**

```
POST /backend/fetch-materials.php
```

### **5. Upload PDF (Admin)**

```
POST /backend/upload.php
```

---

## 🛡️ Security Implementations

* SQL Injection Prevention
* CSRF-safe AJAX requests
* Session-based Authentication
* OTP with cooldown + rate limiting
* File upload validation (PDF only)

---

## 🌍 Deployment

The project is deployed on **ByetHost** with:

* cPanel Configuration
* Custom domain setup
* File Manager & Database Setup
* Performance optimization

---

## 🤝 Contribution

Pull requests are welcome.
For significant changes, please open an issue to discuss.

---

## 📄 License

This project is licensed under the **MIT License**.
