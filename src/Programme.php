<?php

declare(strict_types=1);

namespace Conexao;

final class Programme
{
    public const array days = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];

    public static function data(): array
    {
        static $data;

        if ($data === null) {
            $data = \json_decode(\file_get_contents(__DIR__ . "/data/site.json"), true, flags: \JSON_THROW_ON_ERROR);

            foreach ($data["trimesters"] as &$term) {
                foreach ($term["schedule"] as &$session) {
                    if (isset($session["event"])) {
                        $event = $data["events"][$session["event"]];
                        $session += [
                            "day" => self::days[(new \DateTimeImmutable($event["recurrence"]["starts"]))->format("w")],
                            "venue" => $event["venue"],
                            "time" => $event["time"],
                            "course" => $event["course"],
                            "note" => $event["note"] ?? null,
                        ];
                    }
                }

                unset($session);
            }

            unset($term);
        }

        return $data;
    }

    public static function course(array $data, string $id): array
    {
        $number = \substr($id, -1);

        return $data["courses"][$id] ?? ["title" => "Level $number", "category" => "level", "categoryDetail" => $number];
    }

    public static function courseUrl(string $id): string
    {
        return $id === "social" ? "/events/#socials" : "/levels/#$id";
    }

    public static function groupId(array $term, array $session): string
    {
        return \implode("-", [$term["id"], $session["day"], $session["venue"], $session["course"], \str_replace(":", "", \explode("-", $session["time"])[0])]);
    }

    public static function exclusions(array $term, string $day): array
    {
        return \array_filter($term["noClassDates"], static fn ($date) => self::days[(new \DateTimeImmutable($date))->format("w")] === $day);
    }

    public static function occurrences(array $term, array $session): array
    {
        return self::weeklyDates(
            $session["starts"] ?? $term["starts"],
            $session["ends"] ?? $term["ends"],
            self::exclusions($term, $session["day"]),
            $session["day"],
        );
    }

    public static function weeklyDates(string $starts, string $ends, array $excludedDates, ?string $day = null, int $interval = 1, bool $skipFirstOfMonth = false): array
    {
        $date = new \DateTimeImmutable($starts);

        if ($day !== null && \strtolower($date->format("l")) !== $day) {
            $date = $date->modify("next $day");
        }

        $dates = [];

        for (; ($iso = $date->format("Y-m-d")) <= $ends; $date = $date->modify("+$interval weeks")) {
            if (!\in_array($iso, $excludedDates, true) && !($skipFirstOfMonth && (int) $date->format("j") <= 7)) {
                $dates[] = $iso;
            }
        }

        return $dates;
    }
}
