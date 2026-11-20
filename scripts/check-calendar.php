<?php

declare(strict_types=1);

use Conexao\Calendar;
use Conexao\Programme;

require __DIR__ . "/../bootstrap.php";

$data = Programme::data();
$events = Calendar::events($data);
$january = static fn (array $events) => array_filter($events, static fn ($event) => str_starts_with($event["start"], "2027-01") && $event["url"] === "/try-forro/");
$twoCategories = static fn (array $events) => array_filter($events, static fn ($event) => $event["categories"] === ["classes", "initiations"] && in_array("level-1", $event["classNames"], true));

assert(count($january($events)) === 9);
assert(count($twoCategories($january($events))) === 4);
assert(array_values($january($events))[0]["end"] === "2027-01-04T21:45:00");
$byStart = array_column($events, null, "start");
assert($byStart["2026-11-22T18:00:00"]["category"] === "community");
assert($byStart["2027-01-24T18:00:00"]["category"] === "workshops");
assert(array_any($events, static fn ($event) => $event["start"] === "2027-01-17T19:00:00" && $event["url"] === "/events/#praticas"));
assert(!isset($byStart["2026-09-09T18:30:00"]));
assert(!isset($byStart["2026-10-28T20:15:00"]));

// A newly confirmed trimester must enrich existing trials, not duplicate them.
$data["trimesters"][] = [
    "starts" => "2027-01-11",
    "ends" => "2027-01-21",
    "noClassDates" => [],
    "schedule" => [
        ["day" => "monday", "venue" => "ten-noey", "time" => "20:45-22:00", "course" => "level-1"],
        ["day" => "thursday", "venue" => "brochet", "time" => "19:00-20:15", "course" => "level-1"],
    ],
];
$merged = $january(Calendar::events($data));
assert(count($merged) === 9);
assert(count($twoCategories($merged)) === 4);

echo "Calendar: January trials, recurrence exclusions and special activities passed.\n";
