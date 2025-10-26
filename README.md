# Laravel Places API

This is a simple RESTful API built with Laravel 12, PostgreSQL, and Docker.


## Quick start (Docker)

1. Clone repository
```bash
git clone https://github.com/sebagz96/place-api.git
cd place-api
```

2. Copy environment file
```bash
copy .env
```
```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=api-places
DB_USERNAME=postgres
DB_PASSWORD=secret
```

Open `.env` and confirm database settings match the Docker Compose setup (usually DB_HOST=pgsql or the service name used in docker-compose.yml). No further changes are required for the default Docker setup.

3. Start services
```bash
docker compose up -d --build
```
This will build the app image and start the app + postgres containers.

4. Run migrations
Run inside the application container:
```bash
docker compose exec app php artisan migrate
```
If your service name is different (for example `api`), replace `app` with your service name.

5. Install composer dependencies (if not baked into image)
```bash
docker compose exec app composer install
docker-compose exec app php artisan key:generate
```

## Troubleshooting
Error: could not find driver (pgsql)
→ The PostgreSQL driver is missing in the PHP container.

1- Edit your Dockerfile and add:

```
docker-php-ext-install pdo pdo_pgsql
```

2- Rebuild your containers:
```
docker-compose build --no-cache
docker-compose up -d
```

## Run th API

Once everything is up, the API will be accessible at:
```bash
http://localhost:8080/api/v1/places
```
## API Endpoints
| Method     | Endpoint                    | Description               | Example Body (JSON)                                                                               |
| ---------- | --------------------------- | ------------------------- | ------------------------------------------------------------------------------------------------- |
| **GET**    | `/api/v1/places`            | List all places           | —                                                                                                 |
| **GET**    | `/api/v1/places/{id}`       | Retrieve a specific place | —                                                                                                 |
| **POST**   | `/api/v1/places`            | Create a new place        | `{ "name": "São Paulo", "city": "São Paulo", "state": "SP" }`                |
| **PUT**    | `/api/v1/places/{id}`       | Update an existing place  | `{ "name": "Rio de Janeiro", "city": "Rio de Janeiro", "state": "RJ" }`                       |
| **GET**    | `/api/v1/places?name=paulo` | Filter by name            | —                                                                                                 |


## Useful commands

- Start/stop containers
  ```bash
  docker compose up -d
  docker compose down
  ```

- Rebuild
  ```bash
  docker compose build --no-cache
  docker compose up -d
  ```

- Enter container
  ```bash
  docker compose exec app bash
  ```

- Run artisan
  ```bash
  docker compose exec app php artisan <command>
  ```

--- 



Sebastian Gonzalez\
Full Stack Software Engineer\
[GitHub](https://github.com/sebagz96)


