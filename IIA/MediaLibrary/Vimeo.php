<?php

namespace IIA\MediaLibrary;


class Vimeo extends Video
{
    private string $color;

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }

}