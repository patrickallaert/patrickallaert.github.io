<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;
use Conexao\View\Schedule;

final class TryForro extends Page
{
    public string $title = "Try Forró for Free in Brussels | Conexão";
    public string $description = "Find free opportunities to try forró in Brussels with Conexão, including intro classes and free Level 1 trials.";
    public string $path = "/try-forro/";
    public string $bodyId = "try-forro";

    public function __construct(private array $programme)
    {
    }

    public function __invoke(): void
    {
        $today = new \DateTimeImmutable("today", new \DateTimeZone("Europe/Brussels"));
        $sessions = \array_filter($this->programme["freeIntros"], static fn ($session) => $session["date"] >= $today->format("Y-m-d"));
        \usort($sessions, static fn ($a, $b) => [$a["date"], $a["time"] ?? ""] <=> [$b["date"], $b["time"] ?? ""]);
        ?>
    <section id="intro">
      <h1>Try <strong>forró</strong> for free</h1>
      <p>Come try a free forró intro class and let yourself be bitten by the forró bug.</p>
      <p>Forró is dance, rhythm, music and a party, all at once. This Brazilian folk dance from the north-east of the country is dynamic and joyful, sweet and sensual. Above all, it is fun.</p>
      <figure>
        <img src="/assets/home/home-5.webp" alt="Sarah giving an introduction class" width="1000" height="667" fetchpriority="high">
        <figcaption>
          <span>Your first steps</span>
          <strong>Discover forró through free intro and trial sessions.</strong>
        </figcaption>
      </figure>
    </section>

    <section id="free-sessions" aria-labelledby="free-sessions-title">
      <h2 id="free-sessions-title">Free sessions</h2>
      <?php if (!$sessions) { ?>
        <p>No free sessions are currently scheduled. Check back for future dates.</p>
      <?php } else { ?>
        <p>No partner or previous dance experience is needed.</p>
        <?php foreach ([
            ["Free Forró Initiations", "Our teachers introduce you to forró, then you can stay for a few dances at the social."],
            ["Free Forró Trial Classes", "Try a Level 1 class with the teaching team. The first two Thursday classes of the trimester are also free to try."],
        ] as $trial => [$heading, $description]) {
            $group = \array_filter($sessions, static fn ($session) => isset($session["course"]) === (bool)$trial);
            if (!$group) {
                continue;
            }

            ?>
            <section aria-labelledby="free-sessions-<?php echo $trial; ?>">
              <h3 id="free-sessions-<?php echo $trial; ?>"><?php echo \htmlspecialchars($heading); ?></h3>
              <p><?php echo \htmlspecialchars($description); ?></p>
              <div class="free-intro-sessions">
                <?php foreach ($group as $session) {
                    $date = $session["date"];
                    $event = $this->programme["events"][$session["event"] ?? ""] ?? [];
                    $venue = $session["venue"] ?? $event["venue"] ?? null;
                    $social = $this->programme["events"][$session["followedBy"] ?? ""] ?? null;
                    ?>
                    <article>
                      <h4><time datetime="<?php echo $date; ?>"><?php echo (new \DateTimeImmutable($date))->format("l j F Y"); ?></time></h4>
                      <dl class="session-facts">
                        <div><dt>Time</dt><dd><?php echo Schedule::hours($session["time"] ?? $event["time"]); ?></dd></div>
                        <div><dt>Venue</dt><dd><?php echo $venue !== null ? Schedule::link("/venues/#$venue", $this->programme["venues"][$venue]) : \htmlspecialchars($session["location"] ?? $event["location"]); ?></dd></div>
                        <?php if ($social !== null) { ?>
                          <div><dt>Social</dt><dd><?php echo Schedule::hours($social["timeOverrides"][$date] ?? $social["time"]); ?> · <a href="/events/#praticas">Forró social</a></dd></div>
                        <?php } ?>
                      </dl>
                    </article>
                <?php } ?>
              </div>
            </section>
        <?php } ?>
        <div class="free-intro-registration">
          <h3>Registration information</h3>
          <p>Registration details for these free sessions will be announced here later.</p>
        </div>
      <?php } ?>
      <p><a href="https://share-eu1.hsforms.com/1gp2kLtL2QOCK_PpFZkqouweumu4" rel="noopener noreferrer" target="_blank">Subscribe to our newsletter</a> to hear about upcoming sessions, or <a href="mailto:info@conexao.be">contact us</a> if you have a question.</p>
    </section>
<?php
    }
}
