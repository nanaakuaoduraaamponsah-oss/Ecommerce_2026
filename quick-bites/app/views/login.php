
<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Suggestions for organising the login form.
 * - Assistance with displaying validation and error messages.
 * - Suggestions for improving the form presentation.
 *
 * Independently developed:
 * - Determining the login information required from customers.
 * - Defining the authentication page structure.
 * - Establishing navigation between login and registration.
 * - Integrating the page with the authentication process.
 */
?>

<section class="form-box">
<h1>Welcome back</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" action="<?= url('/login') ?>">
    <?= csrf_field() ?>
    <label>Email
    <input type="email" name="email" value="<?= e($form['email'] ?? '') ?>" required>
    </label>
    <label>Password
    <input type="password" name="password" required>
    </label>
    <button type="submit" class="btn btn-block">Log in</button>
</form>
<p>New here? <a href="<?= url('/register') ?>">Create an account</a></p>
</section>
