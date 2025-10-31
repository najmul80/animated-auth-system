# Animated User Authentication & Dashboard System

Developed as a technical assessment for the Laravel/PHP Developer position at Startup Mind Ltd., this project is a complete user management system built with the Laravel framework. It features animated and responsive authentication pages and a modern, interactive user dashboard with a Single Page Application (SPA) feel.

---

## Features

-   **Animated & Responsive UI:** Smooth, professional animations on all pages, ensuring a great user experience on desktops, tablets, and mobile devices.
-   **User Registration & Login:** Secure registration and login functionality with profile image upload.
-   **Interactive Dashboard:** A modern and professional dashboard featuring:
    -   A beautiful welcome banner and statistical overview cards.
    -   A collapsible sidebar with an icon-only mode for a larger workspace.
-   **SPA-like Experience:** Dynamic content loading using Alpine.js allows users to navigate between Dashboard, Settings, and Security sections without any page reloads, providing a fast and smooth experience.
-   **Full Profile Management:**
    -   **Settings Page:** Users can easily update their profile information, including their name, phone number, and profile picture.
    -   **Security Page:** A dedicated section for updating passwords and deleting the account.
-   **Dark/Light Mode:** Includes a theme switcher in the navigation bar to toggle between dark and light modes. The user's preference is saved in their browser for a consistent experience.
-   **Custom Branding:** Features a custom logo integrated into the dashboard sidebar.

---

## Technology Stack

-   **Backend:** Laravel 12, PHP 8.2
-   **Frontend:** Tailwind CSS, Alpine.js
-   **Database:** MySQL (configurable)
-   **Authentication:** Laravel Breeze (heavily customized for a better experience)
-   **Build Tool:** Vite

---

## Local Setup and Installation

Please follow these steps to set up and run the project on your local machine.

### 1. Clone the Repository

First, clone this repository to your local machine using Git.

```bash
git clone [https://github.com/najmul80/laravel-animated-auth-dashboard](https://github.com/najmul80/animated-auth-system)
cd laravel-animated-auth-dashboard
```

### 2. Install Dependencies

Install both Composer (PHP) and NPM (JavaScript) dependencies.

```bash
composer install
npm install
```

### 3. Environment Configuration

-   Create your own environment file by copying the example file.
    ```bash
    cp .env.example .env
    ```
-   Open the newly created `.env` file and set your database connection details (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

### 4. Generate Application Key

Every Laravel application requires a unique application key.

```bash
php artisan key:generate
```

### 5. Run Database Migrations

This command will create all the necessary tables in your database.

```bash
php artisan migrate
```

### 6. Create Storage Link

This is a crucial step to make user-uploaded profile pictures publicly accessible.

```bash
php artisan storage:link
```

### 7. Compile Frontend Assets

This command compiles all the CSS and JavaScript files. **You need to keep this running in a separate terminal** during development to see live changes.

```bash
npm run dev
```

### 8. Start the Development Server

Finally, open another terminal and run the following command to start the Laravel server.

```bash
php artisan serve```

The application will now be running at **[http://127.0.0.1:8000](http://127.0.0.1:8000)**. You can now register a new user and explore all the features of the application.
