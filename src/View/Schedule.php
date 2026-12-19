<?php

declare(strict_types=1);

namespace Conexao\View;

use Conexao\Programme;

final class Schedule
{
    public static function link(string $url, string $label): string
    {
        return '<a href="' . \htmlspecialchars($url) . '">' . \htmlspecialchars($label) . '</a>';
    }

    private static function registrationLink(array $term, array $session, string $course): void
    {
        if (!($term["registrationOpen"] ?? false) || isset($session["event"])) {
            return;
        }

        $label = "Register for $course on " . \ucfirst($session["day"]) . " at " . \explode("-", $session["time"])[0];
        ?>
        <p class="registration-action"><a href="/register/?class=<?php echo \rawurlencode(Programme::groupId($term, $session)); ?>#registration" aria-label="<?php echo \htmlspecialchars($label); ?>">Register</a></p>
        <?php
    }

    public static function date(string $date): string
    {
        return "<time datetime=\"$date\">" . (new \DateTimeImmutable($date))->format("M j") . "</time>";
    }

    public static function hours(string $time): string
    {
        return \implode(" - ", \array_map(static fn ($hour) => "<time datetime=\"$hour\">" . \str_replace(":", "h", $hour) . "</time>", \explode("-", $time)));
    }

    public static function join(array $items): string
    {
        return \count($items) < 2 ? \implode("", $items) : \implode(", ", \array_slice($items, 0, -1)) . " &amp; " . $items[\array_key_last($items)];
    }

    public static function people(array $session, array $teachers): string
    {
        $links = static fn (array $ids) => self::join(\array_map(static fn ($id) => self::link("/about/#$id", $teachers[$id]), $ids));

        return $links($session["teachers"])
            . (empty($session["assistants"]) ? "" : ", assisted by " . $links($session["assistants"]))
            . (empty($session["rotatingTeachers"]) ? "" : ", with " . $links($session["rotatingTeachers"]))
            . (empty($session["helpers"]) ? "" : ", with help from " . \implode(" or ", \array_map(
                static fn ($id) => self::link("/about/#$id", $teachers[$id]),
                $session["helpers"],
            )));
    }

    private static function portraits(array $session, array $teachers): void
    {
        $people = \array_unique([
            ...($session["teachers"] ?? []),
            ...($session["assistants"] ?? []),
            ...($session["rotatingTeachers"] ?? []),
        ]);

        if ($people = \array_filter($people, static fn ($id) => \is_file(__DIR__ . "/../../docs/assets/team/$id.webp"))) {
            ?>
    <figure class="portraits" aria-label="Teaching team">
        <?php foreach ($people as $id) { ?>
            <img src="/assets/team/<?php echo \htmlspecialchars($id); ?>.webp?v2" alt="<?php echo \htmlspecialchars($teachers[$id]); ?>" width="360" height="360" loading="lazy" decoding="async">
        <?php }

        ?>
    </figure>
<?php }

        ?>
<?php
    }

    public static function sessions(array $data, string $by, string $key): void
    {
        $sessions = [];

        foreach ($data["trimesters"] as $term) {
            if ($term["archived"] ?? false) {
                continue;
            }

            foreach ($term["schedule"] as $session) {
                if ($session[$by] === $key) {
                    $sessions[] = [$term, $session];
                }
            }
        }

        $byVenue = $by === "venue";
        $groups = [$sessions];

        if ($byVenue) {
            $courseOrder = \array_flip(["level-1", "level-2", "level-3", "level-4", "lead-follow", "roots", "dojo", "social"]);
            \usort($sessions, static fn ($a, $b) => [
                \array_search($a[1]["day"], Programme::days, true), $a[1]["time"], $courseOrder[$a[1]["course"]] ?? \PHP_INT_MAX,
            ] <=> [
                \array_search($b[1]["day"], Programme::days, true), $b[1]["time"], $courseOrder[$b[1]["course"]] ?? \PHP_INT_MAX,
            ]);
            $groups = [];

            foreach ($sessions as [$term, $session]) {
                $groups[$session["day"]][] = [$term, $session];
            }
        }

        ?>
<section aria-labelledby="<?php echo \htmlspecialchars($key); ?>-scheduled-classes">
    <h3 id="<?php echo \htmlspecialchars($key); ?>-scheduled-classes">Scheduled Classes</h3>
    <?php if (!$sessions) { ?>
        <p>No scheduled classes in the visible programme.</p>
    <?php } else { ?>
        <?php if ($byVenue) { ?><div class="scheduled-days"><?php }

        ?>
        <?php foreach ($groups as $day => $group) { ?>
            <?php if ($byVenue) { ?>
                <section>
                    <h4><?php echo \ucfirst($day); ?></h4>
            <?php }

            ?>
            <ul>
                <?php foreach ($group as [$term, $session]) {
                    $dates = Programme::occurrences($term, $session);
                    $first = $dates[0] ?? null;
                    $last = $dates[\array_key_last($dates)] ?? null;
                    $excluded = \array_filter(Programme::exclusions($term, $session["day"]), static fn ($date) => $first !== null && $date >= $first && $date <= $last);
                    $course = $session["course"];
                    $info = Programme::course($data, $course);
                    $classes = \preg_match("/^(level|roots)-\d$/", $course) ? \str_replace("-", " ", $course) : (isset($info["category"]) ? $info["category"] . " $course" : $course);
                    ?>
                    <li>
                        <article<?php echo $byVenue ? ' class="class ' . \htmlspecialchars($classes) . '"' : ""; ?>>
                            <?php if ($byVenue) { ?>
                                <h5><?php echo self::link(Programme::courseUrl($course), $info["title"] ?? $course); ?></h5>
                            <?php } else { ?>
                                <h4><?php echo \ucfirst($session["day"]); ?></h4>
                            <?php }

                            ?>
                            <p class="term"><?php echo self::link("/classes/#{$term["id"]}", $term["title"]); ?></p>
                            <p class="time"><?php if ($first !== null) { ?><span><?php echo self::date($first); ?> - <?php echo self::date($last); ?></span> <?php }

                            ?><?php echo self::hours($session["time"]); ?></p>
                            <?php if ($excluded) { ?>
                                <p class="exceptions"><strong>No class:</strong> <?php echo \implode(" &amp; ", \array_map(self::date(...), $excluded)); ?></p>
                            <?php }

                            ?>
                            <?php if (!$byVenue) { ?>
                                <p class="venue"><?php echo self::link("/venues/#{$session["venue"]}", $data["venues"][$session["venue"]]); ?></p>
                            <?php }

                            ?>
                            <?php if (!empty($session["teachers"])) { ?>
                                <p class="people"><?php echo self::people($session, $data["teachers"]); ?></p>
                            <?php }

                            ?>
                            <?php if ($byVenue && !empty($session["note"])) { ?>
                                <p class="note"><?php echo \htmlspecialchars($session["note"]); ?></p>
                            <?php }

                            ?>
                            <?php self::portraits($session, $data["teachers"]); ?>
                            <?php if (!$byVenue) {
                                self::registrationLink($term, $session, $info["title"] ?? $course);
                            } ?>
                        </article>
                    </li>
                <?php }

                ?>
            </ul>
            <?php if ($byVenue) { ?></section><?php }

            ?>
        <?php }

        ?>
        <?php if ($byVenue) { ?></div><?php }

        ?>
    <?php }

    ?>
</section>
<?php
    }

    public static function timetable(array $data): void
    {
        foreach ($data["trimesters"] as $term) {
            if ($term["archived"] ?? false) {
                continue;
            }

            $days = [];

            foreach ($term["schedule"] as $session) {
                $days[$session["day"]][$session["venue"]][] = $session;
            }

            ?>
    <section id="<?php echo \htmlspecialchars($term["id"]); ?>">
        <h2><?php echo \htmlspecialchars($term["title"]); ?></h2>
        <p class="trimester-summary"><span><?php echo self::date($term["starts"]); ?> - <?php echo self::date($term["ends"]); ?></span> <span><?php echo \htmlspecialchars($term["summary"]); ?></span></p>
        <div class="schedule-days">
            <?php foreach ([...\array_slice(Programme::days, 1), "sunday"] as $day) { ?>
                <?php if (!isset($days[$day])) {
                    continue;
                }

                ?>
                <article>
                    <h4><?php echo \ucfirst($day); ?></h4>
                    <?php if ($excluded = Programme::exclusions($term, $day)) { ?>
                        <p><strong>No class:</strong> <?php echo self::join(\array_map(self::date(...), $excluded)); ?></p>
                    <?php }

                    ?>
                    <?php foreach ($days[$day] as $venue => $sessions) { ?>
                        <section>
                            <h5><?php echo self::link("/venues/#$venue", $data["venues"][$venue]); ?></h5>
                            <div>
                                <?php foreach ($sessions as $session) {
                                    $course = $session["course"];
                                    $info = Programme::course($data, $course);
                                    $classes = isset($info["category"]) ? $info["category"] . " " . ($info["categoryDetail"] ?? $course) : $course;
                                    [$start, $end] = \explode("-", $session["time"]);
                                    $duration = (\strtotime("1970-01-01 $end UTC") - \strtotime("1970-01-01 $start UTC")) / 60;
                                    ?>
                                    <article class="class <?php echo \htmlspecialchars($classes); ?> duration-<?php echo $duration; ?>">
                                        <p><?php echo self::hours($session["time"]); ?></p>
                                        <h6><?php echo self::link(Programme::courseUrl($course), $info["title"] ?? $course); ?></h6>
                                        <?php if (isset($session["starts"], $session["ends"])) { ?>
                                            <p><?php echo self::date($session["starts"]); ?> - <?php echo self::date($session["ends"]); ?></p>
                                        <?php }

                                        ?>
                                        <?php if (!empty($session["teachers"])) { ?>
                                            <p class="teachers"><?php echo self::people($session, $data["teachers"]); ?></p>
                                        <?php }

                                        ?>
                                        <?php if (!empty($session["note"])) { ?>
                                            <p><?php echo \htmlspecialchars($session["note"]); ?></p>
                                        <?php }

                                        ?>
                                        <?php self::portraits($session, $data["teachers"]); ?>
                                        <?php self::registrationLink($term, $session, $info["title"] ?? $course); ?>
                                    </article>
                                <?php }

                                ?>
                            </div>
                        </section>
                    <?php }

                    ?>
                </article>
            <?php }

            ?>
        </div>
    </section>
<?php }

        ?>
<?php
    }
}
