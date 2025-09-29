<?php
function displayPortfolioInfo() {
    // === OPTIONAL: Database connection ===
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "portfolio_db";
    $background = "https://external-preview.redd.it/heres-like-100-more-environment-screenshots-in-4k-to-use-as-v0-OdiurmQhB7HNiEZLKdDxwcU_F3qizHXF0Qun8S1RejQ.jpg?auto=webp&s=5469e972b0297a27e7071e86d39ccd48472681bc";

    $conn = @new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        // If DB not available, use static fallback
        $name = "Francois Gabriel P. Osea";
        $title = "Web Developer & Designer";
        $about = "Passionate about creating interactive, dynamic, and user-friendly web applications. 
                  Skilled in modern technologies and frameworks, I bring ideas to life through clean code and innovative design.";
        $skills = ["PHP", "JavaScript", "HTML", "CSS", "React", "MySQL"];
        $email = "frosea@my.cspc.edu.ph.com";
    } else {
        // If DB exists, fetch from table (example schema below)
        $sql = "SELECT * FROM portfolio_info LIMIT 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $title = $row['title'];
            $about = $row['about'];
            $skills = explode(",", $row['skills']); // comma-separated in DB
            $email = $row['email'];
        } else {
            // fallback if table empty
            $name = "Francois Gabriel P. Osea";
            $title = "Web Developer & Designer";
            $about = "Portfolio info not found in DB.";
            $skills = ["PHP", "JavaScript"];
            $email = "frosea@my.cspc.edu.ph.com";
        }
    }

    ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url("<?php echo $background; ?>") no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }
        .portfolio-info {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(0, 0, 0, 0.70);
            border-radius: 12px;
            text-align: center;
        }
        .profile-pic img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 4px solid rgba(128,128,128,0.25); /* gray border 25% opacity */
            object-fit: cover;
            margin-bottom: 1rem;
        }
        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }
        .skill-item {
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid rgba(212, 175, 55, 0.4);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            color: #ffed4e;
        }
        a {
            color: #ffd700;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>

    <section class="portfolio-info">
        <div class="profile-pic">
            <img src="https://scontent.fmnl4-2.fna.fbcdn.net/v/t39.30808-6/515414567_24051363167848034_4206134863690270167_n.jpg?_nc_cat=107&ccb=1-7&_nc_sid=a5f93a&_nc_ohc=JoB7k5Nm90EQ7kNvwErGkEp&_nc_oc=Adm4pf4OBAdFLaonAeQ7QpUmkvV75I0WmF_WrR-mNV9qsvutuolgxwAUAWcpi3p5MyQ5KWoLm886yTrbluMyULRn&_nc_zt=23&_nc_ht=scontent.fmnl4-2.fna&_nc_gid=mJq9TY6m5WM86vVWgSvtlQ&oh=00_AfamAY_C5YY_8pBsnxL_qEpEpMB7cCkwhPT3dM43cv7N_w&oe=68DF11A9" alt="<?php echo $name; ?>">
        </div>

        <h2><?php echo $name; ?></h2>
        <h3><?php echo $title; ?></h3>
        <p><?php echo $about; ?></p>

        <h4>Skills</h4>
        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
                <div class="skill-item"><?php echo htmlspecialchars($skill); ?></div>
            <?php endforeach; ?>
        </div>

        <p><strong>Contact:</strong> 
        <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></p>
    </section>
    <?php
}
?>
