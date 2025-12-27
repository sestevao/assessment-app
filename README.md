# Assessment Platform

A modern, full-stack assessment platform built with **Laravel 11**, **Inertia.js**, **Vue 3**, and **Tailwind CSS**. This application allows administrators to create and manage various types of assessments (Tests, Exams, Surveys) and enables users to take them with real-time progress saving.

## 🚀 Key Features

### 🔹 For Administrators
*   **Create & Manage Assessments:** Full CRUD (Create, Read, Update, Delete) functionality for assessments.
*   **Dynamic Question Builder:** Add sections, questions, and options dynamically.
    *   Supported Types: Multiple Choice, Multiple Select, Text, True/False.
*   **Role-Based Access Control:** Dedicated admin routes and dashboard controls protected by middleware.

### 🔹 For Users
*   **Take Assessments:** Seamless single-page application experience.
*   **Progressive Saving:** Answers are auto-saved every few seconds to prevent data loss.
*   **Dashboard:** View latest available assessments and personal history/results.
*   **Results:** Instant scoring and feedback (for tests/exams).

## 🛠 Tech Stack

*   **Backend:** Laravel 11 (PHP)
*   **Frontend:** Vue 3 (Composition API)
*   **Routing:** Inertia.js (Server-driven SPA)
*   **Styling:** Tailwind CSS
*   **Database:** SQLite (Default) / MySQL compatible
*   **State Management:** Vue Reactivity

## 📦 Installation & Setup

1.  **Clone the repository**
    ```bash
    git clone <repository-url>
    cd assessment-app
    ```

2.  **Install PHP Dependencies**
    ```bash
    composer install
    ```

3.  **Install Node Dependencies**
    ```bash
    npm install
    ```

4.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5.  **Database Setup**
    Create the SQLite database file (if using SQLite):
    ```bash
    touch database/database.sqlite
    ```
    Run migrations and seed the database with default users and sample assessments:
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Run the Application**
    Start the Laravel development server:
    ```bash
    php artisan serve
    ```
    In a separate terminal, start the Vite development server:
    ```bash
    npm run dev
    ```

## 🔐 User Roles & Credentials

The application comes seeded with two default accounts:

### 👑 Administrator
*   **Email:** `admin@example.com`
*   **Password:** `password`
*   **Capabilities:** Create/Edit/Delete assessments, View all assessments.

### 👤 Regular User
*   **Email:** `user@example.com`
*   **Password:** `password`
*   **Capabilities:** Browse and Take assessments, View personal history.

## 📂 Project Structure

*   `app/Models`: Assessment, Question, QuestionGroup, Option, Response, Answer.
*   `app/Http/Controllers`: AssessmentController, ResponseController.
*   `resources/js/Pages/Assessments`: Vue components for Listing, Creating, Editing, and Taking assessments.
*   `resources/js/Components`: Reusable UI components (Question.vue, QuestionGroup.vue).
