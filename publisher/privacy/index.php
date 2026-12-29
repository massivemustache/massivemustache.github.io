<?php
/*
 * Massive Mustache Publisher: privacy policy of the studio's internal publishing tool (not of a game).
 * Google's OAuth consent screen and the Meta app link here; Meta's data deletion address is #data-deletion.
 * Keep it true to what the scripts do. When one of them starts to use or keep other data, change this page first.
 */
$effective = '2026-12-29';
$page_title = 'Massive Mustache Publisher Privacy Policy | Massive Mustache';
$page_description = 'Privacy Policy for Massive Mustache Publisher, the internal tool the studio Massive Mustache uses to publish its own videos on its own accounts.';
include __DIR__ . '/../../_includes/header.php';
?>
        <section class="legal" aria-labelledby="legal-title">
          <div class="shell">
            <p class="section-kicker">Legal</p>
            <h1 id="legal-title">Massive Mustache Publisher Privacy Policy</h1>
            <p class="legal-meta">Effective as of <?= e($effective) ?></p>

            <p>This privacy policy applies to <strong><a href="/publisher/">Massive Mustache Publisher</a></strong> (hereinafter the "Tool"), a set of scripts made and run by Massive Mustache Marcin Lusa (hereinafter "we" or the "studio"), who is the data controller. It does not cover our games, which have their own policies.</p>
            <p>In short: <strong>only the studio uses the Tool, on its own computer and with its own accounts.</strong> It publishes our own videos and writes our own comments under them. It has no other users, no server of its own, no analytics, no ads and no cookies. It does not store, share or sell data about other people.</p>

            <h2>What data does the Tool use on YouTube?</h2>
            <p>The Tool uses <strong>YouTube API Services</strong>. We sign in with the studio's Google account and allow the Tool to use our YouTube channel. It asks for these permissions:</p>
            <ul>
              <li><strong>youtube.upload</strong>: to upload our videos with their titles, descriptions, tags and publishing time.</li>
              <li><strong>youtube.readonly</strong>: to read the name, handle and ID of the signed-in channel, so that nothing goes to a wrong channel, and to read the title, channel and visibility of the video we want to comment on.</li>
              <li><strong>youtube.force-ssl</strong>: to read the comments under that video and to write our own comment.</li>
            </ul>
            <p>Before writing a comment, the Tool checks that the video is ours and reads its latest public comments, to see whether ours is already there. YouTube's answer can include comments of other people with their public channel names, channel IDs and profile picture addresses. The Tool only compares the author and text with our own. This happens in the computer's memory and nothing from these comments is saved.</p>
            <p>By using the Tool we agree to be bound by the <a href="https://www.youtube.com/t/terms" target="_blank" rel="noopener noreferrer">YouTube Terms of Service</a>. How Google handles data is described in the <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Google Privacy Policy</a>.</p>

            <h2>Google API Services: Limited Use</h2>
            <p>The Tool's use and transfer of information received from Google APIs adheres to the <a href="https://developers.google.com/terms/api-services-user-data-policy" target="_blank" rel="noopener noreferrer">Google API Services User Data Policy</a>, including the Limited Use requirements. We use this information only to publish our videos and comments as described here. We do not use it for advertising, do not sell it, do not pass it to data brokers and do not use it to train artificial intelligence models.</p>

            <h2>What data does the Tool use on Facebook and Instagram?</h2>
            <p>This part is planned and not in use yet. Through Meta's Graph API the Tool will publish Reels on the studio's own Facebook Page and write the studio's own comments under its own Facebook and Instagram posts. For that it will use an access token for our accounts and the IDs of our own Page, account and posts. If Meta's answers include comments of other people, we will treat them as on YouTube: looked at in memory only, not stored, shared or sold. How Meta handles data is described in the <a href="https://www.facebook.com/privacy/policy/" target="_blank" rel="noopener noreferrer">Meta Privacy Policy</a>.</p>

            <h2>What is sent through Buffer?</h2>
            <p>We publish on X, Facebook and Instagram through the service Buffer. The Tool sends Buffer our own videos, their texts and publishing times, and reads the list of our connected accounts and the status of our posts. It sends Buffer nothing it received from Google or Meta and no data about other people. How Buffer handles data is described in <a href="https://buffer.com/legal#privacy-policy" target="_blank" rel="noopener noreferrer">Buffer's Privacy Policy</a>.</p>

            <h2>What does the Tool store and for how long?</h2>
            <ul>
              <li><strong>Login tokens and keys</strong> that let the Tool act on the studio's own accounts. They are saved on the studio's computer, in files that only the studio's user account on it can open. We keep them for as long as we use the Tool with that account.</li>
              <li><strong>Our own publishing notes</strong>: which of our videos we published, where and when, with links to them.</li>
            </ul>
            <p>The Tool stores no comments, names, profiles or other data of other people. Data travels between the Tool and these services over encrypted connections (HTTPS).</p>

            <h2>Who receives the data?</h2>
            <p>We share no data received from Google or Meta with anyone else. Our videos, texts and comments go to the services on which we publish them, as described above, and are public there.</p>

            <h2>How can access be revoked?</h2>
            <p>Access to a Google account can be taken away from the Tool at any time in the Google security settings, at <a href="https://myaccount.google.com/permissions" target="_blank" rel="noopener noreferrer">https://myaccount.google.com/permissions</a> (also at <a style="overflow-wrap: anywhere" href="https://security.google.com/settings/security/permissions" target="_blank" rel="noopener noreferrer">https://security.google.com/settings/security/permissions</a>). The saved login then stops working, and we delete it from our computer within 7 days.</p>

            <h2 id="data-deletion" style="scroll-margin-top: 110px">How can you have your data deleted?</h2>
            <p>The Tool keeps no data about people who watch our videos or comment on them, so there is normally nothing to delete. If you think we have data about you, or want to be sure:</p>
            <ol>
              <li>Write to <a class="js-contact-link" href="#"></a><noscript>contact (at) massivemustache.games</noscript> with the subject "Massive Mustache Publisher - Data Deletion Request".</li>
              <li>Tell us which service it is about (YouTube, Facebook or Instagram) and the name of your account there. Please do not send passwords.</li>
              <li>We will check, delete any data about you that the Tool has stored, and answer you, all within 7 days.</li>
            </ol>
            <p>This does not change what YouTube, Facebook or Instagram store. A comment you wrote under our video or post stays there until it is deleted on that service, which you can do yourself from your account.</p>

            <h2>What are your rights?</h2>
            <p>You can ask us whether we process data about you, and ask for access to it, its correction or deletion, or object to its use. We read public comments for a moment only because we have a legitimate interest in not posting the same comment twice. You can also complain to a data protection authority, in Poland the President of the Personal Data Protection Office (UODO).</p>

            <h2>Changes to this policy</h2>
            <p>If the Tool starts to use data in a new way, we will update this page first and give it a new effective date.</p>

            <h2>How can you contact us?</h2>
            <p>The data controller is Massive Mustache Marcin Lusa (Poland). Send questions or complaints about privacy in the Tool to <a class="js-contact-link" href="#"></a><noscript>contact (at) massivemustache.games</noscript>.</p>

            <a class="back-link" href="/publisher/">Back to Massive Mustache Publisher</a>
          </div>
        </section>
<?php include __DIR__ . '/../../_includes/footer.php'; ?>
