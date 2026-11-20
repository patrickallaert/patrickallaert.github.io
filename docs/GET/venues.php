<?php

declare(strict_types=1);

use Conexao\Programme;
use Conexao\View\Layout;
use Conexao\View\Pages\Venues;

(new Layout())(new Venues(Programme::data()));
