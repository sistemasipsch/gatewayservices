# Guía de Consumo del API Gateway

Este documento detalla cómo los sistemas externos (otros backends, aplicaciones frontend, etc.) deben autenticarse y consumir los servicios expuestos por este API Gateway.

## Autenticación

El sistema requiere **dos credenciales** enviadas obligatoriamente como **Cabeceras HTTP (Headers)** en cada petición:

1. `X-Client-ID`: El identificador único asignado al cliente.
2. `X-API-Key`: La clave secreta de acceso asociada a ese cliente.

Si alguna de estas dos cabeceras falta o es incorrecta, el Gateway responderá con un error `401 Unauthorized`.

---

## Ejemplos de Consumo desde Otros Backends

A continuación, se muestran ejemplos de cómo realizar peticiones al Gateway utilizando diferentes lenguajes y librerías.

### 1. Usando cURL (Línea de Comandos o Bash)

```bash
curl --location --request GET 'http://gateway.tudominio.com/api/ruta-del-servicio' \
--header 'X-Client-ID: identificador_del_cliente' \
--header 'X-API-Key: tu_api_key_secreta' \
--header 'Accept: application/json'
```

### 2. Usando PHP (Guzzle HTTP Client)

Ideal si estás consumiendo el Gateway desde otro backend hecho en Laravel o PHP puro.

```php
use GuzzleHttp\Client;

$client = new Client();

try {
    $response = $client->request('GET', 'http://gateway.tudominio.com/api/ruta-del-servicio', [
        'headers' => [
            'X-Client-ID' => 'identificador_del_cliente',
            'X-API-Key'   => 'tu_api_key_secreta',
            'Accept'      => 'application/json',
        ]
    ]);

    $data = json_decode($response->getBody(), true);
    // Procesar la respuesta...

} catch (\GuzzleHttp\Exception\ClientException $e) {
    // Manejar errores (Ej. 401 Unauthorized, 403 Forbidden)
    $errorResponse = $e->getResponse()->getBody()->getContents();
}
```

### 3. Usando Node.js / JavaScript (Axios)

Ideal para backends en Express/NestJS o para aplicaciones frontend.

```javascript
const axios = require('axios');

async function consumirGateway() {
    try {
        const response = await axios.get('http://gateway.tudominio.com/api/ruta-del-servicio', {
            headers: {
                'X-Client-ID': 'identificador_del_cliente',
                'X-API-Key': 'tu_api_key_secreta',
                'Accept': 'application/json'
            }
        });
        
        console.log(response.data);
    } catch (error) {
        if (error.response) {
            // El servidor respondió con un código de error (401, 403, 500)
            console.error('Error de autenticación o del servidor:', error.response.data);
        } else {
            console.error('Error de red:', error.message);
        }
    }
}

consumirGateway();
```

### 4. Usando Python (Requests)

```python
import requests

url = "http://gateway.tudominio.com/api/ruta-del-servicio"

headers = {
    "X-Client-ID": "identificador_del_cliente",
    "X-API-Key": "tu_api_key_secreta",
    "Accept": "application/json"
}

response = requests.get(url, headers=headers)

if response.status_code == 200:
    data = response.json()
    print(data)
else:
    print(f"Error {response.status_code}: {response.text}")
```

## Códigos de Error Comunes de Autenticación

Al consumir el Gateway, podrías recibir estos códigos relacionados con la seguridad:

- `401 Unauthorized` (`AUTH_HEADERS_MISSING`): Faltan las cabeceras `X-Client-ID` o `X-API-Key`.
- `401 Unauthorized` (`UNAUTHORIZED`): El Client ID no existe o la API Key es incorrecta.
- `403 Forbidden` (`FORBIDDEN`): El cliente está autenticado pero inactivo, o no tiene permisos para el endpoint solicitado.
