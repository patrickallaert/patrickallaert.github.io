<?php

declare(strict_types=1);

use Conexao\Programme;
use Conexao\View\Layout;
use Conexao\View\Pages\Links;

(new Layout())(new Links(Programme::data()));
