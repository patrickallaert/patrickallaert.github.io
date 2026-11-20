<?php

declare(strict_types=1);

namespace Conexao;

final class Calendar
{
    public static function events(array $data): array
    {
        $events = $matchedTrials = $eventExclusions = $trialsByDate = [];

        foreach ($data["freeIntros"] as $index => $trial) {
            $trialsByDate[$trial["date"]][$index] = $trial;
        }

        foreach ($data["trimesters"] as $term) {
            foreach ($term["schedule"] as $session) {
                if (isset($session["event"])) {
                    $id = $session["event"];
                    $eventExclusions[$id] = [...($eventExclusions[$id] ?? []), ...$term["noClassDates"]];
                    continue;
                }

                $course = $session["course"];

                foreach (Programme::occurrences($term, $session) as $date) {
                    $isTrial = false;

                    foreach ($trialsByDate[$date] ?? [] as $index => $trial) {
                        if (($trial["course"] ?? null) === $course && ($trial["venue"] ?? $session["venue"]) === $session["venue"]) {
                            $matchedTrials[$index] = $isTrial = true;
                        }
                    }

                    $events[] = self::timed(
                        $isTrial ? "Level 1 · Free trial class" : (Programme::course($data, $course)["title"] ?? $course),
                        $date,
                        $session["time"],
                        $isTrial ? "/try-forro/" : Programme::courseUrl($course),
                        $isTrial ? ["classes", "initiations"] : ["classes"],
                        $data["venues"][$session["venue"]],
                        $course,
                    );
                }
            }
        }

        foreach ($data["events"] as $id => $event) {
            if (isset($event["occurrences"])) {
                foreach ($event["occurrences"] as $occurrence) {
                    $events[] = self::timed(
                        $occurrence["title"], $occurrence["date"] ?? $event["date"], $occurrence["time"],
                        "/events/$id/#programme", [$event["category"]], $data["venues"][$occurrence["venue"] ?? $event["venue"]],
                    );
                }

                continue;
            }

            if (isset($event["recurrence"])) {
                $recurrence = $event["recurrence"];
                $dates = Programme::weeklyDates(
                    $recurrence["starts"], $recurrence["ends"],
                    [...($event["excludedDates"] ?? []), ...($eventExclusions[$id] ?? [])],
                    $recurrence["day"] ?? null, $recurrence["interval"] ?? 1, $recurrence["skipFirstOfMonth"] ?? false,
                );
            } else {
                $dates = $event["dates"];
            }

            foreach ($dates as $date) {
                $intro = null;

                foreach ($trialsByDate[$date] ?? [] as $trial) {
                    if (($trial["event"] ?? null) === $id) {
                        $intro = $trial;
                        break;
                    }
                }

                $events[] = self::timed(
                    $intro ? "Free forró intro class" : ($event["title"] ?? Programme::course($data, $event["course"])["title"]),
                    $date,
                    $intro["time"] ?? $event["time"],
                    $intro ? "/try-forro/" : ($event["url"] ?? Programme::courseUrl($event["course"])),
                    [$event["category"]],
                    self::venue($data, $intro ?? $event),
                );
            }
        }

        foreach ($data["freeIntros"] as $index => $trial) {
            if (!isset($trial["event"]) && !isset($matchedTrials[$index])) {
                $course = $trial["course"] ?? null;
                $events[] = self::timed(
                    $course ? "Level 1 · Free trial class" : "Free forró intro class",
                    $trial["date"], $trial["time"], "/try-forro/",
                    $course ? ["classes", "initiations"] : ["initiations"], self::venue($data, $trial), $course,
                );
            }
        }

        \usort($events, static fn ($a, $b) => ($a["start"] <=> $b["start"]) ?: \strcasecmp($a["title"], $b["title"]));

        return $events;
    }

    private static function venue(array $data, array $event): ?string
    {
        return isset($event["venue"]) ? $data["venues"][$event["venue"]] : ($event["location"] ?? null);
    }

    private static function timed(string $title, string $date, string $time, string $url, array $categories, ?string $venue, ?string $course = null): array
    {
        [$start, $end] = \explode("-", "$time-");

        return [
            "title" => $title,
            "start" => "{$date}T$start:00",
            ...($end !== "" ? ["end" => "{$date}T$end:00"] : []),
            "url" => $url,
            "category" => $categories[0],
            "categories" => $categories,
            ...($venue !== null ? ["venue" => $venue] : []),
            "classNames" => $course ? [$categories[0], $course] : [$categories[0]],
        ];
    }
}
