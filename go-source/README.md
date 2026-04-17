# 🐹 Go Reporting Engine (Sidecar Service)

This is the "Muscle" of the Laravel Go Reporting Engine. It is a zero-dependency Go service designed to execute SQL queries and stream JSON results directly from MySQL with constant memory usage.

---

## 🛠 Features
- **Row-by-Row Streaming**: Uses `json.Encoder` to stream records immediately as they are read from the DB.
- **Cross-Platform**: Compiled binaries for Linux, macOS, and Windows.
- **Security-First**: Integrated SQL validator ensuring only safe `SELECT` queries are executed.
- **Shared Secret Auth**: Protected by `X-Internal-Key` header authentication.

---

## 🏗 Supported Databases
> [!IMPORTANT]
> **MySQL only.** This sidecar engine is optimized for the MySQL wire protocol and uses the `go-sql-driver/mysql` driver. Support for other databases is not currently implemented.


---

## 🚀 Build Instructions

You must compile the service into the Laravel package's `bin/` directory.

### Linux (AMD64)
```bash
GOOS=linux GOARCH=amd64 go build -ldflags="-s -w" -o ../bin/report-service-linux main.go
```

### macOS (Intel/M1/M2)
```bash
GOOS=darwin GOARCH=amd64 go build -ldflags="-s -w" -o ../bin/report-service-macos main.go
```

### Windows
```bash
GOOS=windows GOARCH=amd64 go build -ldflags="-s -w" -o ../bin/report-service-windows.exe main.go
```

---

## 🛡 Security Validator
The `query/builder.go` implements a strict security layer:
1. **Starts-with Check**: Only queries starting with `SELECT` (case-insensitive) are allowed.
2. **Whole-word Blacklist**: Regex-based word boundary checking (`\bWORD\b`) prevents destructive commands.
3. **Blacklisted Keywords**: `DELETE`, `UPDATE`, `DROP`, `TRUNCATE`, `INSERT`, `ALTER`, `CREATE`, `GRANT`, `REVOKE`.

---

## 📡 API Reference

### `POST /init`
Initialize the database connection pool.
```json
{
  "database": {
    "host": "127.0.0.1",
    "username": "root",
    "password": "secret_password",
    "dbname": "my_database"
  }
}
```

### `POST /report`
Execute a query and start streaming JSON.
```json
{
  "sql": "SELECT id, name FROM reports WHERE status = ?",
  "bindings": ["completed"]
}
```

---

## 🧪 Testing & Utility
- **Run Tests**: `./run_tests.sh` (includes unit and integration tests).
- **Stop Service**: `./stop_engine.sh` (Safely kills any running instances).

---

## 📄 License
MIT
