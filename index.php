<?php
$pageTitle = "Push Code December 2026 | Daily Coding Log";
$pageDescription = "A daily coding challenge log for December 2026 featuring mini web projects built with PHP, HTML, CSS, and JavaScript.";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="author" content="Camden_dev.PH">
    <meta name="theme-color" content="#0f172a">

    <!-- Open Graph / Social Preview -->
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:type" content="website">

    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="nav">
        <nav class="nav-inner">
            <a href="index.php" class="brand">Push Code December 2026</a>
            <span class="badge">Day 01 / 31</span>
        </nav>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>Push Code Per Day 2026</h1>
            <p class="subtitle">Shipping one functional micro-project every day in December.</p>
        </div>

        <main>
            <section class="day-card">
                <div class="day-info">
                    <span class="day-tag">Day 1 &bull; December 1, 2026</span>
                    <h2>Simple PHP + JS Calculator</h2>
                    <p><strong>What this code does:</strong> Performs arithmetic operations via an asynchronous PHP backend endpoint (<code>php/calculator.php</code>) with instant UI feedback.</p>
                </div>

                <div class="box">
                    <form id="calc-form" class="calculator" novalidate>
                        <div class="calc-display">
                            <span id="calc-expression" class="calc-expression">Ready</span>
                            <div id="calc-result" class="calc-result">0</div>
                        </div>

                        <div class="calc-inputs">
                            <input type="number" step="any" id="num1" name="num1" placeholder="First number" required>

                            <select id="operator" name="operator" aria-label="Operator">
                                <option value="add">+ (Add)</option>
                                <option value="subtract">&minus; (Subtract)</option>
                                <option value="multiply">&times; (Multiply)</option>
                                <option value="divide">&divide; (Divide)</option>
                            </select>

                            <input type="number" step="any" id="num2" name="num2" placeholder="Second number" required>
                        </div>

                        <div class="calc-actions">
                            <button type="submit" class="btn-primary">Calculate</button>
                            <button type="button" id="clear-btn" class="btn-secondary">Clear</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="day-card">
                <div class="day-info">
                    <span class="day-tag">Day 2 &bull; December 2, 2026</span>
                    <h2>Name Greeter</h2>
                    <p><strong>What this code does:</strong> Validates a submitted name via <code>php/name.php</code> and returns a personalized greeting.</p>
                </div>

                <div class="box">
                    <form id="name-form" class="calculator" novalidate>
                        <div class="calc-display">
                            <span id="name-status" class="calc-expression">Ready</span>
                            <div id="name-result" class="calc-result">Hello!</div>
                        </div>

                        <div class="calc-inputs">
                            <input type="text" id="user-name" name="name" placeholder="Enter your name" required>
                        </div>

                        <div class="calc-actions">
                            <button type="submit" class="btn-primary">Greet</button>
                            <button type="button" id="name-clear-btn" class="btn-secondary">Clear</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="day-card">
                <div class="day-info">
                    <span class="day-tag">Day 3 &bull; December 3, 2026</span>
                    <h2>Domain Checker</h2>
                    <p><strong>What this code does:</strong> Validates a domain format and checks DNS records via <code>php/domain.php</code>.</p>
                </div>

                <div class="box">
                    <form id="domain-form" action="php/domain.php" method="POST" class="calculator" novalidate>
                        <div class="calc-display">
                            <span id="domain-status" class="calc-expression">Ready</span>
                            <div id="domain-result" class="calc-result">example.com</div>
                        </div>

                        <div class="calc-inputs">
                            <input type="text" id="domain-input" name="domain" placeholder="Enter domain (e.g. example.com)" required>
                        </div>

                        <div class="calc-actions">
                            <button type="submit" class="btn-primary">Check</button>
                            <button type="button" id="domain-clear-btn" class="btn-secondary">Clear</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script src="js/script.js"></script>
</body>

</html>