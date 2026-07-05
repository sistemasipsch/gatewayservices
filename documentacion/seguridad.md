# Seguridad

## Objetivo

Definir las políticas de seguridad que deberán implementarse en el API Gateway para proteger el acceso a los servicios externos y garantizar la integridad de las comunicaciones.

Todas las funcionalidades desarrolladas deberán cumplir este documento.

---

# Principios

El Gateway deberá garantizar:

* Confidencialidad.
* Integridad.
* Disponibilidad.
* Trazabilidad.
* Acceso controlado.

---

# Autenticación

Toda petición deberá autenticarse mediante una API Key.

Headers requeridos:

```http id="n2tq6r"
X-Client-ID: inventario

X-API-Key: ****************
```

No se permitirá el acceso a ningún endpoint sin una API Key válida.

---

# API Keys

Las API Keys deberán cumplir las siguientes reglas:

* Ser generadas de forma aleatoria.
* Tener alta entropía.
* Entregarse una única vez.
* Almacenarse únicamente como hash.
* Nunca almacenarse en texto plano.
* Nunca registrarse en logs.

Cada cliente deberá poseer su propia API Key.

---

# Clientes

Cada cliente deberá contar con:

* Identificador único.
* API Key.
* Estado (Activo/Inactivo).
* Permisos asociados.

Los clientes inactivos no podrán consumir el Gateway.

---

# Autorización

Una vez autenticado el cliente, el Gateway verificará los permisos asignados.

Cada cliente únicamente podrá consumir los endpoints autorizados.

---

# HTTPS

Todas las comunicaciones deberán realizarse mediante HTTPS.

No se permitirá exponer el Gateway utilizando HTTP en ambientes de producción.

---

# Rate Limiting

El Gateway deberá limitar la cantidad de peticiones permitidas por cliente.

Su objetivo es:

* Evitar abuso del servicio.
* Reducir ataques de fuerza bruta.
* Proteger la API Java.

---

# Validaciones

Toda petición deberá validar como mínimo:

* API Key.
* Cliente.
* Método HTTP.
* Content-Type.
* Headers requeridos.
* Formato JSON.
* Parámetros obligatorios.

Las peticiones inválidas deberán finalizar inmediatamente.

---

# Timeouts

Toda comunicación con servicios externos deberá definir un tiempo máximo de espera.

No se permitirá realizar solicitudes sin timeout configurado.

---

# Logs

Podrán registrarse:

* Cliente.
* Endpoint.
* Método HTTP.
* Código HTTP.
* Tiempo de respuesta.
* Dirección IP.
* Fecha y hora.
* Request ID.

No deberán registrarse:

* API Keys.
* Tokens.
* Contraseñas.
* Información sensible.
* Cuerpo completo de la petición, salvo fines de auditoría previamente autorizados.

---

# Caché

No deberá almacenarse en caché información sensible.

La caché únicamente podrá contener respuestas previamente autorizadas.

---

# Variables de Entorno

Toda información sensible deberá almacenarse mediante variables de entorno.

Ejemplos:

* URLs.
* Timeouts.
* Configuración del Gateway.
* Claves internas.

Nunca deberá incluirse información sensible directamente en el código fuente.

---

# Manejo de Errores

Las respuestas de error no deberán revelar:

* Rutas internas.
* Stack Trace.
* Consultas SQL.
* Excepciones del framework.
* Información del servidor.

Toda respuesta deberá ser controlada.

---

# Auditoría

El Gateway deberá registrar los eventos de seguridad relevantes.

Ejemplos:

* API Key inválida.
* Cliente inactivo.
* Acceso denegado.
* Rate Limit excedido.
* Errores de comunicación con servicios externos.

---

# Buenas Prácticas

* Utilizar siempre HTTPS.
* Rotar las API Keys cuando sea necesario.
* Desactivar clientes que ya no utilicen el Gateway.
* Aplicar el principio de mínimo privilegio.
* Mantener actualizadas las dependencias del proyecto.
* Validar toda entrada proveniente del cliente.

---

# Restricciones

No se permitirá:

* Deshabilitar autenticación.
* Exponer información sensible.
* Omitir validaciones.
* Compartir una misma API Key entre múltiples clientes.
* Acceder directamente a la API Java sin pasar por el Gateway.

---

# Principio Fundamental

Toda petición que ingrese al API Gateway deberá ser considerada como no confiable hasta que el Gateway valide correctamente su autenticación, autorización y cumplimiento de las políticas de seguridad establecidas.
