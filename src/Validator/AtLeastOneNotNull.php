<?php

namespace App\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[\Attribute/*(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)*/]
final class AtLeastOneNotNull extends Constraint
{
//    public string $message = 'Au moins une des propriétés "{{ string }}" doit être renseignée.';
    public string $message = 'Au';

    // You can use #[HasNamedArguments] to make some constraint options required.
    // All configurable options must be passed to the constructor.
    public function __construct(
        public array $fields,
        ?string $message = null,
        ?array $groups = null,
        mixed $payload = null
    ) {
        parent::__construct([
            'message' => $message,
            'fields' => $fields,
        ], $groups, $payload);
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
