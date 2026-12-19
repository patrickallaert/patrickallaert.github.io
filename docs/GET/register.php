<?php

declare(strict_types=1);

use Conexao\Programme;
use Conexao\View\Layout;
use Conexao\View\Pages\Register;

(new Layout())(new Register(Programme::data(), \filter_input(\INPUT_GET, "class") ?: null));
