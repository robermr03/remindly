# Remindly 🔔

Aplicación web de gestión de recordatorios con envío automático de emails, construida con Laravel 12.

## 🚀 Características

- **Autenticación completa** con Laravel Fortify — registro, login y logout
- **CRUD de recordatorios** con tres tipos de recurrencia:
  - Una vez — se desactiva automáticamente tras ejecutarse
  - Diario — se repite cada día a la hora indicada
  - Semanal — se repite cada semana el día y hora indicados
- **Envío automático de emails** mediante Jobs y colas
- **Scheduler** que comprueba recordatorios pendientes cada minuto
- **Historial de ejecuciones** con estado de cada envío (enviado / fallido)
- **Zona horaria personalizable** por usuario
- **Dashboard** con métricas en tiempo real
- **Diseño responsive** con Tailwind CSS

## 🛠️ Stack técnico

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Blade, Tailwind CSS
- **Base de datos:** MySQL
- **Autenticación:** Laravel Fortify
- **Jobs y colas:** Laravel Queue
- **Scheduler:** Laravel Task Scheduling
- **Email (local):** Mailpit

## ⚙️ Instalación local

### Requisitos
- PHP 8.2+
- Composer
- Node.js y npm
- MySQL
- Mailpit (para emails en local)

### Pasos

1. Clona el repositorio:

```bash
git clone https://github.com/tu-usuario/remindly.git
cd remindly
```

2. Instala las dependencias:

```bash
composer install
npm install
```

3. Copia el archivo de entorno y genera la clave:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configura la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=remindly
DB_USERNAME=root
DB_PASSWORD=
```

5. Configura Mailpit en `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@remindly.com"
MAIL_FROM_NAME="${APP_NAME}"
```

6. Ejecuta las migraciones:

```bash
php artisan migrate
```

7. Arranca los servicios:

```bash
# Terminal 1 — servidor
php artisan serve

# Terminal 2 — assets
npm run dev

# Terminal 3 — scheduler
php artisan schedule:work

# Terminal 4 — emails
mailpit
```

8. Entra en `http://localhost:8000`

## 🔄 Flujo de la aplicación

```
Usuario crea recordatorio
    → Se calcula next_run_at según tipo y zona horaria
    → Scheduler ejecuta reminders:check cada minuto
    → Command detecta recordatorios pendientes
    → Lanza Job SendReminderNotification
    → Job envía email y guarda log
    → Se actualiza next_run_at o se desactiva
```

## 📁 Estructura relevante

<pre>
app/
├── Console/Commands/CheckReminders.php      # Command principal
├── Http/Controllers/ReminderController.php
├── Jobs/SendReminderNotification.php        # Job de envío
├── Mail/ReminderNotification.php            # Mailable
├── Models/
│   ├── Reminder.php
│   └── ReminderLog.php
└── Policies/ReminderPolicy.php              # Autorización
</pre>

## 📸 Capturas
![Login](screenshots/login.png)
![Dashboard](screenshots/dashboard.png)
![Lista de Recordatorios](screenshots/lista-recordatorios.png)
![Crear Recordatorio](screenshots/crear-recordatorio.png)
![Email](screenshots/mail.png)
![Configuración](screenshots/settings.png)

## 🧠 Conceptos aplicados

- Autenticación con Laravel Fortify
- CRUD completo con validaciones
- Policies para autorización por recurso
- Jobs y colas para procesamiento asíncrono
- Task Scheduling con Artisan Commands
- Relaciones Eloquent (hasMany, belongsTo)
- Routing con Route::resource
- Diseño responsive con Tailwind CSS

## 📬 Posibles mejoras

- Verificación de email
- Notificaciones push
- Zona horaria automática por geolocalización
- Filtros y búsqueda en el dashboard
- API REST para integración con otras apps
- Deploy automatizado con GitHub Actions
