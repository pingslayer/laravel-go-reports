package tests

import (
	"os"
	"testing"
	"go-report-service/config"
	"go-report-service/db"
	"go-report-service/query"
)

func TestRealDBQuery(t *testing.T) {
	if os.Getenv("TEST_REAL_DB") != "1" {
		t.Skip("Skipping live DB test. Run with TEST_REAL_DB=1 go test ./tests/...")
	}

	dsnHost := os.Getenv("TEST_DB_HOST")
	if dsnHost == "" {
		dsnHost = "127.0.0.1:33006"
	}
	dsnUser := os.Getenv("TEST_DB_USER")
	if dsnUser == "" {
		dsnUser = "root"
	}
	dsnPass := os.Getenv("TEST_DB_PASS")
	if dsnPass == "" {
		dsnPass = "Qwerty123_"
	}
	dsnName := os.Getenv("TEST_DB_NAME")
	if dsnName == "" {
		dsnName = "sampel"
	}

	// 1. Initialize the live database connection
	err := db.InitConnection(config.DBConfig{
		Host:     dsnHost,
		Username: dsnUser,
		Password: dsnPass,
		DBName:   dsnName,
	})
	if err != nil {
		t.Fatalf("Failed to connect to real db: %v", err)
	}

	database, _ := db.GetDB()

	// 2. Test the raw SQL tunnel against the existing database
	cfg := config.ReportConfig{
		Sql:      "SELECT id, name, email, amount, status, created_at FROM reports WHERE status = ? LIMIT 10",
		Bindings: []interface{}{"completed"},
	}

	q, args, err := query.BuildQuery(cfg)
	if err != nil {
		t.Fatalf("Build Error: %v", err)
	}

	rows, err := database.Query(q, args...)
	if err != nil {
		t.Fatalf("SQL Execution failed: %v", err)
	}
	defer rows.Close()

	// 3. Read the payload results dynamically!
	var count int
	for rows.Next() {
		count++
		var id int
		var name, email, status string
		var amount float64
		// The timestamp comes back as either a string or []byte natively based on parseTime format
		var createdAt interface{} 
		err := rows.Scan(&id, &name, &email, &amount, &status, &createdAt)
		if err != nil {
			t.Fatalf("Row scan failed: %v", err)
		}
		
		t.Logf("Fetched Matching Live Record: ID=%d, Name=%s, Amount=%.2f, Status=%s", id, name, amount, status)
		
		if status != "completed" {
			t.Errorf("Expected status 'completed', got %s", status)
		}
	}

	t.Logf("Successfully fetched %d matching rows from live dataset!", count)
}
