<?php

namespace IIA\MediaLibrary;

trait AutoPlay
{

    private bool $autoplay;
    public function isAutoplay(): bool
    {
        return $this->autoplay;
    }

    public function setAutoplay(bool $autoplay): void
    {
        $this->autoplay = $autoplay;
    }
}