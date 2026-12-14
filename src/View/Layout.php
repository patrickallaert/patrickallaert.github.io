<?php

declare(strict_types=1);

namespace Conexao\View;

final class Layout
{
    public function __invoke(Page $page): void
    {
        ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php $canonical = \htmlspecialchars("https://conexao.be$page->path");
        $title = \htmlspecialchars($page->title);
        $description = \htmlspecialchars($page->description); ?>
  <title><?php echo $title; ?></title>
  <meta name="description" content="<?php echo $description; ?>">
  <link rel="canonical" href="<?php echo $canonical; ?>">
  <meta name="robots" content="<?php echo \htmlspecialchars($page->robots); ?>">
<?php if ($page->publicPreview) {
    $socialDescription = \htmlspecialchars($page->socialDescription ?? $page->description);
    $image = \htmlspecialchars("https://conexao.be$page->socialImage");
    $alt = \htmlspecialchars($page->imageAlt); ?>
  <meta property="og:site_name" content="Conexão">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_BE">
  <meta property="og:title" content="<?php echo $title; ?>">
  <meta property="og:description" content="<?php echo $socialDescription; ?>">
  <meta property="og:url" content="<?php echo $canonical; ?>">
  <meta property="og:image" content="<?php echo $image; ?>">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="<?php echo $page->imageWidth; ?>">
  <meta property="og:image:height" content="<?php echo $page->imageHeight; ?>">
  <meta property="og:image:alt" content="<?php echo $alt; ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo $title; ?>">
  <meta name="twitter:description" content="<?php echo $page->twitterDescription === null ? $socialDescription : \htmlspecialchars($page->twitterDescription); ?>">
  <meta name="twitter:image" content="<?php echo $image; ?>">
  <meta name="twitter:image:alt" content="<?php echo $alt; ?>">
<?php }

?>
  <link rel="icon" href="/favicon.ico" sizes="48x48">
  <link rel="icon" href="/assets/icons/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
<?php $page->renderStructuredData(); ?>
  <link rel="preload" href="/assets/fonts/source-sans-3-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/architects-daughter-latin.woff2" as="font" type="font/woff2" crossorigin>
<?php if ($page->calendar) { ?>
  <link rel="stylesheet" href="/assets/calendar.css?v=20260903">
<?php }

?>
  <link rel="stylesheet" href="/assets/site.css?v=20261214-4">
<?php if ($page->calendar) { ?>
  <script defer src="/assets/calendar.js?v=20261214"></script>
<?php }

?>
<?php if ($page->consent) { ?>
  <script defer src="/assets/consent.js?v=20261025"></script>
<?php }

?>
</head>
<body id="<?php echo \htmlspecialchars($page->bodyId); ?>"<?php if ($page->bodyClass !== "") { ?> class="<?php echo \htmlspecialchars($page->bodyClass); ?>"<?php }

?>>
  <a href="#main">Skip to content</a>
  <header>
    <nav aria-label="Primary">
      <a class="wordmark" href="/"><img src="/assets/logos/logo-full-blue.svg?v=20260726" alt="Conexão" width="233" height="93"></a>
      <ul>
        <li><a<?php echo $page->active === "/" ? ' aria-current="page"' : ""; ?> href="/">Home</a></li>
        <li><a<?php echo $page->active === "/classes/" ? ' aria-current="page"' : ""; ?> href="/classes/">Classes</a></li>
        <li><a<?php echo $page->active === "/levels/" ? ' aria-current="page"' : ""; ?> href="/levels/">Levels</a></li>
        <li><a<?php echo $page->active === "/venues/" ? ' aria-current="page"' : ""; ?> href="/venues/">Venues</a></li>
        <li><a<?php echo $page->active === "/events/" ? ' aria-current="page"' : ""; ?> href="/events/">Events</a></li>
        <li><a<?php echo $page->active === "/about/" ? ' aria-current="page"' : ""; ?> href="/about/">About</a></li>
      </ul>
      <a<?php echo $page->active === "/register/" ? ' aria-current="page"' : ""; ?> href="/register/">Register</a>
    </nav>
  </header>
<?php FeaturedEvent::current()?->renderBanner(); ?>
  <main id="main">
<?php $page(); ?>
  </main>
  <footer>
    <div>
      <nav class="community-links" aria-label="Community and support">
        <p>Community &amp; support</p>
        <ul>
          <li><a<?php echo $page->active === "/safer-dance-spaces/" ? ' aria-current="page"' : ""; ?> href="/safer-dance-spaces/">Safer Dance Spaces</a></li>
          <li><a<?php echo $page->active === "/community-values/" ? ' aria-current="page"' : ""; ?> href="/community-values/">Community Values &amp; Agreements</a></li>
          <li><a href="https://forms.gle/r5ee6P1sXeqiwVCG8" rel="noopener noreferrer" target="_blank">Contact the Care Team</a></li>
        </ul>
      </nav>
      <ul class="contact-links" aria-label="Contact and social links">
        <li><a href="mailto:info@conexao.be">info@conexao.be</a></li>
        <li class="newsletter"><a href="https://share-eu1.hsforms.com/1gp2kLtL2QOCK_PpFZkqouweumu4" rel="noopener noreferrer" target="_blank">Newsletter</a></li>
        <li><a href="https://www.instagram.com/forro.conexao.brussels/" rel="noopener noreferrer" target="_blank">Instagram</a></li>
        <li><a href="https://www.facebook.com/conexao.dance.school" rel="noopener noreferrer" target="_blank">Facebook</a></li>
        <li><a href="https://www.youtube.com/@conexao.brussels" rel="noopener noreferrer" target="_blank">YouTube</a></li>
      </ul>
      <div class="legal-identity">
        <a href="/legal/#legal-identification">Conexão ASBL</a>
        <span>Enterprise number: 0755.832.512</span>
        <address>Rue de l'Étang 137, 1040 Etterbeek</address>
      </div>
<?php if ($page->consent) { ?>
      <button type="button" aria-controls="cookie-preferences" hidden>Cookie preferences</button>
<?php }

?>
      <p>&copy; 2026 Conexão. All rights reserved.</p>
    </div>
  </footer>
<?php $page->renderAfterFooter(); ?>
<?php if ($page->consent) { ?>
  <dialog id="cookie-preferences" aria-labelledby="cookie-preferences-title" aria-describedby="cookie-preferences-description">
    <header>
      <img src="/assets/cookie.webp" alt="" width="160" height="160">
      <h2 id="cookie-preferences-title">A little cookie before we dance?</h2>
    </header>
    <p id="cookie-preferences-description">May we use Google Analytics to improve this website and load YouTube videos? Both are optional, and you can change your choices anytime in Cookie preferences.</p>
    <p><a href="/legal/#cookies">Cookie details</a></p>
    <form method="dialog">
      <details>
        <summary>Choose preferences</summary>
        <fieldset>
          <legend>Your choices</legend>
          <label><input type="checkbox" name="analytics"><span><strong>Google Analytics</strong>Understand visits and improve the website.</span></label>
          <label><input type="checkbox" name="youtube"><span><strong>YouTube videos</strong>Load videos hosted by Google, which may use cookies or browser storage.</span></label>
        </fieldset>
        <button type="submit" value="selection">Save my choices</button>
      </details>
      <button type="submit" value="all">Yes, allow both</button>
      <button type="submit" value="none">No thanks</button>
    </form>
  </dialog>
<?php }

?>
</body>
</html>
<?php
    }
}
