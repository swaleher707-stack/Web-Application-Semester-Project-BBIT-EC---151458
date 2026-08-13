<?php
require_once 'db.php';

// Retrieve live database stats
$totalMembers  = 0;
$totalTrainers = 0;

$countResult = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($countResult) {
    $row = $countResult->fetch_assoc();
    $totalMembers = $row['total'];
}

$trainerResult = $conn->query("SELECT COUNT(*) AS trainers FROM users WHERE user_role = 'Professional Trainer'");
if ($trainerResult) {
    $tRow = $trainerResult->fetch_assoc();
    $totalTrainers = $tRow['trainers'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P4P Legends & Kenya Boxing Hub | Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">P4P Legends</div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="register.php">Create Profile</a></li>
            <li><a href="profiles.php">Community Directory</a></li>
            <li><button id="theme-toggle" class="nav-btn"> Dark Mode</button></li>
        </ul>
    </nav>

    <main>
        <section class="hero-banner">
            <h1 id="welcome-heading">Welcome to P4P Legends & Kenya Boxing Hub</h1>
            <p>Your premier gateway to world-class Pound-for-Pound boxing icons and the thriving Kenyan grassroots boxing community. Connect with certified trainers, find local sparring partners, and stay updated on national bouts.</p>
            <div class="hero-cta">
                <a href="register.php" class="hero-btn">Join the Community</a>
                <a href="profiles.php" class="hero-btn-outline">Find Trainers & Fighters</a>
            </div>
        </section>

        <!-- Live MySQL Stats Bar -->
        <div class="stats-bar">
            <div class="stat-item">
                <h3><?php echo $totalMembers; ?></h3>
                <p>Registered Members</p>
            </div>
            <div class="stat-item">
                <h3><?php echo $totalTrainers; ?></h3>
                <p>Certified Coaches</p>
            </div>
            <div class="stat-item">
                <h3>47</h3>
                <p>Counties Outreach Target</p>
            </div>
            <div class="stat-item">
                <h3>"Hit Squad"</h3>
                <p>Olympic Heritage</p>
            </div>
        </div>

        <section>
            <h2>Featured World Champions</h2>

            <div class="boxer-grid">
                <!-- Boxer 1 -->
                <div class="boxer-card">
                    <img src="DIMITRIBIVOL IMAGE.jpg" alt="Dimitri Bivol">
                    <div class="boxer-info">
                        <h3>Dimitri Bivol</h3>
                        <p><strong>Weight Class:</strong> Light Heavyweight</p>
                        <p>Flawless technical masterclass, precise jab, and supreme distance control.</p>
                        <div class="extra-stats" style="display: none; margin-top: 10px;">
                            <p><strong>Record:</strong> 23-1 (12 KOs)</p>
                            <p><strong>Stance:</strong> Orthodox</p>
                        </div>
                        <button class="btn toggle-stats-btn">Show Record & Stats</button>
                    </div>
                </div>

                <!-- Boxer 2 -->
                <div class="boxer-card">
                    <img src="NAOYAINOUE image.jpg" alt="Naoya Inoue">
                    <div class="boxer-info">
                        <h3>Naoya Inoue</h3>
                        <p><strong>Weight Class:</strong> Super Bantamweight</p>
                        <p>Nicknamed "The Monster" for devastating multi-division body punching power.</p>
                        <div class="extra-stats" style="display: none; margin-top: 10px;">
                            <p><strong>Record:</strong> 28-0 (25 KOs)</p>
                            <p><strong>Stance:</strong> Orthodox</p>
                        </div>
                        <button class="btn toggle-stats-btn">Show Record & Stats</button>
                    </div>
                </div>

                <!-- Boxer 3 -->
                <div class="boxer-card">
                    <img src="BAM IMAGE.jpg" alt="Bam Rodriguez">
                    <div class="boxer-info">
                        <h3>Jesse "Bam" Rodriguez</h3>
                        <p><strong>Weight Class:</strong> Super Flyweight</p>
                        <p>A generational prodigy showcasing relentless angles and elite combinations.</p>
                        <div class="extra-stats" style="display: none; margin-top: 10px;">
                            <p><strong>Record:</strong> 21-0 (14 KOs)</p>
                            <p><strong>Stance:</strong> Southpaw</p>
                        </div>
                        <button class="btn toggle-stats-btn">Show Record & Stats</button>
                    </div>
                </div>

                <!-- Boxer 4 -->
                <div class="boxer-card">
                    <img src="SHAKURIMAGE.jpg" alt="Shakur Stevenson">
                    <div class="boxer-info">
                        <h3>Shakur Stevenson</h3>
                        <p><strong>Weight Class:</strong> Lightweight</p>
                        <p>Olympic silver medalist recognized for unparalleled defensive instincts.</p>
                        <div class="extra-stats" style="display: none; margin-top: 10px;">
                            <p><strong>Record:</strong> 22-0 (10 KOs)</p>
                            <p><strong>Stance:</strong> Southpaw</p>
                        </div>
                        <button class="btn toggle-stats-btn">Show Record & Stats</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kenyan Outreach Section -->
        <section class="kenya-section">
            <h2>🇰🇪 Grassroots Outreach & The Kenyan Boxing Scene</h2>
            <p>
                Kenya holds a legendary legacy in global boxing, spearheaded by the National Team <strong>"Hit Squad"</strong> at the Olympic Games, Commonwealth Games, and All-Africa games. Iconic halls like Woodley Boxing Club in Kibera and Nakuru's Madison Square Garden have produced continental champions.
            </p>
            <br>
            <p>
                <strong>The Community Challenge:</strong> Despite this rich history, beginner boxers in Kenya face significant obstacles when trying to find verified professional coaches, structured gym programs, and sparring partners across counties like Nairobi, Mombasa, Kisumu, and Nakuru.
            </p>
            <br>
            <p>
                <strong>Our Solution:</strong> This platform connects upcoming talent directly with certified coaches and enthusiasts. Whether you are seeking a trainer or looking for local professional bout schedules, our interactive database brings the community together under one ring.
            </p>
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="register.php" class="btn">Register as a Fighter or Coach</a>
            </div>
        </section>
    </main>

    

    <script src="script.js"></script>
</body>
</html>