<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class TryForro extends Page
{
    public string $title = "Try Forró for Free in Brussels | Conexão";
    public string $description = "Find free opportunities to try forró in Brussels with Conexão, including intro classes and free Level 1 trials.";
    public string $path = "/try-forro/";
    public string $bodyId = "try-forro";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Try <strong>forró</strong> for free</h1>
      <p>Come try a free forró intro class and let yourself be bitten by the forró bug.</p>
      <p>Forró is dance, rhythm, music and a party, all at once. This Brazilian folk dance from the north-east of the country is dynamic and joyful, sweet and sensual. Above all, it is fun.</p>
      <figure>
        <img src="/assets/home/home-5.webp" alt="Sarah giving an introduction class" width="1000" height="667" fetchpriority="high">
        <figcaption>
          <span>Your first steps</span>
          <strong>Discover forró through free intro and trial sessions.</strong>
        </figcaption>
      </figure>
    </section>

    <section id="free-sessions" aria-labelledby="free-sessions-title">
      <h2 id="free-sessions-title">Free sessions in January 2027</h2>
      <p>Join a one-hour intro class, or try a regular Level 1 class for free during the first two weeks of the new trimester. Classes resume on <time datetime="2027-01-11">11 January 2027</time>.</p>
      <p>No partner or previous dance experience is needed.</p>
      <div class="free-intro-sessions">
        <article id="january-4">
          <p class="session-type">Free intro class</p>
          <h3><time datetime="2027-01-04">Monday 4 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="20:45">20:45</time>–<time datetime="21:45">21:45</time></dd></div>
            <div><dt>Venue</dt><dd>Dojo du Brochet or GC Ten Noey: venue to be confirmed</dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-6">
          <p class="session-type">Free intro class</p>
          <h3><time datetime="2027-01-06">Wednesday 6 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:00">20:00</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#dublin">Salle Dublin</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-7">
          <p class="session-type">Free intro class</p>
          <h3><time datetime="2027-01-07">Thursday 7 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:00">20:00</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#brochet">Dojo du Brochet</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-10">
          <p class="session-type">Free intro class</p>
          <h3><time datetime="2027-01-10">Sunday 10 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:00">20:00</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#dublin">Salle Dublin</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-11">
          <p class="session-type">Free Level 1 trial</p>
          <h3><time datetime="2027-01-11">Monday 11 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="20:45">20:45</time>–<time datetime="22:00">22:00</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#ten-noey">GC Ten Noey</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-14">
          <p class="session-type">Free Level 1 trial</p>
          <h3><time datetime="2027-01-14">Thursday 14 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:15">20:15</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#brochet">Dojo du Brochet</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-17">
          <p class="session-type">Free intro class</p>
          <h3><time datetime="2027-01-17">Sunday 17 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:00">20:00</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#dublin">Salle Dublin</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-18">
          <p class="session-type">Free Level 1 trial</p>
          <h3><time datetime="2027-01-18">Monday 18 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="20:45">20:45</time>–<time datetime="22:00">22:00</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#ten-noey">GC Ten Noey</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
        <article id="january-21">
          <p class="session-type">Free Level 1 trial</p>
          <h3><time datetime="2027-01-21">Thursday 21 January 2027</time></h3>
          <dl class="session-facts">
            <div><dt>Time</dt><dd><time datetime="19:00">19:00</time>–<time datetime="20:15">20:15</time></dd></div>
            <div><dt>Venue</dt><dd><a href="/venues/#brochet">Dojo du Brochet</a></dd></div>
            <div><dt>Price</dt><dd>Free</dd></div>
          </dl>
        </article>
      </div>
      <div class="free-intro-registration">
        <h3>Registration information</h3>
        <p>Registration details for these free sessions will be announced here later.</p>
      </div>
      <p><a href="https://share-eu1.hsforms.com/1gp2kLtL2QOCK_PpFZkqouweumu4" rel="noopener noreferrer" target="_blank">Subscribe to our newsletter</a> to hear about upcoming sessions, or <a href="mailto:info@conexao.be">contact us</a> if you have a question.</p>
    </section>
<?php
    }
}
