<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;
use Conexao\View\Schedule;

final class Levels extends Page
{
    public string $title = "Forró Class Levels | Conexão";
    public string $description = "Conexão class levels explained clearly, from first steps to advanced regular classes.";
    public string $path = "/levels/";
    public string $bodyId = "levels";
    public ?string $active = "/levels/";

    public function __construct(private array $programme)
    {
    }

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Level <strong>Guide</strong></h1>
      <p>Every dancer progresses differently. Conexão’s levels are here to help you find the right starting point and move at a rhythm that suits your dance.</p>
      <p>Each level combines the same five foundations, with a blend of more universitário and roots movement qualities.</p>
      <ul aria-label="Core aspects of each level">
        <li><strong>Technique</strong><span>Posture, balance, body mechanics</span></li>
        <li><strong>Musicality</strong><span>Rhythm, phrasing, listening</span></li>
        <li><strong>Connection</strong><span>Comfort, clarity, dialogue</span></li>
        <li><strong>Vocabulary</strong><span>Figures, transitions, movement range</span></li>
        <li><strong>Cultural awareness</strong><span>Context, references, roots</span></li>
      </ul>
      <figure>
        <img src="/assets/home/home-4.webp" alt="Two dancers practising forró together" width="1280" height="854">
        <figcaption>
          <span>Level guidance</span>
          <strong>Read the descriptions and compare what each stage expects.</strong>
        </figcaption>
      </figure>
    </section>

    <section id="new-to-forro" class="orientation" aria-labelledby="new-to-forro-title">
      <h2 id="new-to-forro-title">New to forró?</h2>
      <p>Start with Level 1 unless a teacher suggests another level. You do not need a partner or previous dance experience.</p>
      <ul aria-label="Suggested next steps">
        <li><a href="/try-forro/">Try forró for free</a></li>
        <li><a href="#level-1">Read about Level 1</a></li>
        <li><a href="#level-1-scheduled-classes">See scheduled Level 1 classes</a></li>
        <li><a href="/register/">Register</a></li>
      </ul>
    </section>

    <section>
      <h2>How Levels Work</h2>
      <p><strong>If you have danced forró before</strong>, compare the level descriptions below to see what level might suit you best. If you have questions, get in touch before registering.</p>
      <p><strong>If you're already following classes with Conexão and wondering about changing levels, have a think about:</strong></p>
      <ul>
        <li>Do I feel comfortable executing the figures that we learnt this trimester?</li>
        <li>Was I able to attend the majority of classes?</li>
        <li>Am I able to apply the different fundamentals that we learnt in? Fundamentals include things like rhythm, comfortable posture, a good hug, balance, tempo forte, breaks in the music, and the stages of leader-follower interaction.</li>
      </ul>
      <p>Feedback Week, at the end of the trimester, is the best opportunity to check in with a teacher and decide together what level is best for you.</p>
    </section>

    <section>
      <h2>Typical Rhythm</h2>
      <p><strong>As a guideline, we would expect most dancers to spend:</strong></p>
      <ul>
        <li>at least 1 trimester in Level 1</li>
        <li>at least 2 trimesters in Level 2</li>
        <li>at least 3 trimesters in Level 3</li>
      </ul>
      <p>This is a minimum, not a target.</p>
      <p><strong>There are lots of things which can influence how long you spend in each level.</strong> For example, flexi vs. full registration, illness or other absences, whether you review the class content or practise between classes, how regularly you are able to attend social dance events, and so on.</p>
      <p><strong>And there is no right or wrong rhythm: just the rhythm that works for you.</strong></p>
      <p>The aim is that every student is in a group where they will learn and progress at a rhythm that suits them.</p>
    </section>

    <section id="level-1" class="class level 1">
      <h2>Level 1</h2>
      <p>Good news! Everyone is welcome: no experience is needed for Level 1.</p>
      <p>Level 1 is where we lay the foundations for your forró journey. We want to create good habits that will allow you to learn and grow as a dancer, and correct any “bad habits” which risk holding you back in the future.</p>
      <p>Even if - or perhaps especially if! - you have experience of other partner dances, we recommend starting with Level 1. This is where you will learn how forró is both similar and different to other couple dances.</p>
      <?php Schedule::sessions($this->programme, "course", "level-1"); ?>
      <section class="vocabulary-videos">
        <h3>Vocabulary Videos</h3>
        <p>The Level 1 vocabulary playlist shows each movement individually.</p>
        <p><a href="https://www.youtube.com/watch?v=qgSHMX-ocrs&amp;list=PLYLZEknJ5Qp27xtebRCyU_Wz3N7ZrkJfz">Open the Level 1 vocabulary playlist on YouTube</a></p>
      </section>
    </section>

    <section id="level-2" class="class level 2">
      <h2>Level 2</h2>
      <h3>From Level 1 to Level 2</h3>
      <p>Level 1 is where we lay the foundations for your forró journey. We want to create good habits that will allow you to learn and grow as a dancer, and correct any “bad habits” which risk holding you back in the future.</p>
      <p>You are ready for Level 2 when you can use the following fundamentals and figures in your dance (see PDFs below).</p>
      <?php Schedule::sessions($this->programme, "course", "level-2"); ?>
      <section class="vocabulary-videos">
        <h3>Vocabulary Videos</h3>
        <p>The Level 2 vocabulary playlist shows each movement individually.</p>
        <p><a href="https://www.youtube.com/watch?v=DAQaHfTeYqk&amp;list=PLYLZEknJ5Qp0gJ522uoKjbz4Dzi8hWkru">Open the Level 2 vocabulary playlist on YouTube</a></p>
      </section>
    </section>

    <section id="level-3" class="class level 3">
      <h2>Level 3</h2>
      <h3>From Level 2 to Level 3</h3>
      <p>Level 2 aims to develop your body intelligence and familiarity with the fundamental forró figures. We want to build the quality of your dance and your confidence.</p>
      <p>You’re ready for Level 3 when you can use the following fundamentals and figures in your dance (see PDFs below).</p>
      <?php Schedule::sessions($this->programme, "course", "level-3"); ?>
      <section class="vocabulary-videos">
        <h3>Vocabulary Videos</h3>
        <p>The Level 3 vocabulary playlist shows each movement individually.</p>
        <p><a href="https://www.youtube.com/watch?v=1NWPBX-ZrCU&amp;list=PLYLZEknJ5Qp3Y2z0kGyPRV5C1-vgfUWh3">Open the Level 3 vocabulary playlist on YouTube</a></p>
      </section>
    </section>

    <section id="level-4" class="class level 4">
      <h2>Level 4</h2>
      <h3>From Level 3 to Level 4</h3>
      <p>You’re ready for Level 4 when you can use the following fundamentals and figures in your dance (see PDFs below).</p>
      <?php Schedule::sessions($this->programme, "course", "level-4"); ?>
    </section>

    <section id="lead-follow" class="class lead-follow">
      <h2>Everyone Leads, Everyone Follows</h2>
      <p>In this course, every participant both leads and follows. The moves we teach are generally easy on the follower side while being challenging on the leader side, and sometimes we flip it depending on the group.</p>
      <p>The core idea is to explore moves with an intentional imbalance in technical difficulty between leader and follower. This lets us put the focus of learning on just one side at a time, something that would normally be annoying for one of the partners to sit through if it were not for the fact that everyone leads and follows here.</p>
      <h3>Prerequisites</h3>
      <p>Have completed Level 2 and be comfortable with all the concepts covered in Level 2.</p>
      <?php Schedule::sessions($this->programme, "course", "lead-follow"); ?>
    </section>

    <section id="roots" class="class roots">
      <h2>Roots</h2>
      <p>The roots offering is for dancers who want to go deeper into the roots side of forró. It focuses on a more specific movement quality and vocabulary than the regular level classes.</p>
      <h3>Prerequisites</h3>
      <p>Have completed Level 3, or be able to perform the following figures: Trava, Sacada, Xique xique, Paulista, and Bêbado.</p>
      <?php Schedule::sessions($this->programme, "course", "roots"); ?>
    </section>

    <section id="dojo" class="class dojo">
      <h2>Dojo</h2>
      <p>Inspired by martial arts practice, Dojo brings dancers from Levels 2, 3 and 4 together. As you change partners, you take turns learning from more experienced dancers and sharing what you know.</p>
      <h3>Prerequisites</h3>
      <p>Dojo has the same prerequisites as <a href="#level-2">Level 2</a>.</p>
      <?php Schedule::sessions($this->programme, "course", "dojo"); ?>
    </section>
<?php
    }

    public function renderStructuredData(): void
    {
        ?>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ItemList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#level-1",
          "name": "Level 1",
          "description": "Level 1 is where we lay the foundations for your forró journey.",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      },
      {
        "@type": "ListItem",
        "position": 2,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#level-2",
          "name": "Level 2",
          "description": "Level 2 aims to develop your body intelligence and familiarity with the fundamental forró figures.",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      },
      {
        "@type": "ListItem",
        "position": 3,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#level-3",
          "name": "Level 3",
          "description": "You’re ready for Level 3 when you can use the following fundamentals and figures in your dance (see PDFs below).",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      },
      {
        "@type": "ListItem",
        "position": 4,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#level-4",
          "name": "Level 4",
          "description": "You’re ready for Level 4 when you can use the following fundamentals and figures in your dance (see PDFs below).",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      },
      {
        "@type": "ListItem",
        "position": 5,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#lead-follow",
          "name": "Everyone Leads, Everyone Follows",
          "description": "In this course, every participant both leads and follows.",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      },
      {
        "@type": "ListItem",
        "position": 6,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#roots",
          "name": "Roots",
          "description": "The roots offering is for dancers who want to go deeper into the roots side of forró.",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      },
      {
        "@type": "ListItem",
        "position": 7,
        "item": {
          "@type": "Course",
          "url": "https://conexao.be/levels/#dojo",
          "name": "Dojo",
          "description": "A mixed-level class for Levels 2, 3 and 4, with partner rotation and peer learning.",
          "provider": {"@type": "EducationalOrganization", "name": "Conexão", "url": "https://conexao.be/"}
        }
      }
    ]
  }
  </script>
<?php
    }
}
