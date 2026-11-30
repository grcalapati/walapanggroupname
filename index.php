<?php
declare(strict_types=1);

$siteName = 'Costume Club';
$tagline  = 'Rent the Look, Own the Stage\nBuilt with PHP ' . PHP_VERSION;
$year     = date('Y');

$features = [
    ['feature 1' => 'For all ages',  'text' => 'Costumes available for all age groups.'],
    ['feature 2' => 'Party ready', 'text' => 'Perfect for birthday parties and celebrations.'],
    ['feature 3' => 'Sort by age and price',   'text' => 'Easily find the perfect costume for any occasion.'],
];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $message = $name !== '' ? "Hello, {$name}! Welcome aboard." : 'Please enter your name.';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($siteName) ?></title>
    
<body>
    <header>
        <nav>
            <span class="logo"><?= e($siteName) ?></span>
            <div>
                <a href="#features">Features</a>
                <a href="#welcome">Welcome</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Welcome to Costume Club</h1>
            <p><?= e($tagline) ?></p>
        </section>

        <section id="features" class="grid">
            <?php foreach ($features as $f): ?>
                <article class="card">
                    <h3><?= e(key($f)) ?></h3>
                    <p><?= e($f['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section id="welcome">
            <form method="post" action="#welcome">
                <input type="text" name="name" placeholder="Your name" aria-label="Your name">
                <button type="submit">Say hello</button>
            </form>
            <?php if ($message !== ''): ?>
                <p class="msg"><?= e($message) ?></p>
            <?php endif; ?>
        </section>
    </main>

    <footer>&copy; <?= e($year) ?> <?= e($siteName) ?></footer>
</body>
</html>