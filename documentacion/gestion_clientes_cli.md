# Gestión de Clientes (CLI)

## Objetivo

Dado que el API Gateway no cuenta con una interfaz gráfica (UI) para su administración interna, toda la gestión de los clientes autorizados y sus API Keys se realiza de forma segura mediante comandos de consola (CLI) proporcionados por Artisan.

Estos comandos permiten crear, consultar, actualizar y eliminar clientes sin exponer endpoints administrativos al exterior.

---

## Comandos Disponibles

### 1. Crear Cliente
Crea un nuevo cliente y genera automáticamente su API Key segura.

**Comando:**
```bash
php artisan cliente:crear {nombre} {identificador}
```

* **`nombre`**: El nombre legible del cliente (ej. `"Sistema de Inventario"`).
* **`identificador`**: El identificador único del cliente en el sistema (ej. `inventario`). Este valor se usa en el header `X-Client-ID`.

**Nota de Seguridad:** La API Key plana solo se mostrará **una única vez** en la consola. El Gateway almacena internamente un hash seguro (SHA-256) y no puede recuperar la clave original.

---

### 2. Listar Clientes
Muestra una tabla con todos los clientes registrados en la base de datos y su estado actual.

**Comando:**
```bash
php artisan cliente:listar
```

---

### 3. Ver Detalle de Cliente
Muestra toda la información detallada de un cliente específico utilizando su identificador.

**Comando:**
```bash
php artisan cliente:ver {identificador}
```

---

### 4. Actualizar Cliente
Permite modificar el nombre o cambiar el estado (activar/desactivar) de un cliente existente.

**Comando:**
```bash
php artisan cliente:actualizar {identificador} [opciones]
```

**Opciones:**
* `--nombre="Nuevo Nombre"`: Cambia el nombre del cliente.
* `--estado="activo|inactivo"`: Cambia el estado operativo del cliente. Si un cliente está inactivo, el Gateway rechazará sus peticiones.

*Ejemplo:*
```bash
php artisan cliente:actualizar inventario --estado=inactivo
```

---

### 5. Regenerar API Key
Invalida inmediatamente la API Key actual del cliente, genera una nueva y actualiza el hash en la base de datos. 

**Comando:**
```bash
php artisan cliente:regenerar-key {identificador}
```

*El sistema pedirá confirmación antes de ejecutar la acción, ya que cualquier integración existente con la API Key anterior dejará de funcionar.*

---

### 6. Eliminar Cliente
Elimina permanentemente a un cliente y todos sus registros (incluyendo permisos y configuraciones) de la base de datos.

**Comando:**
```bash
php artisan cliente:eliminar {identificador}
```

*El sistema pedirá confirmación, ya que esta acción es irreversible y eliminará el acceso del cliente por completo.*

---

## Gestión de Permisos

Por defecto, los clientes creados **no tienen acceso a ningún endpoint**. Es necesario otorgarles permisos explícitos.

### 7. Otorgar Permiso
Permite a un cliente acceder a un endpoint específico.

**Comando:**
```bash
php artisan cliente:otorgar-permiso {identificador} {endpoint} {metodo?}
```
* **`endpoint`**: La ruta sin barra inicial (ej. `api/terceros/buscar`). Puedes usar `*` para otorgar acceso a cualquier ruta.
* **`metodo`**: El método HTTP (`GET`, `POST`, etc.). Por defecto es `GET`. Puedes usar `*` para todos los métodos.

### 8. Revocar Permiso
Elimina un permiso asignado previamente a un cliente.

**Comando:**
```bash
php artisan cliente:revocar-permiso {identificador} {endpoint} {metodo?}
```

### 9. Listar Permisos
Muestra todos los endpoints a los que un cliente tiene acceso autorizado.

**Comando:**
```bash
php artisan cliente:listar-permisos {identificador}
```

---

## Consideraciones de Arquitectura
* Todos estos comandos interactúan exclusivamente con la capa de **Casos de Uso** (Aplicación), respetando la Clean Architecture del proyecto.
* Ninguna API Key viaja ni se expone mediante los logs de la consola.
* Los comandos no alteran los endpoints expuestos del Gateway documentados en Swagger. Swagger se reserva **únicamente** para los endpoints HTTP orientados al exterior.
* El acceso a los recursos está denegado por defecto. El middleware `auth.permisos` validará en cada petición si el cliente posee el permiso en la base de datos (tabla `permisos_clientes_api`).


