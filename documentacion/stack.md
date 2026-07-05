# Stack Tecnológico

## Objetivo

Este documento define las tecnologías oficiales utilizadas por el proyecto. Todas las nuevas funcionalidades y contribuciones deberán respetar estas versiones, salvo que exista una actualización aprobada.

---

# Backend

| Tecnología | Versión |
| ---------- | ------- |
| PHP        | 8.2.x   |
| Laravel    | 12.x    |
| Composer   | 2.x     |

---

# Servidor Web

* Nginx (Recomendado)
* Apache 2.4+ (Compatible)

---

# Caché

Se utilizará el sistema de caché de Laravel.

Drivers recomendados:

* Redis (Producción)
* File (Desarrollo)
* Database (Opcional)

---

# Cliente HTTP

Las comunicaciones con servicios externos deberán realizarse utilizando el **HTTP Client** nativo de Laravel (`Illuminate\Http\Client`).

No se permitirá el uso de cURL nativo ni librerías HTTP externas, salvo aprobación del equipo.

---

# Formato de datos

* JSON
* UTF-8
* Content-Type: `application/json`

---

## Autenticación y Autorización

El acceso al API Gateway se realizará mediante **API Key** y la identificación del sistema consumidor mediante un **Client ID**.

Cada cliente autorizado deberá enviar ambas cabeceras en la solicitud.

### Headers requeridos

```http
X-Client-ID: <CLIENT_ID>
X-API-Key: <API_KEY>
```

* **X-API-Key:** Utilizado para autenticar el cliente.
* **X-Client-ID:** Utilizado para identificar el sistema consumidor.

### Responsabilidades del Gateway

* Validar la API Key y el Client ID antes de procesar cualquier petición.
* Rechazar solicitudes con credenciales inválidas, inexistentes o inactivas.
* No exponer la API Key en logs ni respuestas.
* Mantener las claves y configuraciones fuera del código fuente mediante variables de entorno o un mecanismo seguro de configuración.

Toda petición que no incluya credenciales válidas deberá responder con el código HTTP **401 Unauthorized** (o **403 Forbidden** si está autenticado pero no tiene permisos para el endpoint solicitado).


---

# Registro de Logs

Se utilizará el sistema de logging nativo de Laravel.

Canales configurables mediante `config/logging.php`.

---

# Variables de entorno

Toda configuración deberá almacenarse en el archivo `.env`.

Ejemplos:

* URL de servicios externos.
* Tokens.
* Claves API.
* Timeouts.
* Configuración del caché.

No se permitirá almacenar información sensible directamente en el código fuente.

---

# Estándares

* PSR-12
* Laravel Coding Standards
* Namespaces PSR-4

---

# Dependencias

Antes de incorporar una nueva dependencia deberán cumplirse los siguientes criterios:

* Resolver un problema real.
* Tener mantenimiento activo.
* Contar con documentación oficial.
* Ser compatible con Laravel 12.
* Evitar duplicar funcionalidades ya disponibles en Laravel.

---

# Base de datos

El Gateway no requiere una base de datos para su funcionamiento básico.

Solo se permitirá incorporar una base de datos cuando exista una necesidad funcional claramente justificada, como:

* Auditoría.
* Persistencia de configuraciones.
* Colas.
* Métricas.
* Otros requerimientos técnicos.

---

# Filosofía

Siempre que Laravel ofrezca una solución oficial, esta tendrá prioridad sobre paquetes de terceros.

El objetivo es mantener un proyecto ligero, mantenible y fácil de actualizar.
