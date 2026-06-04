<?php

class Validator
{
    public function string($value, $min = 1, $max = INF)
    {
        $length = strlen($value);
        return $length >= $min && $length <= $max;
    }

    public function integer($value, $min, $max)
    {
        if (!is_int($value)){
            return FALSE;
        }
        
        return $value >= $min && $value <= $max;
    }

    public function decimal($value, $min, $max)
    {
        if (!is_numeric($value)){
            return FALSE;
        }
        
        return $value >= $min && $value <= $max;
    }
} 