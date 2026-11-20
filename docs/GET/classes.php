<?php

declare(strict_types=1);

use Conexao\Programme;
use Conexao\View\Layout;
use Conexao\View\Pages\Classes;

(new Layout())(new Classes(Programme::data()));
