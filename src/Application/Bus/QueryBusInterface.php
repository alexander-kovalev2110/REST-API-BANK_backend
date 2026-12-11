<?php

namespace App\Application\Bus;

interface QueryBusInterface
{
    public function ask(object $query): mixed;
}
