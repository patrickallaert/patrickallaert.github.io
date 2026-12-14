<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class Register extends Page
{
    public string $title = "Register for Forró Classes | Conexão";
    public string $description = "Check registration availability for Conexão forró classes in Brussels, explore upcoming free sessions, and find trimester prices and payment information.";
    public string $path = "/register/";
    public string $bodyId = "register";
    public ?string $active = "/register/";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Class <strong>Registration</strong></h1>
      <p><strong>Registration is currently closed.</strong> We look forward to welcoming you for a future trimester.</p>
      <aside class="free-intro-promotion" aria-label="Free intro and trial classes">
        <p><strong>New to forró?</strong> Free initiations and Level 1 trials take place in December and January. Regular classes resume on 11 January; registration for the new trimester is not open yet.</p>
        <a href="/try-forro/">Upcoming free sessions</a>
      </aside>
      <ol aria-label="Plan your next classes">
        <li><strong>Discover forró</strong><span>Check the <a href="/try-forro/">upcoming free sessions</a> for your first steps.</span></li>
        <li><strong>Find your level</strong><span>Explore the <a href="/levels/">course levels</a> to see where you fit.</span></li>
        <li><strong>Stay informed</strong><span><a href="https://share-eu1.hsforms.com/1gp2kLtL2QOCK_PpFZkqouweumu4" rel="noopener noreferrer" target="_blank">Subscribe to our newsletter</a> for future class and event announcements.</span></li>
      </ol>
    </section>

    <section id="prices">
      <h2>Prices</h2>
      <p>These prices apply to the September-December 2026 trimester, for which registration is closed. Prices for the next trimester will be confirmed when registration opens.</p>
      <div>
        <article>
          <h3>Full trimester</h3>
          <dl>
            <div><dt>Standard rate</dt><dd>€146</dd></div>
            <div><dt>Supporter rate</dt><dd>€159</dd></div>
          </dl>
          <p>One weekly class for the full trimester.</p>
        </article>
        <article>
          <h3>Flexi-trimester</h3>
          <dl>
            <div><dt>Standard rate</dt><dd>€116</dd></div>
            <div><dt>Supporter rate</dt><dd>€124</dd></div>
          </dl>
          <p>Seven classes, valid for one trimester.</p>
        </article>
        <article>
          <h3>Double trimester</h3>
          <dl>
            <div><dt>Standard rate</dt><dd>€248</dd></div>
            <div><dt>Supporter rate</dt><dd>€268</dd></div>
          </dl>
          <p>Two weekly classes for the full trimester.</p>
        </article>
      </div>
      <ul aria-label="Pricing notes">
        <li>The supporter rate is optional and helps support the school if your budget allows it.</li>
        <li>Your place is confirmed once payment arrives.</li>
        <li>If payment is still outstanding in the fourth week of the trimester, a €20 administration fee applies.</li>
      </ul>
    </section>

    <section>
      <h2>Already Registered?</h2>
      <p>You will receive a confirmation email once the payment reaches the bank account.</p>
      <p>If you have paid and do not receive a confirmation email within 7 working days, contact the school.</p>
    </section>

    <section>
      <h2>Plan Your Next Classes</h2>
      <p>Check the current programme on the <a href="/classes/">Classes</a> page and use the <a href="/levels/">Levels</a> page if you are unsure where you fit.</p>
      <p>Before registering for a future trimester, read the <a href="/legal/">terms and conditions</a>.</p>
      <p>Please also read our <a href="/community-values/">Community Values &amp; Agreements</a> and learn about the support available through <a href="/safer-dance-spaces/">Safer Dance Spaces</a>.</p>
    </section>
<?php
    }
}
