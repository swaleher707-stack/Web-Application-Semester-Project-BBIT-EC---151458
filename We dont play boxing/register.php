<?php
require_once 'db.php';

$message = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname       = trim($_POST['fullname']);
    $email          = trim($_POST['email']);
    $user_role      = trim($_POST['user_role']);
    $favorite_boxer = trim($_POST['favorite_boxer']);
    $county_location= trim($_POST['county_location']);
    $bio            = trim($_POST['bio']);

    if (empty($fullname) || empty($email) || empty($user_role) || empty($favorite_boxer)) {
        $message = "⚠️ Server Error: Please complete all required fields.";
        $msgClass = "alert-error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "⚠️ Server Error: Invalid email format provided.";
        $msgClass = "alert-error";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, user_role, favorite_boxer, county_location, bio) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $fullname, $email, $user_role, $favorite_boxer, $county_location, $bio);

        if ($stmt->execute()) {
            $message = "✓ Profile created successfully! You are now listed in the Directory.";
            $msgClass = "alert-success";
        } else {
            if ($conn->errno == 1062) {
                $message = "⚠️ Error: An account with this email already exists.";
            } else {
                $message = "⚠️ Database Error: " . $stmt->error;
            }
            $msgClass = "alert-error";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Profile | Fighter Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">P4P Legends</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="register.php" class="active">Create Profile</a></li>
            <li><a href="profiles.php">Community Directory</a></li>
            <li><button id="theme-toggle" class="nav-btn">Dark Mode</button></li>
        </ul>
    </nav>

    <main>
        <h1>Boxer & Trainer Profile Registration</h1>

        <div class="form-container">
            <div id="js-client-msg" style="display:none;"></div>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $msgClass; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form id="profile-form" action="register.php" method="POST">
                <div class="form-group">
                    <label for="fullname">Full Name *</label>
                    <input type="text" id="fullname" name="fullname" placeholder="e.g. John Ochieng">
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="e.g. john@example.com">
                </div>

                <div class="form-group">
                    <label for="user_role">I am registering as: *</label>
                    <select id="user_role" name="user_role">
                        <option value="" disabled selected>Select your role...</option>
                        <option value="Novice/Beginner">Novice / Beginner Boxer</option>
                        <option value="Amateur/Pro Boxer">Amateur / Professional Boxer</option>
                        <option value="Professional Trainer">Professional Trainer / Coach</option>
                        <option value="Fan">Boxing Fan / Supporter</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="favorite_boxer">Favorite P4P Boxer *</label>
                    <select id="favorite_boxer" name="favorite_boxer">
                        <option value="" disabled selected>Select favorite boxer...</option>
                        
                        <!-- 20 INTERNATIONAL BOXERS -->
                        <optgroup label="🌍 International Legends">
                            <option value="Dimitri Bivol">Dimitri Bivol</option>
                            <option value="Naoya Inoue">Naoya Inoue</option>
                            <option value="Jesse Bam Rodriguez">Jesse "Bam" Rodriguez</option>
                            <option value="Shakur Stevenson">Shakur Stevenson</option>
                            <option value="Oleksandr Usyk">Oleksandr Usyk</option>
                            <option value="Terence Crawford">Terence "Bud" Crawford</option>
                            <option value="Canelo Alvarez">Saúl "Canelo" Álvarez</option>
                            <option value="Gervonta Davis">Gervonta "Tank" Davis</option>
                            <option value="Artur Beterbiev">Artur Beterbiev</option>
                            <option value="Tyson Fury">Tyson Fury</option>
                            <option value="Vasiliy Lomachenko">Vasiliy Lomachenko</option>
                            <option value="Devin Haney">Devin Haney</option>
                            <option value="Teofimo Lopez">Teofimo Lopez</option>
                            <option value="Jaron Ennis">Jaron "Boots" Ennis</option>
                            <option value="David Benavidez">David Benavidez</option>
                            <option value="Anthony Joshua">Anthony Joshua</option>
                            <option value="Errol Spence Jr.">Errol Spence Jr.</option>
                            <option value="Emanuel Navarrete">Emanuel Navarrete</option>
                            <option value="Junto Nakatani">Junto Nakatani</option>
                            <option value="Kenshiro Teraji">Kenshiro Teraji</option>
                        </optgroup>

                        <!-- 20 KENYAN BOXERS -->
                        <optgroup label="🇰🇪 Kenyan Legends & Hit Squad">
                            <option value="Fatuma Zarika">Fatuma "Iron Fist" Zarika</option>
                            <option value="Elly Ajowi">Elly Ajowi Ochola</option>
                            <option value="Nicholas Okoth">Nicholas "Commander" Okoth</option>
                            <option value="Rayton Okwiri">Rayton "Boom Boom" Okwiri</option>
                            <option value="Elizabeth Andiego">Elizabeth Andiego</option>
                            <option value="Boniface Mogunde">Boniface Maina Mogunde</option>
                            <option value="Christine Ongare">Christine Ongare</option>
                            <option value="Hassan Mwakinyo">Hassan Mwakinyo</option>
                            <option value="Philip Waruinge">Philip Waruinge (Olympic Legend)</option>
                            <option value="Robert Wangila">Robert Wangila (Olympic Gold Medalist)</option>
                            <option value="Conjestina Achieng">Conjestina "Hands of Stone" Achieng</option>
                            <option value="David Munyasia">David Munyasia</option>
                            <option value="Edwin Okong'o">Edwin Okong'o</option>
                            <option value="Shaffi Bakari">Shaffi Bakari Hassan</option>
                            <option value="David Karanja">David Karanja</option>
                            <option value="Aminata Seyid">Aminata Seyid</option>
                            <option value="Stacy Ayoma">Stacy Ayoma</option>
                            <option value="George Maina">George Maina</option>
                            <option value="Hitler Lefty">Hitler Lefty</option>
                            <option value="Joshua Wasike">Joshua Wasike</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-group">
                    <label for="county_location">County / Gym Location</label>
                    <input type="text" id="county_location" name="county_location" placeholder="e.g. Nairobi (Kibera Gym)">
                </div>

                <div class="form-group">
                    <label for="bio">Bio / Training Goals / Specialties</label>
                    <textarea id="bio" name="bio" rows="3" placeholder="Describe your experience or what trainers/sparring partners you are looking for..."></textarea>
                </div>

                <button type="submit" class="btn" style="width:100%;">Create & Save Profile</button>
            </form>
        </div>
    </main>

    

    <script src="script.js"></script>
</body>
</html>