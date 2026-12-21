# 🧺 One Tap Laundry — Tienda en línea y API REST

Demo en vivo: **https://productoapi.vercel.app**

| Rol | Email | Contraseña |
|---|---|---|
| Cliente demo | `demo@tintoreria.test` | `password` |

Aplicación web completa para una tintorería y lavandería: catálogo de servicios, carrito de compras, registro e inicio de sesión de clientes, pedidos con control de inventario y una **API REST con autenticación por token** integrada en el mismo proyecto Laravel.

> Proyecto desarrollado originalmente como práctica de API de productos y completado como pieza de portafolio: el frontend y el backend viven en el mismo repositorio y funcionan sin servicios externos.

## ✨ Características

- **Catálogo de servicios** con imágenes propias, descripción, precio y disponibilidad en tiempo real.
- **Carrito de compras** basado en sesión: agregar, actualizar cantidades, eliminar y vaciar. Los precios y nombres siempre se toman del servidor (nunca del formulario) y las cantidades se validan contra el inventario.
- **Registro e inicio de sesión** de clientes con contraseñas hasheadas (bcrypt) y sesiones regeneradas.
- **Pedidos**: creación transaccional (descuenta stock, calcula totales y guarda el detalle con precio histórico), listado, detalle y cancelación con reposición de inventario.
- **Perfil de cliente** con resumen de pedidos y consumo.
- **API REST** documentada: catálogo público, registro/login con token Bearer (hash SHA-256 en base de datos, expiración de 30 días), pedidos por usuario con control de propiedad y rate limiting en login/registro.
- **Interfaz responsive** con Bootstrap 5 y estilos propios (Sass), servida con Vite.
- **27 pruebas automatizadas** (PHPUnit) con SQLite en memoria cubriendo tienda, carrito, autenticación, pedidos y API.

## 🧰 Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.2 · Laravel 12 |
| Base de datos | SQLite (por defecto) / MySQL / PostgreSQL |
| Frontend | Blade · Bootstrap 5 · Sass · Vite 7 |
| Autenticación API | Tokens Bearer propios (SHA-256) + middleware `api.token` |
| Tests | PHPUnit 11 · SQLite `:memory:` |

## 🚀 Instalación

Requisitos: PHP ≥ 8.2 con `pdo_sqlite`, Composer, Node.js ≥ 20.

```bash
git clone https://github.com/AKERZII/productoapi.git
cd productoapi

composer install
cp .env.example .env
php artisan key:generate

# La base SQLite se crea automáticamente al migrar (o usa MySQL en .env)
php artisan migrate --seed

npm install
npm run build

php artisan serve
```

Abre `http://localhost:8000`.

### Datos demo

El seeder crea 10 servicios (lavado por kilo, limpieza en seco, planchado, express, edredones, tenis, trajes, vestidos, tapicería, cortinas) con 3 imágenes cada uno y un cliente de prueba:

| Rol | Email | Contraseña |
|---|---|---|
| Cliente | `demo@tintoreria.test` | `password` |

También puedes registrar una cuenta nueva desde `/registro`.

## 🗺️ Rutas web

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/` · `/nosotros` · `/contacto` | Páginas informativas |
| GET | `/catalogo` · `/catalogo/{id}` | Catálogo y detalle del servicio |
| GET/POST | `/carrito` · `/carrito/agregar` · `/carrito/actualizar` · `/carrito/eliminar` · `/carrito/vaciar` | Carrito en sesión |
| GET/POST | `/login` · `/registro` · `/logout` | Autenticación de clientes |
| GET | `/perfil` | Perfil del cliente |
| POST | `/pedidos/crear` | Confirmar carrito y crear pedido |
| GET | `/pedidos` · `/pedidos/{id}` | Mis pedidos y detalle |
| POST | `/pedidos/{id}/cancelar` | Cancelar pedido pendiente |

## 🔌 API REST (`/api`)

| Método | Ruta | Auth | Descripción |
|---|---|---|---|
| GET | `/api/productos` | — | Lista de servicios |
| GET | `/api/productos/{id}` | — | Detalle de servicio |
| POST | `/api/auth/registro` | — | Registrar cliente |
| POST | `/api/auth/login` | — | Devuelve `token` Bearer |
| POST | `/api/auth/logout` | Bearer | Revoca el token actual |
| GET | `/api/usuarios/{usuario}/pedidos` | Bearer | Pedidos del usuario |
| POST | `/api/usuarios/{usuario}/pedidos` | Bearer | Crear pedido (`productos: [{id, cantidad}]`) |
| GET | `/api/usuarios/{usuario}/pedidos/{pedido}` | Bearer | Detalle del pedido |
| PUT | `/api/usuarios/{usuario}/pedidos/{pedido}/cancelar` | Bearer | Cancelar pedido pendiente |

Ejemplo con `curl`:

```bash
# 1. Login (usa el cliente demo o uno registrado)
TOKEN=$(curl -s -X POST http://localhost:8000/api/auth/login \
  -H "Accept: application/json" \
  -d "email=demo@tintoreria.test&password=password" | jq -r .token)

# 2. Crear un pedido (el total y la existencia los calcula el servidor)
curl -s -X POST http://localhost:8000/api/usuarios/1/pedidos \
  -H "Authorization: Bearer $TOKEN" -H "Accept: application/json" \
  -d "productos[0][id]=1&productos[0][cantidad]=2"

# 3. Consultar mis pedidos
curl -s http://localhost:8000/api/usuarios/1/pedidos \
  -H "Authorization: Bearer $TOKEN" -H "Accept: application/json"
```

## 🧪 Pruebas

```bash
php artisan test
# o directamente:
php vendor/phpunit/phpunit/phpunit
```

Cubren: renderizado de la tienda, catálogo y detalle, carrito (precios de servidor, stock, actualización, eliminación), registro/login/logout, checkout transaccional, cancelación con reposición de stock, aislamiento de pedidos entre usuarios, API completa (tokens, expiración, 401/403/404/422) y rate limiting.

## 🏗️ Arquitectura

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/                    # ProductoApiController, AuthApiController, PedidoApiController
│   │   ├── PaginaController.php    # Inicio, catálogo, detalle, contacto
│   │   ├── CarritoController.php   # Carrito en sesión con validación de stock
│   │   ├── AuthClienteController.php
│   │   ├── PedidoClienteController.php
│   │   └── PerfilController.php
│   └── Middleware/AuthenticateApiToken.php
├── Models/                         # User, Producto, Pedido, PedidoDetalle, ApiToken
└── Services/PedidoService.php      # Lógica transaccional de pedidos e inventario
database/
├── factories/                      # UserFactory, ProductoFactory
├── migrations/                     # users, productos, pedidos, pedido_detalles, api_tokens
└── seeders/DatabaseSeeder.php      # 10 servicios + cliente demo
public/images/servicios/            # 30 ilustraciones propias (10 servicios × 3 ángulos)
public/images/nosotros/             # Imágenes locales de la sección Nosotros
resources/views/                    # Blade + Bootstrap + Sass
routes/{web,api}.php
tests/Feature/                      # 27 pruebas
```

### Decisiones de diseño

- **Precios y stock en el servidor**: el carrito de sesión solo guarda el `id` y la cantidad relevantes para el pedido; al crear el pedido `PedidoService` bloquea los productos (`lockForUpdate`), recalcula subtotales y descuenta existencia dentro de una transacción.
- **Tokens API sin dependencias externas**: se genera un token aleatorio de 64 caracteres, se guarda solo su hash SHA-256 en `api_tokens` (con expiración y `last_used_at`) y el middleware `api.token` lo valida en cada petición.
- **Frontend desacoplado de HTTP**: la web y la API comparten modelos y `PedidoService`, por lo que la tienda funciona con un solo servidor sin peticiones HTTP a sí misma.

## 🔒 Seguridad

- Contraseñas con bcrypt, validación de entradas y protección CSRF en todos los formularios web.
- El carrito ignora nombre/precio/imagen enviados por el cliente y consulta el producto real.
- Cancelaciones solo de pedidos propios y en estado `pendiente`; idempotencia controlada (un segundo intento devuelve error).
- Tokens API almacenados como hash, con expiración y revocación en logout; respuestas 401/403/404 coherentes.
- Rate limiting (`throttle`) en login y registro.
- Sin credenciales ni secretos en el repositorio (`.env` ignorado, `.env.example` limpio).

## 📄 Licencia

[MIT](LICENSE) © 2026 AKERZII
