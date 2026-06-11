<?php
// ── Database Connection ──
$host     = 'localhost';
$dbname   = 'olddream';
$username = 'root';
$password = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

// ── Handle Actions ──
$message = '';

// ADD
if (isset($_POST['action']) && $_POST['action'] === 'add') {
  $categoryID  = $_POST['categoryID'];
  $productCode = trim($_POST['productCode']);
  $productName = trim($_POST['productName']);
  $damageType  = trim($_POST['damageType']);
  $bestAgainst = trim($_POST['bestAgainst']);
  $description = trim($_POST['description']);
  $listPrice   = trim($_POST['listPrice']);

  if ($categoryID && $productCode && $productName && $damageType && $bestAgainst && $description && $listPrice) {
    $stmt = $pdo->prepare("INSERT INTO Products (categoryID, productCode, productName, damageType, bestAgainst, description, listPrice) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$categoryID, $productCode, $productName, $damageType, $bestAgainst, $description, $listPrice]);
    $message = "Item added successfully.";
  } else {
    $message = "Please fill in all fields.";
  }
}

// DELETE
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
  $productID = $_POST['productID'];
  $stmt = $pdo->prepare("DELETE FROM Products WHERE productID = ?");
  $stmt->execute([$productID]);
  $message = "Item deleted.";
}

// UPDATE
if (isset($_POST['action']) && $_POST['action'] === 'update') {
  $productID   = $_POST['productID'];
  $productName = trim($_POST['productName']);
  $damageType  = trim($_POST['damageType']);
  $bestAgainst = trim($_POST['bestAgainst']);
  $description = trim($_POST['description']);
  $listPrice   = trim($_POST['listPrice']);

  if ($productID && $productName && $damageType && $bestAgainst && $description && $listPrice) {
    $stmt = $pdo->prepare("UPDATE Products SET productName=?, damageType=?, bestAgainst=?, description=?, listPrice=? WHERE productID=?");
    $stmt->execute([$productName, $damageType, $bestAgainst, $description, $listPrice, $productID]);
    $message = "Item updated successfully.";
  }
}

// ── Fetch Categories ──
$categories = $pdo->query("SELECT * FROM Categories")->fetchAll(PDO::FETCH_ASSOC);

// ── Sort & Filter ──
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'asc';
$filterCategory = isset($_GET['category']) ? $_GET['category'] : 'all';
$sortOrder = $sort === 'desc' ? 'DESC' : 'ASC';

if ($filterCategory !== 'all') {
  $stmt = $pdo->prepare("SELECT p.*, c.categoryName FROM Products p 
    JOIN Categories c ON p.categoryID = c.categoryID 
    WHERE p.categoryID = ? 
    ORDER BY p.listPrice $sortOrder");
  $stmt->execute([$filterCategory]);
} else {
  $stmt = $pdo->query("SELECT p.*, c.categoryName FROM Products p 
    JOIN Categories c ON p.categoryID = c.categoryID 
    ORDER BY p.listPrice $sortOrder");
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ── Fetch single product for edit ──
$editProduct = null;
if (isset($_GET['edit'])) {
  $stmt = $pdo->prepare("SELECT * FROM Products WHERE productID = ?");
  $stmt->execute([$_GET['edit']]);
  $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ── Image Map ──
$imageMap = [
  'Moonlight Sword'        => 'moonlightsword.jpg',
  'Saw Cleaver'            => 'sawcleaver.jpg',
  'Logarius Wheel'         => 'logariuswheel.jpg',
  'Simons Bowblade'        => 'simonsbowblade.jpg',
  'Rivers of Blood'        => 'riversofblood.jpg',
  'Moon Veil'              => 'moonveil.jpg',
  'Beast Arm'              => 'beastarm.jpg',
  'Malenia Prosthetic Arm' => 'maleniaprostheticarm.jpg',
  'Third Umbilical Cord'   => 'ThirdUmbilicalCord.jpg',
  'Frenzied Coldblood'     => 'frenziedcoldblood.jpg',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Old Dream — Items</title>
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

    <!-- PAGE TITLE -->
    <section class="page-title">
      <h1>Hunter's <span>Armoury</span></h1>
      <p>Know your weapons. Know your enemy.</p>
    </section>

    <!-- MESSAGE -->
    <?php if ($message): ?>
      <div class="shop-message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- CONTROLS -->
    <section class="shop-controls">
      <form method="GET" class="shop-filter">
        <select name="category" onchange="this.form.submit()" class="shop-select">
          <option value="all" <?= $filterCategory === 'all' ? 'selected' : '' ?>>All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['categoryID'] ?>" 
              <?= $filterCategory == $cat['categoryID'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['categoryName']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <input type="hidden" name="sort" value="<?= $sort ?>" />
      </form>

      <div class="shop-sort">
        <a href="?sort=asc&category=<?= $filterCategory ?>" 
          class="sort-btn <?= $sort === 'asc' ? 'active' : '' ?>">
          Price ↑
        </a>
        <a href="?sort=desc&category=<?= $filterCategory ?>" 
          class="sort-btn <?= $sort === 'desc' ? 'active' : '' ?>">
          Price ↓
        </a>
      </div>
    </section>

    <!-- ITEMS GRID -->
    <section class="shop-grid-section">
      <?php if (empty($products)): ?>
        <p style="text-align:center; color:#7a5c1a;">No items found.</p>
      <?php else: ?>
        <div class="shop-grid">
          <?php foreach ($products as $product):
            $img = isset($imageMap[$product['productName']])
              ? 'images/' . $imageMap[$product['productName']]
              : 'images/Logo.png';
          ?>
            <div class="item-card">
              <div class="item-card-img">
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($product['productName']) ?>" />
              </div>
              <div class="item-card-body">
              <h3><?= htmlspecialchars($product['productName']) ?></h3>
             </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Item Details -->
    <section class="item-details-section">
      <h2>Item Details</h2>

      <!-- ADMIN TABLE -->
      <table class="shop-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Item</th>
            <th>Category</th>
            <th>Damage Type</th>
            <th>Best Against</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $product): ?>
            <tr>
              <td><?= htmlspecialchars($product['productCode']) ?></td>
              <td><?= htmlspecialchars($product['productName']) ?></td>
              <td><?= htmlspecialchars($product['categoryName']) ?></td>
              <td><?= htmlspecialchars($product['damageType']) ?></td>
              <td><?= htmlspecialchars($product['bestAgainst']) ?></td>
              <td class="shop-actions">
                <a href="?edit=<?= $product['productID'] ?>&sort=<?= $sort ?>&category=<?= $filterCategory ?>"
                  class="action-btn edit-btn">Edit</a>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="productID" value="<?= $product['productID'] ?>" />
                  <button type="submit" class="action-btn delete-btn"
                    onclick="return confirm('Delete this item?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- ADD / EDIT FORM -->
      <?php if (!$editProduct): ?>
      <div class="shop-form-box">
        <h2>Add New Item</h2>
        <form method="POST">
          <input type="hidden" name="action" value="add" />
          <div class="form-group">
            <label>Category</label>
            <select name="categoryID" class="shop-select" required>
              <option value="">Select category</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['categoryID'] ?>">
                  <?= htmlspecialchars($cat['categoryName']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Item Code</label>
            <input type="text" name="productCode" placeholder="e.g. WPN007" required />
          </div>
          <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="productName" placeholder="e.g. Hunter's Axe" required />
          </div>
          <div class="form-group">
            <label>Damage Type</label>
            <input type="text" name="damageType" placeholder="e.g. Physical / Bleed" required />
          </div>
          <div class="form-group">
            <label>Best Against</label>
            <input type="text" name="bestAgainst" placeholder="e.g. Beasts, Bosses" required />
          </div>
          <div class="form-group">
            <label>Description</label>
            <input type="text" name="description" placeholder="Brief item description" required />
          </div>
          <div class="form-group">
            <label>Rating</label>
            <input type="number" name="listPrice" step="0.01" placeholder="e.g. 8.5" required />
          </div>
          <button type="submit" class="submit-btn">Add Item</button>
        </form>
      </div>

      <?php else: ?>
      <div class="shop-form-box">
        <h2>Edit Item</h2>
        <form method="POST">
          <input type="hidden" name="action" value="update" />
          <input type="hidden" name="productID" value="<?= $editProduct['productID'] ?>" />
          <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="productName"
              value="<?= htmlspecialchars($editProduct['productName']) ?>" required />
          </div>
          <div class="form-group">
            <label>Damage Type</label>
            <input type="text" name="damageType"
              value="<?= htmlspecialchars($editProduct['damageType']) ?>" required />
          </div>
          <div class="form-group">
            <label>Best Against</label>
            <input type="text" name="bestAgainst"
              value="<?= htmlspecialchars($editProduct['bestAgainst']) ?>" required />
          </div>
          <div class="form-group">
            <label>Description</label>
            <input type="text" name="description"
              value="<?= htmlspecialchars($editProduct['description']) ?>" required />
          </div>
          <div class="form-group">
            <label>Rating</label>
            <input type="number" name="listPrice" step="0.01"
              value="<?= $editProduct['listPrice'] ?>" required />
          </div>
          <button type="submit" class="submit-btn">Save Changes</button>
          <a href="shop.php" class="cancel-btn">Cancel</a>
        </form>
      </div>
      <?php endif; ?>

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