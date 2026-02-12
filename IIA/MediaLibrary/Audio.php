<?php

namespace IIA\MediaLibrary;


class Audio extends Media
{
    use AutoPlay;

    private bool $controls;

    public function isControls(): bool
    {
        return $this->controls;
    }

    public function setControls(bool $controls): void
    {
        $this->controls = $controls;
    }
    public function getHTML(): string
    {
        $controls = $this->isControls() ? 'controls' : '';
     return "<audio {$controls} src='{$this->getUrl()}'></audio>";
    }
}