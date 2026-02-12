<?php

namespace IIA\MediaLibrary;


abstract class Media implements Displayable
{
    private string $url;

    public function __construct(string $url)
    {
        $this->url =$url;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    abstract public function getHTML(): string;
    public function display(): void
    {
        echo $this->getHTML();
    }

}