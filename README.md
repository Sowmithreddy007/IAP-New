# SPECANCIENS - Industry Awareness Portal (IAP)

Welcome to the Industry Awareness Portal (IAP). This repository has been structured to keep public entry points and compiled assets in the root folder, while nesting all core application files inside the `core/` subdirectory.

---

## 📂 Project Architecture

To run clean routing and direct root serving:
- **Root Directory**: Contains public facing endpoints (`index.php`, `.htaccess`, `robots.txt`, `favicon.ico`), compiled CSS/JS bundles (`build/`), and global command wrappers (`artisan`, `package.json`).
- **`core/` Directory**: Contains the Laravel backend (`app/`, `config/`, `routes/`, `resources/`, etc.) and dependencies (`vendor/`, `node_modules/`).

---

## 🛠️ Onboarding & Setup Instructions

To run this application for the first time on a new system, follow these steps:

### 1. Prerequisites
Ensure you have the following installed on your machine:
- PHP >= 8.2
- Node.js >= 18
- Composer
- NPM

### 2. Copy Environment Variables
Create a local configuration environment file inside the `core` folder:
```bash
cp core/.env.example core/.env
```

### 3. Install Dependencies
Run dependency installation scripts inside the `core/` directory:
```bash
# Install PHP dependencies
cd core
composer install

# Install JS dependencies
npm install
cd ..
```

### 4. Database Setup (SQLite)
The application uses SQLite for simplified database storage:
1. Create the database file:
   ```bash
   touch core/database/database.sqlite
   ```
2. Generate the application cryptographic key (from the root directory):
   ```bash
   php artisan key:generate
   ```
3. Run migrations and database seeders to populate the curriculum roadmaps and initial data (from the root directory):
   ```bash
   php artisan migrate --seed
   ```

### 5. Compile Frontend Assets
Build Tailwind CSS and JavaScript assets:
- **For Development (hot reload)**:
  ```bash
  npm run dev
  ```
- **For Production**:
  ```bash
  npm run build
  ```

### 6. Start the Server
Run the local PHP server from the project root:
```bash
php artisan serve
```
The application will be served at `http://127.0.0.1:8000`.

---

## 💻 Command Wrapping

For convenience, you do not need to navigate into `core/` to run standard commands. We have mapped:
- `php artisan` at root (delegates commands to `core/artisan`).
- `npm run build` and `npm run dev` at root (delegates scripts to the `core/` directory).
