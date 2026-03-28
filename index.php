<?php

declare(strict_types=1);

use Orbita\Site\Kernel;
use Orbita\Site\Presentation\Http\Exception\InternalServerErrorHttpResponseException;

try {
    require_once dirname(__DIR__) . '/vendor/autoload_runtime.php';
    return static fn (array $context): Kernel => new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
} catch (Throwable $e) {
    throw new InternalServerErrorHttpResponseException($e);
}
