<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;
use Conexao\View\Schedule;

final class TryForro extends Page
{
    private const string registrationUrl = "https://docs.google.com/forms/d/e/1FAIpQLSc5VP_GHPNaN2-h-yFseAJlHuDbMBfVMByIXnhj0dbS39dJeQ/viewform";
    private const string sessionField = "entry.1541662325";
    private const array registrationOptions = [
        "2026-12-16 dublin 19:00-20:00" => "Wednesday 16 December — 19:00–20:00 - Salle Dublin",
        "2027-01-04 brochet 19:30-20:45" => "Monday 4 January — 19h30 - 20h45 - Dojo du Brochet",
        "2027-01-06 dublin 19:00-20:00" => "Wednesday 6 January — 19:00–20:00 - Salle Dublin",
        "2027-01-07 brochet 19:00-20:15" => "Thursday 7 January — 19:00–20:15 - Dojo du Brochet",
        "2027-01-10 dublin 19:00-20:00" => "Sunday 10 January - 19:00-20h - Salle Dublin",
        "2027-01-14 brochet 19:00-20:15" => "Thursday 14 January - 19:00-20h15 - Dojo du Brochet (FIRST CLASS OF THE TRIMESTER !)",
        "2027-01-21 brochet 19:00-20:15" => "Thursday 21 January - 19:00-20h15 - Dojo du Brochet (SECOND CLASS OF THE TRIMESTER !)",
    ];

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
        $hasRegistration = false;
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
                    $time = $session["time"] ?? $event["time"];
                    $option = self::registrationOptions["$date $venue $time"] ?? null;
                    $hasRegistration = $hasRegistration || $option !== null;
                    ?>
                    <article>
                      <h4><time datetime="<?php echo $date; ?>"><?php echo (new \DateTimeImmutable($date))->format("l j F Y"); ?></time></h4>
                      <dl class="session-facts">
                        <div><dt>Time</dt><dd><?php echo Schedule::hours($time); ?></dd></div>
                        <div><dt>Venue</dt><dd><?php echo $venue !== null ? Schedule::link("/venues/#$venue", $this->programme["venues"][$venue]) : \htmlspecialchars($session["location"] ?? $event["location"]); ?></dd></div>
                        <?php if ($social !== null) { ?>
                          <div><dt>Social</dt><dd><?php echo Schedule::hours($social["timeOverrides"][$date] ?? $social["time"]); ?> · <a href="/events/#praticas">Forró práticas</a></dd></div>
                        <?php } ?>
                      </dl>
                      <?php if ($option !== null) { ?>
                        <label class="session-choice">
                          <input type="checkbox" form="free-session-registration" name="<?php echo self::sessionField; ?>" value="<?php echo \htmlspecialchars($option); ?>" aria-label="Select session: <?php echo \htmlspecialchars($option); ?>">
                          Select session
                        </label>
                      <?php } ?>
                    </article>
                <?php } ?>
              </div>
            </section>
        <?php } ?>
        <?php if ($hasRegistration) { ?>
          <div class="free-intro-registration">
            <h3>Registration</h3>
            <form id="free-session-registration" action="<?php echo self::registrationUrl; ?>" method="get" target="_blank" rel="noopener">
              <button type="submit">Continue to registration</button>
            </form>
            <p><a href="<?php echo self::registrationUrl; ?>" target="_blank" rel="noopener" data-registration-link>Open the Google Form directly</a></p>
            <p role="status" tabindex="-1" data-registration-status></p>
            <iframe title="Free Forró session registration" height="1600" referrerpolicy="no-referrer" hidden></iframe>
          </div>
          <script defer src="/assets/free-session-registration.js?v=20261214"></script>
        <?php } else { ?>
          <div class="free-intro-registration">
            <h3>Registration information</h3>
            <p>Registration details for these free sessions will be announced here later.</p>
          </div>
        <?php } ?>
      <?php } ?>
      <p><a href="https://share-eu1.hsforms.com/1gp2kLtL2QOCK_PpFZkqouweumu4" rel="noopener noreferrer" target="_blank">Subscribe to our newsletter</a> to hear about upcoming sessions, or <a href="mailto:info@conexao.be">contact us</a> if you have a question.</p>
    </section>
<?php
    }
}
