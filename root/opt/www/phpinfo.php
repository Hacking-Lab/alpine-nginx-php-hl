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
    <style>
      :root {
        color-scheme: light;
        --page-bg: #f5f7f8;
        --text: #1f2933;
        --muted: #586574;
        --panel: #ffffff;
        --line: #d8dee5;
        --header: #424242;
        --accent: #c62828;
      }

      * { box-sizing: border-box; }

      body {
        min-width: 200px;
        max-width: 980px;
        margin: 56px auto 0 auto;
        padding: 45px;
        background: var(--page-bg);
        color: var(--text);
        font-family: sans-serif;
        line-height: 1.5;
      }

      header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        line-height: 42px;
        background-color: var(--header);
        color: white;
        text-align: center;
        font-size: 20px;
        z-index: 10;
      }

      nav {
        margin: 0 0 28px 0;
        font-size: 14px;
      }

      a { color: var(--accent); }

      h1 {
        margin: 0 0 8px 0;
        font-size: 32px;
        font-weight: 700;
      }

      .lede {
        margin: 0 0 28px 0;
        color: var(--muted);
      }

      .phpinfo {
        overflow-x: auto;
        background: var(--panel);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 18px;
      }

      .phpinfo .center {
        text-align: left;
      }

      .phpinfo table {
        width: 100%;
        margin: 0 0 18px 0;
        border-collapse: collapse;
        box-shadow: none;
      }

      .phpinfo td,
      .phpinfo th {
        padding: 8px 10px;
        border: 1px solid var(--line);
        font-size: 13px;
        vertical-align: top;
      }

      .phpinfo .h,
      .phpinfo th {
        background: #424242;
        color: white;
      }

      .phpinfo .e {
        width: 28%;
        background: #eef2f5;
        color: #26323f;
        font-weight: 700;
      }

      .phpinfo .v {
        background: white;
        color: var(--text);
        overflow-wrap: anywhere;
      }

      .phpinfo h1,
      .phpinfo h2 {
        margin: 18px 0 10px 0;
        color: var(--text);
      }

      .phpinfo img {
        display: none;
      }

      @media (max-width: 767px) {
        body { padding: 20px 15px; }
        header { font-size: 15px; }
        h1 { font-size: 26px; }
        .phpinfo { padding: 10px; }
        .phpinfo td,
        .phpinfo th { padding: 7px; }
      }
    </style>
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
