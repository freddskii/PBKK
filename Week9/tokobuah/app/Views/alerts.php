<?php if ($message = session('success')): ?><div class="alert alert-success" role="alert"><?= esc($message) ?></div><?php endif ?>
<?php if ($message = session('message_login_error')): ?><div class="alert alert-danger" role="alert"><?= esc($message) ?></div><?php endif ?>
<?php if ($errors = session('errors')): ?><div class="alert alert-danger" role="alert"><?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach ?></div><?php endif ?>
