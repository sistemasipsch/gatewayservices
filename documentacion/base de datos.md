# Base de Datos

## Objetivo

La base de datos del API Gateway tiene como propósito almacenar únicamente la información necesaria para el funcionamiento del Gateway.

**No debe almacenar información de negocio proveniente de la API Java (KubApp).**

---

# Motor de Base de Datos

* MySQL 8.0 o superior.

---

# Responsabilidades

La base de datos será utilizada para:

* Gestión de clientes autorizados.
* Almacenamiento seguro de las API Keys.
* Auditoría de peticiones.
* Registro de eventos.
* Configuración del Gateway.
* Métricas de uso.

---

# Tablas Principales

## clientes_api

Representa cada aplicación autorizada para consumir el Gateway.

| Campo         | Descripción                                     |
| ------------- | ----------------------------------------------- |
| id            | Identificador único.                            |
| nombre        | Nombre del sistema o aplicación.                |
| identificador | Identificador único del cliente.                |
| api_key_hash  | Hash de la API Key.                             |
| activo        | Indica si el cliente puede consumir el Gateway. |
| created_at    | Fecha de creación.                              |
| updated_at    | Fecha de actualización.                         |

---

## auditoria_peticiones

Registra cada petición procesada por el Gateway.

| Campo               | Descripción                          |
| ------------------- | ------------------------------------ |
| id                  | Identificador.                       |
| cliente_api_id      | Cliente que realizó la petición.     |
| metodo              | Método HTTP utilizado.               |
| endpoint            | Endpoint solicitado.                 |
| codigo_respuesta    | Código HTTP de respuesta.            |
| tiempo_respuesta_ms | Tiempo de respuesta en milisegundos. |
| direccion_ip        | Dirección IP del cliente.            |
| created_at          | Fecha y hora de la petición.         |

Los registros podrán eliminarse automáticamente según la política de retención definida por la organización.

---

## permisos_clientes_api (Opcional)

Permite controlar los endpoints que cada cliente tiene autorizados para consumir.

| Campo          | Descripción             |
| -------------- | ----------------------- |
| id             | Identificador.          |
| cliente_api_id | Cliente autorizado.     |
| endpoint       | Endpoint permitido.     |
| metodo         | Método HTTP autorizado. |
| created_at     | Fecha de creación.      |

---

## configuraciones (Opcional)

Permite almacenar configuraciones dinámicas del Gateway.

Ejemplos:

* Tiempo de caché.
* Timeout hacia servicios externos.
* Configuración de auditoría.

---

# API Keys

Las API Keys nunca deberán almacenarse en texto plano.

Únicamente se almacenará un hash seguro de cada clave.

Proceso:

1. Se genera una API Key.
2. Se entrega una única vez al cliente.
3. El cliente la almacena en su archivo `.env`.
4. El Gateway almacena únicamente el hash.
5. Cada petición será validada utilizando el hash almacenado.

---

# Relaciones

```text
clientes_api
      │
      ├──────────────┐
      │              │
      ▼              ▼
auditoria_peticiones   permisos_clientes_api
```

---

# Auditoría

Por cada petición procesada se podrá registrar:

* Cliente.
* Endpoint.
* Método HTTP.
* Código de respuesta.
* Tiempo de ejecución.
* Fecha y hora.
* Dirección IP.

No deberán almacenarse datos sensibles como:

* API Keys.
* Tokens.
* Contraseñas.
* Información confidencial enviada en el cuerpo de las peticiones.

---

# Principios

* La base de datos pertenece exclusivamente al API Gateway.
* No reemplaza la base de datos de KubApp.
* Debe mantenerse ligera y enfocada en infraestructura.
* Toda la información almacenada deberá tener un propósito operativo, de seguridad o de auditoría.
