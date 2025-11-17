# 📧 Bug2Build Collaboration Form

A containerized PHP form solution for collecting collaboration inquiries and sending email notifications.

!

---

## 🌟 Features

* **PHP-Mailer Integration:** Uses a robust library (PHPMailer) for secure email sending.
* **Environment Variables:** Configuration via a `.env` file (Database, SMTP credentials) using `phpdotenv`.
* **Dockerized Environment:** Runs inside a consistent Docker setup (PHP-FPM, Nginx, etc.).
* **Data Validation:** Basic server-side validation for form inputs.

---

## ⚙️ Technologies Used

| Technology | Version / Use |
| :--- | :--- |
| **Backend** | PHP 8.x |
| **Web Server** | Nginx (via Docker) |
| **Dependency Manager** | Composer |
| **Email Library** | PHPMailer |
| **Env Handling** | vlucas/phpdotenv |
| **Containerization** | Docker & Docker Compose |

---

## 🚀 Quick Start (Installation & Setup)

This project uses Docker Compose to create a ready-to-use development environment.

### 1. Prerequisites

Make sure you have the following installed on your machine:
* **Git**
* **Docker**
* **Docker Compose**

### 2. Clone and Setup

```bash
# 1. Navigate to the project directory
cd connect_form

# 2. Create your local environment configuration file
#    (Copying from a provided example is a common best practice)
cp .env.example .env

# 3. Pull images and build the containers
docker-compose up -d --build