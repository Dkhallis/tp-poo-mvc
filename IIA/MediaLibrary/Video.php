<?php

namespace IIA\MediaLibrary;


abstract class Video extends Media
{

    use AutoPlay;
    private int $frameBorder;
    private bool $allowFullScreen;

    public function getFrameBorder(): int
    {
        return $this->frameBorder;
    }

    public function setFrameBorder(int $frameBorder): void
    {
        $this->frameBorder = $frameBorder;
    }

    public function isAllowFullScreen(): bool
    {
        return $this->allowFullScreen;
    }

    public function setAllowFullScreen(bool $allowFullScreen): void
    {
        $this->allowFullScreen = $allowFullScreen;
    }



}