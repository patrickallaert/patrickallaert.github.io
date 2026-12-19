<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\Programme;
use Conexao\View\Page;
use Conexao\View\Schedule;

final class Register extends Page
{
    private const string registrationUrl = "https://docs.google.com/forms/d/e/1FAIpQLScNrjoJp_WXPnExlvm_OaGY6J0WfBL5vnxczIUTuVEpyqCJ0g/viewform";
    private const array bank = ["Conexao ASBL", "BE67363204791187", "BBRUBEBB"];
    private const array plans = [
        "full" => ["Full trimester", "One weekly class for the full trimester.", 146, 159],
        "flexi" => ["Flexi trimester", "Seven sessions in the same weekly group during this trimester.", 116, 124],
        "double" => ["Double trimester", "Two weekly classes during the same trimester.", 248, 268],
    ];

    public string $title = "Register for Forró Classes | Conexão";
    public string $description = "Check registration availability for Conexão forró classes in Brussels, explore upcoming free sessions, and find trimester prices and payment information.";
    public string $path = "/register/";
    public string $bodyId = "register";
    public ?string $active = "/register/";

    public function __construct(private array $programme, private ?string $selectedGroup)
    {
    }

    public function __invoke(): void
    {
        $term = $this->programme["trimesters"][0];
        foreach ($this->programme["trimesters"] as $candidate) {
            if (($candidate["registrationOpen"] ?? false) && !($candidate["archived"] ?? false)) {
                $term = $candidate;
                break;
            }
        }
        $open = ($term["registrationOpen"] ?? false) && !($term["archived"] ?? false);
        ?>
    <section id="intro">
      <h1>Class <strong>Registration</strong></h1>
      <?php if ($open) { ?>
      <p>Register for <?php echo \htmlspecialchars($term["title"]); ?>: <?php echo Schedule::date($term["starts"]); ?> to <?php echo Schedule::date($term["ends"]); ?>. <?php echo \htmlspecialchars($term["summary"]); ?>.</p>
      <?php } else { ?>
      <p><strong>Registration is currently closed.</strong> We look forward to welcoming you for a future trimester.</p>
      <?php } ?>
      <aside class="free-intro-promotion" aria-label="Free intro and trial classes">
        <p><strong>New to forró?</strong> Try a free initiation or a Level 1 class before signing up.</p>
        <a href="/try-forro/">Upcoming free sessions</a>
      </aside>
      <?php if (!$open) { ?>
      <ol aria-label="Plan your next classes">
        <li><strong>Discover forró</strong><span>Check the <a href="/try-forro/">upcoming free sessions</a> for your first steps.</span></li>
        <li><strong>Find your level</strong><span>Explore the <a href="/levels/">course levels</a> to see where you fit.</span></li>
        <li><strong>Stay informed</strong><span><a href="https://share-eu1.hsforms.com/1gp2kLtL2QOCK_PpFZkqouweumu4" rel="noopener noreferrer" target="_blank">Subscribe to our newsletter</a> for future class and event announcements.</span></li>
      </ol>
      <?php } ?>
    </section>

    <?php if ($open) {
        $groups = [];

        foreach ($term["schedule"] as $session) {
            if (isset($session["event"])) {
                continue;
            }

            $course = $session["course"] === "dojo" ? "Dojo Multilevel" : Programme::course($this->programme, $session["course"])["title"];
            $start = \explode("-", $session["time"])[0];
            $day = \ucfirst($session["day"]);
            $groups[Programme::groupId($term, $session)] = [
                $session["registrationLabel"] ?? "$course - $day $start",
                $this->programme["venues"][$session["venue"]],
            ];
        }

        ?>
    <section id="registration" aria-labelledby="registration-title">
      <h2 id="registration-title">1. Choose your classes</h2>
      <p>Check the <a href="/classes/">weekly timetable</a> or <a href="/levels/">find your level</a> before choosing.</p>
      <form id="class-registration" action="<?php echo self::registrationUrl; ?>" method="get" target="_blank" rel="noopener" data-plans="<?php echo \htmlspecialchars(\json_encode(self::plans, \JSON_THROW_ON_ERROR)); ?>" hidden>
        <label>Registration option
          <select id="class-plan">
            <?php foreach (self::plans as $key => [$name]) { ?>
              <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
            <?php } ?>
          </select>
        </label>
        <p data-plan-description></p>
        <div class="groups">
          <?php foreach (["First class", "Second class"] as $index => $legend) { ?>
            <fieldset<?php echo $index === 0 ? "" : " hidden disabled"; ?>>
              <legend><?php echo $legend; ?></legend>
              <label>Class
                <select name="<?php echo $index === 0 ? "entry.510211567" : "entry.935769636"; ?>">
                  <option value="">Choose a class</option>
                  <?php foreach ($groups as $id => [$label, $venue]) { ?>
                    <option data-venue="<?php echo \htmlspecialchars($venue); ?>"<?php echo $index === 0 && $id === $this->selectedGroup ? " selected" : ""; ?>><?php echo \htmlspecialchars($label); ?></option>
                  <?php } ?>
                </select>
              </label>
              <label>Dance role
                <select name="<?php echo $index === 0 ? "entry.744942102" : "entry.2044193400"; ?>">
                  <option value="">Choose a role</option>
                  <option>Leader</option>
                  <option>Follower</option>
                </select>
              </label>
            </fieldset>
          <?php } ?>
        </div>
        <label><input id="supporter-rate" type="checkbox"> Use the optional Supporter rate</label>
        <input type="hidden" name="entry.1231240150">
        <output aria-live="polite"></output>
      </form>
    </section>

    <section id="application" aria-labelledby="application-title">
      <h2 id="application-title">2. Submit your registration</h2>
      <p>Complete and submit the Google Form. If it opens in another tab, you can return here for the bank transfer details after the team emails you.</p>
      <div><button type="submit" form="class-registration" hidden disabled>Continue to registration</button></div>
      <noscript>
        <p><a href="<?php echo self::registrationUrl; ?>">Open the Google Form</a></p>
      </noscript>
      <p data-registration-status role="status" tabindex="-1"></p>
      <p><a data-registration-link href="<?php echo self::registrationUrl; ?>" target="_blank" rel="noopener" hidden>Open the prefilled form in a new tab</a></p>
      <iframe title="Forró class registration on Google Forms" height="900" referrerpolicy="no-referrer" hidden></iframe>
    </section>

    <section id="payment" aria-labelledby="payment-title">
      <h2 id="payment-title">3. Pay by bank transfer</h2>
      <p>You can pay once you submit the form. If any of your selected classes is marked <strong>WAITING LIST</strong> for your dance role, please do not pay yet. We will contact you if a place becomes available.</p>
      <details id="bank-transfer">
        <summary>Bank transfer details</summary>
          <dl>
            <div><dt>Beneficiary</dt><dd data-beneficiary><?php echo self::bank[0]; ?></dd></div>
            <div><dt>IBAN</dt><dd><span data-iban><?php echo \implode(" ", \str_split(self::bank[1], 4)); ?></span> <button type="button" data-copy="iban" hidden>Copy IBAN</button></dd></div>
            <div><dt>BIC</dt><dd data-bic><?php echo self::bank[2]; ?></dd></div>
            <div><dt>Payment reference</dt><dd>First name + last name + class group(s) and day(s)</dd></div>
            <div data-selection-amount hidden><dt>Total for your selection</dt><dd>€<span data-amount></span> <button type="button" data-copy="amount">Copy amount</button></dd></div>
          </dl>
          <p data-amount-notice hidden>Before copying the amount or scanning the QR code, check that your choices here match what you submitted in Google Forms. If you changed your choices in the form, update them here first.</p>
          <p role="status" data-copy-status></p>
          <figure hidden>
            <canvas role="img" aria-label="SEPA bank transfer QR code"></canvas>
            <figcaption>Scan with a compatible banking app on another device.</figcaption>
          </figure>
      </details>
      <script defer src="/assets/class-registration.js?v=20261219-4"></script>
    </section>
    <?php } ?>

    <section id="prices">
      <h2>Prices</h2>
      <p>Prices for <?php echo \htmlspecialchars($term["title"]); ?>.</p>
      <div>
        <?php foreach (self::plans as [$name, $description, $standard, $supporter]) { ?>
        <article>
          <h3><?php echo $name; ?></h3>
          <dl>
            <div><dt>Standard rate</dt><dd>€<?php echo $standard; ?></dd></div>
            <div><dt>Supporter rate</dt><dd>€<?php echo $supporter; ?></dd></div>
          </dl>
          <p><?php echo $description; ?></p>
        </article>
        <?php } ?>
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
      <p>Questions about your level? <a href="/about/#simon">Contact Simon</a>. Need help registering? <a href="/about/#anaya">Contact Anaya</a>.</p>
      <p>Before registering, read the <a href="/legal/">terms and conditions</a>.</p>
      <p>Please also read our <a href="/community-values/">Community Values &amp; Agreements</a> and learn about the support available through <a href="/safer-dance-spaces/">Safer Dance Spaces</a>.</p>
    </section>
<?php
    }
}
