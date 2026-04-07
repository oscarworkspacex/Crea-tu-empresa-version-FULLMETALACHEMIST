# Legal Flow — Constitución de Empresas

Aplicación web para la constitución legal de sociedades mercantiles en México. Los usuarios completan un formulario guiado, realizan el pago y dan seguimiento al avance de su trámite desde un panel personalizado.

**Stack:** Laravel 12 · Vue 3 · Tailwind CSS 4 · MySQL · Vite

---

## Requisitos previos

| Herramienta | Versión mínima |
|---|---|
| PHP | 8.2 |
| Composer | 2.x |
| Node.js | 18+ |
| npm | 9+ |
| MySQL | 5.7+ (incluido en XAMPP) |
| Apache | (incluido en XAMPP) |

> Si usas **XAMPP**, asegúrate de que Apache y MySQL estén iniciados antes de continuar.

---

## Instalación rápida

```bash
# 1. Clonar el repositorio
git clone <url-del-repo> legal-flow
cd legal-flow

# 2. Instalar dependencias de PHP
composer install

# 3. Instalar dependencias de Node
npm install

# 4. Copiar el archivo de entorno y generar la app key
cp .env.example .env
php artisan key:generate

# 5. Crear la base de datos en MySQL
#    Abre phpMyAdmin (http://localhost/phpmyadmin) o la terminal de MySQL:
#    CREATE DATABASE mi_proyecto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 6. Ejecutar migraciones y seeders
php artisan migrate --seed

# 7. Compilar los assets del frontend
npm run build

# 8. Iniciar el servidor de desarrollo
php artisan serve
```

La aplicación estará disponible en **http://127.0.0.1:8000**

---

## Variables de entorno importantes

Edita el archivo `.env` después de copiarlo:

| Variable | Descripción |
|---|---|
| `DB_DATABASE` | Nombre de tu base de datos MySQL (default: `mi_proyecto`) |
| `DB_USERNAME` | Usuario MySQL (default en XAMPP: `root`) |
| `DB_PASSWORD` | Contraseña MySQL (vacía en XAMPP por default) |
| `GOOGLE_CLIENT_ID` | Client ID de Google OAuth (Google Cloud Console) |
| `GOOGLE_CLIENT_SECRET` | Client Secret de Google OAuth |
| `GOOGLE_REDIRECT_URI` | `http://127.0.0.1:8000/auth/google/callback` |
| `OPENAI_API_KEY` | API key de OpenAI (para sugerencias de nombres y objeto social) |

---

## Comandos útiles

```bash
# Desarrollo con hot-reload del frontend
npm run dev

# Compilar frontend para producción
npm run build

# Ejecutar los tests (usa SQLite en memoria, no necesita MySQL)
php artisan test

# Limpiar cachés
php artisan optimize:clear

# Ver todas las rutas
php artisan route:list

# Re-ejecutar migraciones desde cero (BORRA DATOS)
php artisan migrate:fresh --seed
```

---

## Seeders incluidos

Al ejecutar `php artisan migrate --seed` se crean:

- **Roles:** `admin`, `reviewer`, `user` (Spatie Permission)
- **Admin:** `admin@legalflow.com` / `admin123`
- **Usuario de prueba:** `test@example.com` (rol `user`)
- **Configuración de pagos:** monto default $8,500 MXN

---

## Tests

Los tests usan **SQLite en memoria** (`phpunit.xml`), por lo que no necesitas crear una base de datos adicional para testing.

```bash
php artisan test
```

---

## Estructura del proyecto

```
app/
├── Http/Controllers/
│   ├── Admin/          # Panel de administración
│   ├── Auth/           # Google OAuth, Admin login
│   ├── MySubmissionController.php
│   ├── UserDashboardController.php
│   └── UserProfileController.php
├── Models/
│   ├── User.php
│   ├── IntakeSubmission.php
│   └── AppSetting.php
resources/js/
├── components/
│   ├── dashboard/      # Panel del cliente (Vue Router)
│   ├── intake/         # Formulario de constitución
│   └── admin/          # Panel de administración
├── composables/        # Lógica reutilizable (useAuth, useWhatsApp)
├── router.js           # Vue Router con rutas SPA
└── App.vue             # Entry point
```
