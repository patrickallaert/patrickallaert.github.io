<?php

declare(strict_types=1);

namespace Conexao\View;

use Conexao\Programme;

final class FeaturedEvent
{
    private function __construct(private array $event, private string $url, private string $details)
    {
    }

    public static function current(): ?self
    {
        $programme = Programme::data();

        if (!($id = $programme["featuredEvent"] ?? null)) {
            return null;
        }

        $event = $programme["events"][$id];
        $dates = \is_array($event["dates"] ?? null)
            ? \implode(" · ", \array_map(static fn ($date) => (new \DateTimeImmutable($date))->format("j F Y"), $event["dates"]))
            : ($event["dates"] ?? "");

        return new self($event, $event["url"] ?? "/events/$id/", "$dates · {$event["label"]}");
    }

    public function renderBanner(): void
    {
        ?>
        <aside class="featured-event-banner" aria-label="Featured event">
            <p>
                <strong><?php echo \htmlspecialchars($this->event["title"]); ?></strong>
                <span><?php echo \htmlspecialchars($this->details); ?></span>
                <a href="<?php echo \htmlspecialchars($this->url); ?>"><?php echo \htmlspecialchars($this->event["linkLabel"] ?? "View event details"); ?></a>
            </p>
        </aside>
<?php
    }

    public function renderSummary(string $featureTitle, bool $eager): void
    {
        if (empty($this->event["image"])) {
            return;
        }

        ?>
        <section id="featured-event" class="featured-event" aria-labelledby="<?php echo \htmlspecialchars($featureTitle); ?>">
            <div>
                <p class="eyebrow">Featured event</p>
                <h2 id="<?php echo \htmlspecialchars($featureTitle); ?>"><?php echo \htmlspecialchars($this->event["title"]); ?></h2>
                <p class="event-date"><?php echo \htmlspecialchars($this->details); ?></p>
                <p><?php echo \htmlspecialchars($this->event["summary"]); ?></p>
                <ul aria-label="<?php echo \htmlspecialchars($this->event["title"]); ?> links">
                    <li><a href="<?php echo \htmlspecialchars($this->url); ?>">View event details</a></li>
                </ul>
            </div>
            <figure>
                <img src="<?php echo \htmlspecialchars($this->event["image"]); ?>" alt="<?php echo \htmlspecialchars($this->event["imageAlt"]); ?>" width="1080" height="<?php echo (int)($this->event["imageHeight"] ?? 1920); ?>" loading="<?php echo $eager ? "eager" : "lazy"; ?>" decoding="async">
            </figure>
        </section>
<?php
    }
}
