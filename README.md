# 🔒 SQL Injection Practice Lab

### Prerequisites

- **Docker:** Ensure Docker Desktop (or Docker Engine) is installed and running.
- **Docker Compose:** Ensure Docker Compose is installed.

### 1. Launching the Lab (Dynamic Flag)

To ensure a unique challenge every time, the database flag can be set via an environment variable.

1. **Stop Existing Containers (Crucial for fresh data):** If you have run the lab before, you must remove the old database data volume.

   ```bash
   docker-compose down -v
   ```

2. **Start the Lab with a Custom Flag:** Set the `SECRET_FLAG_VALUE` environment variable and start the services.

   ```bash
   SECRET_FLAG_VALUE="FLAG-HACK-ME-1337-UNIQUE" docker-compose up --build -d
   ```

   _Replace the example string with your desired unique flag value._

### 2. Accessing the Application

- **Web Application:** Access the vulnerable application in your browser at:
  [http://localhost:8000](http://localhost:8000)

## 🎯 The Challenge: Vulnerability Overview

The web application provides a simple user search feature.

### Component Details

| Component | Port                          | Technology       | Role                                            |
| :-------- | :---------------------------- | :--------------- | :---------------------------------------------- |
| **web**   | 8000 (host) -> 80 (container) | PHP 8.1 / Apache | Frontend interface, contains the vulnerability. |
| **db**    | Internal                      | MySQL 8.0        | Stores user and sensitive data.                 |

### The Vulnerable Code

The core vulnerability is located in `web/index.php`. The user input from the `q` GET parameter is directly concatenated into the SQL query without proper sanitization:

```php
$q = $_GET['q'];
// INTENTIONALLY VULNERABLE: direct concatenation
$sql = "SELECT username, email, secret_flag FROM users WHERE username = '$q'";
```

### The Goal

The objective is to use a SQL Injection payload in the search field to retrieve the `secret_flag` from users other than the one you query for (e.g., retrieving the flag for all users at once).

## ⚙️ Shutdown

When you are finished practicing, you can stop and clean up the environment:

```bash
docker-compose down
```

To remove the database volume for a complete fresh start (recommended for the next session):

```bash
docker-compose down -v
```
