package main

import (
	"log"
	"net"
	"net/http"
	"os"

	"go-report-service/handlers"
)

func securityMiddleware(next http.HandlerFunc) http.HandlerFunc {
	expectedKey := os.Getenv("REPORT_ENGINE_SECRET")

	return func(w http.ResponseWriter, r *http.Request) {
		host, _, err := net.SplitHostPort(r.RemoteAddr)
		if err != nil || (host != "127.0.0.1" && host != "::1") {
			http.Error(w, "Forbidden: Only localhost allowed", http.StatusForbidden)
			return
		}

		if expectedKey != "" {
			key := r.Header.Get("X-Internal-Key")
			if key != expectedKey {
				http.Error(w, "Unauthorized: Invalid internal key", http.StatusUnauthorized)
				return
			}
		}

		next(w, r)
	}
}

func main() {
	if os.Getenv("REPORT_ENGINE_SECRET") == "" {
		log.Println("WARNING: REPORT_ENGINE_SECRET environment variable is not set. Security key check will be bypassed if empty.")
	}

	mux := http.NewServeMux()
	mux.HandleFunc("/init", securityMiddleware(handlers.InitHandler))
	mux.HandleFunc("/report", securityMiddleware(handlers.ReportHandler))

	server := &http.Server{
		Addr:    "127.0.0.1:8081",
		Handler: mux,
	}

	log.Println("Starting Embedded Report Engine on", server.Addr)
	if err := server.ListenAndServe(); err != nil {
		log.Fatalf("Server failed: %v", err)
	}
}
