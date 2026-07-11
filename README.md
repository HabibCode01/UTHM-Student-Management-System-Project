# 🎓 UTHM Information and Management System

![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/mysql-%2300f.svg?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/bootstrap-%238511FA.svg?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/javascript-%23323330.svg?style=for-the-badge&logo=javascript&logoColor=%23F7DF1E)

The UTHM Information and Management System is a comprehensive web-based platform developed for Universiti Tun Hussein Onn Malaysia (UTHM). It acts as a centralized digital hub designed to enhance accessibility, simplify administrative workflows, and foster community engagement for students, applicants, and university staff.

---

## 🚀 The Problem Solved

Managing academic processes traditionally involves heavy manual administrative workflows that can slow down operations for the university community. 

This system solves these bottlenecks by centralizing university services into a single digital platform. It provides an intuitive portal where prospective students can track application statuses without visiting the university, current students can manage their academic journey, and administrators can efficiently oversee university data.

---

## ✨ Key Features

* 📝 **Applicant Portal:** Prospective students can create accounts to submit program applications online. The portal supports required document uploads and provides real-time tracking of application statuses.
* 📚 **Student Dashboard:** Active students are provided with a personalized dashboard. This interface allows them to register for courses, view academic calendars, and check examination results.
* 💳 **Secure Payment Processing:** The system features a payment module allowing students to pay university fees online. It includes tracking for payment histories, receipts, and transaction statuses.
* ⚙️ **Administrative Tools:** University staff are equipped with powerful management features. Admins can review and approve applications, manage user roles, update course databases, and generate system-wide reports.
* 🏫 **Community Engagement:** The platform keeps the university community informed by publishing the latest campus news. It also features dedicated sections for sports facilities, upcoming events, and student clubs.

---

## 🛠️ Tech Stack

### Frontend
* **Languages:** HTML5, CSS3, JavaScript
* **Framework:** Bootstrap 5 (for responsive and mobile-friendly design)
* **Assets:** Font Awesome (for vector icons)

### Backend
* **Language:** PHP (Version 7.4 or higher)
* **Server Environment:** Apache (Linux or Windows Server compatible)

### Database
* **Database System:** MySQL (Version 5.7 or above)

---

## 🏗️ Architecture & Methodology

The platform utilizes a robust client-server architecture built on relational database schemas. It guarantees cross-platform compatibility across desktop, tablet, and smartphone browsers via responsive front-end frameworks. 

Security is implemented throughout the architecture using secure session controls, encrypted passwords, and strict Role-Based Access Control (RBAC) to ensure that users (Applicants, Students, and Admins) can only access authorized modules.

---

## 📸 Screenshots
*(Note: Upload your UI screenshots to an `assets` folder in your GitHub repo to display them here)*

| Admin Dashboard | Student Portal | Course Registration | Campus Life |
| :---: | :---: | :---: | :---: |
| <img src="assets/admin.jpeg" width="200"/> | <img src="assets/student.jpeg" width="200"/> | <img src="assets/courses.jpeg" width="200"/> | <img src="assets/campus.jpeg" width="200"/> |

---

## 📥 How to Run Locally

> **⚠️ Academic Project Disclaimer:** 
> *This system is an academic project developed for the BIC21203 Web Development course at UTHM.* 

**Step 1: Environment Setup**
* Ensure your local server environment (like XAMPP or LAMP stack) supports **PHP 7.4+** and **MySQL 5.7+**.

**Step 2: Database Initialization**
* Access your MySQL interface (e.g., phpMyAdmin).
* Create a new database to house the UTHM system data.
* Import the provided SQL schema to generate the necessary tables (`users`, `applications`, `courses`, `enrollments`, etc.).

**Step 3: Configuration**
* Clone this repository to your local web server directory.
* Open the central configuration file (`config.php`) and update the database connection strings (DB Name, User, Password) to match your local setup.

**Step 4: Launch**
* Open your browser and navigate to the project's local URL (e.g., `http://localhost/uthm-system`) to view the landing page and login portal.
