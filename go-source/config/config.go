package config

type DBConfig struct {
	Host     string `json:"host"`
	Username string `json:"username"`
	Password string `json:"password"`
	DBName   string `json:"dbname"`
}

type InitRequest struct {
	Database DBConfig `json:"database"`
}

type ReportConfig struct {
	// Raw SQL Tunnel (Eloquent Support)
	Sql      string        `json:"sql"`
	Bindings []interface{} `json:"bindings"`
}
