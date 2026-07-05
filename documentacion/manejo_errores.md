# Manejo de Errores

## Objetivo

Definir un mecanismo uniforme para el manejo de errores dentro del API Gateway.

Toda respuesta de error deberá mantener una estructura consistente y facilitar el diagnóstico sin exponer información sensible.

---

# Principios

El Gateway deberá:

* Manejar todas las excepciones de forma controlada.
* Retornar mensajes claros para el consumidor.
* No exponer información interna del sistema.
* Mantener consistencia en todas las respuestas.
* Registrar el error para auditoría cuando sea necesario.

---

# Estructura de Respuesta

Toda respuesta de error deberá seguir el siguiente formato:

```json id="vn6lpr"
{
    "estado": false,
    "mensaje": "API Key inválida.",
    "codigo": 401
}
```

Cuando sea necesario podrá incluir información adicional:

```json id="vk5f6k"
{
    "estado": false,
    "mensaje": "No fue posible comunicarse con el servicio externo.",
    "codigo": 503,
    "detalle": "Servicio temporalmente no disponible."
}
```

El campo `detalle` únicamente podrá utilizarse cuando no exponga información sensible.

---

# Códigos HTTP

## 400 Bad Request

La petición enviada por el cliente es inválida.

Ejemplos:

* JSON mal formado.
* Parámetros incorrectos.
* Content-Type inválido.

---

## 401 Unauthorized

El cliente no se encuentra autenticado.

Ejemplos:

* API Key inexistente.
* API Key inválida.
* API Key ausente.

---

## 403 Forbidden

El cliente está autenticado, pero no tiene permisos para consumir el recurso solicitado.

---

## 404 Not Found

El recurso solicitado no existe.

---

## 405 Method Not Allowed

El método HTTP utilizado no está permitido para el recurso solicitado.

---

## 408 Request Timeout

La petición excedió el tiempo máximo permitido.

---

## 422 Unprocessable Entity

La validación de los datos enviados falló.

---

## 429 Too Many Requests

El cliente superó el límite de peticiones permitido.

---

## 500 Internal Server Error

Ocurrió un error interno del Gateway.

Nunca deberá exponerse la causa real al cliente.

---

## 502 Bad Gateway

La API Java respondió de forma inválida o inesperada.

---

## 503 Service Unavailable

El servicio externo no se encuentra disponible.

---

## 504 Gateway Timeout

El Gateway no recibió respuesta del servicio externo dentro del tiempo configurado.

---

# Registro de Errores

Todo error deberá registrarse mediante el sistema de logging del Gateway.

Se podrá registrar:

* Fecha y hora.
* Cliente.
* Endpoint.
* Método HTTP.
* Código HTTP.
* Tiempo de respuesta.
* Request ID (si aplica).

Nunca deberán registrarse:

* API Keys.
* Tokens.
* Contraseñas.
* Información sensible del cuerpo de la petición.

---

# Excepciones Personalizadas

Cada error deberá representarse mediante una excepción específica.

Ejemplos:

```text id="sq1egh"
ApiKeyInvalidaException

ClienteNoAutorizadoException

PermisoDenegadoException

ServicioExternoException

CacheException
```

No se recomienda lanzar excepciones genéricas cuando exista una excepción específica para el escenario.

---

# Errores del Servicio Externo

Cuando la API Java retorne un error, el Gateway deberá:

1. Registrar el evento.
2. Conservar el código HTTP cuando sea posible.
3. Retornar una respuesta consistente al cliente.
4. No modificar la lógica de negocio del servicio externo.

---

# Validaciones

Toda validación deberá realizarse antes de ejecutar cualquier Caso de Uso.

Si la validación falla, el procesamiento deberá finalizar inmediatamente.

---

# Principios

* Todos los errores deberán tener un código HTTP adecuado.
* Todas las respuestas deberán seguir el mismo formato.
* Nunca se expondrá información sensible.
* Toda excepción deberá ser registrada cuando corresponda.
* El Gateway deberá fallar de forma controlada y predecible.
