# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0] - 2024-04-17

### Added
- Initial release of Laravel Go Reports.
- **Eloquent Tunnel Architecture**: Tunnel complex Laravel queries directly to Go for streaming.
- **Go Sidecar Engine**: Zero-dependency binary for high-speed MySQL row-by-row streaming.
- **JSON Streaming**: Constant memory usage even for multi-million row reports.
- **Security Validator**: Strict SELECT-only enforcement with SQL keyword blacklisting.
- **Service Manager**: Automatic binary lifecycle management and OS detection.
- **Facade Support**: Clean `JSONReport` facade for easy integration.
