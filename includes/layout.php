<?php
// includes/layout.php
function render_header(string $title = 'Fiverr Clone Demo'): void {
    echo "<!DOCTYPE html>\n";
    echo "<html lang=\"en\">\n";
    echo "<head>\n";
    echo "  <meta charset=\"UTF-8\">\n";
    echo "  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n";
    echo "  <title>" . htmlspecialchars($title) . "</title>\n";
    echo "  <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">\n";
    echo "  <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>\n";
    echo "  <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap\" rel=\"stylesheet\">\n";
    echo "  <style>\n";
    echo "    :root { --bg: #0b1020; --card: #121936; --text: #e6e8f0; --muted:#9aa4bf; --accent:#4f8cff; --danger:#ff5566; --success:#35c48a; }\n";
    echo "    * { box-sizing: border-box; }\n";
    echo "    body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: linear-gradient(180deg, #0b1020 0%, #0e1430 100%); color: var(--text); }\n";
    echo "    header { padding: 16px 24px; border-bottom: 1px solid #1e274d; background: rgba(10, 14, 40, 0.6); backdrop-filter: blur(6px); position: sticky; top: 0; z-index: 10; }\n";
    echo "    .container { max-width: 1000px; margin: 24px auto; padding: 0 16px; }\n";
    echo "    .title { font-size: 20px; font-weight: 600; }\n";
    echo "    .grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }\n";
    echo "    .card { background: linear-gradient(180deg, #121936 0%, #101634 100%); border: 1px solid #1e274d; border-radius: 14px; padding: 16px; box-shadow: 0 6px 16px rgba(0,0,0,0.25); }\n";
    echo "    .muted { color: var(--muted); font-size: 14px; }\n";
    echo "    .row { display: flex; align-items: center; gap: 12px; }\n";
    echo "    label { font-size: 14px; color: var(--muted); }\n";
    echo "    input[type=number], select, textarea { width: 100%; padding: 10px 12px; background: #0d1330; color: var(--text); border: 1px solid #232c5a; border-radius: 10px; outline: none; }\n";
    echo "    textarea { min-height: 80px; resize: vertical; }\n";
    echo "    .btn { display: inline-flex; align-items: center; gap: 8px; background: var(--accent); color: white; border: none; padding: 10px 14px; border-radius: 10px; cursor: pointer; font-weight: 600; }\n";
    echo "    .btn:disabled { opacity: .6; cursor: not-allowed; }\n";
    echo "    .alert { padding: 12px 14px; border-radius: 12px; margin-bottom: 16px; border: 1px solid transparent; }\n";
    echo "    .alert.error { background: rgba(255, 85, 102, .1); border-color: rgba(255, 85, 102, .3); color: #ffb3bb; }\n";
    echo "    .alert.success { background: rgba(53, 196, 138, .1); border-color: rgba(53, 196, 138, .3); color: #b7f3dc; }\n";
    echo "    footer { padding: 24px; color: var(--muted); text-align: center; }\n";
    echo "    .pill { display:inline-block; padding:4px 8px; background:#0d1330; border:1px solid #232c5a; border-radius:999px; font-size:12px; color:var(--muted);}\n";
    echo "  </style>\n";
    echo "</head>\n";
    echo "<body>\n";
    echo "<header><div class=\"title\">Fiverr Clone — Offer Submission</div></header>\n";
    echo "<div class=\"container\">\n";
}

function render_footer(): void {
    echo "</div>\n";
    echo "<footer>Demo environment for validating one-offer-per-client-per-proposal rule</footer>\n";
    echo "</body></html>\n";
}
