# CHANGELOG - Proyecto Papelería

## [2.0.0] - 2026-06-04
### Añadido
- Búsqueda avanzada por parámetros de texto en productos (`GET /api/v2/productos?q=`).
- Estructura de versionado por URL para prevenir fallas en clientes antiguos.

### Cambiado
- La paginación por defecto de productos en la versión 2 se amplió de 15 a 20 elementos por vista.

## [1.0.0] - 2026-05-15
### Añadido
- CRUD completo de productos y categorías de papelería.
- Control de autenticación con Laravel Sanctum.
- Sistema asíncrono de colas (Queue Workers) y envío automatizado de correos con Mailtrap.