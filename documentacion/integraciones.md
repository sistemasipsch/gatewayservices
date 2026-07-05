# Integraciones

## Objetivo

Definir el estándar para la integración de servicios externos dentro del API Gateway.

Toda nueva integración deberá seguir la arquitectura establecida, garantizando consistencia, reutilización y bajo acoplamiento.

---

# Principios

Toda integración deberá cumplir los siguientes principios:

* Ser independiente.
* Ser reutilizable.
* No contener lógica de negocio.
* Ser fácilmente reemplazable.
* Ser desacoplada del framework cuando sea posible.

---

# Integraciones Actuales

Actualmente el Gateway integra los siguientes servicios:

| Servicio          | Estado |
| ----------------- | ------ |
| API Java (KubApp) | Activo |

---

# Integraciones Futuras

La arquitectura permitirá incorporar nuevos servicios sin modificar la estructura del Gateway.

Ejemplos:

* Servicio de Correos.
* Servicio de Notificaciones.
* Servicio de Archivos.
* ERP.
* Servicios REST externos.

---

# Estructura

Cada integración deberá organizarse dentro de su propio módulo o carpeta de infraestructura.

Ejemplo:

```text id="k61k8j"
Infraestructura/

ClientesHttp/

KubApp/

ClienteKubApp.php

Correo/

ClienteCorreo.php

Notificaciones/

ClienteNotificaciones.php
```

---

# Cliente HTTP

Toda comunicación con servicios externos deberá realizarse mediante un Cliente HTTP.

No se permitirá consumir servicios externos directamente desde:

* Controllers.
* Casos de Uso.
* Repositorios.

---

# Flujo de Integración

```text id="rtm4iw"
Cliente

↓

Controller

↓

Caso de Uso

↓

Cliente HTTP

↓

Servicio Externo

↓

Cliente HTTP

↓

Caso de Uso

↓

Controller

↓

Cliente
```

---

# Configuración

Toda integración deberá obtener su configuración mediante variables de entorno.

Ejemplos:

```env id="njlwmk"
KUBAPP_URL=

KUBAPP_TIMEOUT=

CORREO_URL=

CORREO_TIMEOUT=
```

No se permitirá definir URLs o credenciales directamente en el código.

---

# Timeouts

Cada integración deberá definir un tiempo máximo de espera.

No se permitirán solicitudes sin timeout configurado.

---

# Manejo de Errores

Cada integración deberá:

* Detectar errores de comunicación.
* Registrar el evento.
* Lanzar excepciones específicas.
* Retornar respuestas controladas.

Nunca deberá exponer errores internos del servicio externo.

---

# DTO

Toda información intercambiada entre el Gateway y un servicio externo deberá representarse mediante DTOs cuando la complejidad de los datos lo requiera.

No se recomienda intercambiar arreglos asociativos entre capas.

---

# Reintentos

Los reintentos deberán utilizarse únicamente cuando exista una justificación técnica.

Ejemplos:

* Error temporal de red.
* Timeout.
* Servicio momentáneamente no disponible.

No deberán realizarse reintentos sobre errores de autenticación o validación.

---

# Auditoría

Toda integración podrá registrar:

* Servicio consumido.
* Endpoint.
* Método HTTP.
* Tiempo de respuesta.
* Código HTTP.
* Estado de la operación.

---

# Buenas Prácticas

* Mantener cada integración aislada.
* Centralizar el consumo HTTP.
* Reutilizar componentes comunes.
* Evitar duplicar lógica entre integraciones.
* Configurar timeouts adecuados.
* Implementar manejo uniforme de errores.

---

# Restricciones

No se permitirá:

* Consumir servicios externos desde Controllers.
* Duplicar Clientes HTTP.
* Hardcodear URLs.
* Implementar lógica de negocio dentro de las integraciones.
* Acoplar una integración a otra.

---

# Principio Fundamental

El API Gateway actúa como intermediario entre los clientes y los servicios externos.

Las integraciones únicamente son responsables de establecer la comunicación técnica con dichos servicios.

Toda regla de negocio continuará siendo responsabilidad del servicio externo correspondiente.
