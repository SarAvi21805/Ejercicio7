# Laboratorio Laravel + Eloquent: Dominio K-pop

Este proyecto modela un dominio K-pop usando Laravel y Eloquent. Incluye agencias, productoras, grupos, integrantes, albumes, canciones, reconocimientos, giras, conciertos y tablas intermedias para membresias, creditos, premios y setlists.

## Modelo de datos

Tablas principales:

- `agencies`
- `production_companies`
- `groups`
- `members`
- `albums`
- `songs`
- `awards`
- `tours`
- `concerts`

Tablas intermedias:

- `group_member`: integrantes por grupo, posicion, lider y fechas.
- `song_member`: creditos de integrantes por cancion.
- `group_award`: premios o nominaciones por grupo.
- `concert_song`: setlist de canciones por concierto.

## Relaciones Eloquent destacadas

- `Agency` hasMany `KpopGroup` y `Member`; `KpopGroup` y `Member` belongsTo `Agency`.
- `KpopGroup` belongsToMany `Member`; `Member` belongsToMany `KpopGroup`.
- `KpopGroup` hasMany `Album`, `Song` y `Tour`; cada una belongsTo `KpopGroup`.
- `Album` hasMany `Song`; `Song` belongsTo `Album`.
- `Song` belongsToMany `Member`; `Member` belongsToMany `Song`.
- `KpopGroup` belongsToMany `Award`; `Award` belongsToMany `KpopGroup`.
- `Tour` hasMany `Concert`; `Concert` belongsTo `Tour`.
- `Concert` belongsToMany `Song`; `Song` belongsToMany `Concert`.

## Requisitos previos

Opcion recomendada:

- Docker Desktop

Opcion sin Docker:

- PHP 8.2 o superior
- Composer
- Extension PDO SQLite o MySQL, segun la base de datos que uses

## Instalacion con Docker Compose

Esta es la forma mas simple si no quieres instalar PHP y Composer directamente en Windows.

1. Construye la imagen:

```bash
docker compose build
```

2. Instala dependencias dentro del contenedor:

```bash
docker compose run --rm app composer install
```

3. Crea el archivo de entorno:

```bash
cp .env.example .env
```

En PowerShell puedes usar:

```powershell
Copy-Item .env.example .env
```

4. Genera la llave de Laravel:

```bash
docker compose run --rm app php artisan key:generate
```

5. Crea la base SQLite:

```bash
touch database/database.sqlite
```

En PowerShell puedes usar:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

6. Ejecuta migraciones y seeders:

```bash
docker compose run --rm app php artisan migrate:fresh --seed
```

7. Ejecuta las consultas Eloquent del laboratorio:

```bash
docker compose run --rm app php artisan kpop:demo-queries
```

## Validacion manual del ejercicio

Despues de ejecutar los seeders, puedes comprobar que los datos se cargaron correctamente con:

```bash
docker compose run --rm app php artisan db:show --counts
```

Debes ver conteos cercanos a estos:

| Tabla | Registros esperados |
| --- | ---: |
| `agencies` | 10 |
| `production_companies` | 12 |
| `groups` | 50 |
| `members` | 350 |
| `group_member` | 350 |
| `albums` | 750 |
| `songs` | 9,000 |
| `song_member` | 27,000 |
| `awards` | 300 |
| `group_award` | 300 |
| `tours` | 150 |
| `concerts` | 900 |
| `concert_song` | 9,000 |

El total del dominio supera los 37,000 registros, por lo que cumple el requisito de al menos 10,000 registros.

Tambien puedes ejecutar:

```bash
docker compose run --rm app php artisan kpop:demo-queries
```

Ese comando imprime 5 consultas Eloquent con relaciones, filtros y ordenamiento. La consulta de canciones usa eager loading con `with(['album', 'group', 'members'])` y tiene un comentario en `routes/console.php` explicando que se usa para evitar el problema N+1.

8. Levanta el servidor de Laravel:

```bash
docker compose up
```

La aplicacion quedara disponible en:

```text
http://localhost:8000
```

## Instalacion sin Docker

1. Instala dependencias:

```bash
composer install
```

2. Crea el archivo de entorno:

```bash
cp .env.example .env
```

En PowerShell puedes usar:

```powershell
Copy-Item .env.example .env
```

3. Genera la llave de Laravel:

```bash
php artisan key:generate
```

4. Si usaras SQLite, crea el archivo de base de datos:

```bash
touch database/database.sqlite
```

En PowerShell puedes usar:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

5. Ejecuta migraciones y seeders:

```bash
php artisan migrate:fresh --seed
```

El `DatabaseSeeder` genera mas de 10,000 registros en total. La carga aproximada supera las 37,000 filas entre canciones, creditos, conciertos y setlists.

6. Ejecuta las consultas Eloquent del laboratorio:

```bash
php artisan kpop:demo-queries
```

Ese comando esta en `routes/console.php` e incluye 5 consultas con relaciones, filtros, ordenamiento y una consulta con eager loading justificado en comentario para evitar N+1.

## Archivos importantes

- Migraciones: `database/migrations/`
- Modelos: `app/Models/`
- Seeder: `database/seeders/DatabaseSeeder.php`
- Consultas Eloquent: `routes/console.php`

## Tareas manuales que debes hacer

Como esta carpeta inicio vacia y no habia PHP/Composer en la terminal:

1. Instala PHP y Composer si aun no los tienes.
2. Ejecuta `composer install`.
3. Copia `.env.example` a `.env`.
4. Ejecuta `php artisan key:generate`.
5. Crea `database/database.sqlite` si usaras SQLite.
6. Ejecuta `php artisan migrate:fresh --seed`.
7. Ejecuta `php artisan kpop:demo-queries` para evidenciar las consultas.

Si tu profesor exige un repositorio Git, inicializalo despues de instalar/probar:

```bash
git init
git add .
git commit -m "Laboratorio Laravel Eloquent dominio K-pop"
```

## Archivos de entorno y dependencias

- `composer.json`: si es parte del proyecto; declara Laravel y sus paquetes.
- `composer.lock`: si conviene versionarlo; fija versiones exactas para que todos instalen lo mismo.
- `vendor/`: no se versiona; se genera con `composer install`.
- `composer.phar`: no es necesario en este proyecto si usas Docker o Composer global.
- `composer-setup.php`: no es necesario; solo fue un instalador temporal de Composer.
