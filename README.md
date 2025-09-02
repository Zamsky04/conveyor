# Aero Conveyor Management System

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap)

Aero Conveyor is a web application developed to manage and display a portfolio of conveyor systems operating in various airports. This system provides a centralized platform to monitor, manage data, and showcase successfully implemented projects.



## ✨ Key Features

-   **Project Management:** Manage a list of ongoing or completed conveyor projects.
-   **Dynamic Portfolio:** Display a gallery of photos and videos from installed conveyors at airports.
-   **Analytics Dashboard:** (Optional) Present basic operational data from each conveyor.
-   **Responsive Design:** Optimized for various devices thanks to Bootstrap.
-   **Authentication System:** Access control management for administrators and users.

## 🛠️ Tech Stack

-   **Backend:** Laravel 12, PHP 8.2+
-   **Frontend:** Bootstrap 5, Blade Templates
-   **Database:** MySQL
-   **Web Server:** Laragon (or other local servers like XAMPP)

## 🚀 Local Installation & Setup

Follow these steps to get the project running on your local environment.

1.  **Clone the Repository**
    ```bash
    git clone [https://github.com/your-username/conveyor.git](https://github.com/your-username/conveyor.git)
    cd conveyor
    ```

2.  **Install Dependencies**
    Ensure you have [Composer](https://getcomposer.org/) and [Node.js](https://nodejs.org/) installed.
    ```bash
    composer install
    npm install
    npm run dev
    ```

3.  **Setup Environment**
    Copy the `.env.example` file to `.env` and configure it.
    ```bash
    cp .env.example .env
    ```
    Open the `.env` file and set up your database connection:
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=aero_conveyor
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Run Database Migrations & Seeders**
    This command will create all the necessary tables and populate them with initial data (if seeders exist).
    ```bash
    php artisan migrate --seed
    ```

6.  **Run the Local Server**
    ```bash
    php artisan serve
    ```
    Your application is now accessible at `http://127.0.0.1:8000`.

## 📄 License

This project does not have a specific license (All Rights Reserved). For commercial use or contributions, please contact the repository owner.

---

© 2025 - Aero Conveyor Project