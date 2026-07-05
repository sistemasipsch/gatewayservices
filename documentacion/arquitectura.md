# Diseño de Arquitectura

## Objetivo

El API Gateway estará organizado bajo una arquitectura modular basada en los principios de Clean Architecture.

Cada módulo será independiente, contendrá su propia lógica y tendrá responsabilidades claramente definidas.

La comunicación entre módulos deberá realizarse mediante interfaces o servicios, evitando dependencias innecesarias.

---

# Estructura General

```text
app/
└── Modulos/
    ├── Autenticacion/
    ├── Gateway/
    ├── Auditoria/
    ├── Cache/
    ├── Clientes/
    ├── Configuracion/
    └── Compartido/
```

Cada módulo podrá contener las siguientes capas.

```text
Modulo/
Clientes

Aplicacion/

CasosUso/

DTO/

Dominio/

Entidades/

Interfaces/

ObjetosValor/

Infraestructura/

ClientesHttp/

Modelos/

Repositorios/

Servicios/

Presentacion/

Controllers/

Requests/

Resources/

Routes/
```

---

# Responsabilidad de las Capas

## Aplicación

Contiene los casos de uso del módulo.

Es la capa encargada de coordinar el flujo de ejecución entre el Dominio y la Infraestructura.

Ejemplos:

* ValidarApiKey
* ReenviarPeticion
* RegistrarAuditoria
* ObtenerRespuestaCache

No contiene reglas de infraestructura.

---

## Dominio

Representa el núcleo del módulo.

Contiene:

* Entidades.
* Objetos de Valor.
* Interfaces.
* Reglas propias del módulo.

El Dominio no debe conocer Laravel ni ninguna tecnología externa.

---

## Infraestructura

Implementa los detalles técnicos.

Ejemplos:

* Modelos Eloquent.
* Repositorios.
* Cliente HTTP de Laravel.
* Redis.
* MySQL.
* Logging.
* Caché.

Toda dependencia con Laravel pertenece a esta capa.

---

## Presentación

Es el punto de entrada del módulo.

Contiene:

* Controllers.
* Requests.
* Resources.
* Rutas.
* Middleware propios del módulo.

Su única responsabilidad es recibir la petición y delegarla a la capa de Aplicación.

---

# Módulos del Gateway

## Autenticación

Responsable de validar las API Keys y controlar el acceso al Gateway.

---

## Gateway

Responsable de recibir la petición, reenviarla al servicio correspondiente y retornar la respuesta al cliente.

Este módulo representa el núcleo funcional del Gateway.

---

## Auditoría

Registra todas las peticiones procesadas por el Gateway.

Permite almacenar información para trazabilidad, monitoreo y diagnóstico.

---

## Cache

Gestiona el almacenamiento temporal de respuestas utilizando Redis o el driver configurado.

---

## Clientes

Administra las aplicaciones autorizadas para consumir el Gateway.

Incluye la gestión de API Keys, permisos y estado de los clientes.

---

## Configuración

Gestiona parámetros internos del Gateway.

Ejemplos:

* Timeouts.
* Configuración de caché.
* URLs de servicios externos.
* Opciones generales.

---

## Compartido

Contiene componentes reutilizables por todos los módulos.

Ejemplos:

* DTOs.
* Excepciones.
* Traits.
* Helpers.
* Enumeraciones.
* Constantes.
* Contratos compartidos.

---

# Flujo de una Petición

```text
Cliente
    │
    ▼
Presentación
    │
    ▼
Aplicación
    │
    ▼
Dominio
    │
    ▼
Infraestructura
    │
    ▼
API Java
```

La respuesta sigue el mismo flujo en sentido contrario hasta llegar al cliente.

---

# Dependencias

Las dependencias deberán respetar el siguiente orden:

```text
Presentación
      │
      ▼
Aplicación
      │
      ▼
Dominio
      ▲
      │
Infraestructura
```

La capa de Dominio nunca deberá depender de Infraestructura ni de Laravel.

---

# Principios

* Cada módulo será independiente.
* Cada módulo tendrá una única responsabilidad.
* El Dominio será independiente del framework.
* La Infraestructura implementará los detalles técnicos.
* La Presentación únicamente recibirá y responderá peticiones.
* La lógica del Gateway residirá en la capa de Aplicación y en el Dominio.
* Ningún módulo accederá directamente a otro módulo sin pasar por sus interfaces públicas.
