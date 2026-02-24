<?php
// Bezpečné načtení dat z profile.json
$jsonData = file_get_contents('profile.json');
$profileData = json_decode($jsonData, true);

// Zajištěni fallback dat, pokud by v JSONu chyběla očekávaná pole
$name = isset($profileData['name']) ? $profileData['name'] : 'Neznámý uživatel';
$skills = isset($profileData['skills']) && is_array($profileData['skills']) ? $profileData['skills'] : [];
$projects = isset($profileData['projects']) && is_array($profileData['projects']) ? $profileData['projects'] : [];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Profil 3.0 | <?php echo htmlspecialchars($name); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Hlavička se jménem -->
        <header>
            <h1><?php echo htmlspecialchars($name); ?></h1>
            <p class="subtitle">IT Profil 3.0 (Server-Side Rendering verze)</p>
        </header>

        <main>
            <!-- Sekce dovedností -->
            <section class="section">
                <h2>Mé dovednosti</h2>
                <?php if (!empty($skills)): ?>
                    <ul class="tag-list">
                        <?php foreach ($skills as $skill): ?>
                            <li><?php echo htmlspecialchars($skill); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-msg">Nebyly nalezeny žádné dovednosti.</p>
                <?php endif; ?>
            </section>

            <!-- Sekce projektů -->
            <section class="section">
                <h2>Vybrané projekty</h2>
                <?php if (!empty($projects)): ?>
                    <ul class="tag-list project-list">
                        <?php foreach ($projects as $project): ?>
                            <li><?php echo htmlspecialchars($project); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-msg">Nebyly nalezeny žádné projekty.</p>
                <?php endif; ?>
            </section>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($name); ?>. Vytvořeno pomocí PHP SSR.</p>
        </footer>
    </div>
</body>
</html>
