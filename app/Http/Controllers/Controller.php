<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "API Gateway KubApp Services",
    version: "1.0.0",
    description: "API Gateway en Laravel 12 para centralizar la comunicación entre clientes y la API Java (KubApp), manejando autenticación, caché, auditoría y control de acceso.",
    contact: new OA\Contact(email: "soporte@example.com")
)]
#[OA\Server(
    url: "https://gateway.clinicalhouse.co/api",
    description: "Servidor Producción"
)]
#[OA\Server(
    url: "http://localhost:8000/api",
    description: "Servidor Local"
)]
#[OA\SecurityScheme(
    securityScheme: "ApiKeyAuth",
    type: "apiKey",
    in: "header",
    name: "X-API-Key",
    description: "API Key asignada al cliente para autenticación"
)]
#[OA\SecurityScheme(
    securityScheme: "ClientIdAuth",
    type: "apiKey",
    in: "header",
    name: "X-Client-ID",
    description: "Identificador único del sistema consumidor (Client ID)"
)]
abstract class Controller
{
    //
}
