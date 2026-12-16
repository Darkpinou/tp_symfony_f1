<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class JsonInput
{
    public function __construct(private readonly array $data)
    {
    }

    public static function fromRequest(Request $request): self
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            throw new BadRequestHttpException('Le corps de la requête doit être un JSON valide.');
        }

        return new self($data);
    }

    public function has(string $field): bool
    {
        return array_key_exists($field, $this->data);
    }

    public function string(string $field): string
    {
        $value = $this->data[$field] ?? null;
        if (!is_string($value)) {
            throw new BadRequestHttpException("Le champ $field doit être un texte.");
        }

        return trim($value);
    }

    public function int(string $field): int
    {
        $value = $this->optionalInt($field);
        if ($value === null) {
            throw new BadRequestHttpException("Le champ $field est obligatoire.");
        }

        return $value;
    }

    public function optionalInt(string $field): ?int
    {
        $value = $this->data[$field] ?? null;
        if ($value !== null && !is_int($value)) {
            throw new BadRequestHttpException("Le champ $field doit être un entier.");
        }

        return $value;
    }

    public function date(string $field): \DateTimeImmutable
    {
        return self::parseDate($this->string($field), $field);
    }

    public function list(string $field): array
    {
        $items = $this->data[$field] ?? null;
        if (!is_array($items) || $items === []) {
            throw new BadRequestHttpException("Le champ $field doit être une liste d'objets non vide.");
        }

        $list = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                throw new BadRequestHttpException("Le champ $field doit être une liste d'objets non vide.");
            }
            $list[] = new self($item);
        }

        return $list;
    }

    public static function parseDate(string $value, string $field): \DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new BadRequestHttpException("Le champ $field doit être une date au format AAAA-MM-JJ.");
        }

        return $date;
    }
}
