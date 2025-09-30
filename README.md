# Cabinet Médical

A web application for managing a doctor's office, including patients, consultations, and prescriptions.

## Features

- **Patient Management**: CRUD for patient records.
- **Consultation Management**: Create and manage patient consultations.
- **Prescription Management**: Generate prescriptions (ordonnances), link them to consultations, and download them as PDFs.
- **Prescription Templates**: Create and manage reusable prescription templates.
- **Medication Management**: Maintain a list of available medications.
- **Doctor Profile**: Manage the doctor's information.

## Tech Stack

- **Backend**: Laravel, PHP
- **Frontend**: Vite, Tailwind CSS, Alpine.js
- **Database**: SQLite (for development)

## Setup and Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/your-username/cabinet_medicale.git
    cd cabinet_medicale
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    npm install
    ```

3.  **Set up environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Set up the database:**
    ```bash
    touch database/database.sqlite
    php artisan migrate
    ```

5.  **Run the development server:**
    This command will start the PHP server, Vite development server, and queue listener concurrently.
    ```bash
    composer run dev
    ```
    Alternatively, you can use:
    ```bash
    npm run start
    ```

6.  **Access the application:**
    Open your browser and navigate to `http://127.0.0.1:8000`.