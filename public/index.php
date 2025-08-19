<?php

require_once __DIR__."/../vendor/autoload.php";
require_once __DIR__."/../utils/global.php";

use App\Controllers\PageController;


$uri = parse_url($_SERVER["REQUEST_URI"])["path"];



if($uri === "/" && $_SERVER["REQUEST_METHOD"] == "GET")
{
    PageController::home();
}

else if($uri === "/" && $_SERVER["REQUEST_METHOD"] == "POST")
{
    PageController::sendContactMail();
}

else 
{
    PageController::notFound();
}

(Jj#9zIE)aTF5=0M

S9.XsbrZ=eqUJR[j