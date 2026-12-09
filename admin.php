<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

$conn = new mysqli("localhost","root","","aura_tours");

if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

// Approve review
if(isset($_POST['approve_id'])){

    $id = intval($_POST['approve_id']);

    $stmt = $conn->prepare("UPDATE reviews SET status='approved' WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: admin.php?tab=reviews");
    exit();
}

// Stats
$totalTourists = $conn->query("SELECT COUNT(*) as c FROM tourist")->fetch_assoc()['c'];
$totalGuides   = $conn->query("SELECT COUNT(*) as c FROM guide")->fetch_assoc()['c'];
$totalReviews  = $conn->query("SELECT COUNT(*) as c FROM reviews")->fetch_assoc()['c'];
$totalVehicles = $conn->query("SELECT COUNT(*) as c FROM vehicle")->fetch_assoc()['c'];

// Active tab
$tab = $_GET['tab'] ?? 'dashboard';

// Data for tabs
$tourists = $conn->query("SELECT * FROM tourist ORDER BY g_id DESC");
$guides   = $conn->query("SELECT * FROM guide ORDER BY id DESC");
$reviews  = $conn->query("SELECT * FROM reviews ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraTours Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:      #0f172a;
            --navy-mid:  #162032;
            --navy-light:#1e2e42;
            --gold:      #ffffff;
            --gold-light:#e2c97e;
            --white:     #f8f5ef;
            --grey:      #6ea1d4;
            --grey-light:#d0d6de;
            --success:   #4caf81;
            --danger:    #e05c5c;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            color: var(--white);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--navy-mid);
            border-right: 1px solid rgba(201,168,76,0.12);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
        }

        .sidebar-brand {
            padding: 32px 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--white);
        }

        .sidebar-brand h1 span { color: var(--gold); }

        .sidebar-brand p {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--grey);
            margin-top: 4px;
        }

        nav.sidebar-nav {
            padding: 20px 0;
            flex: 1;
        }

        .nav-label {
            font-size: 0.6rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--grey);
            padding: 10px 28px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 28px;
            color: var(--grey);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 400;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            color: var(--white);
            background: rgba(255,255,255,0.04);
        }

        .nav-item.active {
            color: var(--gold);
            background: rgba(201,168,76,0.08);
            border-left-color: var(--gold);
            font-weight: 500;
        }

        .nav-item .icon { font-size: 1rem; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 20px 28px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .btn-logout {
            display: block;
            text-align: center;
            padding: 10px;
            background: rgba(224,92,92,0.12);
            border: 1px solid rgba(224,92,92,0.3);
            border-radius: 3px;
            color: var(--danger);
            text-decoration: none;
            font-size: 0.8rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(224,92,92,0.22);
        }

        /* ── MAIN ── */
        .main {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--navy-mid);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 18px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 400;
            color: var(--white);
        }

        .topbar-admin {
            font-size: 0.8rem;
            color: var(--grey);
        }

        .topbar-admin span { color: var(--gold); }

        .content {
            padding: 36px;
            flex: 1;
        }

        /* ── STATS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: var(--navy-mid);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 4px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: border-color 0.2s;
        }

        .stat-card:hover { border-color: rgba(201,168,76,0.3); }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--gold), transparent);
            opacity: 0.5;
        }

        .stat-icon {
            font-size: 1.6rem;
            margin-bottom: 12px;
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--grey);
            margin-top: 4px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* ── SECTION HEADER ── */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .badge {
            background: rgba(201,168,76,0.15);
            color: var(--gold);
            border: 1px solid rgba(201,168,76,0.3);
            border-radius: 20px;
            font-size: 0.7rem;
            padding: 3px 10px;
            letter-spacing: 0.06em;
        }

        /* ── TABLE ── */
        .table-wrap {
            background: var(--navy-mid);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 4px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(201,168,76,0.08);
            border-bottom: 1px solid rgba(201,168,76,0.15);
        }

        th {
            text-align: left;
            padding: 13px 16px;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--gold);
        }

        td {
            padding: 13px 16px;
            font-size: 0.85rem;
            color: var(--grey-light);
            border-bottom: 1px solid rgba(255,255,255,0.04);
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }

        tr:hover td { background: rgba(255,255,255,0.02); }

        .td-name {
            color: var(--white);
            font-weight: 500;
        }

        /* ── BUTTONS ── */
        .btn-delete {
            background: rgba(224,92,92,0.12);
            border: 1px solid rgba(224,92,92,0.3);
            color: var(--danger);
            padding: 6px 14px;
            border-radius: 3px;
            font-size: 0.75rem;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-delete:hover {
            background: rgba(224,92,92,0.25);
            border-color: rgba(224,92,92,0.6);
        }

        /* ── REVIEW CARD ── */
        .review-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 18px;
        }

        .review-card {
            background: var(--navy-mid);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 4px;
            padding: 22px;
            position: relative;
            transition: border-color 0.2s;
        }

        .review-card:hover { border-color: rgba(201,168,76,0.2); }

        .review-card .rc-title {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--white);
            margin-bottom: 6px;
        }

        .review-card .rc-author {
            font-size: 0.75rem;
            color: var(--gold);
            letter-spacing: 0.08em;
            margin-bottom: 10px;
        }

        .review-card .rc-body {
            font-size: 0.83rem;
            color: var(--grey);
            line-height: 1.6;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .review-card .rc-img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 3px;
            margin-bottom: 14px;
        }

        .review-card .rc-date {
            font-size: 0.7rem;
            color: var(--grey);
            margin-bottom: 14px;
        }

        .review-delete {
            position: absolute;
            top: 14px;
            right: 14px;
        }

        .btn-approve{
    margin-top:10px;
    padding:8px 18px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.btn-approve:hover{
    background:#218838;
}

        /* ── EMPTY ── */
        .empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--grey);
            font-size: 0.9rem;
        }

        /* ── SUCCESS MESSAGE ── */
        .flash {
            background: rgba(76,175,129,0.1);
            border: 1px solid rgba(76,175,129,0.3);
            color: var(--success);
            border-radius: 3px;
            padding: 12px 18px;
            margin-bottom: 24px;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>Aura<span>Tours</span></h1>
        <p>Admin Panel</p>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a href="?tab=dashboard" class="nav-item <?= $tab==='dashboard'?'active':'' ?>">
            <span class="icon">◈</span> Dashboard
        </a>
        <a href="?tab=tourists" class="nav-item <?= $tab==='tourists'?'active':'' ?>">
            <span class="icon">✈</span> Tourists
        </a>
        <a href="?tab=guides" class="nav-item <?= $tab==='guides'?'active':'' ?>">
            <span class="icon">🧭</span> Guides
        </a>
        <a href="?tab=reviews" class="nav-item <?= $tab==='reviews'?'active':'' ?>">
            <span class="icon">★</span> Reviews
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="admin_logout.php" class="btn-logout">Logout</a>
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <h2>
            <?php
            $titles = ['dashboard'=>'Dashboard','tourists'=>'Tourists','guides'=>'Guides','reviews'=>'Reviews'];
            echo $titles[$tab] ?? 'Dashboard';
            ?>
        </h2>
        <div class="topbar-admin">Signed in as <span><?= htmlspecialchars($_SESSION['admin_user']) ?></span></div>
    </div>

    <div class="content">
        <?php if (isset($_GET['deleted'])): ?>
            <div class="flash">✓ Record deleted successfully.</div>
        <?php endif; ?>

        <?php if ($tab === 'dashboard'): ?>
        <!-- DASHBOARD -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">✈</div>
                <div class="stat-num"><?= $totalTourists ?></div>
                <div class="stat-label">Registered Tourists</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🧭</div>
                <div class="stat-num"><?= $totalGuides ?></div>
                <div class="stat-label">Registered Guides</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">★</div>
                <div class="stat-num"><?= $totalReviews ?></div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🚗</div>
                <div class="stat-num"><?= $totalVehicles ?></div>
                <div class="stat-label">Vehicles</div>
            </div>
        </div>

        <!-- Recent Tourists -->
        <div class="section-header" style="margin-top:8px">
            <h3>Recent Tourists</h3>
            <a href="?tab=tourists" class="badge">View all →</a>
        </div>
        <div class="table-wrap" style="margin-bottom:28px">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Nationality</th><th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $recent = $conn->query("SELECT * FROM tourist ORDER BY g_id DESC LIMIT 5");
                if ($recent->num_rows > 0):
                    while ($r = $recent->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $r['g_id'] ?></td>
                        <td class="td-name"><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['nationality']) ?></td>
                        <td><?= htmlspecialchars($r['gender']) ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="5" class="empty">No tourists yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Reviews -->
        <div class="section-header">
            <h3>Recent Reviews</h3>
            <a href="?tab=reviews" class="badge">View all →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Author</th><th>Title</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php
                $recReviews = $conn->query("SELECT * FROM reviews ORDER BY id DESC LIMIT 5");
                if ($recReviews->num_rows > 0):
                    while ($r = $recReviews->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td class="td-name"><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['title']) ?></td>
                        <td><?= htmlspecialchars($r['created_at']) ?></td>
                        <td>
                            <a href="admin_delete.php?type=review&id=<?= $r['id'] ?>&ref=dashboard"
                               class="btn-delete"
                               onclick="return confirm('Delete this review?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="5" class="empty">No reviews yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($tab === 'tourists'): ?>
        <!-- TOURISTS TAB -->
        <div class="section-header">
            <h3>All Registered Tourists</h3>
            <span class="badge"><?= $totalTourists ?> total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Passport</th>
                        <th>Nationality</th><th>Gender</th><th>Language</th><th>Address</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($tourists->num_rows > 0):
                    while ($r = $tourists->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['g_id'] ?></td>
                        <td class="td-name"><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['passport']) ?></td>
                        <td><?= htmlspecialchars($r['nationality']) ?></td>
                        <td><?= htmlspecialchars($r['gender']) ?></td>
                        <td><?= htmlspecialchars($r['language']) ?></td>
                        <td><?= htmlspecialchars($r['address']) ?></td>
                        <td>
                            <a href="admin_delete.php?type=tourist&id=<?= $r['g_id'] ?>&ref=tourists"
                               class="btn-delete"
                               onclick="return confirm('Delete this tourist record?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="9"><div class="empty">No tourists registered yet.</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($tab === 'guides'): ?>
        <!-- GUIDES TAB -->
        <div class="section-header">
            <h3>All Registered Guides</h3>
            <span class="badge"><?= $totalGuides ?> total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>NIC</th>
                        <th>Guide ID</th><th>Gender</th><th>Exp (yrs)</th><th>Languages</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($guides->num_rows > 0):
                    while ($r = $guides->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td class="td-name"><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['nic']) ?></td>
                        <td><?= htmlspecialchars($r['guide_id']) ?></td>
                        <td><?= htmlspecialchars($r['gender']) ?></td>
                        <td><?= htmlspecialchars($r['yoe']) ?></td>
                        <td><?= htmlspecialchars($r['languages']) ?></td>
                        <td>
                            <a href="admin_delete.php?type=guide&id=<?= $r['id'] ?>&ref=guides"
                               class="btn-delete"
                               onclick="return confirm('Delete this guide record?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="9"><div class="empty">No guides registered yet.</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($tab === 'reviews'): ?>
        <!-- REVIEWS TAB -->
        <div class="section-header">
            <h3>All Reviews</h3>
            <span class="badge"><?= $totalReviews ?> total</span>
        </div>
        <?php if ($reviews->num_rows > 0): ?>
        <div class="review-grid">
        <?php while ($r = $reviews->fetch_assoc()): ?>
            <div class="review-card">
                <div class="review-delete">
                    <a href="admin_delete.php?type=review&id=<?= $r['id'] ?>&ref=reviews"
                       class="btn-delete"
                       onclick="return confirm('Delete this review?')">✕</a>
                </div>
                <?php if (!empty($r['image_path'])): ?>
                    <img src="<?= htmlspecialchars($r['image_path']) ?>" class="rc-img" alt="review image">
                <?php endif; ?>
                <div class="rc-title">"<?= htmlspecialchars($r['title']) ?>"</div>
                <div class="rc-author">— <?= htmlspecialchars($r['name']) ?></div>
                <div class="rc-body"><?= htmlspecialchars($r['review']) ?></div>
                <div class="rc-date"><?= htmlspecialchars($r['created_at']) ?></div><p>Status:
<strong><?= htmlspecialchars($r['status']) ?></strong>
</p>

<?php if($r['status']=="pending"): ?>

<form method="POST">
    <input type="hidden"
           name="approve_id"
           value="<?= $r['id'] ?>">

    <button type="submit"
            class="btn-approve">
        Approve
    </button>
</form>

<?php endif; ?>
            </div>
        <?php endwhile; ?>
        </div>
        <?php else: ?>
            <div class="empty">No reviews yet.</div>
        <?php endif; ?>

        <?php endif; ?>
    </div><!-- /content -->
</div><!-- /main -->

<?php $conn->close(); ?>
</body>
</html>