<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class SaferDanceSpaces extends Page
{
    public string $title = "Safer Dance Spaces | Conexão";
    public string $description = "Learn about Conexão community care, contact the Care Team, and understand what happens after sharing a concern or asking for support.";
    public string $path = "/safer-dance-spaces/";
    public string $bodyId = "safer-dance-spaces";
    public ?string $active = "/safer-dance-spaces/";
    public string $bodyClass = "community-page";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Safer <strong>Dance Spaces</strong></h1>
      <p>At Conexão, we want everyone to feel welcome, respected, and safe in our community.</p>
      <p>If you have ever felt uncomfortable, unsafe, unheard, or disrespected during one of our classes, socials, parties, workshops, or community activities, we want you to know that we are here to listen and support.</p>
      <p>You can anonymously or personally share your experience, concern, or suggestion through our Reporting Form, or speak directly with a Care Team member.</p>
      <nav class="page-actions" aria-label="Safer Dance Spaces actions">
        <ul>
          <li><a href="https://forms.gle/r5ee6P1sXeqiwVCG8" rel="noopener noreferrer" target="_blank">Open the Reporting Form</a></li>
          <li><a href="#care-team">Meet the Care Team</a></li>
        </ul>
      </nav>
      <p>Conexão is part of <strong>Safer Dance Spaces</strong>, an international organisation that provides training and resources to dance organisers and communities. At Conexão, this commitment is reflected in our Care Team, Reporting Form, Community Values &amp; Agreements, and Team Practices &amp; Aspirations.</p>
      <p>We believe that building a healthy dance community is an ongoing collective effort, and we commit to addressing challenges with honesty, care, and accountability. Learn more about Safer Dance Spaces on <a href="https://www.instagram.com/saferdancespaces/" rel="noopener noreferrer" target="_blank">Instagram</a> and <a href="https://www.facebook.com/saferdancespaces" rel="noopener noreferrer" target="_blank">Facebook</a>.</p>
      <figure class="initiative-logo">
        <img src="/assets/logos/safer-dance-spaces.webp" alt="Safer Dance Spaces logo" width="900" height="720" decoding="async" fetchpriority="high">
      </figure>
    </section>

    <section id="need-support" class="support-panel">
      <h2>Need support?</h2>
      <p>If something happens that does not sit right with you, or you are not sure how to handle a situation, our Care Team is here for you.</p>

      <h3>When can you reach out?</h3>
      <p>You do not need a “serious incident” to reach out. You can contact us if:</p>
      <ul>
        <li>You experienced or witnessed something that made you feel uncomfortable or unsafe.</li>
        <li>You need support in a situation that feels overwhelming.</li>
        <li>You would like to share a concern.</li>
        <li>You would like to suggest an improvement or provide feedback about community care, inclusion, communication, or safety.</li>
        <li>You simply want to start a conversation and do not have everything figured out yet.</li>
      </ul>

      <h3>How to contact us</h3>
      <p>You can anonymously or personally share your experience, concern, or suggestion through our Reporting Form, or speak directly with a Care Team member.</p>
      <p class="reporting-action"><a href="https://forms.gle/r5ee6P1sXeqiwVCG8" rel="noopener noreferrer" target="_blank">Open the Reporting Form</a></p>

      <aside class="emergency-notice" aria-labelledby="emergency-title">
        <h3 id="emergency-title">In case of emergency</h3>
        <p>The Care Team and Reporting Form are not emergency services, and the form is not monitored continuously. If someone’s physical safety or health is at immediate risk, call <a href="tel:112">112</a>. For urgent police assistance in Belgium, call <a href="tel:101">101</a>.</p>
      </aside>

      <h3 id="care-team">Our Care Team</h3>
      <p>Our Care Team is a group of trusted people within the Conexão team who are available to listen, support, and help people navigate difficult situations with care and respect.</p>
      <ul class="care-team-list" aria-label="Care Team members">
        <li>
          <a href="/about/#vero">
            <img src="/assets/team/vero.webp?v2" alt="" width="64" height="64" loading="lazy" decoding="async">
            <span>Vero</span>
          </a>
        </li>
        <li>
          <a href="/about/#marco">
            <img src="/assets/team/marco.webp?v2" alt="" width="64" height="64" loading="lazy" decoding="async">
            <span>Marco</span>
          </a>
        </li>
        <li>
          <a href="/about/#simon">
            <img src="/assets/team/simon.webp?v2" alt="" width="64" height="64" loading="lazy" decoding="async">
            <span>Simon</span>
          </a>
        </li>
        <li>
          <a href="/about/#anaya">
            <img src="/assets/team/anaya.webp?v2" alt="" width="64" height="64" loading="lazy" decoding="async">
            <span>Anaya</span>
          </a>
        </li>
      </ul>
      <p>You may speak directly with any of these Care Team members.</p>
      <p>If a concern involves a Care Team member, that person will not take part in handling it.</p>

      <h3>Languages</h3>
      <p>Our Care Team can support you in English, Português, Français, Italiano, and Nederlands.</p>
    </section>

    <section id="after-contact">
      <h2>What happens after you contact us?</h2>
      <ol class="care-process">
        <li>
          <h3>We listen and acknowledge your message</h3>
          <p>You can share at your own pace, without judgement. You will normally hear back from us within about a week, unless you reported anonymously and left no way to reach you.</p>
        </li>
        <li>
          <h3>We make an initial assessment</h3>
          <p>We consider what you shared, whether immediate support is needed, and what options may be appropriate.</p>
        </li>
        <li>
          <h3>More than one Care Team member is involved</h3>
          <p>A concern is discussed by more than one Care Team member before possible next steps are agreed.</p>
        </li>
        <li>
          <h3>We discuss possible next steps with care</h3>
          <p>Practical steps may include talking with someone, adjusting how an event is run, agreeing on boundaries, or, as a last resort, (temporarily) denying someone entry to Conexão events.</p>
        </li>
        <li>
          <h3>We follow up where possible</h3>
          <p>We let you know what is happening when we have a way to contact you. Everything stays confidential within the Care Team unless there is a serious, ongoing safety concern that requires further action.</p>
        </li>
      </ol>

      <h3>What the Care Team can and cannot do</h3>
      <p>The Care Team is a confidential, caring first point of contact. We listen, offer support, and help you think through your situation and options.</p>
      <p>We are not the police, a legal authority, a formal investigative body, or professional therapists or counsellors. We cannot guarantee a specific outcome or punishment for anyone involved.</p>

      <h3>Reporting anonymously</h3>
      <p>You are welcome to report anonymously. We can still consider and act on what you share wherever possible, but we cannot give you direct feedback unless you leave a way to reach you or check back in yourself.</p>
    </section>

    <section id="our-community" class="orientation">
      <h2>Our Community</h2>
      <p>Conexão Community Values &amp; Agreements describes the culture we want to build together around respect, consent, care, inclusion, communication, responsibility, and joy.</p>
      <ul>
        <li><a href="/community-values/">Read our Community Values &amp; Agreements</a></li>
      </ul>
    </section>

    <section id="team-commitment" class="orientation">
      <h2>Our commitment as the Conexão Team</h2>
      <p>Team Practices &amp; Aspirations sets out how teachers, assistants, organisers, volunteers, and other team members aim to work, learn, and remain accountable.</p>
      <ul>
        <li><a href="/team-practices/">Read our Team Practices &amp; Aspirations</a></li>
        <li><a href="/about/#team">Meet the team</a></li>
      </ul>
    </section>
<?php
    }
}
