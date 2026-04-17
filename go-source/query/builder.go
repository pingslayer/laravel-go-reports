package query

import (
	"fmt"
	"go-report-service/config"
	"regexp"
	"strings"
)

// BuildQuery validates the incoming raw SQL for safety and returns it.
func BuildQuery(cfg config.ReportConfig) (string, []interface{}, error) {
	if cfg.Sql == "" {
		return "", nil, fmt.Errorf("no SQL query provided")
	}

	upperSql := strings.TrimSpace(strings.ToUpper(cfg.Sql))

	// Security: Only SELECT queries are permitted
	if !strings.HasPrefix(upperSql, "SELECT") {
		return "", nil, fmt.Errorf("only SELECT queries are allowed")
	}

	// Security: Strictly block destructive SQL keywords using word boundaries
	blacklist := []string{
		"DELETE", "UPDATE", "DROP", "TRUNCATE",
		"INSERT", "ALTER", "CREATE", "GRANT", "REVOKE",
	}

	for _, word := range blacklist {
		re := regexp.MustCompile(fmt.Sprintf(`(?i)\b%s\b`, word))
		if re.MatchString(cfg.Sql) {
			return "", nil, fmt.Errorf("security violation: dangerous keyword '%s' detected", word)
		}
	}

	return cfg.Sql, cfg.Bindings, nil
}
