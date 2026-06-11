<?php
$host   = 'localhost';
$dbname = 'olddream';
$dbuser = 'root';
$dbpass = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $dbuser, $dbpass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  $members = [];
}

// Handle leave clan FIRST before fetching
if (isset($_POST['action']) && $_POST['action'] === 'leave') {
  $userID = $_POST['userID'];
  $stmt = $pdo->prepare("DELETE FROM Users WHERE userID = ?");
  $stmt->execute([$userID]);
}

// Then fetch updated members list
$members = $pdo->query("SELECT * FROM Users ORDER BY joinedDate ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Old Dream — Members</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<div class="page-transition-overlay" id="pageOverlay"></div>

  <header>
    <img src="images/Logo.png" alt="The Old Dream Logo" />
    <p>The one from the prophecy</p>
  </header>

  <nav>
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="members.php">Members</a></li>
      <li><a href="games.html">Games</a></li>
      <li><a href="shop.php">Items</a></li>
      <li><a href="leaderboard.html">Leaderboard</a></li>
      <li><a href="about.html">About</a></li>
    </ul>
  </nav>

  <!-- ACCESSIBILITY TOOLBAR -->
  <div class="accessibility-bar" role="toolbar" aria-label="Accessibility options">
    <button class="access-btn" id="ttsBtn" onclick="toggleTTS()"
      title="Text to Speech" aria-label="Toggle text to speech">
      🔊 Read Aloud
    </button>
    <button class="access-btn" id="contrastBtn" onclick="toggleContrast()"
      title="High Contrast" aria-label="Toggle high contrast mode">
      ◐ High Contrast
    </button>
  </div>

  <main>

    <section class="page-title">
      <h1>The <span>Brotherhood</span></h1>
      <p>Those who answered the call of the Old Dream</p>
    </section>

    <!-- CORE MEMBER CARDS — always shown -->
    <section class="members-cards">

      <div class="member-card">
        <img src="images/member1.jpg" alt="Member Insignificant Character" />
        <div class="member-info">
          <h3>Insignificant Character</h3>
          <span class="member-role">Clan Master</span>
          <span class="member-status online">Online</span>
        </div>
      </div>

      <div class="member-card">
        <img src="images/member2.jpg" alt="Member The Pirate King" />
        <div class="member-info">
          <h3>The Pirate King</h3>
          <span class="member-role">Officer</span>
          <span class="member-status online">Online</span>
        </div>
      </div>

      <div class="member-card">
        <img src="images/member3.jpg" alt="Member 8 Handed Sword Sila" />
        <div class="member-info">
          <h3>8 Handed Sword Sila</h3>
          <span class="member-role">Officer</span>
          <span class="member-status offline">Offline</span>
        </div>
      </div>

      <div class="member-card">
        <img src="images/member4.jpg" alt="Member Ghost of Uchiha" />
        <div class="member-info">
          <h3>Ghost of Uchiha</h3>
          <span class="member-role">Hunter</span>
          <span class="member-status online">Online</span>
        </div>
      </div>

      <div class="member-card">
        <img src="images/member5.jpg" alt="Member The Fool" />
        <div class="member-info">
          <h3>The Fool</h3>
          <span class="member-role">Hunter</span>
          <span class="member-status offline">Offline</span>
        </div>
      </div>

      <div class="member-card">
        <img src="images/member6.jpg" alt="Member Harbringer" />
        <div class="member-info">
          <h3>Harbringer</h3>
          <span class="member-role">Initiate</span>
          <span class="member-status online">Online</span>
        </div>
      </div>

    </section>

    <!-- CLAN ROSTER TABLE -->
    <section class="members-table-section">
      <h2>Clan Roster</h2>
      <table class="members-table">
        <thead>
  <tr>
    <th>#</th>
    <th>Username</th>
    <th>Role</th>
    <th></th>
  </tr>
</thead>
        <tbody>
          <!-- Core members always shown -->
          <tr><td>1</td><td>Insignificant Character</td><td>Clan Master</td></tr>
          <tr><td>2</td><td>The Pirate King</td><td>Officer</td></tr>
          <tr><td>3</td><td>8 Handed Sword Sila</td><td>Officer</td></tr>
          <tr><td>4</td><td>Ghost of Uchiha</td><td>Hunter</td></tr>
          <tr><td>5</td><td>The Fool</td><td>Hunter</td></tr>
          <tr><td>6</td><td>Harbringer</td><td>Initiate</td></tr>

          <!-- Dynamic members from database -->
<?php if (!empty($members)): ?>
  <?php foreach ($members as $i => $member): ?>
    <tr>
      <td><?= $i + 7 ?></td>
      <td><?= htmlspecialchars($member['username']) ?></td>
      <td><?= htmlspecialchars($member['role']) ?></td>
      <td>
        <form method="POST" style="display:inline;">
          <input type="hidden" name="action" value="leave" />
          <input type="hidden" name="userID" value="<?= $member['userID'] ?>" />
          <button type="submit" class="action-btn delete-btn"
            onclick="return confirm('Are you sure you want to leave the clan?')">
            Leave Clan
          </button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
<?php endif; ?>
        </tbody>
      </table>
    </section>

    <section class="ranks-section">
      <h2>Clan Ranks</h2>
      <p>Progress through the ranks by proving your worth in battle:</p>
      <ol class="ranks-list">
        <li><strong>Clan Master</strong> — Supreme leader of The Old Dream</li>
        <li><strong>Officer</strong> — Trusted veterans who manage the clan</li>
        <li><strong>Hunter</strong> — Full members who have completed trials</li>
        <li><strong>Initiate</strong> — New members undergoing trials</li>
        <li><strong>Dreamer</strong> — Those who have just joined the dream</li>
      </ol>
    </section>

    <section class="external-section">
      <p>Want to learn more about the worlds we hunt in?</p>
      <a href="https://www.fromsoftware.jp/ww/" target="_blank" class="external-link">
        Visit FromSoftware — Creators of Elden Ring & Bloodborne ↗
      </a>
    </section>

  </main>

  <footer>
    <p>Follow us: Discord | Twitch | YouTube</p>
    <p>We acknowledge the Traditional Owners of the land on which this website
    was created and pay our respects to Elders past and present.</p>
    <p>&copy; 2025 The Old Dream. All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>

</body>
</html>