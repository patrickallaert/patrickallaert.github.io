<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class Links extends Page
{
    public string $title = "Communication Links | Conexão";
    public string $description = "Permanent Conexão links and downloadable QR codes for communication materials.";
    public string $path = "/links/";
    public string $bodyId = "links";
    public bool $consent = false;
    public bool $publicPreview = false;
    public string $robots = "noindex, nofollow, noarchive";

    public function __construct(private array $programme)
    {
    }

    public function __invoke(): void
    {
        $base = "https://conexao.be";
        $data = $this->programme;
        $today = (new \DateTimeImmutable("today", new \DateTimeZone("Europe/Brussels")))->format("Y-m-d");
        $upcoming = [];
        foreach ($data["events"] as $id => $event) {
            foreach ($event["occurrences"] ?? [] as $occurrence) {
                if (($occurrence["date"] ?? $event["date"]) >= $today) {
                    $upcoming[] = ["event-$id", $event["title"] ?? $id, "/events/$id/"];
                    break;
                }
            }
        }
        $groups = [
            "main-pages" => ["Main pages", [
                ["home", "Home", "/"], ["classes", "Classes", "/classes/"], ["levels", "Levels", "/levels/"],
                ["venues", "Venues", "/venues/"], ["events", "Events", "/events/"], ["about", "About", "/about/"],
                ["register", "Register", "/register/"],
            ]],
            "direct-links" => ["Direct links", [
                ["try-forro", "Try forró for free", "/try-forro/"], ["calendar", "Classes and events calendar", "/events/#calendar"],
                ["praticas", "Forró práticas", "/events/#praticas"], ["prices", "Prices", "/register/#prices"],
            ]],
            ...($upcoming ? ["upcoming-events" => ["Upcoming events", $upcoming]] : []),
            "course-levels" => ["Course levels", \array_map(
                static fn ($id) => [$id, \Conexao\Programme::course($data, $id)["title"], "/levels/#$id"],
                ["level-1", "level-2", "level-3", "level-4", "lead-follow", "roots", "dojo"],
            )],
            "community" => ["Community and organisation", [
                ["safer-dance-spaces", "Safer Dance Spaces", "/safer-dance-spaces/"], ["care-team", "Care Team", "/safer-dance-spaces/#care-team"],
                ["community-values", "Community Values & Agreements", "/community-values/"], ["team-practices", "Team Practices & Aspirations", "/team-practices/"],
            ]],
            "venues" => ["Venues", \array_map(
                static fn ($id, $title) => [null, $title, "/venues/#$id"], \array_keys($data["venues"]), $data["venues"],
            )],
            "team-profiles" => ["Team profiles", \array_map(
                static fn ($id, $title) => [null, $title, "/about/#$id"], \array_keys($data["teachers"]), $data["teachers"],
            )],
        ];
        ?>
    <section id="intro">
      <h1>Communication <strong>links</strong></h1>
      <p>Permanent Conexão links and ready-to-use QR codes for communication materials.</p>
    </section>

<nav aria-label="Link categories">
    <ul>
        <?php foreach ($groups as $id => [$title]): ?>
            <li><a href="#<?= $id ?>"><?= \htmlspecialchars($title) ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
<?php foreach ($groups as $id => [$title, $links]):
    $qr = $id !== "venues" && $id !== "team-profiles";
?>
    <section id="<?= $id ?>" aria-labelledby="<?= $id ?>-title">
        <h2 id="<?= $id ?>-title"><?= \htmlspecialchars($title) ?></h2>
        <table aria-labelledby="<?= $id ?>-title">
            <thead>
                <tr>
                    <th scope="col">URL</th>
                    <th scope="col">Page</th>
                    <?php if ($qr): ?>
                        <th scope="col">QR code</th>
                        <th scope="col">Files</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as [$slug, $label, $path]):
                    $url = \htmlspecialchars("$base$path");
                    $label = \htmlspecialchars($label);
                    $asset = "/assets/qr/$slug";
                    $svg = $qr && \is_file(__DIR__ . "/../../../docs$asset.svg");
                    $png = $qr && \is_file(__DIR__ . "/../../../docs$asset.png");
                    $asset = \htmlspecialchars($asset);
                    $slug = \htmlspecialchars($slug ?? "");
                ?>
                    <tr>
                        <td class="url"><a href="<?= $url ?>"><?= $url ?></a></td>
                        <th scope="row"><?= $label ?></th>
                        <?php if ($qr): ?>
                            <td class="qr">
                                <?php if ($svg || $png): ?>
                                    <a href="<?= $url ?>" aria-label="Open <?= $label ?>">
                                        <img src="<?= $asset ?>.<?= $svg ? "svg" : "png" ?>" alt="QR code for <?= $label ?>" width="144" height="144" loading="lazy">
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($svg || $png): ?>
                                    <ul class="formats" aria-label="QR code downloads for <?= $label ?>">
                                        <?php foreach (["svg" => $svg, "png" => $png] as $format => $exists): ?>
                                            <?php if ($exists): ?>
                                                <li><a href="<?= "$asset.$format" ?>" download="conexao-<?= $slug ?>-qr.<?= $format ?>" aria-label="Download <?= \strtoupper($format) ?> QR code for <?= $label ?>"><?= \strtoupper($format) ?></a></li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php endforeach; ?>
<?php
    }
}
