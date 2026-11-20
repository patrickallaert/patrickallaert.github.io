<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class CommunityValues extends Page
{
    public string $title = "Community Values & Agreements | Conexão";
    public string $description = "Read the values and agreements that guide consent, respect, inclusion, communication, and care across the Conexão community.";
    public string $path = "/community-values/";
    public string $bodyId = "community-values";
    public ?string $active = "/community-values/";
    public string $bodyClass = "community-page";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Community <strong>Values &amp; Agreements</strong></h1>
      <p>We believe dance is more than learning steps. It is a way to connect with ourselves, with each other, and with the community we build together.</p>
      <p>We strive to create a dance culture where everyone feels welcome, respected, safe, and free to express themselves. This document reflects the values and agreements that we, as a community, have co-created. It is a living document that we aim to revisit regularly as our community grows and evolves.</p>
      <p>These agreements apply to students, teachers, team members, visitors, and other participants in Conexão activities.</p>
    </section>

    <section class="orientation" aria-labelledby="community-support-title">
      <h2 id="community-support-title">Community care and support</h2>
      <p>If something feels uncomfortable, unsafe, or inconsistent with these values, you can seek support or contact the Care Team.</p>
      <ul>
        <li><a href="https://forms.gle/r5ee6P1sXeqiwVCG8" rel="noopener noreferrer" target="_blank">Contact the Care Team</a></li>
        <li><a href="/safer-dance-spaces/">Back to Safer Dance Spaces</a></li>
      </ul>
    </section>

    <article class="document-content">
      <header>
        <h2>Together, we commit to the following principles</h2>
      </header>

      <section>
        <h3>We meet each other as people first and dancers second</h3>
        <p>We greet each other and treat each other with kindness and respect. We take an interest in the people around us and contribute to an atmosphere where everyone feels seen and valued.</p>
        <p>We recognise that everyone arrives with different experiences, emotions, and needs. We practise empathy and assume good intentions while remaining attentive to the impact of our actions.</p>
      </section>

      <section>
        <h3>Consent is an essential part of our dance culture</h3>
        <p>We listen to our own boundaries and respect the boundaries of others.</p>
        <p>We practise both giving and receiving a “no” with respect.</p>
        <p>Everyone has the right to say “no” to a dance invitation or a specific movement, or to stop a dance at any time. A refusal does not require explanation and should always be respected gracefully.</p>
        <p>Accepting a dance invitation means agreeing to share a dance—nothing more. Any interest beyond dancing should be communicated clearly and respectfully outside of the dance itself.</p>
      </section>

      <section>
        <h3>Healthy communities are built through open, kind, and honest communication</h3>
        <p>Dance is not only about movement; it is also an opportunity to grow as individuals and as a community.</p>
        <p>We talk about our dance culture, our experiences, and our concerns.</p>
        <p>We are willing to ask questions, give feedback respectfully, and learn from one another.</p>
        <p>When misunderstandings arise, we strive to address them directly, kindly, and constructively.</p>
      </section>

      <section>
        <h3>Everyone belongs on our dance floor</h3>
        <p>We create an environment where people feel welcome, included, and free to be themselves.</p>
        <p>We dance with people of different levels, backgrounds, identities, ages, and experiences. We adapt our dancing to meet one another where we are, so everyone can enjoy the connection.</p>
        <p>We make an effort to greet newcomers, invite them to dance, and introduce them to others. We remember that entering a new community can be intimidating and that small gestures of welcome can make a big difference.</p>
      </section>

      <section>
        <h3>Dance is meant to be enjoyable</h3>
        <p>We celebrate connection, creativity, playfulness, and learning.</p>
        <p>We encourage each other and acknowledge what we appreciate in our dances together.</p>
        <p>When we want to practise or train specific techniques, we communicate this clearly.</p>
        <p>We support each other’s growth by sharing knowledge when invited and by creating spaces where learning feels encouraging rather than judgemental.</p>
      </section>

      <section>
        <h3>Creating a healthy community is everyone’s responsibility</h3>
        <p>We look after one another and contribute actively to the culture we want to create.</p>
        <p>If we witness behaviour that may cause discomfort, exclusion, or harm, we do not ignore it. When appropriate, we check in with the people involved, offer support, or seek help from the Care Team.</p>
      </section>

      <section>
        <h3>We take care of our personal hygiene</h3>
        <p>We do this out of respect for ourselves and our dance partners.</p>
        <p>Small acts of consideration help everyone feel more comfortable and confident on the dance floor. For example, we shower, brush our teeth, bring an extra T-shirt, use mints, and avoid using too much perfume.</p>
      </section>

      <section>
        <h3>We value both memories and presence</h3>
        <p>We respect the wishes of anyone who prefers not to be photographed or filmed.</p>
        <p>We recognise that photos and videos can sometimes make people uncomfortable or take them out of the moment. When recording others, we remain mindful of their comfort and ask for consent when appropriate.</p>
      </section>

      <section>
        <h3>When things go wrong</h3>
        <p>We are committed to listening, responding with care, and continually improving the safety and wellbeing of our community.</p>
        <p>When something feels uncomfortable, unsafe, or inconsistent with these values, we speak up, seek support, or reach out to a member of the Care Team.</p>
      </section>

      <section>
        <h3>Building a healthy community is an ongoing practice</h3>
        <p>This document is a reflection of the dance culture we want to create together. By participating in Conexão activities, we contribute to a community built on respect, consent, care, inclusion, communication, responsibility, and joy.</p>
        <p>Together, we make the dance floor a place where everyone can belong.</p>
      </section>
    </article>
<?php
    }
}
