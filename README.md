# El Bazar del Rancho

Marketplace académico para publicar, consultar y comprar productos dentro de México. Está desarrollado con Laravel, Inertia, Vue 3, TypeScript, Bootstrap y PostgreSQL. Las imágenes de los productos se almacenan en Google Drive mediante una cuenta institucional.

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js y npm
- PostgreSQL
- Cuenta institucional de Google con acceso a Drive

## Instalación local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configura PostgreSQL y Google Drive en `.env`, y después ejecuta:

```bash
php artisan migrate:fresh --seed
composer run dev
```

La aplicación estará disponible normalmente en `http://localhost:8000`.

## Usuarios de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@bazar.test` | `Password123!` |
| Vendedor | `vendedor@bazar.test` | `Password123!` |
| Comprador | `comprador@bazar.test` | `Password123!` |

Estas credenciales son exclusivamente datos locales de prueba.

## Configuración de PostgreSQL

Ejemplo de variables locales:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=el_bazar_del_rancho
DB_USERNAME=postgres
DB_PASSWORD=
```

Las migraciones construyen la estructura y los seeders agregan roles, estados, categorías, usuarios, productos, referencias de imágenes y un pedido de demostración. El archivo `database/sql/demo_queries.sql` contiene consultas representativas para PostgreSQL.

## Integración con Google Drive

1. Crea un proyecto en Google Cloud con la cuenta institucional.
2. Habilita Google Drive API.
3. Crea un cliente OAuth de tipo **Aplicación web**.
4. Registra el origen `http://localhost:8000`.
5. Registra el retorno `http://localhost:8000/google-drive/callback`.
6. Completa las siguientes variables:

```dotenv
GOOGLE_DRIVE_CLIENT_ID=
GOOGLE_DRIVE_CLIENT_SECRET=
GOOGLE_DRIVE_REDIRECT_URI=http://localhost:8000/google-drive/callback
GOOGLE_DRIVE_ROOT_FOLDER="El Bazar del Rancho"
```

7. Inicia sesión como administrador y abre `/administracion/google-drive` para autorizar la cuenta institucional.

La aplicación solicita el alcance `drive.file`, por lo que administra solamente los archivos creados mediante esta integración. El token se guarda cifrado en `storage/app/private/google-drive/token.json`, ruta excluida de Git.

Drive se organiza así:

```text
El Bazar del Rancho/
├── computacion/
├── hogar/
└── ropa/
```

PostgreSQL no almacena el contenido binario. La tabla `product_images` conserva el identificador de Drive, la ruta interna, el texto alternativo, la posición y la indicación de imagen principal. Laravel descarga el archivo y lo entrega con un tipo MIME controlado. Si Drive no está disponible, responde con una imagen de respaldo para evitar una interfaz rota.

Al reemplazar imágenes, primero se cargan los archivos nuevos. Las referencias se cambian dentro de una transacción y los archivos anteriores se eliminan después; si falla el registro, las imágenes nuevas se limpian y las referencias anteriores se conservan.

## Validaciones de imágenes

- Entre 1 y 5 imágenes al crear un producto.
- JPG, JPEG, PNG o WEBP.
- Máximo 5 MB por archivo.
- Validación manual en Vue y validación definitiva mediante Form Request en Laravel.
- En edición, seleccionar nuevos archivos reemplaza el conjunto completo.

## Pruebas

```bash
php artisan test
npm run build
```

Las pruebas verifican autenticación, permisos, límites de solicitudes, publicaciones, pedidos y el comportamiento normal y alternativo de las imágenes de Drive.

## Seguridad

- Contraseñas con hash.
- Autorización mediante Policies y middleware por rol.
- Protección CSRF y validación frontend/backend.
- Rate limiting en autenticación y operaciones sensibles.
- Soft deletes para productos y categorías.
- Estado OAuth verificado contra la sesión.
- Credenciales y token de Google excluidos del repositorio.

## Control de versiones

No deben incluirse `.env`, el token OAuth, secretos de Google, dependencias ni archivos generados. El repositorio debe conservar commits pequeños relacionados con avances reales del proyecto.
