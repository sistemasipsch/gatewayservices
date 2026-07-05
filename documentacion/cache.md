# Gestión de Caché

## Objetivo

Definir las reglas para el uso del sistema de caché dentro del API Gateway.

El objetivo principal es reducir el número de peticiones realizadas a los servicios externos, mejorar el tiempo de respuesta y disminuir la carga sobre la API Java.

---

# Principios

El sistema de caché deberá:

* Reducir llamadas repetitivas a servicios externos.
* Mejorar el rendimiento del Gateway.
* Mantener la consistencia de la información.
* Ser transparente para el cliente.

---

# Motor de Caché

El proyecto utilizará el sistema de caché de Laravel.

Motor recomendado:

* Redis.

En ambientes de desarrollo podrá utilizarse otro driver configurado en Laravel.

---

# Flujo de Caché

```text
Cliente

↓

Gateway

↓

Consultar Caché

↓

¿Existe?

├── Sí
│
│   ↓
│
│ Retornar respuesta
│
└── No
    │
    ▼
API Java
    │
    ▼
Guardar en Caché
    │
    ▼
Cliente
```

---

# ¿Qué se puede almacenar?

Podrán almacenarse respuestas de consultas cuya información no cambie constantemente.

Ejemplos:

* Usuarios.
* Configuraciones.
* Catálogos.
* Listados.
* Parámetros generales.

---

# ¿Qué NO se debe almacenar?

No deberán almacenarse respuestas provenientes de operaciones como:

* POST
* PUT
* PATCH
* DELETE

Tampoco deberá almacenarse información sensible.

Ejemplos:

* Tokens.
* API Keys.
* Contraseñas.
* Información confidencial.

---

# Tiempo de Vida

Cada Caso de Uso podrá definir su tiempo de expiración.

Ejemplo:

| Tipo            | Tiempo     |
| --------------- | ---------- |
| Configuraciones | 30 minutos |
| Usuarios        | 10 minutos |
| Catálogos       | 60 minutos |

No deberá utilizarse un único tiempo para todos los recursos.

---

# Convención de Llaves

Las llaves de caché deberán ser descriptivas y seguir una estructura uniforme.

Ejemplos:

```text
usuarios

usuarios:15

usuarios:15:permisos

equipos

equipos:200

configuracion

parametros
```

No se permitirá utilizar nombres ambiguos como:

```text
cache1

datos

temp

respuesta
```

---

# Invalidación

Cuando una operación modifique información existente, deberá invalidarse la caché relacionada.

Ejemplo:

```text
Actualizar Usuario

↓

Eliminar usuarios:15

↓

Eliminar usuarios
```

La siguiente consulta obtendrá la información actualizada desde la API Java.

---

# Responsabilidades

La gestión del caché será responsabilidad exclusiva del módulo **Cache**.

Ningún otro módulo deberá interactuar directamente con el sistema de caché.

---

# Buenas Prácticas

* Utilizar llaves descriptivas.
* Definir tiempos de expiración adecuados.
* Evitar almacenar información innecesaria.
* Invalidar únicamente las llaves afectadas.
* Mantener la consistencia de la información.

---

# Restricciones

No se deberá utilizar el caché cuando:

* La información cambie constantemente.
* Exista riesgo de inconsistencias.
* El servicio externo indique que la respuesta no debe almacenarse.

---

# Principio Fundamental

El sistema de caché es un mecanismo de optimización.

Nunca deberá alterar la lógica de negocio ni modificar las respuestas entregadas por la API Java.

Su única responsabilidad es mejorar el rendimiento y reducir la carga sobre los servicios externos.
