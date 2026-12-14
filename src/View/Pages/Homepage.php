<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\FeaturedEvent;
use Conexao\View\Page;

final class Homepage extends Page
{
    public string $title = "Conexão | Forró Dance School in Brussels";
    public string $description = "Conexão is a Forró dance school in Brussels. Join a class, understand the levels, check the weekly schedule, and register with the current flow.";
    public string $path = "/";
    public string $bodyId = "home";
    public ?string $active = "/";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Learn <strong>forró</strong>, meet people, and keep dancing.</h1>
      <p>Conexão is a Brussels-based forró school centred on classes, social dancing, musicality, and a warm community spirit.</p>
      <p class="intro-action"><a href="/events/#calendar">View the calendar</a></p>
      <section id="gallery" aria-label="Highlights from Conexão">
        <div>
          <figure data-active="true">
            <img src="/assets/home/home-1.webp" alt="Sarah dancing at a festival" width="1000" height="667" fetchpriority="high">
          </figure>
          <figure>
            <img data-src="/assets/home/home-2.webp" alt="Conexão dancers together in class" width="1280" height="720">
          </figure>
          <figure>
            <img data-src="/assets/home/home-3.webp" alt="Forró dancers together at Conexão" width="1280" height="854">
          </figure>
          <figure>
            <img data-src="/assets/home/home-4.webp" alt="Couple dancing forró in Brussels" width="1280" height="854">
          </figure>
          <figure>
            <img data-src="/assets/home/home-5.webp" alt="Sarah giving an introduction class" width="1000" height="667">
          </figure>
        </div>
        <nav aria-label="Gallery controls">
          <button type="button" data-dir="prev" aria-label="Previous image">Previous</button>
          <ol>
            <li><button type="button" aria-label="Show image 1 of 5" aria-current="true">1</button></li>
            <li><button type="button" aria-label="Show image 2 of 5">2</button></li>
            <li><button type="button" aria-label="Show image 3 of 5">3</button></li>
            <li><button type="button" aria-label="Show image 4 of 5">4</button></li>
            <li><button type="button" aria-label="Show image 5 of 5">5</button></li>
          </ol>
          <button type="button" data-dir="next" aria-label="Next image">Next</button>
        </nav>
      </section>
    </section>

    <?php FeaturedEvent::current()?->renderSummary("featured-event-title", eager: false); ?>

    <section id="start-here" class="orientation" aria-labelledby="start-here-title">
      <h2 id="start-here-title">New to forró?</h2>
      <p>Start with Level 1. You do not need a partner or previous dance experience, and classes are taught in English.</p>
      <ul aria-label="Suggested next steps">
        <li><a href="/try-forro/">Free initiations and Level 1 trials in December and January</a></li>
        <li><a href="/levels/#level-1-scheduled-classes">See scheduled Level 1 classes</a></li>
        <li><a href="/levels/#level-1">Read about Level 1</a></li>
        <li><a href="/register/">Register</a></li>
      </ul>
    </section>

    <section id="video">
      <div>
        <h2>See the Energy</h2>
        <p>If you want a more immediate sense of the atmosphere, this gives a much better impression than a text description ever could.</p>
        <p id="youtube-notice">To watch here, allow YouTube videos in Cookie preferences. <a href="/legal/#youtube">Video privacy</a></p>
        <p><a href="https://www.youtube.com/watch?v=VQ5k7mmcWuQ" rel="noopener noreferrer" target="_blank">Watch on YouTube</a></p>
      </div>
      <div id="video-player">
        <img src="/assets/video/conexao.webp" alt="Conexão forró video preview" width="640" height="360" loading="lazy" decoding="async">
        <button type="button" aria-label="Choose preferences for YouTube videos" title="Choose preferences for YouTube videos" aria-controls="cookie-preferences" aria-describedby="youtube-notice" hidden></button>
      </div>
      <template id="youtube-player">
        <iframe src="https://www.youtube-nocookie.com/embed/VQ5k7mmcWuQ?rel=0" title="Conexão forró video on YouTube" width="640" height="360" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </template>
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
        "@type": "EducationalOrganization",
        "@id": "https://conexao.be/#organization",
        "name": "Conexão",
        "legalName": "Conexão ASBL",
        "url": "https://conexao.be/",
        "logo": "https://conexao.be/assets/logos/logo-full-blue.svg",
        "email": "info@conexao.be",
        "identifier": {
          "@type": "PropertyValue",
          "propertyID": "Belgian enterprise number",
          "value": "0755.832.512"
        },
        "legalAddress": {
          "@type": "PostalAddress",
          "streetAddress": "Rue de l'Étang 137",
          "postalCode": "1040",
          "addressLocality": "Etterbeek",
          "addressCountry": "BE"
        },
        "foundingDate": "2014",
        "founder": {
          "@type": "Person",
          "name": "Sarah Collings"
        },
        "sameAs": [
          "https://www.instagram.com/forro.conexao.brussels/",
          "https://www.facebook.com/conexao.dance.school",
          "https://www.youtube.com/@conexao.brussels"
        ]
      },
      {
        "@type": "WebSite",
        "@id": "https://conexao.be/#website",
        "url": "https://conexao.be/",
        "name": "Conexão",
        "inLanguage": "en",
        "publisher": {
          "@id": "https://conexao.be/#organization"
        }
      }
    ]
  }
  </script>
<?php
    }

    public function renderAfterFooter(): void
    {
        ?>
  <script>
    (() => {
      const gallery = document.querySelector('#gallery');
      if (!gallery) return;
      const frame = gallery.querySelector('div');
      const slides = Array.from(gallery.querySelectorAll('figure'));
      const dots = Array.from(gallery.querySelectorAll('ol button'));
      let pointerStart = null;
      let active = 0;

      const render = (index) => {
        active = (index + slides.length) % slides.length;
        const image = slides[active].querySelector('img');
        if (image.dataset.src) {
          image.src = image.dataset.src;
          delete image.dataset.src;
        }
        slides.forEach((slide, i) => {
          slide.toggleAttribute('data-active', i === active);
        });
        dots.forEach((dot, i) => {
          if (i === active) {
            dot.setAttribute('aria-current', 'true');
          } else {
            dot.removeAttribute('aria-current');
          }
        });
      };

      dots.forEach((dot, index) => {
        dot.addEventListener('click', () => render(index));
      });
      gallery.querySelector('[data-dir="prev"]').addEventListener('click', () => render(active - 1));
      gallery.querySelector('[data-dir="next"]').addEventListener('click', () => render(active + 1));
      frame.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse') return;
        pointerStart = { x: event.clientX, y: event.clientY };
      });
      frame.addEventListener('pointerup', (event) => {
        if (!pointerStart) return;
        const deltaX = event.clientX - pointerStart.x;
        const deltaY = event.clientY - pointerStart.y;
        pointerStart = null;
        if (Math.abs(deltaX) < 45 || Math.abs(deltaX) < Math.abs(deltaY)) return;
        render(active + (deltaX < 0 ? 1 : -1));
      });
      frame.addEventListener('pointercancel', () => {
        pointerStart = null;
      });
      render(0);

    })();
  </script>
<?php
    }
}
