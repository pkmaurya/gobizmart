<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to view your inquiries.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch Inquiries for the user's businesses
$stmt = $pdo->prepare("
    SELECT i.*, b.name as business_name, b.slug as business_slug 
    FROM inquiries i 
    JOIN businesses b ON i.business_id = b.id 
    WHERE b.user_id = ? 
    ORDER BY i.created_at DESC
");
$stmt->execute([$user_id]);
$inquiries = $stmt->fetchAll();

// Mark as read if ID provided
if (isset($_GET['mark_read'])) {
    $id = filter_var($_GET['mark_read'], FILTER_VALIDATE_INT);
    $pdo->prepare("UPDATE inquiries i JOIN businesses b ON i.business_id = b.id SET i.status = 'read' WHERE i.id = ? AND b.user_id = ?")->execute([$id, $user_id]);
    redirect('inquiries.php');
}

// Delete inquiry
if (isset($_GET['delete'])) {
    $id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    $pdo->prepare("DELETE i FROM inquiries i JOIN businesses b ON i.business_id = b.id WHERE i.id = ? AND b.user_id = ?")->execute([$id, $user_id]);
    setFlash('primary', 'Inquiry removed from your records.');
    redirect('inquiries.php');
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 text-center border-bottom bg-slate text-white">
                        <div class="mb-3 position-relative d-inline-block">
                            <i class="bi bi-person-circle display-4"></i>
                        </div>
                        <h5 class="fw-bold mb-1"><?php echo $_SESSION['username']; ?></h5>
                        <p class="text-white-50 small mb-0">Enterprise Partner</p>
                    </div>
                    <div class="list-group list-group-flush p-2">
                        <a href="dashboard.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1">
                            <i class="bi bi-grid-1x2-fill me-2"></i> Executive Overview
                        </a>
                        <a href="listings.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1">
                            <i class="bi bi-briefcase me-2"></i> My Portfolio
                        </a>
                        <a href="inquiries.php" class="list-group-item list-group-item-action active border-0 rounded-3 mb-1">
                            <i class="bi bi-envelope-check me-2"></i> Business Inquiries
                            <?php 
                            $unread = count(array_filter($inquiries, fn($i) => $i['status'] === 'new'));
                            if($unread > 0): ?>
                                <span class="badge bg-danger rounded-pill float-end"><?php echo $unread; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="reviews.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1">
                            <i class="bi bi-chat-square-quote me-2"></i> Market Feedback
                        </a>
                        <a href="subscriptions.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1">
                            <i class="bi bi-credit-card-2-front me-2"></i> Billing & Plans
                        </a>
                        <a href="../logout.php" class="list-group-item list-group-item-action border-0 rounded-3 text-danger">
                            <i class="bi bi-power me-2"></i> Terminate Session
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Business Leads</h3>
                        <p class="text-muted small">Manage official inquiries from potential partners.</p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-white text-dark shadow-sm border px-3 py-2 rounded-bill">Total Leads: <?php echo count($inquiries); ?></span>
                    </div>
                </div>

                <?php if(empty($inquiries)): ?>
                    <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-5">
                        <div class="py-5">
                            <i class="bi bi-mailbox display-1 text-muted opacity-25 mb-3 d-block"></i>
                            <h4 class="fw-bold">Your inbox is quiet</h4>
                            <p class="text-muted">New inquiries from your business profiles will appear here.</p>
                            <a href="../search.php" class="btn btn-primary rounded-pill px-4 mt-3 shadow-sm">Promote My Listings</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="accordion border-0 shadow-sm rounded-4 overflow-hidden" id="inquiryAccordion">
                        <?php foreach($inquiries as $index => $inq): ?>
                            <div class="accordion-item border-0 border-bottom">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?> <?php echo $inq['status'] === 'new' ? 'bg-primary bg-opacity-10' : 'bg-white'; ?> py-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $inq['id']; ?>" onclick="if('<?php echo $inq['status']; ?>' === 'new') window.location.href='?mark_read=<?php echo $inq['id']; ?>'">
                                        <div class="d-flex w-100 justify-content-between align-items-center pe-3">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <?php if($inq['status'] === 'new'): ?>
                                                        <span class="badge bg-danger rounded-pill p-1"><span class="visually-hidden">New</span></span>
                                                    <?php endif; ?>
                                                    <h6 class="fw-bold mb-0 text-dark"><?php echo $inq['name']; ?></h6>
                                                </div>
                                                <small class="text-muted"><i class="bi bi-briefcase me-1"></i> For: <?php echo $inq['business_name']; ?></small>
                                            </div>
                                            <div class="text-end">
                                                <div class="small fw-bold text-slate"><?php echo date('M d', strtotime($inq['created_at'])); ?></div>
                                                <span class="small text-muted" style="font-size: 0.7rem;"><?php echo date('h:i A', strtotime($inq['created_at'])); ?></span>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse<?php echo $inq['id']; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" data-bs-parent="#inquiryAccordion">
                                    <div class="accordion-body p-4 bg-white">
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <label class="small text-muted fw-bold text-uppercase d-block mb-1">Sender Email</label>
                                                <a href="mailto:<?php echo $inq['email']; ?>" class="fw-bold text-primary text-decoration-none"><i class="bi bi-envelope me-1"></i> <?php echo $inq['email']; ?></a>
                                            </div>
                                            <div class="col-md-6 text-md-end">
                                                <label class="small text-muted fw-bold text-uppercase d-block mb-1">Lead ID</label>
                                                <span class="bg-light px-2 py-1 rounded small border">#GLB-<?php echo str_pad($inq['id'], 5, '0', STR_PAD_LEFT); ?></span>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="small text-muted fw-bold text-uppercase d-block mb-2">Inquiry Subject</label>
                                            <h6 class="fw-bold"><?php echo $inq['subject'] ?: 'Official Inquiry'; ?></h6>
                                        </div>
                                        <div class="p-4 bg-light rounded-4 mb-4">
                                            <label class="small text-muted fw-bold text-uppercase d-block mb-2">Message</label>
                                            <p class="text-secondary mb-0 lh-lg"><?php echo nl2br($inq['message']); ?></p>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4">
                                            <a href="mailto:<?php echo $inq['email']; ?>?subject=RE: <?php echo urlencode($inq['subject']); ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-reply-fill me-1"></i> Reply via Email</a>
                                            <a href="?delete=<?php echo $inq['id']; ?>" class="text-danger small text-decoration-none fw-bold" onclick="return confirm('Archive this inquiry?')"><i class="bi bi-trash me-1"></i> Archive Lead</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.accordion-button:not(.collapsed) { background-color: var(--bs-primary-bg-subtle); color: var(--bs-primary-text); box-shadow: none; }
.accordion-button:focus { box-shadow: none; }
.list-group-item.active { background-color: var(--bs-primary); border-color: var(--bs-primary); }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
