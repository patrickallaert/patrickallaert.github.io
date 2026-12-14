<?php

declare(strict_types=1);

namespace Conexao\View\Pages\Events;

use Conexao\View\Page;

final class ForroNatalino202612 extends Page
{
    public string $title = "Forró Natalino in Brussels | Conexão";
    public string $description = "Celebrate the end of the trimester with a forró Christmas social and potluck at Salle Dublin on 20 December 2026.";
    public string $path = "/events/2026-12-forro-natalino/";
    public string $bodyId = "events";
    public ?string $active = "/events/";
    public string $bodyClass = "event-detail";
    public string $socialImage = "/assets/social/2026-12-forro-natalino.jpg";
    public int $imageWidth = 1080;
    public int $imageHeight = 1350;
    public string $imageAlt = "Forró Natalino poster for 20 December, 18:00 to 22:00 at Salle Dublin.";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Forró <strong>Natalino</strong></h1>
      <p>Celebrate the end of the trimester together with a Christmas edition of our forró social.</p>
      <p><strong><time datetime="2026-12-20">Sunday 20 December 2026</time> · <time datetime="18:00">18:00</time>–<time datetime="22:00">22:00</time></strong></p>
      <p><a href="/venues/#dublin">Salle Dublin</a> · Room contribution: €5–7, cash please.</p>
      <figure>
        <img src="/assets/events/2026-12-forro-natalino.webp" alt="" width="1080" height="1350" fetchpriority="high">
      </figure>
    </section>

    <section aria-labelledby="natalino-party">
      <h2 id="natalino-party">Christmas Socks &amp; Potluck</h2>
      <p>Wear your most colourful or funny Christmas socks for dancing. Bring some food or drinks to share, a reusable cup and your good mood.</p>
      <p>We’ll play mostly forró, with a few surprises from other Brazilian styles.</p>
    </section>
<?php
    }
}
