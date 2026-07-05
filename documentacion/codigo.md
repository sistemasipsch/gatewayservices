# Reglas de Código

## Objetivo

Establecer un estándar de desarrollo para garantizar un código limpio, consistente y fácil de mantener.

---

# Idioma

Todo el código del proyecto deberá estar escrito en **español**, incluyendo:

* Nombres de clases.
* Métodos.
* Variables.
* Controladores.
* Servicios.
* Middleware.
* DTOs.
* Enumeraciones.
* Archivos de configuración propios del proyecto.

Las únicas excepciones serán:

* Clases y componentes propios de Laravel.
* Librerías de terceros.
* Términos técnicos ampliamente aceptados (HTTP, JSON, UUID, API, Cache, Middleware, etc.).

---

# Nomenclatura

## Clases

Utilizar **PascalCase**.

Ejemplo:

```text
ClienteApiService
AutenticacionMiddleware
AuditoriaService
```

---

## Métodos

Utilizar **camelCase**.

Ejemplo:

```text
validarApiKey()
obtenerCliente()
registrarAuditoria()
reenviarPeticion()
```

---

## Variables

Utilizar **camelCase**.

Ejemplo:

```text
$clienteApi
$tiempoRespuesta
$codigoRespuesta
```

---

## Constantes

Utilizar **UPPER_SNAKE_CASE**.

Ejemplo:

```text
TIEMPO_CACHE
MAXIMO_INTENTOS
TIMEOUT_HTTP
```

---

## Archivos

Utilizar el mismo nombre de la clase.

Ejemplo:

```text
ClienteApiService.php
GatewayController.php
AutenticacionMiddleware.php
```

---

## Rutas

Utilizar **kebab-case**.

Ejemplo:

```text
/usuarios
/clientes-api
/permisos
```

---

## Base de Datos

* Tablas en **snake_case**.
* Columnas en **snake_case**.
* Llaves foráneas terminadas en `_id`.

Ejemplo:

```text
clientes_api
auditoria_peticiones

cliente_api_id
codigo_respuesta
tiempo_respuesta_ms
```

---

# Organización

Cada clase deberá tener una única responsabilidad.

No se permitirá concentrar múltiples responsabilidades en una misma clase.

---

# Métodos

* Deben ser pequeños.
* Deben tener nombres descriptivos.
* Deben realizar una única tarea.

---

# Comentarios

Evitar comentarios innecesarios.

El código debe ser lo suficientemente claro para explicar su funcionamiento.

Solo se permitirán comentarios cuando aporten contexto técnico importante.

---

# Principios

Todo desarrollo deberá seguir los principios:

* SOLID.
* DRY (Don't Repeat Yourself).
* KISS (Keep It Simple, Stupid).
* Clean Code.

---

# Dependencias

Antes de instalar una nueva dependencia se deberá verificar si Laravel ya ofrece una solución oficial.

Se priorizarán siempre las herramientas nativas del framework.

---

# Validaciones

Toda entrada de datos deberá validarse antes de ser procesada.

No se permitirá confiar en datos enviados por el cliente.

---

# Errores

Las excepciones deberán manejarse de forma controlada.

No se deberán exponer errores internos ni trazas de la aplicación al cliente.

---

# Formato

El proyecto deberá cumplir con el estándar **PSR-12**.

---

# Filosofía

El objetivo principal es desarrollar un código:

* Claro.
* Simple.
* Legible.
* Mantenible.
* Escalable.
* Consistente.
