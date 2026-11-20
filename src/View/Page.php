<?php

declare(strict_types=1);

namespace Conexao\View;

abstract class Page
{
    abstract public string $title { get; }
    abstract public string $description { get; }
    abstract public string $path { get; }
    abstract public string $bodyId { get; }

    public ?string $active = null;
    public string $bodyClass = "";
    public bool $consent = true;
    public bool $calendar = false;
    public bool $publicPreview = true;
    public string $robots = "index, follow, max-image-preview:large";
    public ?string $socialDescription = null;
    public ?string $twitterDescription = null;
    public string $socialImage = "/assets/social/conexao-social.jpg";
    public int $imageWidth = 1200;
    public int $imageHeight = 630;
    public string $imageAlt = "Conexão dancers together in a forró class in Brussels";

    abstract public function __invoke(): void;

    public function renderStructuredData(): void
    {
    }

    public function renderAfterFooter(): void
    {
    }
}
