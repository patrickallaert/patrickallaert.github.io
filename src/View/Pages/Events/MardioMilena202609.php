<?php

declare(strict_types=1);

namespace Conexao\View\Pages\Events;

use Conexao\View\Page;

final class MardioMilena202609 extends Page
{
    public string $title = "Mardio & Milena Forró Workshops Brussels 2026 | Conexão";
    public string $description = "Explore the four forró workshops taught by Mardio Costa and Milena Morais in Brussels on 9 and 10 September 2026.";
    public string $path = "/events/2026-09-mardio-milena/";
    public string $bodyId = "events";
    public ?string $twitterDescription = "Four special forró workshops on 9 and 10 September 2026.";
    public ?string $active = "/events/";
    public string $bodyClass = "event-detail";
    public ?string $socialDescription = "Four special forró workshops with Mardio Costa and Milena Morais on 9 and 10 September 2026.";
    public string $socialImage = "/assets/social/mardio-milena.jpg";
    public string $imageAlt = "Milena Morais and Mardio Costa";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <p class="eyebrow">Past guest workshops</p>
      <h1>Mardio &amp; <strong>Milena</strong></h1>
      <p>In September 2026, we welcomed Milena Morais from Belo Horizonte and Mardio Costa from Salvador to Brussels for four special workshops.</p>
      <p><strong><time datetime="2026-09-09">Wednesday 9 September</time> and <time datetime="2026-09-10">Thursday 10 September 2026</time></strong></p>
      <ul aria-label="Event actions">
        <li><a href="#programme">View the programme</a></li>
      </ul>
      <figure>
        <img src="/assets/events/mardio-milena.webp" alt="Milena Morais and Mardio Costa" width="1080" height="1920" fetchpriority="high">
      </figure>
    </section>

    <section id="programme" aria-labelledby="programme-title">
      <h2 id="programme-title">Workshop Programme</h2>
      <p>Four workshops across two evenings, with different levels and areas of focus.</p>

      <section class="event-day" aria-labelledby="workshops-2026-09-09-title">
        <h3 id="workshops-2026-09-09-title">Wednesday 9 September</h3>
        <p><strong>Venue:</strong> <a href="/venues/#dublin">Salle Dublin</a>, Rue de Dublin 13, 1050 Ixelles</p>
        <div class="workshops">
          <article id="palha-do-coqueiro">
            <h4>A palha do coqueiro</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:15">20:15</time></dd></div>
              <div><dt>Level</dt><dd>Intermediate</dd></div>
              <div><dt>Prerequisite</dt><dd>Completed Level 2 twice, or a higher level</dd></div>
            </dl>
            <p>We’ll explore a different way of balancing the body, playing with imbalance, musicality, and movement.</p>
          </article>
          <article id="o-molho">
            <h4>O Molho</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="20:30">20:30</time>–<time datetime="21:45">21:45</time></dd></div>
              <div><dt>Level</dt><dd>Open level</dd></div>
              <div><dt>Prerequisite</dt><dd>Completed Level 2 once, or a higher level</dd></div>
            </dl>
            <p>We’ll work on one of Mardio and Milena’s fundamental techniques, O Molho, and apply it to movements.</p>
          </article>
        </div>
      </section>

      <section class="event-day" aria-labelledby="workshops-2026-09-10-title">
        <h3 id="workshops-2026-09-10-title">Thursday 10 September</h3>
        <p><strong>Venue:</strong> <a href="/venues/#brochet">Dojo du Brochet</a>, Rue du Brochet 55, 1050 Ixelles</p>
        <div class="workshops">
          <article id="temperos-do-nordeste">
            <h4>Temperos do Nordeste</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:15">20:15</time></dd></div>
              <div><dt>Level</dt><dd>Open level</dd></div>
              <div><dt>Prerequisite</dt><dd>Completed Level 1 or a higher level</dd></div>
            </dl>
            <p>We’ll explore the origins of forró and experience the characteristic movements of São João da Bahia through our bodies.</p>
          </article>
          <article id="adaptation">
            <h4>Adaptation: how to enjoy dancing with anyone</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="20:30">20:30</time>–<time datetime="21:45">21:45</time></dd></div>
              <div><dt>Level</dt><dd>Advanced</dd></div>
              <div><dt>Prerequisite</dt><dd>Completed Level 4, or danced intensively for four years and attended festivals</dd></div>
            </dl>
            <p>We’ll work on techniques and tools to connect with different people and body types, applying them to movements and exploring adaptation.</p>
          </article>
        </div>
      </section>
    </section>

    <section id="prices" aria-labelledby="prices-title">
      <h2 id="prices-title">Prices</h2>
      <p>Participants paid in cash on the day.</p>
      <table>
        <thead>
        <tr>
          <th scope="col">Package</th>
          <th scope="col">Price</th>
        </tr>
        </thead>
        <tbody>
        <tr>
          <th scope="row">1 workshop</th>
          <td>€18</td>
        </tr>
        <tr>
          <th scope="row">2 workshops</th>
          <td>€32</td>
        </tr>
        <tr>
          <th scope="row">3 workshops</th>
          <td>€45</td>
        </tr>
        <tr>
          <th scope="row">All 4 workshops</th>
          <td>€60</td>
        </tr>
        </tbody>
      </table>
    </section>

    <section id="practical-information" aria-labelledby="practical-information-title">
      <h2 id="practical-information-title">Practical Information</h2>
      <p>Bring water and wear comfortable shoes that let you move easily.</p>
    </section>
<?php
    }

    public function renderStructuredData(): void
    {
        ?>
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Event",
      "@id": "https://conexao.be/events/2026-09-mardio-milena/#event",
      "url": "https://conexao.be/events/2026-09-mardio-milena/",
      "name": "Mardio & Milena: Four Special Forró Workshops",
      "description": "Four special forró workshops with Mardio Costa and Milena Morais in Brussels.",
      "startDate": "2026-09-09T19:00:00+02:00",
      "endDate": "2026-09-10T21:45:00+02:00",
      "eventStatus": "https://schema.org/EventScheduled",
      "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
      "image": "https://conexao.be/assets/events/mardio-milena.webp",
      "location": [
        {
          "@type": "Place",
          "@id": "https://conexao.be/venues/#dublin",
          "name": "Salle Dublin",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Rue de Dublin 13",
            "postalCode": "1050",
            "addressLocality": "Ixelles",
            "addressCountry": "BE"
          }
        },
        {
          "@type": "Place",
          "@id": "https://conexao.be/venues/#brochet",
          "name": "Dojo du Brochet",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Rue du Brochet 55",
            "postalCode": "1050",
            "addressLocality": "Ixelles",
            "addressCountry": "BE"
          }
        }
      ],
      "organizer": {
        "@type": "EducationalOrganization",
        "@id": "https://conexao.be/#organization",
        "name": "Conexão",
        "url": "https://conexao.be/"
      },
      "performer": [
        {"@type": "Person", "name": "Mardio Costa"},
        {"@type": "Person", "name": "Milena Morais"}
      ]
    }
  </script>
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://conexao.be/"},
        {"@type": "ListItem", "position": 2, "name": "Events", "item": "https://conexao.be/events/"},
        {"@type": "ListItem", "position": 3, "name": "Mardio & Milena", "item": "https://conexao.be/events/2026-09-mardio-milena/"}
      ]
    }
  </script>
<?php
    }
}
