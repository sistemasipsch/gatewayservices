# Observabilidad

## Objetivo

Definir las estrategias de monitoreo, registro y métricas del API Gateway para facilitar la detección de errores, el análisis del rendimiento y el diagnóstico de incidentes.

La observabilidad deberá permitir conocer el estado del Gateway en todo momento.

---

# Principios

El Gateway deberá proporcionar información suficiente para responder las siguientes preguntas:

* ¿Está funcionando correctamente?
* ¿Qué cliente está consumiendo más recursos?
* ¿Qué servicio externo presenta fallos?
* ¿Qué endpoints son los más utilizados?
* ¿Cuál es el tiempo promedio de respuesta?
* ¿Dónde ocurrió un error?

---

# Componentes

La observabilidad estará compuesta por:

* Logging.
* Auditoría.
* Métricas.
* Request ID.

---

# Logging

El Gateway deberá registrar eventos relevantes para facilitar el diagnóstico.

Ejemplos:

* Inicio de una petición.
* Error de comunicación.
* Timeout.
* Excepción controlada.
* Error interno.

Los logs deberán ser claros y fáciles de interpretar.

---

# Auditoría

La auditoría permitirá conocer el historial de las peticiones realizadas.

Podrá registrar:

* Cliente.
* Endpoint.
* Método HTTP.
* Código HTTP.
* Tiempo de respuesta.
* Fecha y hora.
* Dirección IP.

La auditoría tiene fines de trazabilidad.

---

# Métricas

El Gateway deberá recopilar métricas operativas.

Ejemplos:

* Número total de peticiones.
* Peticiones por cliente.
* Peticiones por endpoint.
* Tiempo promedio de respuesta.
* Errores por servicio.
* Errores por código HTTP.
* Porcentaje de aciertos del caché.
* Porcentaje de fallos del caché.

Estas métricas permitirán evaluar el rendimiento del Gateway.

---

# Request ID

Cada petición deberá generar un identificador único.

Este identificador acompañará la petición durante todo su ciclo de vida.

Ejemplo:

```text id="2a0ldm"
REQ-20260705-8D71F4A2
```

El Request ID deberá registrarse en:

* Logs.
* Auditoría.
* Errores.
* Integraciones.

Esto facilitará el seguimiento de una petición específica.

---

# Tiempos de Respuesta

El Gateway deberá medir el tiempo empleado en cada petición.

Ejemplo:

```text id="hk5x1x"
Tiempo Gateway

Tiempo API Java

Tiempo Total
```

Estos datos permitirán identificar cuellos de botella.

---

# Monitoreo del Caché

Se recomienda registrar:

* Cache Hit.
* Cache Miss.
* Tiempo de lectura.
* Tiempo de escritura.
* Número de invalidaciones.

Estas métricas permitirán evaluar la efectividad del sistema de caché.

---

# Monitoreo de Integraciones

Cada integración deberá registrar:

* Servicio consumido.
* Endpoint.
* Tiempo de respuesta.
* Código HTTP.
* Estado de la comunicación.

Esto facilitará detectar fallos en servicios externos.

---

# Información Sensible

No deberá registrarse:

* API Keys.
* Tokens.
* Contraseñas.
* Cookies.
* Información confidencial.
* Datos personales sensibles.

---

# Retención

Los registros deberán conservarse según las políticas definidas por la organización.

Se recomienda implementar mecanismos de limpieza automática para evitar el crecimiento innecesario del almacenamiento.

---

# Buenas Prácticas

* Mantener logs claros y consistentes.
* Registrar únicamente información útil.
* Evitar duplicar registros.
* Medir tiempos de respuesta.
* Registrar todas las excepciones controladas.
* Utilizar un Request ID para cada petición.

---

# Restricciones

No se permitirá:

* Registrar información sensible.
* Eliminar registros manualmente sin autorización.
* Registrar datos innecesarios.
* Omitir el registro de errores críticos.

---

# Principio Fundamental

La observabilidad no modifica el comportamiento del Gateway.

Su propósito es proporcionar información confiable para monitorear, diagnosticar y mejorar continuamente el rendimiento, la estabilidad y la disponibilidad del sistema.
