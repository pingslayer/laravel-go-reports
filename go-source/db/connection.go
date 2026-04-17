package db

import (
	"database/sql"
	"fmt"
	"sync"
	"time"

	_ "github.com/go-sql-driver/mysql"
	"go-report-service/config"
)

var (
	pool        *sql.DB
	initialized bool
	mu          sync.RWMutex
)

// InitConnection sets up the database connection pool using the provided config.
func InitConnection(cfg config.DBConfig) error {
	mu.Lock()
	defer mu.Unlock()

	if pool != nil {
		pool.Close()
	}

	dsn := fmt.Sprintf("%s:%s@tcp(%s)/%s?parseTime=true", cfg.Username, cfg.Password, cfg.Host, cfg.DBName)
	
	db, err := sql.Open("mysql", dsn)
	if err != nil {
		return err
	}

	// Optimize connection pooling for streaming
	db.SetMaxOpenConns(25)
	db.SetMaxIdleConns(25)
	db.SetConnMaxLifetime(5 * time.Minute)

	if err := db.Ping(); err != nil {
		return err
	}

	pool = db
	initialized = true
	return nil
}

// GetDB returns the database connection pool if initialized.
func GetDB() (*sql.DB, bool) {
	mu.RLock()
	defer mu.RUnlock()
	return pool, initialized
}

// IsInitialized checks if the database connection has been established.
func IsInitialized() bool {
	mu.RLock()
	defer mu.RUnlock()
	return initialized
}
