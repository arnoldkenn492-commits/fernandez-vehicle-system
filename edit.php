<?php
declare(strict_types=1);

require_once 'config.php';

function isValidDateStrict(string $dateText): bool {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateText)) return false;
    $dt = DateTime::createFromFormat('Y-m-d', $dateText);
    return $dt !== false && $dt->format('Y-m-d') === $dateText;
}

function validateRental(array $input, array &$errors): array {
    $customer_name = trim((string)($input['customer_name'] ?? ''));
    $vehicle_plate = trim((string)($input['vehicle_plate'] ?? ''));
    $rental_start = trim((string)($input['rental_start'] ?? ''));
    $return_date = trim((string)($input['return_date'] ?? ''));

    if ($customer_name === '') $errors[] = 'Customer name is required.';
    if ($vehicle_plate === '') $errors[] = 'Vehicle plate is required.';
    $startValid = isValidDateStrict($rental_start);
    $returnValid = isValidDateStrict($return_date);
    if (!$startValid) $errors[] = 'Rental start date must be a valid YYYY-MM-DD calendar date.';
    if (!$returnValid) $errors[] = 'Return date must be a valid YYYY-MM-DD calendar date.';
    if ($startValid && $returnValid && $return_date <= $rental_start) {
        $errors[] = 'Return date must be strictly later than rental start date.';
    }

    return [
        'customer_name' => $customer_name,
        'vehicle_plate' => $vehicle_plate,
        'rental_start' => $rental_start,
        'return_date' => $return_date,
    ];
}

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

$errors = [];
$values = $record;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = validateRental($_POST, $errors);
    if (!$errors) {
        $update = $pdo->prepare('UPDATE rentals SET customer_name = :customer_name, vehicle_plate = :vehicle_plate, rental_start = :rental_start, return_date = :return_date WHERE id = :id');
        $update->execute([
            ':customer_name' => $values['customer_name'],
            ':vehicle_plate' => $values['vehicle_plate'],
            ':rental_start' => $values['rental_start'],
            ':return_date' => $values['return_date'],
            ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Vehicle Rental Information System</title>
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
            <h2>Edit Record #<?php echo (int)$id; ?></h2>
            <?php if ($errors): ?>
                <div class="errors" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>
            <form method="post" action="edit.php?id=<?php echo (int)$id; ?>">
                <div class="field">
                    <label for="customer_name">Customer Name</label>
                    <input id="customer_name" name="customer_name" type="text" value="<?php echo htmlspecialchars((string)($values['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="vehicle_plate">Vehicle Plate</label>
                    <input id="vehicle_plate" name="vehicle_plate" type="text" value="<?php echo htmlspecialchars((string)($values['vehicle_plate'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="rental_start">Rental Start Date</label>
                    <input id="rental_start" name="rental_start" type="date" value="<?php echo htmlspecialchars((string)($values['rental_start'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="return_date">Return Date</label>
                    <input id="return_date" name="return_date" type="date" value="<?php echo htmlspecialchars((string)($values['return_date'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <button class="btn" type="submit">Update Record</button>
                <a class="btn btnGhost" href="index.php">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>
