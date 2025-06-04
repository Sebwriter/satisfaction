<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class AtLeastOneNotNullValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        /* @var AtLeastOneNotNull $constraint */

        if (!$constraint instanceof AtLeastOneNotNull) {
            return;
        }
        $values = [];
        foreach ($constraint->fields as $field) {
            $getter = 'get' . ucfirst($field);
            if (method_exists($value, $getter)) {
                $values[$field] = $value->$getter();
            } else {
                $values[$field] = null;
            }
        }

        if (count(array_filter($values, fn($v) => $v !== null)) === 0) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ properties }}', implode('", "', $constraint->fields))
                ->addViolation();
        }
    }
}
