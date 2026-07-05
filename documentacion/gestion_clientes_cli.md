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

## Consideraciones de Arquitectura
* Todos estos comandos interactúan exclusivamente con la capa de **Casos de Uso** (Aplicación), respetando la Clean Architecture del proyecto.
* Ninguna API Key viaja ni se expone mediante los logs de la consola.
* Los comandos no alteran los endpoints expuestos del Gateway documentados en Swagger. Swagger se reserva **únicamente** para los endpoints HTTP orientados al exterior.
