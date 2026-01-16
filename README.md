# JobPotal 🧑‍💼💼

JobPotal is a web-based job portal application built using **Laravel** that connects **job seekers** and **employers** on a single platform.
It allows employers to post jobs and manage applications, while job seekers can search, apply, and track job opportunities efficiently.

---

## 🚀 Features

### 👤 Job Seekers

* User registration & login
* Browse and search jobs
* Apply for jobs
* Manage profile and applications

### 🏢 Employers

* Employer registration & login
* Post and manage job listings
* View and manage applicants
* Track application status

### ⚙️ Admin (Optional / Future Scope)

* Manage users and employers
* Moderate job postings
* View platform analytics

---

## 🛠 Tech Stack

* **Backend**: Laravel (PHP)
* **Frontend**: Blade / HTML / CSS / JavaScript
* **Database**: MySQL
* **Authentication**: Laravel Auth
* **Version Control**: Git & GitHub

---

## 📂 Project Setup

### Prerequisites

* PHP >= 8.1
* Composer
* MySQL
* Node.js & npm

### Installation Steps

```bash
git clone git@github.com:jibinjosekallara-glitch/jobpotal.git
cd jobpotal
composer install
npm install
```

### Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials.

### Database Migration

```bash
php artisan migrate
```

### Run Application

```bash
php artisan serve
```

---

## 📌 Future Enhancements

* Resume upload
* Job recommendations
* Email notifications
* Role-based access (Admin / Employer / Job Seeker)
* REST API support

---

## 🤝 Contributing

Contributions are welcome.
Fork the repository and submit a pull request.

---

## 📄 License

This project is licensed under the **MIT License**.

---

## 👨‍💻 Author

**Jibin Jose**
PHP Developer | Laravel | Web Applications
GitHub: [https://github.com/jibinjosekallara-glitch](https://github.com/jibinjosekallara-glitch)

