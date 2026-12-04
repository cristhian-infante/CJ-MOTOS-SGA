# CJ-MOTOS-SGA

**Sistema de Gestión de Almacenes (SGA/WMS) para CJ Motos**: una plataforma web para gestionar inventario, compras, logística interna con contenedores LPN, transferencias entre sucursales y guías de remisión de una empresa de distribución de motos.

Está construida sobre el **Laravel 12 + React Starter Kit**, con Inertia.js (SPA sin API REST separada), TypeScript, Tailwind CSS 4 y componentes shadcn/ui.

---

## Tabla de contenidos

- [Funcionalidades](#funcionalidades)
- [Stack tecnológico](#stack-tecnológico)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Ejecución en desarrollo](#ejecución-en-desarrollo)
- [Datos de prueba (seeders)](#datos-de-prueba-seeders)
- [Roles y permisos](#roles-y-permisos)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Comandos útiles](#comandos-útiles)
- [Tiempo real (Reverb)](#tiempo-real-reverb)
- [Configuración de la empresa](#configuración-de-la-empresa)
- [Pruebas y calidad de código](#pruebas-y-calidad-de-código)
- [Notas y pendientes](#notas-y-pendientes)

---

## Funcionalidades

### Dashboard
- KPIs generales, alertas de stock, compras mensuales, compras vs. transferencias, productos por sucursal y transferencias pendientes.

### Inventario
- **Productos**: alta, edición, especificaciones técnicas, imágenes, activar o desactivar, papelera (soft delete) con restauración y borrado definitivo.
- **Unidades físicas**: seguimiento individual de cada vehículo (VIN/serie).
- **Categorías** y **Marcas**: CRUD con papelera.
- **Kardex**: movimientos de inventario con filtros, exportación a Excel e impresión (`KardexService`).
- **Ajustes de stock**.

### Logística (almacén)
- **Ubicaciones**: CRUD e impresión de códigos de barras.
- **Contenedores LPN/CTN** (License Plate Number): creación, detalle y *packing list* en PDF.
- **Funciones LPN**: ubicar, extraer y dividir LPN, pensadas para escáner (cámara/lector de códigos).
- **Consulta y trazabilidad de LPN**: historial de movimientos de cada contenedor.
- **Recepción de compras**: empaquetado de vehículos recibidos en LPN, con vista de escritorio y vista móvil con escáner.
- **Carga y asignación de LPN**.

### Operaciones
- **Órdenes de compra**: creación (pestañas general, productos, logística y finanzas), envío a tránsito, cancelación con motivo, importación de vehículos desde Excel (plantilla en `public/plantillas/`), recepción y validación, unidades recibidas y *packing list*.
- **Transferencias entre sucursales**: creación, carga por escaneo, recepción en destino y emisión de **guía de remisión**.
- **Guías de remisión**: listado y envío a SUNAT (**simulado**, ver [Comandos útiles](#comandos-útiles)).

### Personas
- **Clientes**, **Proveedores** y **Usuarios**, todos con papelera.

### Configuración
- Perfil, contraseña y apariencia (tema claro/oscuro).
- **Sucursales**.
- **Roles y permisos** (Spatie Permission), editables desde la interfaz.
- Cambio de contraseña obligatorio en el primer ingreso (`ForcePasswordChange`) y bloqueo de usuarios inactivos (`CheckUserStatus`).
- Auditoría de cambios con `spatie/laravel-activitylog`.

> El módulo de **Ventas** tiene modelos, migraciones y controladores, pero en el dashboard aparece como *"próximamente"*.

---

## Stack tecnológico

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | React 19, TypeScript, Inertia.js 2, Vite 6 |
| UI | Tailwind CSS 4, shadcn/ui (Radix UI), lucide-react, framer-motion |
| Tablas y formularios | TanStack Table, react-hook-form |
| Permisos | spatie/laravel-permission |
| Auditoría | spatie/laravel-activitylog |
| PDF | barryvdh/laravel-dompdf, spatie/laravel-pdf + Browsershot (Puppeteer) |
| Excel | phpoffice/phpspreadsheet, exceljs |
| Códigos de barras/QR | milon/barcode, jsbarcode, html5-qrcode, @yudiel/react-qr-scanner |
| Tiempo real | Laravel Reverb + Laravel Echo |
| Rutas en JS | Ziggy |
| Tests | Pest 3 |

---

## Requisitos

- PHP **8.2+** con las extensiones habituales de Laravel (`pdo_mysql` o `pdo_sqlite`, `mbstring`, `gd`, `zip`, `xml`)
- Composer 2
- Node.js **22+** y npm
- MySQL/MariaDB (por ejemplo con XAMPP) o SQLite
- Opcional: Google Chrome/Chromium para generar PDFs con Browsershot (Puppeteer lo descarga con `npm install`)

---

## Instalación

```powershell
git clone <url-del-repositorio> CJ-MOTOS-SGA
cd CJ-MOTOS-SGA

composer install
npm install

copy .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env`. Ejemplo con MySQL de XAMPP:

```env
APP_NAME="CJ Motos"
APP_LOCALE=es
APP_TIMEZONE=America/Lima

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cj_motos_sga
DB_USERNAME=root
DB_PASSWORD=
```

Crea las tablas, carga los datos de prueba y enlaza el almacenamiento público (necesario para las imágenes de productos):

```powershell
php artisan migrate --seed
php artisan storage:link
```

---

## Ejecución en desarrollo

Un solo comando levanta el servidor de Laravel, el *worker* de colas y Vite:

```powershell
composer dev
```

O, por separado:

```powershell
php artisan serve
php artisan queue:listen --tries=1
npm run dev
```

La aplicación queda disponible en `http://localhost:8000`.

Para compilar los assets de producción:

```powershell
npm run build
```

---

## Datos de prueba (seeders)

`DatabaseSeeder` carga un conjunto completo de datos de demostración en este orden: permisos, roles, sucursales, usuarios, catálogos (categorías y marcas), productos y especificaciones, clientes, proveedores, compras, ubicaciones, unidades físicas, contenedores LPN, transferencias, trazabilidad, ventas, guías, ajustes y kardex.

Los usuarios iniciales y sus credenciales están definidos en `database/seeders/UsuarioTableSeeder.php`. **Cámbialos antes de desplegar en producción.**

---

## Roles y permisos

Los roles se crean en `database/seeders/RoleTableSeeder.php` y los permisos en `PermissionTableSeeder.php`:

- Super Administrador
- Administrador
- Gerente Sucursal
- Gerente de Inventario
- Jefe de Tienda
- Vendedor
- Almacenero
- Auxiliar de Almacén
- Usuario

Cada ruta está protegida con el middleware `permission:<modulo>.<accion>` (por ejemplo `productos.create` u `ordenesCompras.recepcionar`). En el frontend, el hook `usePermission` muestra u oculta acciones según los permisos del usuario.

---

## Estructura del proyecto

```
app/
├── Console/Commands/      # Comando sunat:enviar-guias
├── Events/                # SystemUpdated (broadcast en tiempo real)
├── Http/
│   ├── Controllers/       # Auth, Compras, General, Inventario, Logistica,
│   │                      # Personas, Settings, Ventas, Dashboard, PackingList
│   └── Middleware/        # CheckUserStatus, ForcePasswordChange, HandleInertiaRequests
├── Models/                # Auth, Compras, Finanzas, General, Inventario, Logistica, Ventas
└── Services/              # KardexService, SunatSimulator
database/
├── migrations/
└── seeders/
resources/
├── js/
│   ├── components/        # Layout y componentes shadcn/ui (components/ui)
│   ├── config/empresa.ts  # Datos de la empresa para documentos
│   ├── hooks/             # usePermission, useScanner, useConfirm...
│   ├── layouts/
│   └── pages/
│       ├── dashboard/
│       ├── plataforma/
│       │   ├── inventario/    # productos, categorias, marcas, kardex...
│       │   ├── logistica/     # ubicaciones, contenedores-lpn, recepcion,
│       │   │                  # transferencia, FuncionesLPN, lpn-trazabilidad
│       │   ├── operaciones/   # ordenescompras, guias-remision
│       │   └── personas/      # clientes, proveedores, usuarios
│       └── settings/          # perfil, sucursales, roles-permisos
└── views/
    ├── pdf/               # Guía de remisión y packing lists
    └── errors/            # Páginas de error personalizadas
routes/
├── web.php                # Rutas principales por módulo
├── auth.php
├── settings.php
└── channels.php           # Canales de broadcasting
```

---

## Comandos útiles

| Comando | Descripción |
|---------|-------------|
| `composer dev` | Servidor, colas y Vite en paralelo |
| `php artisan migrate:fresh --seed` | Recrea la base de datos con datos de prueba |
| `php artisan sunat:enviar-guias` | Envía a SUNAT las guías `PENDIENTE` con más de 5 minutos. **Es una simulación** (`SunatSimulator`): acepta aproximadamente el 90 % y genera un error aleatorio en el resto |
| `php artisan reverb:start` | Inicia el servidor WebSocket |
| `npm run lint` | ESLint con autocorrección |
| `npm run format` | Prettier sobre `resources/` |
| `./vendor/bin/pint` | Formateo de PHP |
| `./vendor/bin/pest` | Ejecuta las pruebas |

---

## Tiempo real (Reverb)

El evento `SystemUpdated` se emite (`ShouldBroadcastNow`) cuando cambian algunos catálogos, como las categorías, y el frontend lo escucha con `@laravel/echo-react` (configurado en `resources/js/app.tsx`). Para activarlo, configura en `.env`:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=...
REVERB_APP_KEY=...
REVERB_APP_SECRET=...
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Luego ejecuta `php artisan reverb:start` junto con `composer dev`.

---

## Configuración de la empresa

Los datos que aparecen en documentos y PDFs (nombre, RUC, dirección, teléfono, etc.) se leen desde `resources/js/config/empresa.ts`, que permite sobrescribirlos con variables `VITE_*` en `.env`:

```env
VITE_APP_SLOGAN="Logística y Distribución Automotriz"
VITE_APP_ADDRESS="..."
VITE_APP_CITY="..."
VITE_APP_PHONE="..."
VITE_APP_RUC="..."
VITE_APP_EMAIL="..."
VITE_APP_WEB="..."
VITE_SUCURSAL_NOMBRE="Casa Central"
```

### Uso con escáner desde el celular

Las funciones de recepción y LPN usan la cámara del dispositivo, que exige **HTTPS**. Para probar desde un móvil puedes exponer el entorno local con un túnel (por ejemplo `cloudflared`) y descomentar la sección `server` de `vite.config.js`, ajustando el host del HMR a la URL del túnel.

---

## Pruebas y calidad de código

- Las pruebas usan **Pest** (`tests/Feature` y `tests/Unit`).
- GitHub Actions (`.github/workflows/`):
  - `tests.yml`: instala dependencias, compila los assets y ejecuta Pest sobre SQLite en PHP 8.4 / Node 22.
  - `lint.yml`: revisión de estilo.

```powershell
./vendor/bin/pest
```

---

## Notas y pendientes

- La integración con **SUNAT es simulada**; falta conectarla con el servicio real de guías electrónicas.
- El módulo de **Ventas** está en desarrollo.
- Hay código heredado que se puede limpiar: `componentsOLD/`, `useRecepcion.old.ts` y seeders `* copy.php`.
- `app/Models/Compras/redme.txt` lista modelos pendientes (`MarcaProveedor`, `CategoriaProveedor`, `ProveedorSucursal`).
- `cloudflared.exe` no se versiona (está en `.gitignore`). Para usar el túnel, descárgalo desde la [página oficial de Cloudflare](https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/) y colócalo en la raíz del proyecto.

---

## Licencia

Proyecto privado de CJ Motos. Basado en el [Laravel React Starter Kit](https://github.com/laravel/react-starter-kit) (MIT).
