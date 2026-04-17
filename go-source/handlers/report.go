package handlers

import (
	"encoding/json"
	"go-report-service/config"
	"go-report-service/db"
	"go-report-service/query"
	"net/http"
)

func ReportHandler(w http.ResponseWriter, r *http.Request) {
	if r.Method != http.MethodPost {
		http.Error(w, "Method Not Allowed", http.StatusMethodNotAllowed)
		return
	}

	database, isInit := db.GetDB()
	if !isInit || database == nil {
		http.Error(w, "Service not initialized. Call /init first.", http.StatusPreconditionFailed)
		return
	}

	var req config.ReportConfig
	if err := json.NewDecoder(r.Body).Decode(&req); err != nil {
		http.Error(w, "Invalid JSON payload", http.StatusBadRequest)
		return
	}

	q, args, err := query.BuildQuery(req)
	if err != nil {
		http.Error(w, err.Error(), http.StatusBadRequest)
		return
	}

	rows, err := database.Query(q, args...)
	if err != nil {
		http.Error(w, "Query execution failed: "+err.Error(), http.StatusInternalServerError)
		return
	}
	defer rows.Close()

	cols, err := rows.Columns()
	if err != nil {
		http.Error(w, "Failed to get columns: "+err.Error(), http.StatusInternalServerError)
		return
	}

	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(http.StatusOK)

	// Stream array start
	w.Write([]byte("[\n"))

	values := make([]interface{}, len(cols))
	valuePtrs := make([]interface{}, len(cols))
	for i := range cols {
		valuePtrs[i] = &values[i]
	}

	first := true
	for rows.Next() {
		if err := rows.Scan(valuePtrs...); err != nil {
			break // or log it
		}

		rowMap := make(map[string]interface{})
		for i, colName := range cols {
			val := values[i]

			if b, ok := val.([]byte); ok {
				rowMap[colName] = string(b)
			} else {
				rowMap[colName] = val
			}
		}

		rowJSON, err := json.Marshal(rowMap)
		if err != nil {
			continue
		}

		if !first {
			w.Write([]byte(",\n"))
		}
		w.Write(rowJSON)

		// Optional: flush to ensure streaming chunk-by-chunk on the wire
		if f, ok := w.(http.Flusher); ok {
			f.Flush()
		}
		first = false
	}

	if err := rows.Err(); err != nil {
		// Can't write header here since 200 OK was already sent, but could try appending an error somehow.
		// Ignoring for streaming data integrity unless we establish an envelope format.
	}

	// Stream array end
	w.Write([]byte("\n]"))
}
