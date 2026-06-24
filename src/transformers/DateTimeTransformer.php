<?php

namespace framework\db\transformers;

use framework\validation\interfaces\TypeTransformer;

class DateTimeTransformer implements TypeTransformer
{
    public function transformFromDatabase($value)
    {
        if (empty($value))
            return null;
        return new \DateTime($value);
    }

    public function transformToDatabase($value)
    {
        if ($value instanceof \DateTime) {
            return $value->format('Y-m-d H:i:s');
        }
        return $value;
    }

    public function isEmpty($value): bool
    {
        return $value == new \DateTime('0000-00-00 00:00:00');
    }
}
