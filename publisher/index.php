<?php
/*
 * Massive Mustache Publisher: the home page of the studio's internal publishing tool.
 * Google's OAuth consent screen and the Meta app link here. The policy is in privacy/index.php.
 */
$page_title = 'Massive Mustache Publisher | Massive Mustache';
$page_description = 'Massive Mustache Publisher is the internal tool the studio Massive Mustache uses to publish its own videos on its own social media accounts.';
include __DIR__ . '/../_includes/header.php';
?>
        <section class="legal" aria-labelledby="legal-title">
          <div class="shell">
            <p class="section-kicker">Studio tool</p>
            <h1 id="legal-title">Massive Mustache Publisher</h1>
            <p class="legal-meta">Internal tool of the game studio Massive Mustache</p>

            <p>Massive Mustache Publisher is a small set of scripts that we, the game studio Massive Mustache, run on our own computer. It publishes short videos about our games on our own social media accounts and writes our own first comment under them.</p>

            <h2>What it does</h2>
            <ul>
              <li><strong>YouTube:</strong> uploads our videos to our channel <a href="https://www.youtube.com/@MassiveMustacheGames" target="_blank" rel="noopener noreferrer">@MassiveMustacheGames</a> and adds our own comment under them, through YouTube API Services.</li>
              <li><strong>X, Facebook and Instagram:</strong> sends our videos and their texts to our accounts through the service Buffer.</li>
              <li><strong>Planned:</strong> publishing Reels on our Facebook Page and writing our own comments under our Facebook and Instagram posts, through Meta's Graph API.</li>
            </ul>

            <h2>Who can use it</h2>
            <p>Only the studio. The tool is not offered to the public: there is nothing to download, no sign-up and no login for visitors. It connects only to accounts that belong to Massive Mustache.</p>

            <h2>Privacy</h2>
            <p>The <a href="/publisher/privacy/">Massive Mustache Publisher Privacy Policy</a> says what data the tool uses, what it keeps and <a href="/publisher/privacy/#data-deletion">how to have data deleted</a>.</p>
            <p>Questions? Write to us at <a class="js-contact-link" href="#"></a><noscript>contact (at) massivemustache.games</noscript>.</p>

            <a class="back-link" href="/">Back to Massive Mustache</a>
          </div>
        </section>
<?php include __DIR__ . '/../_includes/footer.php'; ?>
