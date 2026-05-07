<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Get unique conversations where user is either sender or receiver
$stmt = $pdo->prepare("
    SELECT DISTINCT m.business_id, b.name as business_name, b.logo, u.username as owner_name, u.id as owner_id
    FROM messages m
    JOIN businesses b ON m.business_id = b.id
    JOIN users u ON b.user_id = u.id
    WHERE m.sender_id = ? OR m.receiver_id = ?
");
$stmt->execute([$user_id, $user_id]);
$conversations = $stmt->fetchAll();

// Handle active conversation
$active_biz_id = $_GET['compose'] ?? ($_GET['biz'] ?? ($conversations[0]['business_id'] ?? null));
$active_biz = null;

if ($active_biz_id) {
    $stmt = $pdo->prepare("SELECT b.*, u.id as owner_id, u.username as owner_name FROM businesses b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
    $stmt->execute([$active_biz_id]);
    $active_biz = $stmt->fetch();

    if ($active_biz) {
        $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE business_id = ? AND receiver_id = ? AND is_read = 0");
        $stmt->execute([$active_biz_id, $user_id]);
    }
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <?php include __DIR__ . '/sidebar.php'; ?>
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white" style="height: 600px;">
                    <div class="row g-0 h-100">
                        <div class="col-md-4 border-end h-100 d-flex flex-column">
                            <div class="p-3 border-bottom bg-light">
                                <h6 class="fw-bold mb-0">Conversations</h6>
                            </div>
                            <div class="overflow-auto flex-grow-1">
                                <?php if (empty($conversations) && !$active_biz): ?>
                                    <div class="p-4 text-center text-muted small">No active conversations.</div>
                                <?php else: ?>
                                    <?php
                                    $in_list = false;
                                    foreach ($conversations as $c) {
                                        if ($c['business_id'] == $active_biz_id)
                                            $in_list = true;
                                    }
                                    if (!$in_list && $active_biz): ?>
                                        <a href="?biz=<?php echo $active_biz['id']; ?>"
                                            class="d-flex align-items-center p-3 border-bottom text-decoration-none bg-primary bg-opacity-10">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($active_biz['name'], 0, 1)); ?>
                                            </div>
                                            <div class="overflow-hidden">
                                                <h6 class="mb-0 fw-bold text-dark text-truncate">
                                                    <?php echo $active_biz['name']; ?>
                                                </h6>
                                                <small class="text-muted text-truncate d-block">New Conversation</small>
                                            </div>
                                        </a>
                                    <?php endif; ?>

                                    <?php foreach ($conversations as $conv): ?>
                                        <a href="?biz=<?php echo $conv['business_id']; ?>"
                                            class="d-flex align-items-center p-3 border-bottom text-decoration-none <?php echo ($active_biz_id == $conv['business_id']) ? 'bg-primary bg-opacity-10' : 'hover-light'; ?>">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($conv['business_name'], 0, 1)); ?>
                                            </div>
                                            <div class="overflow-hidden">
                                                <h6 class="mb-0 fw-bold text-dark text-truncate">
                                                    <?php echo $conv['business_name']; ?>
                                                </h6>
                                                <small class="text-muted text-truncate d-block">View messages...</small>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-8 h-100 d-flex flex-column">
                            <?php if ($active_biz): ?>
                                <div class="p-3 border-bottom d-flex align-items-center bg-light">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px;">
                                        <?php echo strtoupper(substr($active_biz['name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">
                                            <?php echo $active_biz['name']; ?>
                                        </h6>
                                        <small class="text-muted">Direct Messaging</small>
                                    </div>
                                </div>
                                <div class="flex-grow-1 overflow-auto p-4" id="chat-box" style="background: #f8fafc;">
                                    <div class="text-center text-muted small py-5">Loading messages...</div>
                                </div>
                                <div class="p-3 border-top bg-white">
                                    <form id="chat-form" class="d-flex gap-2">
                                        <input type="hidden" id="business_id" value="<?php echo $active_biz['id']; ?>">
                                        <input type="hidden" id="receiver_id"
                                            value="<?php echo ($active_biz['owner_id'] == $user_id) ? 0 : $active_biz['owner_id']; ?>">
                                        <input type="text" id="message_text"
                                            class="form-control rounded-pill px-4 bg-light border-0"
                                            placeholder="Type your message..." required autocomplete="off">
                                        <button type="submit" class="btn btn-primary rounded-circle shadow-sm"
                                            style="width: 45px; height: 45px;"><i class="bi bi-send-fill"></i></button>
                                    </form>
                                </div>
                                <script>
                                    const chatBox = document.getElementById('chat-box');
                                    const chatForm = document.getElementById('chat-form');
                                    const bizId = document.getElementById('business_id').value;
                                    let isAtBottom = true;
                                    chatBox.addEventListener('scroll', () => { isAtBottom = chatBox.scrollHeight - chatBox.scrollTop <= chatBox.clientHeight + 10; });
                                    function loadMessages() {
                                        fetch(`../api/get_messages.php?business_id=${bizId}`).then(r => r.text()).then(html => {
                                            chatBox.innerHTML = html;
                                            if (isAtBottom) chatBox.scrollTop = chatBox.scrollHeight;
                                        });
                                    }
                                    loadMessages();
                                    setInterval(loadMessages, 3000);
                                    chatForm.addEventListener('submit', function (e) {
                                        e.preventDefault();
                                        const msg = document.getElementById('message_text').value;
                                        const recId = document.getElementById('receiver_id').value;
                                        if (!msg.trim()) return;
                                        const fd = new FormData();
                                        fd.append('business_id', bizId);
                                        fd.append('receiver_id', recId);
                                        fd.append('message', msg);
                                        document.getElementById('message_text').value = '';
                                        fetch('../api/send_message.php', { method: 'POST', body: fd }).then(r => r.json()).then(res => {
                                            if (res.status === 'success') { isAtBottom = true; loadMessages(); }
                                            else alert(res.message);
                                        });
                                    });
                                </script>
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 flex-column text-muted">
                                    <i class="bi bi-chat-dots display-1 mb-3 opacity-25"></i>
                                    <h5>Select a conversation</h5>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-light:hover {
        background-color: #f8f9fa !important;
    }

    .msg-bubble {
        max-width: 75%;
        padding: 10px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
    }

    .msg-sent {
        background: var(--bs-primary);
        color: white;
        border-bottom-right-radius: 5px;
        margin-left: auto;
    }

    .msg-recv {
        background: #e9ecef;
        color: #212529;
        border-bottom-left-radius: 5px;
        margin-right: auto;
    }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>