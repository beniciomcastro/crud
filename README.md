# PHP and JavaScript HTTP CRUD

This project is a complete CRUD application built with a PHP REST API and a JavaScript frontend using Axios. The application demonstrates communication between the frontend and backend through HTTP requests while following a simple REST architecture.

## Features

- Create, read, update and delete users
- REST API built with PHP
- Frontend built with JavaScript and Axios
- JSON file used as persistent storage
- OpenAPI specification
- Swagger UI documentation
- Docker support for backend and frontend

## Project Structure

```text
crud/
├── crud-api/
│   ├── data/
│   ├── src/
│   ├── Dockerfile
│   └── compose.yaml
│
└── crud-frontend-axios/
    ├── src/
    ├── Dockerfile
    ├── package.json
    └── compose.yaml
```

## Requirements

- PHP 8.1 or newer
- Node.js 18 or newer
- npm
- Docker (optional)

## Running the Backend

Go to the API directory:

```bash
cd crud-api
```

Start the PHP server:

```bash
php -S localhost:8000 -t src/public
```

The API will be available at:

```
http://localhost:8000
```

## Running the Frontend

Go to the frontend directory:

```bash
cd crud-frontend-axios
```

Install the dependencies:

```bash
npm install
```

Start the development server:

```bash
npm run dev
```

The frontend will be available at the address displayed by Vite, usually:

```
http://localhost:5173
```

## API Documentation

Swagger UI:

```
http://localhost:8000/docs.html
```

OpenAPI specification:

```
http://localhost:8000/openapi.json
```

## Available Endpoints

| Method | Endpoint          | Description      |
| ------ | ----------------- | ---------------- |
| GET    | `/api/users`      | List all users   |
| GET    | `/api/users/{id}` | Get a user by ID |
| POST   | `/api/users`      | Create a user    |
| PUT    | `/api/users/{id}` | Update a user    |
| DELETE | `/api/users/{id}` | Delete a user    |

## Data Storage

The application stores data in:

```text
crud-api/data/data.json
```

By default, the project starts with an empty user list.

## Technologies

- PHP
- JavaScript
- Axios
- REST API
- OpenAPI
- Swagger UI
- Docker
- Vite

## License

This project is intended for educational purposes.
