<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;
use Conexao\View\Schedule;

final class Classes extends Page
{
    public string $title = "Forró Classes in Brussels | Conexão";
    public string $description = "Weekly Forró schedule for Conexão in Brussels, with levels, times, venues, and registration links presented accessibly.";
    public string $path = "/classes/";
    public string $bodyId = "classes";
    public ?string $active = "/classes/";

    public function __construct(private array $programme)
    {
    }

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Class <strong>Programme</strong></h1>
      <p>Weekly Forró classes in Brussels, organised across three trimesters each year. All classes are taught in English.</p>
      <p>Use this page to compare the weekly programme. For exact dates, cancellations, forró socials, and special events, <a href="/events/#calendar">view the calendar</a>.</p>
      <ul aria-label="Trimester rhythm">
        <li><strong>January-March</strong><span>Winter trimester</span></li>
        <li><strong>April-June</strong><span>Spring trimester</span></li>
        <li><strong>September-December</strong><span>Autumn trimester</span></li>
      </ul>
      <figure>
        <img src="/assets/home/home-2.webp" alt="Conexão dancers together in class" width="1280" height="720">
        <figcaption>
          <span>Class programme</span>
          <strong>See how the weekly timetable is structured.</strong>
        </figcaption>
      </figure>
    </section>

    <section id="beginner" class="orientation" aria-labelledby="beginner-title">
      <h2 id="beginner-title">New to forró?</h2>
      <p>Start with Level 1. In the timetable below, look for the entries named Level 1; no partner or previous experience is needed.</p>
      <ul aria-label="Suggested next steps">
        <li>Classes resume on 11 January 2027. <a href="/try-forro/">Free initiations and Level 1 trials in December and January</a></li>
        <li><a href="/levels/#level-1">Read about Level 1</a></li>
        <li><a href="/register/">Register</a></li>
        <li><a href="mailto:info@conexao.be">Ask us</a></li>
      </ul>
    </section>

    <?php Schedule::timetable($this->programme); ?>

    <section>
      <h2>Choosing a Level</h2>
      <p>If you are unsure which level fits you best, the level descriptions and transition guidance are on the dedicated Levels page.</p>
      <p><a href="/levels/">See level descriptions</a></p>
    </section>

    <section id="prices">
      <h2>Prices</h2>
      <p>Several formats are available: full trimester, flexi-trimester, and double trimester.</p>
      <ul aria-label="Price summary">
        <li>Each format has a standard rate and an optional supporter rate.</li>
        <li>Flexi-trimester gives access to 7 classes within one trimester.</li>
        <li>Full prices and payment conditions are on the registration page.</li>
      </ul>
      <p><a href="/register/#prices">See full prices</a></p>
    </section>

    <section>
      <h2>Registration</h2>
      <p>You do not need a partner to register. Conexão balances leaders and followers across the groups.</p>
      <p>Check the dedicated registration page for availability, payment information, and next steps.</p>
      <p><a href="/register/">Go to registration</a></p>
    </section>
<?php
    }
}
