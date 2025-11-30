---
name: InternalREST
description: Crear API interna versión v1 con JWT para el SaaS
invokable: true
---

Crear una API REST interna con JWT:

1. Carpeta: /api/v1/
2. JWT login:
   - POST /auth/login
   - POST /auth/refresh
3. Endpoints:
   - GET /user/profile
   - GET /reviews/{id}
   - GET /ormcx/analyze/{business_id}
4. Middleware JWT verificado.
5. Archivo env.php para keys seguras.
6. Usar JSON de salida, sin HTML.
7. No romper dashboard.
8. Mostrar diffs antes de aplicar.
