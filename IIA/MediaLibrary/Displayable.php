<?php

namespace IIA\MediaLibrary;

interface Displayable
{
    public function getHTML(): string;
    public function display(): void;
}