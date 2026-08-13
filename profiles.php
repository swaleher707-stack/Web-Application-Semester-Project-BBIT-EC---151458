<?php
require_once 'db.php';

// Retrieve all stored profiles
$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Directory | Fighter & Trainer Network</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">P4P Legends</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="register.php">Create Profile</a></li>
            <li><a href="profiles.php" class="active">Community Directory</a></li>
            <li><button id="theme-toggle" class="nav-btn">Dark Mode</button></li>
        </ul>
    </nav>

    <main>
        <h1>Boxer & Trainer Community Directory</h1>
        <p style="text-align: center; margin-bottom: 2rem;">Connecting beginner boxers, professional coaches, and fight enthusiasts across Kenya.</p>

        <div class="directory-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="profile-card">
                        <div class="profile-info">
                            <?php 
                                $badgeClass = "badge";
                                if (strpos($row['user_role'], 'Trainer') !== false) {
                                    $badgeClass .= " trainer";
                                } else if (strpos($row['user_role'], 'Boxer') !== false) {
                                    $badgeClass .= " boxer";
                                }
                            ?>
                            <span class="<?php echo $badgeClass; ?>">
                                <?php echo htmlspecialchars($row['user_role']); ?>
                            </span>

                            <h3><?php echo htmlspecialchars($row['fullname']); ?></h3>
                            <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($row['county_location']); ?></p>
                            <p><strong>🥊 Favorite Boxer:</strong> <?php echo htmlspecialchars($row['favorite_boxer']); ?></p>
                            <p><strong>✉️ Contact:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                            
                            <?php if (!empty($row['bio'])): ?>
                                <p style="margin-top:0.8rem; font-size: 0.9rem; font-style: italic;">
                                    "<?php echo htmlspecialchars($row['bio']); ?>"
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #fff; border-radius: 10px;">
                    <h3>No profiles registered yet!</h3>
                    <p>Be the first to join the Kenyan boxing community directory.</p>
                    <a href="register.php" class="btn">Create Your Profile Now</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

  

    <script src="script.js"></script>
</body>
</html>