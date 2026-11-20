<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;
use Conexao\View\Schedule;

final class Venues extends Page
{
    public string $title = "Forró Class Venues in Brussels | Conexão";
    public string $description = "Find the weekly Conexão venues in Brussels, with addresses, room notes, and arrival details.";
    public string $path = "/venues/";
    public string $bodyId = "venues";
    public ?string $active = "/venues/";

    public function __construct(private array $programme)
    {
    }

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Dance <strong>Venues</strong></h1>
      <p>Conexão uses several different venues in Brussels. This page gathers the addresses together with the notes that are useful before arriving.</p>
      <nav aria-label="Jump to a venue">
        <ul>
          <li><a href="#dublin">Salle Dublin</a></li>
          <li><a href="#ten-noey">GC Ten Noey</a></li>
          <li><a href="#brochet">Dojo du Brochet</a></li>
          <li><a href="#malibran">Maison de Quartier Malibran</a></li>
        </ul>
      </nav>
      <figure>
        <img src="/assets/venues/map.webp" alt="Stylized Brussels map with venue markers" width="1200" height="1200">
        <figcaption>
          <span>Weekly spaces</span>
          <strong>Find the rooms used for classes across Brussels.</strong>
        </figcaption>
      </figure>
    </section>

    <section id="dublin">
        <h2>Salle Dublin</h2>
        <figure>
            <img src="/assets/venues/dublin.webp" alt="Salle Dublin during a class at Conexão" width="1440" height="645" loading="lazy" decoding="async">
        </figure>
        <address>
            <a href="https://maps.app.goo.gl/wfFFTMVXAcdKCKhYA" target="_blank" rel="noreferrer noopener">
              <span>Rue de Dublin 13</span><br>
              <span>1050 Ixelles</span>
              <span class="directions">Get directions</span>
            </a>
        </address>
        <p>The quirkiest dance room in Brussels.</p>
      <?php Schedule::sessions($this->programme, "venue", "dublin"); ?>
    </section>

    <section id="ten-noey">
      <h2>GC Ten Noey</h2>
      <figure>
        <img src="/assets/venues/ten-noey.webp" alt="Front entrance of GC Ten Noey" width="870" height="580" loading="lazy" decoding="async">
      </figure>
      <address>
        <a href="https://maps.app.goo.gl/1qrUxojYpS3irhd2A" target="_blank" rel="noreferrer noopener">
          <span>Rue de la Commune 25</span><br>
          <span>1210 Saint-Josse-ten-Noode</span>
          <span class="directions">Get directions</span>
        </a>
      </address>
      <p>A lovely-sized dance room in a cool cultural centre.</p>
      <?php Schedule::sessions($this->programme, "venue", "ten-noey"); ?>
    </section>

    <section id="brochet">
      <h2>Dojo du Brochet</h2>
      <figure>
        <img src="/assets/venues/brochet.webp" alt="Dojo du Brochet during a forró class" width="1440" height="645" loading="lazy" decoding="async">
      </figure>
      <address>
        <a href="https://maps.app.goo.gl/MbJNqqGQ74RW7dNFA" target="_blank" rel="noreferrer noopener">
          <span>Rue du Brochet 55</span><br>
          <span>1050 Ixelles</span>
          <span class="directions">Get directions</span>
        </a>
      </address>
      <p>With the smoothest floor around.</p>
      <p>This is a gem of a dance room, but the entrance is a little hidden.</p>
      <ul>
        <li>If the main door is open, come in, take your shoes off in the entrance hall and join us in the first room on the left.</li>
        <li>If the main door is closed, ring the doorbell on the right hand side of the door and someone will buzz you in.</li>
        <li>It is not allowed to use street shoes in the dance room: dance barefoot, in socks, or in dance shoes used exclusively indoors.</li>
      </ul>
      <?php Schedule::sessions($this->programme, "venue", "brochet"); ?>
    </section>

    <section id="malibran">
      <h2>Maison de Quartier Malibran</h2>
      <figure>
        <img src="/assets/venues/malibran.webp" alt="Maison de Quartier Malibran during a forró workshop" width="1440" height="720" loading="lazy" decoding="async">
      </figure>
      <address>
        <a href="https://maps.app.goo.gl/U5KVmrCR6iFmtWRa6" target="_blank" rel="noreferrer noopener">
          <span>Rue de la Digue 10</span><br>
          <span>1050 Ixelles</span>
          <span class="directions">Get directions</span>
        </a>
      </address>
      <p>Salle à Tout, a great big room on the first floor.</p>
      <?php Schedule::sessions($this->programme, "venue", "malibran"); ?>
    </section>
<?php
    }

    public function renderStructuredData(): void
    {
        ?>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Place",
        "@id": "https://conexao.be/venues/#dublin",
        "name": "Salle Dublin",
        "url": "https://conexao.be/venues/#dublin",
        "sameAs": "http://www.borges.be/dublin/index.html",
        "image": "https://conexao.be/assets/venues/dublin.webp",
        "hasMap": "https://maps.app.goo.gl/wfFFTMVXAcdKCKhYA",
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
        "@id": "https://conexao.be/venues/#ten-noey",
        "name": "GC Ten Noey",
        "url": "https://conexao.be/venues/#ten-noey",
        "sameAs": "https://www.tennoey.be/fr",
        "image": "https://conexao.be/assets/venues/ten-noey.webp",
        "hasMap": "https://maps.app.goo.gl/1qrUxojYpS3irhd2A",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Rue de la Commune 25",
          "postalCode": "1210",
          "addressLocality": "Saint-Josse-ten-Noode",
          "addressCountry": "BE"
        }
      },
      {
        "@type": "Place",
        "@id": "https://conexao.be/venues/#brochet",
        "name": "Dojo du Brochet",
        "url": "https://conexao.be/venues/#brochet",
        "sameAs": "https://www.dojodubrochet.be/",
        "image": "https://conexao.be/assets/venues/brochet.webp",
        "hasMap": "https://maps.app.goo.gl/MbJNqqGQ74RW7dNFA",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Rue du Brochet 55",
          "postalCode": "1050",
          "addressLocality": "Ixelles",
          "addressCountry": "BE"
        }
      },
      {
        "@type": "Place",
        "@id": "https://conexao.be/venues/#malibran",
        "name": "Maison de Quartier Malibran",
        "url": "https://conexao.be/venues/#malibran",
        "sameAs": "https://www.ixelles.be/site/88-Maison-de-quartier-Malibran",
        "image": "https://conexao.be/assets/venues/malibran.webp",
        "hasMap": "https://maps.app.goo.gl/U5KVmrCR6iFmtWRa6",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Rue de la Digue 10",
          "postalCode": "1050",
          "addressLocality": "Ixelles",
          "addressCountry": "BE"
        }
      }
    ]
  }
  </script>
<?php
    }
}
