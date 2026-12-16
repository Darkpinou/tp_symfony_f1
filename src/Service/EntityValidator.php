<?php

namespace App\Service;

use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class EntityValidator
{
    public function __construct(private readonly ValidatorInterface $validator)
    {
    }

    public function validate(object $entity): void
    {
        $messages = [];
        foreach ($this->validator->validate($entity) as $violation) {
            $messages[] = trim($violation->getPropertyPath() . ' ' . $violation->getMessage());
        }
        if ($messages !== []) {
            throw new UnprocessableEntityHttpException(implode(' ', $messages));
        }
    }
}
