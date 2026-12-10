<?php
declare(strict_types=1);

require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM rentals WHERE id = :id');
$stmt->execute([':id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare('DELETE FROM rentals WHERE id = :id');
    $del->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Record | Vehicle Rental Information System</title>
    <style>        :root {
            --bg: #090A0C;
            --surface: #121418;
            --elevated: #1B1E24;
            --ink: #F1F3F5;
            --muted: #98A0AB;
            --border: rgba(241, 243, 245, 0.12);
            --borderStrong: rgba(241, 243, 245, 0.28);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Segoe UI', system-ui, sans-serif; line-height: 1.6; }
        .topBar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1.05rem 1.5rem; }
        .topBarInner { max-width: 980px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.75rem; }
        .topBar h1 { margin: 0; font-size: 1.25rem; letter-spacing: -0.02em; }
        .topBar a { color: var(--ink); text-decoration: none; border: 1px solid var(--border); background: var(--elevated); padding: 0.4rem 0.85rem; border-radius: 6px; font-size: 0.85rem; }
        .topBar a:hover { border-color: var(--borderStrong); }
        .wrap { max-width: 980px; margin: 1.75rem auto; padding: 0 1.25rem 3rem; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; }
        .actionsBar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.75rem; margin-bottom: 1.1rem; }
        .btn { display: inline-block; padding: 0.55rem 1rem; border-radius: 6px; background: var(--ink); color: var(--bg); text-decoration: none; border: 1px solid var(--ink); font: inherit; font-size: 0.88rem; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #DCE0E6; }
        .btnGhost { background: var(--elevated); color: var(--ink); border-color: var(--border); }
        .btnGhost:hover { border-color: var(--borderStrong); }
        .btnDanger { background: #2D1A1D; color: #F8D7DA; border-color: #6E3239; }
        .btnDanger:hover { background: #3E2126; }
        table { width: 100%; border-collapse: collapse; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
        th, td { text-align: left; padding: 0.68rem 0.8rem; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        th { background: var(--elevated); color: var(--muted); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .rowLinks a { margin-right: 0.75rem; color: var(--ink); font-weight: 500; text-decoration: underline; text-underline-offset: 3px; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-weight: 600; margin-bottom: 0.32rem; font-size: 0.9rem; }
        .field input, .field select { width: 100%; padding: 0.6rem 0.78rem; border: 1px solid var(--borderStrong); border-radius: 6px; background: var(--bg); color: var(--ink); font: inherit; }
        .errors { background: #241618; border: 1px solid #6E3239; color: #F8D7DA; padding: 0.9rem 1.05rem; border-radius: 8px; margin-bottom: 1.1rem; }
        .errors ul { margin: 0.35rem 0 0; padding-left: 1.2rem; }
        .detailList { margin: 0 0 1.4rem; padding: 0; list-style: none; }
        .detailList li { display: flex; justify-content: space-between; gap: 1rem; padding: 0.65rem 0; border-bottom: 1px solid var(--border); }
        .detailList li span { color: var(--muted); }
</style>
</head>
<body>
    <header class="topBar">
        <div class="topBarInner">
            <h1>Vehicle Rental Information System</h1>
            <a href="index.php">Back to List</a>
        </div>
    </header>
    <main class="wrap">
        <section class="panel">
            <h2>Confirm Deletion</h2>
            <p>Are you sure you want to permanently delete record #<?php echo (int)$record['id']; ?>?</p>
            <ul class="detailList">
                <li><span>ID</span><strong><?php echo (int)$record['id']; ?></strong></li>
                <li><span>Customer Name</span><strong><?php echo htmlspecialchars((string)$record['customer_name'], ENT_QUOTES, 'UTF-8'); ?></strong></li>
                <li><span>Vehicle Plate</span><strong><?php echo htmlspecialchars((string)$record['vehicle_plate'], ENT_QUOTES, 'UTF-8'); ?></strong></li>
                <li><span>Rental Start Date</span><strong><?php echo htmlspecialchars((string)$record['rental_start'], ENT_QUOTES, 'UTF-8'); ?></strong></li>
                <li><span>Return Date</span><strong><?php echo htmlspecialchars((string)$record['return_date'], ENT_QUOTES, 'UTF-8'); ?></strong></li>
            </ul>
            <form method="post" action="delete.php?id=<?php echo (int)$record['id']; ?>">
                <button class="btn btnDanger" type="submit">Confirm Delete</button>
                <a class="btn btnGhost" href="index.php">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>
