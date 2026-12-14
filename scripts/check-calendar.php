<?php

declare(strict_types=1);

use Conexao\Calendar;
use Conexao\Programme;

require __DIR__ . "/../bootstrap.php";

$data = Programme::data();
$events = Calendar::events($data);
$winter = \array_values(\array_filter($events, static fn ($event) =>
    $event["start"] >= "2026-12-14" && $event["start"] < "2027-02" && $event["url"] === "/try-forro/"));
$expected = [
    ["2026-12-16T19:00:00", "2026-12-16T20:00:00", "Salle Dublin", false],
    ["2027-01-04T19:30:00", "2027-01-04T20:45:00", "Dojo du Brochet", false],
    ["2027-01-06T19:00:00", "2027-01-06T20:00:00", "Salle Dublin", false],
    ["2027-01-07T19:00:00", "2027-01-07T20:15:00", "Dojo du Brochet", false],
    ["2027-01-10T19:00:00", "2027-01-10T20:00:00", "Salle Dublin", false],
    ["2027-01-14T19:00:00", "2027-01-14T20:15:00", "Dojo du Brochet", true],
    ["2027-01-21T19:00:00", "2027-01-21T20:15:00", "Dojo du Brochet", true],
];

assert(\array_map(static fn ($event) => [$event["start"], $event["end"], $event["venue"], $event["categories"] === ["classes", "initiations"]], $winter) === $expected);

foreach ([
    "2026-12-16" => ["20:00", "22:30"],
    "2027-01-06" => ["20:00", "22:30"],
    "2027-01-10" => ["20:00", "22:00"],
    "2027-01-13" => ["20:15", "22:30"],
    "2027-01-17" => ["19:00", "22:00"],
] as $date => [$start, $end]) {
    $socials = \array_values(\array_filter($events, static fn ($event) => \str_starts_with($event["start"], $date) && $event["url"] === "/events/#praticas"));
    assert(\count($socials) === 1 && $socials[0]["start"] === "{$date}T$start:00" && $socials[0]["end"] === "{$date}T$end:00");
}

assert(!\array_any($events, static fn ($event) => $event["url"] === "/events/#praticas"
    && \in_array(\substr($event["start"], 0, 10), ["2026-12-23", "2026-12-27", "2026-12-30"], true)));

$classes = \array_values(\array_filter($events, static fn ($event) =>
    $event["start"] >= "2027-01-11" && $event["start"] < "2027-04" && $event["category"] === "classes"));
assert(\count($classes) === 77);
assert($classes[0]["start"] === "2027-01-11T19:30:00");
assert($classes[\array_key_last($classes)]["start"] === "2027-03-25T20:45:00");
assert(\count(\array_filter($classes, static fn ($event) => $event["url"] === "/levels/#dojo")) === 11);
$byStart = \array_column($events, null, "start");
assert(!isset($byStart["2026-12-20T19:00:00"]));
assert($byStart["2026-12-20T18:00:00"]["url"] === "/events/2026-12-forro-natalino/");
assert($byStart["2026-12-20T18:00:00"]["end"] === "2026-12-20T22:00:00");
assert($byStart["2027-01-28T19:00:00"]["categories"] === ["classes"]);
assert($byStart["2026-11-22T18:00:00"]["category"] === "community");
assert($byStart["2027-01-24T18:00:00"]["category"] === "workshops");
assert(isset($byStart["2026-09-21T20:45:00"]));
assert(!isset($byStart["2026-09-09T18:30:00"]));
assert(!isset($byStart["2026-10-28T20:15:00"]));

echo "Calendar: winter timetable, trial categories, social hours and autumn history passed.\n";
