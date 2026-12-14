<?php

declare(strict_types=1);

use Conexao\Programme;
use Conexao\View\Layout;
use Conexao\View\Pages\TryForro;

(new Layout())(new TryForro(Programme::data()));
