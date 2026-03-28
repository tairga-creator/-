<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use Symfony\Component\Validator\ConstraintViolationListInterface;

class ValidationErrorsMessageHelper
{
    public static function formatErrors(ConstraintViolationListInterface $errors): array
    {
        $message = [];

        foreach ($errors as $error) {
            $message[] = [
                'value' => $error->getPropertyPath(),
                'message' => $error->getMessage()
            ];
        }

        return $message;
    }
}
