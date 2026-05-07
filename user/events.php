<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to access this page.');
    redirect(APP_URL . '/login.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $business_id = (int)$_POST['business_id'];
    $name = sanitize($_POST['event_name']);
    $date = $_POST['event_date'];
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);
    $id = $_POST['id'] ?? null;

    // Verify ownership
    $check = $pdo->prepare("SELECT id FROM businesses WHERE id = ? AND user_id = ?");
    $check->execute([$business_id, $_SESSION['user_id']]);
    if (!$check->fetch()) {
        setFlash('danger', 'Unauthorized action.');
        redirect('events.php');
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE business_events SET event_name = ?, event_date = ?, location = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $date, $location, $description, $id]);
        setFlash('success', 'Event updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO business_events (business_id, event_name, event_date, location, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$business_id, $name, $date, $location, $description]);
        setFlash('success', 'Event added successfully.');
    }
    redirect('events.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE e FROM business_events e JOIN businesses b ON e.business_id = b.id WHERE e.id = ? AND b.user_id = ?")->execute([$id, $_SESSION['user_id']]);
    setFlash('success', 'Event cancelled.');
    redirect('events.php');
}

$my_businesses = $pdo->prepare("SELECT id, name FROM businesses WHERE user_id = ?");
$my_businesses->execute([$_SESSION['user_id']]);
$businesses = $my_businesses->fetchAll();

$stmt = $pdo->prepare("
    SELECT e.*, b.name as business_name 
    FROM business_events e 
    JOIN businesses b ON e.business_id = b.id 
    WHERE b.user_id = ? 
    ORDER BY e.event_date ASC
");
$stmt->execute([$_SESSION['user_id']]);
$events = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Business Events</h2>
                        <p class="text-muted">Publish webinars, product launches, or special business events.</p>
                    </div>
                    <button class="btn btn-dark rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#eventModal">
                        <i class="bi bi-calendar-plus me-1"></i> Post Event
                    </button>
                </div>

                <div class="row g-4">
                    <?php if(empty($events)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-calendar-event display-1 text-muted opacity-25"></i>
                            <p class="mt-3">No upcoming events. Host your first event today!</p>
                        </div>
                    <?php endif; ?>
                    <?php foreach($events as $ev): ?>
                        <div class="col-md-12 col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 transition-all hover-up">
                                <div class="row g-0 h-100">
                                    <div class="col-4 bg-primary text-white d-flex flex-column align-items-center justify-content-center p-3 text-center">
                                        <span class="display-6 fw-bold"><?php echo date('d', strtotime($ev['event_date'])); ?></span>
                                        <span class="text-uppercase small fw-bold"><?php echo date('M', strtotime($ev['event_date'])); ?></span>
                                        <span class="small mt-1"><?php echo date('Y', strtotime($ev['event_date'])); ?></span>
                                    </div>
                                    <div class="col-8">
                                        <div class="card-body p-4 d-flex flex-column h-100">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="fw-bold mb-0 small"><?php echo htmlspecialchars($ev['event_name']); ?></h5>
                                                <a href="?delete=<?php echo $ev['id']; ?>" class="text-danger small" onclick="return confirm('Cancel this event?')"><i class="bi bi-trash"></i></a>
                                            </div>
                                            <small class="text-primary d-block mb-3"><?php echo htmlspecialchars($ev['business_name']); ?></small>
                                            <p class="small text-muted mb-3 flex-grow-1"><?php echo htmlspecialchars(substr($ev['description'], 0, 80)); ?>...</p>
                                            <div class="small text-dark fw-bold">
                                                <i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($ev['location']); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Post New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Host Business</label>
                    <select name="business_id" class="form-select rounded-pill px-3" required>
                        <?php foreach($businesses as $b): ?>
                            <option value="<?php echo $b['id']; ?>"><?php echo $b['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Event Name</label>
                    <input type="text" name="event_name" class="form-control rounded-pill px-3" placeholder="e.g. Annual Tech Expo 2024" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Date & Time</label>
                        <input type="datetime-local" name="event_date" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Location</label>
                        <input type="text" name="location" class="form-control rounded-pill px-3" placeholder="Venue or Online" required>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control rounded-4 px-3" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Post Event</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
