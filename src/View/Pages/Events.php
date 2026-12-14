<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\FeaturedEvent;
use Conexao\View\Page;

final class Events extends Page
{
    public string $title = "Forró Calendar & Events in Brussels | Conexão";
    public string $description = "Browse Conexão classes, práticas, workshops, initiations, and community events by date in Brussels.";
    public string $path = "/events/";
    public string $bodyId = "events";
    public ?string $active = "/events/";
    public bool $calendar = true;

    public function __construct(private array $events)
    {
    }

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Forró <strong>Events</strong></h1>
      <p>There are lots of opportunities to practice your forró skills, not to mention getting to know the lovely forró community.</p>
      <p>Conexão’s regular event rhythm is built around práticas and initiations, with occasional feedback weeks, workshops, and summer formats on top.</p>
      <p class="intro-action"><a href="/try-forro/">Free initiations and Level 1 trials in December and January</a></p>
      <figure>
        <img src="/assets/la-cellule.webp" alt="People dancing together during a Conexão forró event" width="1200" height="1200">
        <figcaption>
          <span>Practice & community</span>
          <strong>Follow the práticas, initiations, and shared dance moments around Conexão.</strong>
        </figcaption>
      </figure>
    </section>

    <?php FeaturedEvent::current()?->renderSummary("featured-event-summary-title", eager: true); ?>

    <section id="calendar" aria-labelledby="calendar-title">
      <h2 id="calendar-title">Classes &amp; Events Calendar</h2>
      <p>Browse exact dates for classes, practice and social dancing, workshops, community gatherings, and free introductions.</p>
      <fieldset class="calendar-filters">
        <legend>Show</legend>
        <label class="classes"><input type="checkbox" value="classes" checked> Classes</label>
        <label class="social-dancing"><input type="checkbox" value="social-dancing" checked> Practice &amp; social dancing</label>
        <label class="workshops"><input type="checkbox" value="workshops" checked> Workshops</label>
        <label class="community"><input type="checkbox" value="community" checked> Community gatherings</label>
        <label class="initiations"><input type="checkbox" value="initiations" checked> Free intros &amp; trials</label>
        <p class="calendar-filter-note">Free Level 1 trial classes appear under both Classes and Free intros &amp; trials.</p>
      </fieldset>
      <div id="calendar-viewer"><p>Loading calendar…</p></div>
      <noscript>
        <p>JavaScript is needed for the interactive calendar. The same information remains available in the <a href="/classes/">class programme</a> and event details below.</p>
      </noscript>
    </section>

    <figure>
      <blockquote>
        <p>We dance to seduce ourselves. To fall in love with ourselves. When we dance with another, we manifest the very thing we love about ourselves so that they may see it and love us too.</p>
      </blockquote>
      <figcaption>Kamand Kojouri</figcaption>
    </figure>

    <section id="praticas">
      <h2>Forró Práticas</h2>
      <p>Join us for weekly forró práticas on Sundays and Wednesdays: an opportunity to dance, practice, and reconnect.</p>
      <p>On <a href="/try-forro/#free-sessions">free initiation dates</a>, check the calendar for the social’s start time.</p>
      <p>On <time datetime="2026-12-20">20 December</time>, <a href="/events/2026-12-forro-natalino/">Forró Natalino</a> replaces the regular Sunday prática.</p>
      <ul>
        <li>No partner needed.</li>
        <li>No registration required.</li>
        <li>Special workshops from time to time.</li>
      </ul>

      <div class="details">
        <dl>
          <div>
            <dt>Sundays</dt>
            <dd>
              <span><strong>Time</strong><span><time datetime="19:00">19h</time> - <time datetime="22:00">22h</time>, except the first Sunday of each month</span></span>
              <span><strong>2026–2027 season</strong><span><time datetime="2026-09-20">20 September 2026</time> to <time datetime="2027-06-27">27 June 2027</time></span></span>
            </dd>
          </div>
          <div>
            <dt>Wednesdays</dt>
            <dd>
              <span><strong>Time</strong><span><time datetime="20:15">20h15</time> - <time datetime="22:30">22h30</time></span></span>
              <span><strong>2026–2027 season</strong><span><time datetime="2026-09-23">23 September 2026</time> to <time datetime="2027-06-30">30 June 2027</time></span></span>
            </dd>
          </div>
        </dl>

        <p><strong>Venue:</strong> <a href="/venues/#dublin">Salle Dublin</a></p>
        <p><strong>Regular prática contribution:</strong> voluntary contribution of €3-4</p>
        <p>If you have questions, you can write to <a href="mailto:info@conexao.be">info@conexao.be</a>.</p>
      </div>
    </section>

    <section id="special-activities">
      <h2>Special activities at Salle Dublin</h2>
      <p>On these Sundays, an activity or workshop is planned from 18:00 to 19:00, before the usual prática.</p>
      <div>
        <article>
          <p><time datetime="2027-01-24">Sunday 24 January 2027</time> · 18:00–19:00</p>
          <h3>Guest workshop with Alessandra</h3>
          <p><strong>To be confirmed.</strong> Frevo is a possible theme; the programme is not yet confirmed.</p>
        </article>
        <article>
          <p><time datetime="2027-05-30">Sunday 30 May 2027</time> · 18:00–19:00</p>
          <h3>Special activity</h3>
          <p>Programme to be confirmed.</p>
        </article>
      </div>
      <p><a href="/venues/#dublin">Find Salle Dublin</a>. Further details will be published here once confirmed.</p>
      <p id="worlds-cafe"><strong>Past activity:</strong> Worlds Café, <time datetime="2026-11-22">22 November 2026</time>. The relationship between forró and social &amp; political life.</p>
    </section>

    <section id="summer-guinguettes" aria-labelledby="summer-guinguettes-title">
      <h2 id="summer-guinguettes-title">Summer Forró Guinguettes 2026</h2>
      <p>The 2026 season has ended. The Guinguettes ran on Wednesdays at George Henri, Brussels, from <time datetime="2026-07-01">1 July</time> to <time datetime="2026-09-16">16 September 2026</time>, with free dancing from <time datetime="18:30">18:30</time>–<time datetime="22:00">22:00</time>.</p>
      <p>Future dates will be announced once confirmed.</p>
    </section>

    <section id="past-events" aria-labelledby="past-events-title">
      <h2 id="past-events-title">Past Guest Workshops</h2>
      <p>Explore workshops that Conexão has previously brought to Brussels.</p>
      <ul>
        <li>
          <article>
            <figure>
              <img src="/assets/events/2026-10-camila-alves.webp" alt="Camila Alves" width="1080" height="1920" loading="lazy" decoding="async">
            </figure>
            <div>
              <h3><a href="/events/2026-10-camila-alves/">Camila Alves in Brussels</a></h3>
              <p>Three forró workshops · 3 October 2026</p>
              <p>Camila Alves visited Brussels for workshops exploring turns technique, communication between roles, and frame in forró.</p>
            </div>
          </article>
        </li>
        <li>
          <article>
            <figure>
              <img src="/assets/events/mardio-milena.webp" alt="Milena Morais and Mardio Costa" width="1080" height="1920" loading="lazy" decoding="async">
            </figure>
            <div>
              <h3><a href="/events/2026-09-mardio-milena/">Mardio &amp; Milena in Brussels</a></h3>
              <p>Four special forró workshops · 9–10 September 2026</p>
              <p>Milena Morais and Mardio Costa visited Brussels for four special forró workshops.</p>
            </div>
          </article>
        </li>
      </ul>
    </section>

    <section>
      <h2>Elsewhere in the Belgian Forró Scene</h2>
      <p>For live forró concerts and related events in Belgium, you can also follow <a href="https://www.instagram.com/beforro.asbl/" rel="noopener noreferrer" target="_blank">Be Forró on Instagram</a>.</p>
    </section>
<?php
    }

    public function renderAfterFooter(): void
    {
        ?>
  <script type="application/json" id="calendar-data">
<?= \json_encode($this->events, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . "\n" ?>
  </script>
<?php
    }
}
