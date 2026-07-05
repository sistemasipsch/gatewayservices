# API Gateway Services

API Gateway centralizado desarrollado en Laravel, diseñado para gestionar, proteger y auditar el tráfico hacia los servicios backend de la organización. 

Este proyecto actúa como una barrera de seguridad de alto rendimiento, aplicando políticas de "Zero Trust" (Confianza Cero), almacenamiento en caché de respuestas y observabilidad completa sobre las peticiones.

## Características Principales

* **Arquitectura Limpia:** Construido bajo los principios de Clean Architecture y DDD (Domain-Driven Design), separando claramente las responsabilidades en módulos independientes.
* **Autenticación Segura:** Exige credenciales obligatorias (`X-Client-ID` y `X-API-Key`) en cada petición. Las API Keys se almacenan de forma segura utilizando hashes criptográficos (SHA-256).
* **Gestión de Permisos:** Sistema de acceso denegado por defecto. Cada cliente requiere autorización explícita a nivel de endpoint y método HTTP para poder consumir recursos.
* **Administración por CLI:** Toda la gestión de clientes, generación de credenciales y asignación de permisos se realiza internamente a través de comandos seguros de consola (Artisan).
* **Caché Inteligente:** Implementa almacenamiento temporal de respuestas para optimizar el rendimiento y evitar la saturación de los sistemas backend.
* **Auditoría Transparente:** Registra automáticamente cada interacción (cliente, endpoint, tiempo de respuesta, IPs y códigos HTTP) utilizando Middleware Terminable, asegurando que la latencia de red no se vea afectada.
* **Documentación Dinámica:** Generación automática de especificaciones OpenAPI (Swagger) para facilitar la integración por parte de los consumidores de la API.

## Requisitos Técnicos

* PHP 8.2+
* MySQL 8.0+
* Composer
* Extensión PDO y OpenSSL activas.

## Instalación y Configuración

1. Clonar el repositorio.
2. Instalar dependencias mediante Composer:
   ```bash
   composer install
   ```
3. Copiar el archivo de entorno:
   ```bash
   cp .env.example .env
   ```
4. Generar la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```
5. Configurar la conexión a la base de datos en el `.env`.
6. Ejecutar las migraciones:
   ```bash
   php artisan migrate
   ```

## Comandos de Administración (CLI)

Dado que este Gateway no posee interfaz gráfica por motivos de seguridad, toda la administración se efectúa mediante consola:

**Clientes y Credenciales:**
* `php artisan cliente:crear {nombre} {identificador}` - Crea un cliente y genera su API Key segura.
* `php artisan cliente:listar` - Muestra todos los clientes registrados.
* `php artisan cliente:regenerar-key {identificador}` - Rota las credenciales de un cliente.
* `php artisan cliente:ver {identificador}` - Detalles técnicos del cliente.
* `php artisan cliente:actualizar {identificador}` - Actualiza el estado (activo/inactivo) o nombre.
* `php artisan cliente:eliminar {identificador}` - Borra un cliente del Gateway.

**Permisos y Accesos:**
* `php artisan cliente:otorgar-permiso {identificador} {endpoint} {metodo}` - Da acceso a una ruta específica.
* `php artisan cliente:revocar-permiso {identificador} {endpoint} {metodo}` - Elimina un acceso.
* `php artisan cliente:listar-permisos {identificador}` - Revisa el mapa de permisos de un cliente.

## Documentación de la API

Una vez el servidor esté en ejecución, la documentación OpenAPI interactiva para los clientes consumidores está disponible en la ruta:
`/api/docs`

## Licencia

Este proyecto es software privativo y confidencial de la organización. Queda estrictamente prohibida su distribución sin autorización expresa.
