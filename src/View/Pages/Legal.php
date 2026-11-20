<?php

declare(strict_types=1);

namespace Conexao\View\Pages;

use Conexao\View\Page;

final class Legal extends Page
{
    public string $title = "Legal Information and Terms | Conexão";
    public string $description = "Legal identification, terms, payment rules, cancellations, refunds, and personal data information for Conexão ASBL.";
    public string $path = "/legal/";
    public string $bodyId = "legal";
    public string $robots = "noindex, follow";

    public function __invoke(): void
    {
        ?>
    <section id="intro">
      <h1>Terms and Conditions</h1>
      <p>These terms apply to registration, payment, cancellations, refunds, and personal data for Conexão classes.</p>
    </section>

    <section aria-labelledby="legal-identification">
      <h2 id="legal-identification">Legal Identification</h2>
      <dl class="legal-details">
        <div>
          <dt>Legal name</dt>
          <dd>Conexão ASBL</dd>
        </div>
        <div>
          <dt>Enterprise number</dt>
          <dd>0755.832.512</dd>
        </div>
        <div>
          <dt>Registered office</dt>
          <dd><address>Rue de l'Étang 137<br>1040 Etterbeek</address></dd>
        </div>
      </dl>
    </section>

    <section>
      <h2>Registration</h2>
      <p>To join the forró classes in Brussels, you first need to fill in the registration form on the classes page.</p>
      <p>By registering, you accept these terms and conditions.</p>
    </section>

    <section>
      <h2>Payment</h2>
      <p>Payment should be made by bank transfer within seven days of registering.</p>
      <p>If payment is not received within seven days of registering, we will make your place available to other students.</p>
      <p><strong>Account name:</strong> Conexao ASBL</p>
      <p><strong>IBAN:</strong> BE67 3632 0479 1187</p>
      <p><strong>BIC:</strong> BBRUBEBB</p>
      <p><strong>Communication:</strong> First name + Last name + Level X + day of the class</p>
      <p>Replace <strong>X</strong> with <strong>1</strong>, <strong>2</strong> or <strong>3</strong> depending on your level.</p>

      <section>
        <h3>Reservation of Your Place</h3>
        <p>Your place is only reserved once payment has been received. Some levels may reach full capacity, so we recommend paying as soon as possible to guarantee your place.</p>
      </section>

      <section>
        <h3>Late Payment</h3>
        <p>Payment must be made to confirm your place. If payment is not settled by the fourth week of the trimester, an additional administrative fee of €20 will be charged. If you register after the start of the trimester, the four weeks are counted from the date of registration or your first attendance in class, whichever comes first.</p>
      </section>
    </section>

    <section>
      <h2>Flexibility and Advantages</h2>

      <section>
        <h3>Catching Up on a Class</h3>
        <p>If you miss a class and would like to attend another class instead, please ask your teacher to see what options are available. Options may vary during the trimester depending on the groups involved, including balance of roles, progression of the group, and differences in level.</p>
      </section>

      <section>
        <h3>Flexi-Trimester</h3>
        <p>If you cannot join for the full trimester, there is a flexi-trimester option available which entitles you to 7 classes and is valid for one trimester.</p>
        <p>When your seven classes are used up, you can continue to attend. You will be contacted at the end of the trimester to request payment for any additional classes followed. Flexi-trimester holders receive a discount on the per-class rate: €12 per class instead of €14.</p>
        <p>The flexi-trimester pass is valid for a single level on a specific day. If your specific circumstances mean a more flexible approach is required, please contact us at <a href="mailto:info@conexao.be">info@conexao.be</a> to discuss this. Exceptions cannot be guaranteed, but where possible they may be considered as long as this does not risk having a negative impact on other students.</p>
      </section>
    </section>

    <section>
      <h2>Starting the Classes</h2>

      <section>
        <h3>Initiations and Open Doors</h3>
        <p>Free initiations or Open Doors classes may be organised in the run-up to a trimester.</p>
        <p>Participation in an initiation or Open Doors class does not guarantee a place for the trimester. Places are only reserved upon receipt of payment, and some levels may reach full capacity for leaders, followers, or both roles in advance of or shortly after these classes.</p>
        <p>To guarantee a place for the trimester, you can register and pay in advance of the initiation or Open Doors class. You then have 48 hours after the Open Doors class to notify us by email if you do not wish to continue with the trimester and your payment will be refunded in full.</p>
      </section>

      <section>
        <h3>Joining During the Trimester</h3>
        <p><strong>With some prior knowledge of forró:</strong> it may be possible to join a course during the trimester depending on the current composition of the group, including size and balance of leaders and followers. Send us an email in advance and we will arrange for you to attend a class and advise you on the most suitable level.</p>
        <p>There is no free trial class available for students who start during the trimester. All classes should be paid for. This does not include the first class if you are allocated to a higher level.</p>
        <p><strong>Without any prior knowledge of forró:</strong> you can join Level 1 up to and including the third week of class. After that, you must already have some knowledge of the basics before joining the group, so as not to hinder the other students' learning. Send an email to ask about the possibilities, such as introduction workshops, private classes, or initiations.</p>
        <p>There is no free trial class available for students who start during the trimester. All classes should be paid for.</p>
      </section>
    </section>

    <section>
      <h2>Cancellations, Changes, and Refunds</h2>

      <section>
        <h3>Cancellations</h3>
        <p>You have 7 calendar days after registering to change your mind, cancel your registration, and receive a full refund of any payment already made. If you have already attended a class other than a free trial or Open Doors class during those seven days, the refund will be pro rata.</p>
        <p>Once this period is over, cancellations or refunds are not accepted except in the situations described below.</p>
      </section>

      <section>
        <h3>Refunds</h3>
        <p>Payments can be refunded or transferred only in the following cases. In any other situation it is not possible to be reimbursed for missed classes or to transfer them to another trimester.</p>

        <p><strong>Following an initiation or Open Doors class:</strong> you have 48 hours after the class to notify us by email if you do not wish to continue with the trimester and your payment will be refunded in full. This applies even if the initial registration was made more than 7 days earlier.</p>

        <p><strong>For administrative reasons:</strong> if you register and pay for a level before receiving notification that the level is full, you will receive a full refund.</p>
        <p>If a group is too small, we reserve the right either to cancel the group or to merge it with another one. If you decide to move to the new group, you have the right to cancel within 48 hours after the first class in the new group. If you decide not to switch groups, your payment will be reimbursed minus any classes which already took place in the group that was cancelled.</p>

        <p><strong>For medical reasons:</strong> if you can no longer attend the rest of the trimester for serious health reasons, you can request a refund of the remaining classes. Please send a short explanation and a doctor's note covering the entire period of absence.</p>
        <p>If you miss three or more consecutive classes during a trimester for serious health reasons, you can request that the amount corresponding to your missed classes be transferred to your payment for the next trimester. Please send a short explanation and a doctor's note covering the entire period of absence.</p>
      </section>

      <section>
        <h3>Procedure</h3>
        <p>In all cases requiring a refund, the following procedure must be respected.</p>
        <ul>
          <li>Request the refund by email at <a href="mailto:info@conexao.be">info@conexao.be</a>.</li>
          <li>Include all corresponding information: name, level, reason for the refund request, bank account details, and any supporting documents such as a doctor's note when required.</li>
          <li>You will receive a reply within 7 days. If the refund is granted, the money will be transferred within the following 14 days.</li>
        </ul>
      </section>
    </section>

    <section>
      <h2>Personal Data and Communication</h2>

      <section>
        <h3>Your Data</h3>
        <p>When you register for one of our forró courses, we ask for your full name, your email address, and your location (city and country).</p>
        <p>By registering, you agree that we can store and process this data and use it to contact you as described below.</p>
        <p>At any point you have the right to access your data, request rectification, have your data erased, restrict the processing of your data, object to the processing of your data, request portability of data, withdraw consent, and lodge a complaint with a supervisory authority.</p>
        <p>To exercise these rights, contact us at <a href="mailto:info@conexao.be">info@conexao.be</a>. We will reply within a maximum of one week.</p>
      </section>

      <section id="cookies">
        <h3>Cookies</h3>
        <p>Analytics and YouTube videos are optional. You can accept or refuse them separately in <strong>Cookie preferences</strong>, available in the footer. We remember your choices in this browser for 180 days; you can change them anytime.</p>

        <section id="analytics">
          <h4>Google Analytics</h4>
          <p>With your permission, Conexão ASBL uses Google Analytics 4 to understand visits and improve this website. Google receives information such as pages viewed, referral sources, and device and browser details. Advertising features are disabled.</p>
          <p>The analytics cookies <code>_ga</code> and <code>_ga_4EZ01891D3</code> distinguish browsers and remember sessions, respectively. Their default lifetime is two years, renewed on visits. Withdrawing analytics consent stops collection and removes these cookies.</p>
          <p>Read more about <a href="https://policies.google.com/technologies/partner-sites" rel="noopener noreferrer" target="_blank">how Google uses this information</a>.</p>
        </section>

        <section id="youtube">
          <h4>YouTube Videos</h4>
          <p>If you allow YouTube videos, the homepage can load Google's video player. Google receives connection information and may use cookies or browser storage. Refusing keeps the player off; withdrawing consent removes it and prevents further loading.</p>
          <p>This does not erase data already sent to Google or cookies stored by YouTube; you can clear those through your browser settings. See <a href="https://policies.google.com/privacy" rel="noopener noreferrer" target="_blank">Google’s privacy policy</a> for details.</p>
        </section>
      </section>

      <section>
        <h3>Communication</h3>
        <p>We use the data you provide to us to send you information about the course you signed up for, such as registration confirmation, course updates, or payment requests.</p>
        <p>We may also send you information about future forró courses or events, and share bonus content about forró such as playlists, videos, cultural resources, forró history, and related reflections.</p>
        <p>We will never share this information with another organisation or third party except where we are legally required to do so.</p>
        <p>You cannot opt out of essential course communication while you are participating in a course. Once the course has finished, you can ask not to receive any further communication by sending an email to <a href="mailto:info@conexao.be">info@conexao.be</a>.</p>
        <p>You can opt out of future course promotion and bonus content individually and at any point by sending an email to <a href="mailto:info@conexao.be">info@conexao.be</a>.</p>
      </section>
    </section>
<?php
    }
}
