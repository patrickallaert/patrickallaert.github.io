<?php

declare(strict_types=1);

namespace Conexao\View\Pages\Events;

use Conexao\View\Page;

final class CamilaAlves202610 extends Page
{
    public string $title = "Camila Alves Forró Workshops Brussels 2026 | Conexão";
    public string $description = "Explore three forró workshops taught by Camila Alves in Brussels on 3 October 2026, exploring turns, active following, attentive leading, and frame.";
    public string $path = "/events/2026-10-camila-alves/";
    public string $bodyId = "events";
    public ?string $active = "/events/";
    public string $bodyClass = "event-detail camila-alves";
    public ?string $socialDescription = "Three workshops with Camila Alves on turns technique, active following, attentive leading, and frame in Brussels on 3 October 2026.";
    public string $socialImage = "/assets/social/2026-10-camila-alves.jpg";
    public int $imageWidth = 1600;
    public int $imageHeight = 900;
    public string $imageAlt = "Camila Alves - 3 October";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <p class="eyebrow">Past guest workshops</p>
      <h1>Camila <strong>Alves</strong></h1>
      <p>We welcomed Camila Alves from Lisbon to Brussels for three forró workshops.</p>
      <p><strong><time datetime="2026-10-03">Saturday 3 October 2026</time></strong></p>
      <ul aria-label="Event actions">
        <li><a href="#programme">View the programme</a></li>
      </ul>
      <figure>
        <img src="/assets/events/2026-10-camila-alves.webp" alt="Camila Alves" width="1080" height="1920" fetchpriority="high">
      </figure>
    </section>

    <section id="about-camila" aria-labelledby="about-camila-title">
      <h2 id="about-camila-title">About Camila</h2>
      <p>Camila Alves is a forró teacher from Lisbon with a passion for technique, freedom, and connection. She discovered forró at the age of 17, after exploring dance styles including Argentine tango, salsa, kizomba, semba, and hip-hop. She started teaching in 2012 and has since shared her approach in 23 countries across four continents.</p>
      <p>Her teaching combines strong technical foundations with freedom of expression. Her feminist approach challenges traditional gender roles in dance, encouraging leaders and followers to develop their own voice while staying connected to their partner, the music, and themselves.</p>
      <p>For Camila, dancing is not simply about following a set of rules or movements. It is about taking ownership of your dance, expressing who you are, and creating a conscious connection with the person you are dancing with.</p>
    </section>

    <section id="programme" aria-labelledby="programme-title">
      <h2 id="programme-title">Workshop Programme</h2>
      <p>Three workshops across one afternoon, exploring turns technique, communication between roles, and frame in forró.</p>

      <section class="event-day" aria-labelledby="workshops-2026-10-03-title">
        <h3 id="workshops-2026-10-03-title">Saturday 3 October</h3>
        <p><strong>Venue:</strong> <a href="/venues/#malibran">Maison de Quartier Malibran</a>, Room Rhythm, Rue de la Digue 10, 1050 Ixelles</p>
        <div class="workshops">
          <article id="turns-technique">
            <h4>Turns Technique: Pivot, Focus &amp; Energy (for Followers AND LEADERS)</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="14:00">14:00</time>–<time datetime="15:15">15:15</time></dd></div>
              <div><dt>Level</dt><dd>Open level</dd></div>
              <div><dt>Prerequisite</dt><dd>You have done level 1 and up</dd></div>
            </dl>
            <p>Clean turns aren't magic, they're honestly just four boring things done right: your pivot point, your focus, your energy and your count. We're going to break down every single one (including the solo drilling nobody enjoys, sorry not sorry) before taking it into partnerwork. It's a proper technical class, less about looking cool and more about actually understanding what your body is doing when it spins.</p>
          </article>
          <article id="active-following-attentive-leading">
            <h4>Active following &amp; attentive leading</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="15:30">15:30</time>–<time datetime="16:45">16:45</time></dd></div>
              <div><dt>Level</dt><dd>Open level</dd></div>
              <div><dt>Prerequisite</dt><dd>You have done at least one level 2 and up</dd></div>
            </dl>
            <p>In this class we’ll explore the foundations of communication in dance. We’ll work on how followers can contribute ideas in a clear, courageous and comfortable way, and how leaders can develop awareness and responsiveness to those proposals, creating a true dialogue in Forró. Through simple exercises and partnerwork, we’ll build the skills needed to create a more collaborative, musical, and fun dance for all of us :)</p>
          </article>
          <article id="frame-in-forro">
            <h4>Frame in Forró</h4>
            <dl>
              <div><dt>Time</dt><dd><time datetime="17:00">17:00</time>–<time datetime="18:15">18:15</time></dd></div>
              <div><dt>Level</dt><dd>Intermediate level</dd></div>
              <div><dt>Prerequisite</dt><dd>You have done at least two levels 2 and up</dd></div>
            </dl>
            <p>Frame is by far one of the hardest technical elements to understand and integrate in our dance, but so important! It's not stiffness and it's not some shape you hold like a mannequin in a shop window: it's the connection running through your hands, arms, shoulders and torso, the thing that actually lets you feel your partner (and get felt back). We'll work on exercises together first and then apply these ideas in a set of steps that I'm sure you'll love!</p>
          </article>
        </div>
      </section>
    </section>

    <section id="evening" aria-labelledby="evening-title">
      <h2 id="evening-title">Evening Concert</h2>
      <p>After the workshops, Chove Chuva played a live forró concert organised by Be Forró. <a href="https://www.instagram.com/p/Dc57Bgcjctr/" rel="noopener noreferrer" target="_blank">View the concert information on Instagram</a>. Admission was separate from the Conexão workshops.</p>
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
      "@id": "https://conexao.be/events/2026-10-camila-alves/#event",
      "url": "https://conexao.be/events/2026-10-camila-alves/",
      "name": "Camila Alves: Three Forró Workshops",
      "description": "Three workshops with Camila Alves on turns technique, active following, attentive leading, and frame in Brussels.",
      "startDate": "2026-10-03T14:00:00+02:00",
      "endDate": "2026-10-03T18:15:00+02:00",
      "eventStatus": "https://schema.org/EventScheduled",
      "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
      "image": "https://conexao.be/assets/social/2026-10-camila-alves.jpg",
      "location": {
        "@type": "Place",
        "name": "Maison de Quartier Malibran · Room Rhythm",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Rue de la Digue 10",
          "postalCode": "1050",
          "addressLocality": "Ixelles",
          "addressCountry": "BE"
        }
      },
      "organizer": {
        "@type": "EducationalOrganization",
        "@id": "https://conexao.be/#organization",
        "name": "Conexão",
        "url": "https://conexao.be/"
      },
      "performer": {
        "@type": "Person",
        "name": "Camila Alves"
      }
    }
  </script>
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://conexao.be/"},
        {"@type": "ListItem", "position": 2, "name": "Events", "item": "https://conexao.be/events/"},
        {"@type": "ListItem", "position": 3, "name": "Camila Alves in Brussels", "item": "https://conexao.be/events/2026-10-camila-alves/"}
      ]
    }
  </script>
<?php
    }
}
