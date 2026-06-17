<?php
ob_start();
phpinfo();
$phpinfo = ob_get_clean();

if (preg_match('/<body[^>]*>(.*)<\/body>/is', $phpinfo, $matches)) {
    $phpinfo = $matches[1];
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PHP runtime information for Alpine Linux NGINX PHP Web Server">
    <title>PHP Info - Alpine Linux NGINX PHP Web Server</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header>Alpine Linux NGINX PHP Web Server</header>
    <nav><a href="/">Home</a> / PHP Info</nav>

    <main>
      <h1>PHP Runtime Information</h1>
      <p class="lede">Current PHP configuration and module details for this nginx/PHP container.</p>

      <section class="phpinfo" aria-label="PHP runtime information">
        <?= $phpinfo ?>
      </section>
    </main>
  </body>
</html>
