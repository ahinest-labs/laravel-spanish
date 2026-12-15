<?php

namespace Ahinest\LaravelSpanish;

/**
 * Define las rutas y los grupos que comparten el proveedor y los comandos.
 */
final class Catalogs
{
    public const PATH = __DIR__.'/../resources/lang';

    public const GENERAL = ['auth', 'pagination', 'passwords', 'validation'];

    public const BUSINESS = [
        'common', 'responses', 'users', 'roles', 'permissions',
        'organizations', 'products', 'inventory', 'orders', 'integrations',
    ];
}
