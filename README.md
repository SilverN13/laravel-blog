# Laravel Blog Project

## وصف المشروع (عربي)

هذا المشروع هو نظام مدونة تم تطويره باستخدام **Laravel 10**.  
يتضمن المشروع **لوحة تحكم Dashboard** خاصة بالمسؤول (Admin) والمستخدمين العاديين، مع عدة ميزات أخرى متقدمة مثل:

-   استخدام **Yajra DataTables** لعرض البيانات بشكل ديناميكي وسهل البحث والفرز.
-   دعم **الترجمة متعددة اللغات** باستخدام:
    -   `mcamara/laravel-localization`
    -   `astrotomic/laravel-translatable`
-   استخدام **Staudenmeir** لتسهيل الاستعلامات المعقدة في Eloquent.
-   إدارة المستخدمين والصلاحيات بين الـ Admin والـ User.
-   نظام تسجيل دخول وتسجيل حسابات.

**حالة المشروع:** قيد التطوير 🔧

**مطور المشروع:** Mohammed Amin  
**حساب GitHub:** [SilverN13](https://github.com/SilverN13)

**حساب الدخول التجريبي:**

-   البريد الإلكتروني: `admin@gmail.com`
-   كلمة المرور: `12345678` (لأغراض الاختبار المحلي فقط)

---

## Project Description (English)

This project is a **Blog System** built with **Laravel 10**.  
It includes a **Dashboard** for both Admin and regular users, along with several advanced features:

-   **Yajra DataTables** for dynamic data display with search and sorting capabilities.
-   Multi-language support using:
    -   `mcamara/laravel-localization`
    -   `astrotomic/laravel-translatable`
-   **Staudenmeir** package for easier complex Eloquent queries.
-   User and role management between Admin and Users.
-   User authentication system (login/register).

**Project Status:** Under Development 🔧

**Developer:** Mohammed Amin  
**GitHub Account:** [SilverN13](https://github.com/SilverN13)

**Demo Login Credentials:**

-   Email: `admin@gmail.com`
-   Password: `12345678` (for local testing only)

---

## Installation

1. Clone the repository:

    ```bash
    git clone https://github.com/SilverN13/your-repo.git

    ```

2. Install dependencies:
   composer install
   npm install
   npm run dev

3. Copy .env.example to .env and set your database credentials:
   cp .env.example .env
   php artisan key:generate

4. Run migrations and seeders:
   php artisan migrate --seed

5. Start the local server:
   php artisan serve
