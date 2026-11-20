<?php

declare(strict_types=1);

use Conexao\Calendar;
use Conexao\Programme;
use Conexao\View\Layout;
use Conexao\View\Pages\Events;

(new Layout())(new Events(Calendar::events(Programme::data())));
