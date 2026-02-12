<?php

namespace IIA\Demo;

class DateTime extends \DateTime
{

    public function __toString(): string
    {
        return $this->format("d/m/Y");
    }
}