<?php

namespace IIA\MediaLibrary;


class Picture extends Media
{
    private string $alt;

    public function getAlt(): string
    {
        return $this->alt;
    }

    public function setAlt(string $alt): void
    {
        $this->alt = $alt;
    }

    public function getHTML(): string
    {
        return "<img src='{$this->getUrl()}' alt='{$this->getAlt()}'>";
    }
}