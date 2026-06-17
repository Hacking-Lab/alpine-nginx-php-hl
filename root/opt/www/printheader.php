<?php
$headers = [];

if (function_exists('getallheaders')) {
    $headers = getallheaders();
} else {
    foreach ($_SERVER as $name => $value) {
        if (strpos($name, 'HTTP_') === 0) {
            $header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
            $headers[$header] = $value;
        }
    }
}

ksort($headers, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HTTP request headers received by Alpine Linux NGINX PHP Web Server">
    <title>Request Headers - Alpine Linux NGINX PHP Web Server</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header>Alpine Linux NGINX PHP Web Server</header>
    <nav><a href="/">Home</a> / Request Headers</nav>

    <main>
      <h1>Received HTTP Request Headers</h1>
      <p class="lede">These are the headers sent by your browser or HTTP client to this nginx/PHP container.</p>

      <section class="panel" aria-label="Received HTTP request headers">
        <table>
          <thead>
            <tr>
              <th>Header</th>
              <th>Value</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($headers as $header => $value): ?>
              <tr>
                <td><code><?= htmlspecialchars($header, ENT_QUOTES, 'UTF-8') ?></code></td>
                <td><code><?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></code></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </body>
</html>
