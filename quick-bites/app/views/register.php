<section class="form-box">
<h1>Create your account</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" action="<?= url('/register') ?>">
    <?= csrf_field() ?>
    <label>Full name
    <input type="text" name="name" value="<?= e($form['name'] ?? '') ?>" required>
    </label>
    <label>Email
    <input type="email" name="email" value="<?= e($form['email'] ?? '') ?>" required>
    </label>
    <label>Phone (optional)
    <input type="tel" name="phone" value="<?= e($form['phone'] ?? '') ?>">
    </label>
    <label>Password
    <input type="password" name="password" minlength="8" maxlength="72" required>
    <small>At least 8 characters, with a letter and a number.</small>
    </label>
    <label>Confirm password
    <input type="password" name="confirm_password" minlength="8" maxlength="72" required>
    </label>
    <button type="submit" class="btn btn-block">Sign up</button>
</form>
<p>Already have an account? <a href="<?= url('/login') ?>">Log in</a></p>
</section>