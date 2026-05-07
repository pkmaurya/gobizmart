<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("
    SELECT e.*, b.name as business_name, b.slug as business_slug, b.city 
    FROM business_events e 
    JOIN businesses b ON e.business_id = b.id 
    WHERE e.status = 'upcoming' AND e.event_date >= NOW() 
    ORDER BY e.event_date ASC
");
$events = $stmt->fetchAll();
?>

<div class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Business Events & Webinars</h1>
        <p class="lead opacity-75">Discover upcoming launches, workshops, and networking events near you.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <?php if(empty($events)): ?>
            <div class="col-12 text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-calendar-x display-1 text-muted opacity-25"></i>
                </div>
                <h3 class="fw-bold">No upcoming events found</h3>
                <p class="text-muted">Check back later for new workshops and business launches.</p>
                <a href="search.php" class="btn btn-primary rounded-pill px-4 mt-3">Explore Businesses</a>
            </div>
        <?php else: ?>
            <?php foreach($events as $ev): ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 transition-all hover-up">
                        <div class="row g-0 h-100">
                            <div class="col-sm-4 bg-primary text-white d-flex flex-column align-items-center justify-content-center p-4 text-center">
                                <span class="display-5 fw-bold mb-0"><?php echo date('d', strtotime($ev['event_date'])); ?></span>
                                <span class="text-uppercase fw-bold"><?php echo date('M', strtotime($ev['event_date'])); ?></span>
                                <span class="small opacity-75 mt-1"><?php echo date('Y', strtotime($ev['event_date'])); ?></span>
                                <div class="mt-3 pt-3 border-top border-white border-opacity-25 w-100">
                                    <small class="fw-bold d-block"><?php echo date('h:i A', strtotime($ev['event_date'])); ?></small>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="card-body p-4 d-flex flex-column h-100">
                                    <div class="mb-2">
                                        <span class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-1 small fw-bold" style="font-size: 0.6rem;">Upcoming Event</span>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($ev['event_name']); ?></h4>
                                    <p class="text-primary small fw-bold mb-3">Host: <?php echo htmlspecialchars($ev['business_name']); ?></p>
                                    <p class="text-muted small mb-4 flex-grow-1"><?php echo nl2br(htmlspecialchars(substr($ev['description'], 0, 180))); ?>...</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-light">
                                        <div class="small fw-bold">
                                            <i class="bi bi-geo-alt me-1 text-danger"></i> <?php echo htmlspecialchars($ev['location']); ?>
                                        </div>
                                        <a href="listing.php?id=<?php echo $ev['business_id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">View Host</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
