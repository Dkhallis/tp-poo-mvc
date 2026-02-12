<?php

use IIA\MediaLibrary\Picture;
use IIA\MediaLibrary\YouTube;

require_once "autoload.php";

$iia = new Picture("https://iia-formation.fr/wp-content/themes/kcwp-mastertheme2/img/logo-cci-white.svg");
$iia->setAlt("IIA");
$iia->display();

$yt = new YouTube("https://www.youtube.com/watch?v=Rm8Isn0jP6E&list=RDRm8Isn0jP6E&start_radio=1");
echo $yt->getCode();

echo PHP_EOL;