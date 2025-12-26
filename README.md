# WarrantyPulse

Sistema de formulario de contacto con panel de administración protegido. Construido con PHP vanilla siguiendo arquitectura MVC limpia.

## 🛠 Stack Tecnológico

- **PHP 8.1+** - Vanilla MVC (sin frameworks)
- **PostgreSQL 16** - Base de datos relacional
- **PDO** - Acceso a datos con prepared statements
- **Composer** - Gestión de dependencias
- **Docker** - Contenedorización de la base de datos

## 📋 Requisitos

- PHP 8.1 o superior
- Composer 2.x
- Docker y Docker Compose
- Extensiones PHP: `pdo`, `pdo_pgsql`, `mbstring`

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/warrantypulse.git
cd warrantypulse
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar variables de entorno

```bash
cp .env.example .env
```

Editar `.env` según tu configuración. Los valores por defecto coinciden con Docker:

```env
DB_HOST=127.0.0.1
DB_PORT=5433
DB_NAME=warrantypulse
DB_USER=warrantypulse_user
DB_PASS=12345
```

### 4. Iniciar la base de datos

```bash
docker compose up -d
```

Esto inicia PostgreSQL 16 en el puerto **5433** (mapeado desde 5432 interno).

### 5. Crear las tablas

Conectar a la base de datos y ejecutar el schema:

```bash
docker exec -i warrantypulse-db psql -U warrantypulse_user -d warrantypulse < docs/schema.sql
```

O manualmente:

```bash
docker exec -it warrantypulse-db psql -U warrantypulse_user -d warrantypulse
\i /path/to/docs/schema.sql
```

### 6. Crear usuario administrador

Generar hash de contraseña:

```bash
php -r "echo password_hash('tu_password_seguro', PASSWORD_DEFAULT) . PHP_EOL;"
```

Insertar en la base de datos:

```bash
docker exec -it warrantypulse-db psql -U warrantypulse_user -d warrantypulse
```

```sql
INSERT INTO users (email, password_hash) 
VALUES ('admin@warrantypulse.local', 'HASH_GENERADO_AQUI');
```

### 7. Iniciar el servidor de desarrollo

```bash
php -S localhost:8000 -t public
```

Acceder a: http://localhost:8000

## 📡 Endpoints

| Método | Ruta | Descripción | Protegido |
|--------|------|-------------|-----------|
| GET | `/` | Página de inicio | No |
| GET | `/contact` | Formulario de contacto | No |
| POST | `/contact` | Enviar mensaje | No |
| GET | `/login` | Formulario de login | No |
| POST | `/login` | Iniciar sesión | No |
| POST | `/logout` | Cerrar sesión | Sí |
| GET | `/admin/messages` | Listar mensajes | Sí |
| PATCH | `/admin/messages/{id}/read` | Marcar como leído | Sí |
| DELETE | `/admin/messages/{id}` | Eliminar mensaje | Sí |
| GET | `/health` | Estado del servidor | No |
| GET | `/db-health` | Estado de la BD | No |

## 🔐 Seguridad Implementada

### CSRF Protection
- Tokens únicos por sesión en todos los formularios
- Validación obligatoria en POST/PATCH/DELETE

### XSS Prevention
- Escape automático con `View::e()` (htmlspecialchars)
- Todas las salidas de usuario son escapadas

### Session Security
- Cookies con `HttpOnly` y `SameSite=Lax`
- `Secure` habilitado automáticamente en HTTPS
- Regeneración de ID en login (`session_regenerate_id`)

### Password Security
- Hashing con `password_hash()` (bcrypt)
- Verificación segura con `password_verify()`
- Protección contra timing attacks

### Rate Limiting
- Máximo 5 intentos de login fallidos
- Bloqueo de 10 minutos tras exceder límite

## 📁 Estructura del Proyecto

```
warrantypulse/
├── app/
│   ├── Controllers/       # Controladores MVC
│   ├── Core/             # Framework core (Router, Response, DB, etc.)
│   ├── Middleware/       # Middleware de autenticación
│   ├── Models/           # Modelos de datos (PDO)
│   └── Validation/       # Validadores
├── docs/
│   └── schema.sql        # Schema de base de datos
├── public/
│   ├── index.php         # Front controller
│   └── css/app.css       # Estilos
├── resources/
│   └── views/            # Templates PHP
├── .env.example          # Variables de entorno ejemplo
├── composer.json
└── docker-compose.yml
```

## 🧪 Verificación

### Health Check
```bash
curl http://localhost:8000/health
# {"status":"ok"}

curl http://localhost:8000/db-health
# {"db":"ok"}
```

### Test de XSS
1. Enviar mensaje con nombre: `<script>alert('xss')</script>`
2. Verificar en `/admin/messages` que se muestra como texto, no se ejecuta

### Test de CSRF
```bash
curl -X POST http://localhost:8000/contact \
  -d "name=Test&email=test@test.com&message=Hello"
# Debe retornar 419 CSRF token mismatch
```

## 📝 Licencia

MIT License - ver [LICENSE](LICENSE) para más detalles.
