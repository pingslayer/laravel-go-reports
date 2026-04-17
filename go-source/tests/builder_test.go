package tests

import (
	"testing"
	"go-report-service/config"
	"go-report-service/query"
)

func TestSQLValidator(t *testing.T) {
	tests := []struct {
		name    string
		sql     string
		valid   bool
	}{
		{
			name:  "Valid SELECT",
			sql:   "SELECT id, name FROM users WHERE status = ?",
			valid: true,
		},
		{
			name:  "Valid lowercase select",
			sql:   "select id from reports",
			valid: true,
		},
		{
			name:  "Blocked DELETE",
			sql:   "DELETE FROM users",
			valid: false,
		},
		{
			name:  "Blocked UPDATE",
			sql:   "UPDATE users SET status = 'hacked'",
			valid: false,
		},
		{
			name:  "Blocked DROP",
			sql:   "SELECT * FROM reports; DROP TABLE users",
			valid: false,
		},
		{
			name:  "Blocked CREATE",
			sql:   "CREATE TABLE backdoors (id int)",
			valid: false,
		},
		{
			name:  "Blocked non-SELECT start",
			sql:   "  INSERT INTO reports ...",
			valid: false,
		},
	}

	for _, tt := range tests {
		t.Run(tt.name, func(t *testing.T) {
			cfg := config.ReportConfig{
				Sql:      tt.sql,
				Bindings: []interface{}{},
			}
			_, _, err := query.BuildQuery(cfg)
			if (err == nil) != tt.valid {
				t.Errorf("Test '%s' failed: expected valid=%v, got err=%v", tt.name, tt.valid, err)
			}
		})
	}
}
