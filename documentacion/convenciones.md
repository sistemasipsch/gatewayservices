# Convenciones de Desarrollo

## Objetivo

Este documento define las convenciones oficiales para el desarrollo del API Gateway.

Todo nuevo módulo, funcionalidad o componente deberá respetar estas reglas con el fin de mantener una arquitectura uniforme, escalable y fácil de mantener.

---

# Idioma

Todo el código desarrollado para el proyecto deberá escribirse en español.

Aplica para:

* Clases.
* Interfaces.
* Casos de Uso.
* DTOs.
* Variables.
* Métodos.
* Enumeraciones.
* Excepciones.
* Repositorios.
* Servicios propios del proyecto.

No aplica para:

* Clases de Laravel.
* Librerías de terceros.
* Estándares internacionales (HTTP, JSON, UUID, API, Cache, Middleware, etc.).

---

# Módulos

Cada funcionalidad deberá pertenecer a un módulo.

No se permitirá compartir lógica entre módulos sin utilizar interfaces o componentes del módulo **Compartido**.

Ejemplo:

```text
Modulos/

Autenticacion/

Gateway/

Clientes/

Auditoria/

Cache/

Compartido/
```

---

# Casos de Uso

Los Casos de Uso serán los responsables de coordinar la lógica de la aplicación. Cada Caso de Uso deberá representar una única acción del sistema.

Podrán utilizar:

* Interfaces.
* Repositorios.
* Clientes HTTP.
* Servicios internos.

No deberán depender directamente de los Controladores.

Correcto:

```text
ValidarApiKey
RegistrarAuditoria
ObtenerRespuestaCache
ReenviarPeticion
```

Incorrecto:

```text
ProcesarTodo
GatewayService
AdministrarClientes
```

---

# Controladores

Los Controladores únicamente deberán:

* Recibir la petición.
* Validar la entrada mediante Requests.
* Invocar un Caso de Uso.
* Retornar la respuesta.

No deberán contener:

* Lógica de negocio.
* Consultas a la base de datos.
* Consumo directo de servicios externos.

---

# Repositorios

Toda operación sobre la base de datos deberá realizarse mediante Repositorios.

No se permitirá utilizar modelos Eloquent directamente desde los Casos de Uso.

---

# Cliente HTTP

Toda comunicación con servicios externos deberá realizarse mediante un Cliente HTTP propio del Gateway.

No se permitirá utilizar directamente el cliente HTTP de Laravel fuera de la capa de Infraestructura.

---

# DTO

Se deberá utilizar un DTO cuando:

* Existan más de tres parámetros relacionados.
* Se intercambie información entre capas.
* Se desee evitar arreglos sin estructura.

No se deberán utilizar arreglos asociativos como contratos internos.

---

# Interfaces

Se crearán interfaces cuando:

* Exista más de una implementación posible.
* Se requiera desacoplar la lógica de negocio.
* Se implemente el patrón Repositorio.

---

# Middleware

Los Middleware únicamente podrán encargarse de responsabilidades transversales.

Ejemplos:

* API Key.
* Rate Limit.
* Logging.
* Auditoría.
* Validaciones generales.

No deberán contener lógica funcional del Gateway.

---

# Caché

Toda lógica relacionada con caché deberá implementarse exclusivamente dentro del módulo Cache.

No se permitirá utilizar directamente la fachada Cache desde otros módulos.

---

# Base de Datos

Las tablas deberán nombrarse utilizando **snake_case**.

Ejemplo:

```text
clientes_api

auditoria_peticiones

configuraciones
```

Las llaves foráneas deberán finalizar en `_id`.

Ejemplo:

```text
cliente_api_id

configuracion_id
```

---

# Variables de Entorno

Toda configuración deberá obtenerse desde variables de entorno.

No se permitirá escribir valores sensibles directamente en el código.

Ejemplos:

* URL de servicios.
* API Keys.
* Timeouts.
* Configuración del caché.

---

# Dependencias

Siempre deberá preferirse una solución oficial de Laravel antes de instalar una dependencia externa.

Toda nueva dependencia deberá estar debidamente justificada.

---

# Errores

Las excepciones deberán ser específicas.

Correcto:

```text
ApiKeyInvalidaException

ClienteNoAutorizadoException

ServicioExternoException
```

Incorrecto:

```text
Exception

RuntimeException
```

---

# Logging

No deberán registrarse:

* API Keys.
* Tokens.
* Contraseñas.
* Información sensible.

Únicamente deberá registrarse la información necesaria para auditoría y diagnóstico.

---

# Principios

Todo desarrollo deberá cumplir los siguientes principios:

* Responsabilidad Única (SRP).
* Abierto/Cerrado (OCP).
* Sustitución de Liskov (LSP).
* Segregación de Interfaces (ISP).
* Inversión de Dependencias (DIP).
* DRY.
* KISS.
* Clean Code.

---

# Regla General

Antes de desarrollar una nueva funcionalidad se deberá verificar:

* ¿Existe ya un módulo para esta responsabilidad?
* ¿Existe un Caso de Uso similar?
* ¿Debe reutilizarse un DTO existente?
* ¿Existe una interfaz que pueda reutilizarse?
* ¿La implementación respeta la arquitectura definida?

Si la respuesta es sí, deberá reutilizarse la estructura existente antes de crear nuevos componentes.
