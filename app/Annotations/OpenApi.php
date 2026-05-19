<?php

namespace App\Annotations;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Course Platform API',
    description: 'Complete backend API for a course platform with JWT authentication, role-based access, Stripe payments, and student progress tracking.',
)]
#[OA\Server(
    url: 'http://localhost:8000/api',
    description: 'Local development server',
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
)]
#[OA\Schema(
    schema: 'AuthTokenResponse',
    description: 'JWT authentication token response',
    properties: [
        new OA\Property(property: 'access_token', type: 'string'),
        new OA\Property(property: 'token_type', type: 'string', default: 'bearer'),
        new OA\Property(property: 'expires_in', type: 'integer'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ]
)]
#[OA\Schema(
    schema: 'MessageResponse',
    description: 'Simple message response',
    properties: [
        new OA\Property(property: 'message', type: 'string'),
    ]
)]
#[OA\Schema(
    schema: 'ProgressResponse',
    description: 'Student course progress',
    properties: [
        new OA\Property(property: 'completed', type: 'integer'),
        new OA\Property(property: 'total', type: 'integer'),
        new OA\Property(property: 'percentage', type: 'integer'),
    ]
)]
#[OA\Schema(
    schema: 'CheckoutResponse',
    description: 'Stripe Checkout Session response',
    properties: [
        new OA\Property(property: 'url', type: 'string', description: 'Stripe Checkout page URL to redirect the user'),
        new OA\Property(property: 'session_id', type: 'string', description: 'Stripe Checkout Session ID'),
    ]
)]
class OpenApi
{
}
