
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for presenting the page-not-found message.
 * - Assistance with structuring the error page layout.
 *
 * Independently developed:
 * - Determining the appropriate response for unavailable pages.
 * - Defining the navigation option for returning to the menu.
 * - Integrating the page with the application's routing structure.
 */
?>

<div class="empty">
<h1>Oops, we couldn't find that.</h1>
<p>The item may no longer be available.</p>
<a href="<?= url('/menu') ?>" class="btn">Back to the menu</a>
</div>
