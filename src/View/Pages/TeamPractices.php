<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class TeamPractices extends Page
{
    public string $title = "Team Practices & Aspirations | Conexão";
    public string $description = "Read the practices and aspirations guiding Conexão teachers, assistants, organisers, volunteers, and other team members.";
    public string $path = "/team-practices/";
    public string $bodyId = "team-practices";
    public string $bodyClass = "community-page";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Team <strong>Practices &amp; Aspirations</strong></h1>
      <p>This is a shared commitment we practise and aspire to, so we continue learning as a team, stay aligned, and hold ourselves accountable.</p>
      <p>These commitments apply primarily to teachers, assistants, organisers, volunteers, and other Conexão team members. We publish them as a statement of accountability and transparency.</p>
      <p>These practices support Conexão’s participation in Safer Dance Spaces and our ongoing work toward a safer dance environment.</p>
      <nav class="page-actions" aria-label="Team practices links">
        <ul>
          <li><a href="/safer-dance-spaces/">Back to Safer Dance Spaces</a></li>
          <li><a href="/about/#team">Meet the teaching team</a></li>
        </ul>
      </nav>
    </section>

    <article class="document-content">
      <header>
        <h2>Our practices and aspirations</h2>
      </header>

      <section>
        <h3>Environment</h3>
        <p>We create a safer, welcoming environment where everyone feels respected and at ease.</p>
        <p>We follow the procedures in place to maintain that safety and trust.</p>
      </section>

      <section>
        <h3>Professionalism</h3>
        <p>We arrive to classes well prepared and in a suitable state—emotionally, physically, and mentally—to lead and support others.</p>
      </section>

      <section>
        <h3>Consent</h3>
        <p>We actively promote and practise consent in all aspects of teaching—touch, feedback, participation, and demonstration—as well as outside the classroom.</p>
      </section>

      <section>
        <h3>Openness to Learning</h3>
        <p>We embrace curiosity and feedback, valuing progress over perfection and committing to continuous growth.</p>
        <p>We are brave enough to face uncertainty and difficult conversations, approaching them with humility and care.</p>
      </section>

      <section>
        <h3>Team</h3>
        <p>We communicate continuously, consciously, and respectfully before, during, and after classes, making and honouring clear agreements on how we collaborate.</p>
      </section>

      <section>
        <h3>Culture</h3>
        <p>We honour forró’s roots and diversity, valuing all styles and expressions and welcoming differences as part of the dance’s richness.</p>
      </section>

      <section>
        <h3>Inclusiveness</h3>
        <p>We welcome and dance with dancers of all levels. We adapt our approach so everyone can learn, participate, and enjoy the dance floor.</p>
      </section>

      <section>
        <h3>Roles &amp; Relationships</h3>
        <p>We recognise that we represent the school in all our roles—teacher, dancer, friend, organiser—and act with respect, coherence, and care.</p>
        <p>We take extra care, in any intimate or romantic context, to ensure consent is informed and explicit, freely given, retractable at any point, and never shaped by authority or fear of social, professional, or community-related consequences.</p>
      </section>

      <section>
        <h3>Care</h3>
        <p>We stay attentive to what happens around us and act or speak up when something feels inappropriate or unsafe.</p>
        <p>We are aware of the authority and influence we have as teachers and assistants and we use it responsibly.</p>
      </section>
    </article>
<?php
    }
}
