# Flujo de una Petición

## Objetivo

Definir el flujo oficial que seguirá toda petición dentro del API Gateway.

Toda nueva funcionalidad deberá respetar este flujo. No se permitirá omitir pasos ni alterar el orden establecido, salvo que exista una justificación técnica documentada.

---

# Flujo General

```text
Cliente
    │
    ▼
Middleware
    │
    ├── Validar API Key
    ├── Validar Cliente
    ├── Verificar permisos
    └── Aplicar Rate Limit
    │
    ▼
Controller
    │
    ▼
Caso de Uso
    │
    ├── Consultar Caché
    │       │
    │       ├── Existe
    │       │      │
    │       │      ▼
    │       │   Retornar respuesta
    │       │
    │       └── No existe
    │
    ▼
Cliente HTTP
    │
    ▼
API Java (KubApp)
    │
    ▼
Guardar en Caché (si aplica)
    │
    ▼
Registrar Auditoría
    │
    ▼
Retornar Respuesta
```

---

# Descripción del Flujo

## 1. Recepción de la petición

El Gateway recibe una solicitud HTTP proveniente de un cliente autorizado.

Toda petición deberá ingresar inicialmente por la capa de Presentación.

---

## 2. Middleware

Antes de ejecutar cualquier lógica se deberán realizar las siguientes validaciones:

* API Key.
* Cliente activo.
* Permisos del cliente.
* Rate Limiting.
* Validaciones generales.

Si alguna validación falla, la petición finalizará inmediatamente.

---

## 3. Controller

El Controller únicamente deberá:

* Recibir la petición.
* Invocar el Caso de Uso correspondiente.
* Retornar la respuesta.

No deberá contener lógica de negocio.

---

## 4. Caso de Uso

El Caso de Uso será responsable de coordinar el procesamiento de la petición.

Podrá interactuar con:

* Caché.
* Repositorios.
* Clientes HTTP.
* Servicios internos.

---

## 5. Caché

Antes de consumir un servicio externo se deberá verificar si la respuesta existe en caché.

Si existe:

* Se retornará inmediatamente.

Si no existe:

* Se continuará con el flujo normal.

---

## 6. Cliente HTTP

Será el único componente autorizado para comunicarse con la API Java u otros servicios externos.

Toda comunicación deberá realizarse desde la capa de Infraestructura.

---

## 7. API Java

El Gateway enviará la petición al servicio correspondiente.

No deberá modificar la lógica de negocio implementada por la API Java.

---

## 8. Respuesta

Si la respuesta es cacheable:

* Se almacenará utilizando el mecanismo de caché configurado.

Posteriormente será enviada al cliente.

---

## 9. Auditoría

Toda petición procesada podrá registrar información como:

* Cliente.
* Endpoint.
* Método HTTP.
* Código de respuesta.
* Tiempo de ejecución.
* Dirección IP.
* Fecha y hora.

Nunca deberán registrarse datos sensibles.

---

# Flujo Resumido

```text
Cliente

↓

Middleware

↓

Controller

↓

Caso de Uso

↓

Cache

↓

Cliente HTTP

↓

API Java

↓

Cache (Guardar)

↓

Auditoría

↓

Cliente
```

---

# Reglas

* Toda petición deberá pasar por el Middleware.
* Ningún Controller podrá comunicarse directamente con la API Java.
* Toda comunicación externa deberá realizarse mediante un Cliente HTTP.
* La caché deberá consultarse antes de consumir un servicio externo, cuando el endpoint lo permita.
* La auditoría deberá ejecutarse al finalizar el procesamiento de la petición.
* Las respuestas deberán mantener el código HTTP retornado por el servicio externo, salvo que el Gateway detecte un error propio.

---

# Excepciones

No todas las peticiones deberán almacenarse en caché.

Por ejemplo:

* POST
* PUT
* PATCH
* DELETE

Estas peticiones podrán invalidar la caché cuando sea necesario para mantener la consistencia de la información.

---

# Principio Fundamental

El API Gateway actúa como intermediario entre los clientes y la API Java.

Su responsabilidad es:

* Validar.
* Proteger.
* Optimizar.
* Auditar.
* Reenviar.

En ningún caso deberá implementar reglas de negocio que correspondan a la API Java.
