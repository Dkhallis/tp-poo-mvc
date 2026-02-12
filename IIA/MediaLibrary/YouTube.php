<?php

namespace IIA\MediaLibrary;


class YouTube extends Video
{
    public function getCode(): string
    {
        $query = parse_url($this->getUrl(). PHP_URL_QUERY); // $query = "v=Rm8Isn0jP6E"
        $parsed_query = [];
        parse_str($query, $parsed_query); // $query = ["v" => "Rm8Isn0jP6E"]
        return $parsed_query["v"];
    }

}
