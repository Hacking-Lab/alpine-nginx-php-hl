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

      .panel {
        overflow: hidden;
        background: var(--panel);
        border: 1px solid var(--line);
        border-radius: 4px;
      }

      table {
        width: 100%;
        border-collapse: collapse;
      }

      th,
      td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--line);
        text-align: left;
        vertical-align: top;
      }

      th {
        background: #eef2f5;
        color: #26323f;
        font-size: 13px;
        text-transform: uppercase;
      }

      tr:last-child td { border-bottom: 0; }

      code {
        display: inline-block;
        max-width: 100%;
        overflow-wrap: anywhere;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 13px;
      }

      @media (max-width: 767px) {
        body { padding: 20px 15px; }
        header { font-size: 15px; }
        h1 { font-size: 26px; }
        th,
        td { padding: 10px; }
      }
    </style>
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
