<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN FAQ MANAGEMENT PAGE
 * Complete CRUD control for Home Page & Contact Page FAQ items.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle FAQ CRUD Actions (Post/Redirect/Get pattern to prevent resubmission)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['faq_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: faqs.php");
        exit();
    }
    if (isset($_POST['action_create_faq'])) {
        $created = $contentRepo->createFaq($_POST);
        $_SESSION['faq_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New FAQ item created successfully.']
            : ['type' => 'danger', 'msg' => 'Failed to create FAQ item. Please ensure the database connection is active.'];
    } elseif (isset($_POST['action_update_faq'])) {
        $updated = $contentRepo->updateFaq($_POST['faq_id'], $_POST);
        $_SESSION['faq_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'FAQ item updated successfully.']
            : ['type' => 'danger', 'msg' => 'Failed to update FAQ item.'];
    } elseif (isset($_POST['action_toggle_faq_status'])) {
        $updated = $contentRepo->updateFaqStatus($_POST['faq_id'], $_POST['status']);
        $_SESSION['faq_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'FAQ status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update FAQ status.'];
    } elseif (isset($_POST['action_delete_faq'])) {
        $deleted = $contentRepo->deleteFaq($_POST['faq_id']);
        $_SESSION['faq_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'FAQ item deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete FAQ item.'];
    }
    // PRG: Redirect to prevent form resubmission on refresh
    header("Location: faqs.php");
    exit();
}

// Read flash feedback from session (set during POST, consumed on GET)
if (isset($_SESSION['faq_feedback'])) {
    $adminFeedback = $_SESSION['faq_feedback'];
    unset($_SESSION['faq_feedback']);
}

// Fetch all FAQs (active + inactive)
$allFaqs = $contentRepo->getFaqs(false);

// Compute summary stats
$totalFaqs    = count($allFaqs);
$activeFaqs   = count(array_filter($allFaqs, fn($f) => !isset($f['is_active']) || $f['is_active']));
$inactiveFaqs = $totalFaqs - $activeFaqs;
$categories   = count(array_unique(array_map(fn($f) => $f['category'] ?? 'General', $allFaqs)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Management — GILT EDGE ARCHITECTS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-ivory: #FBF9F5;
            --bg-dark: #141413;
            --accent-terracotta: #C26D47;
            --border-subtle: rgba(26, 25, 24, 0.1);
        }
        body {
            background-color: var(--bg-ivory);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1A1918;
        }
        .admin-sidebar {
            background: var(--bg-dark);
            color: #FFFFFF;
            min-height: 100vh;
            padding: 32px 24px;
        }
        .admin-brand {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #FFFFFF;
            margin-bottom: 2rem;
            display: block;
            text-decoration: none;
        }
        .admin-nav-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }
        .admin-nav-link:hover, .admin-nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
        }
        .font-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .stat-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
        }
        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--accent-terracotta);
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #686663;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .faq-answer-preview {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease;
        }
        .faq-answer-preview.expanded {
            max-height: 500px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
                <!-- Sidebar Navigation -->
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="col-lg-10 p-4 p-md-5">

            <!-- Feedback Alert -->
            <?php if (!empty($adminFeedback)): ?>
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
                    <i class="fa-solid fa-info-circle me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-5">
                <div>
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">FAQ Management</li>
                        </ol>
                    </nav>
                    <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill fw-semibold mb-2">FAQ CONTENT MANAGEMENT</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Home Page FAQs</h1>
                    <p class="text-muted mb-0">Manage FAQ items displayed on the Home Page and Contact Page.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <a href="../#faqs" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-eye me-1"></i> View Live FAQs
                    </a>
                    <button type="button" class="btn btn-dark rounded-3 px-3 py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddFaq">
                        <i class="fa-solid fa-plus me-1"></i> Add New FAQ
                    </button>
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalFaqs; ?></div>
                        <div class="stat-label">Total FAQs</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $activeFaqs; ?></div>
                        <div class="stat-label">Active</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $inactiveFaqs; ?></div>
                        <div class="stat-label">Inactive</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $categories; ?></div>
                        <div class="stat-label">Categories</div>
                    </div>
                </div>
            </div>

            <!-- FAQ Management Table -->
            <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <h3 class="font-serif fw-bold h4 mb-0">All FAQ Items</h3>
                        <p class="text-muted small mb-0 mt-1">Click on any answer preview to expand the full text.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="width: 120px;">Category</th>
                                <th>Question</th>
                                <th style="width: 80px;">Order</th>
                                <th style="width: 90px;">Status</th>
                                <th style="width: 170px;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allFaqs)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-circle-question fs-1 text-muted d-block mb-3" style="opacity: 0.3;"></i>
                                        No FAQ items found. Click <strong>"Add New FAQ"</strong> to create your first entry.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allFaqs as $index => $faqItem): ?>
                                    <tr>
                                        <td class="text-muted fw-semibold"><?= $index + 1; ?></td>
                                        <td><span class="badge bg-secondary-subtle text-dark px-2 py-1"><?= htmlspecialchars($faqItem['category'] ?? 'General'); ?></span></td>
                                        <td>
                                            <div class="fw-bold mb-1"><?= htmlspecialchars($faqItem['question']); ?></div>
                                            <div class="faq-answer-preview" id="answerPreview<?= $faqItem['id'] ?? ($index + 1); ?>">
                                                <small class="text-muted" style="line-height: 1.6; display: block; padding: 8px 0;"><?= nl2br(htmlspecialchars($faqItem['answer'])); ?></small>
                                            </div>
                                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none small" onclick="toggleAnswer('answerPreview<?= $faqItem['id'] ?? ($index + 1); ?>', this)">
                                                <i class="fa-solid fa-chevron-down me-1" style="font-size: 0.65rem;"></i> Show answer
                                            </button>
                                        </td>
                                        <td><span class="badge bg-light text-dark border fw-semibold"><?= intval($faqItem['display_order'] ?? 0); ?></span></td>
                                        <td>
                                            <?php if (!isset($faqItem['is_active']) || $faqItem['is_active']): ?>
                                                <span class="badge bg-success px-2 py-1">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary px-2 py-1">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <!-- Edit Button -->
                                            <button type="button"
                                                    class="btn btn-outline-primary btn-sm me-1"
                                                    title="Edit FAQ"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditFaq"
                                                    data-faq-id="<?= $faqItem['id'] ?? ''; ?>"
                                                    data-faq-question="<?= htmlspecialchars($faqItem['question'], ENT_QUOTES); ?>"
                                                    data-faq-answer="<?= htmlspecialchars($faqItem['answer'], ENT_QUOTES); ?>"
                                                    data-faq-category="<?= htmlspecialchars($faqItem['category'] ?? 'General', ENT_QUOTES); ?>"
                                                    data-faq-order="<?= intval($faqItem['display_order'] ?? 0); ?>"
                                                    onclick="populateEditModal(this)">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <!-- Toggle Status -->
                                            <form action="faqs.php" method="POST" class="d-inline">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="faq_id" value="<?= $faqItem['id']; ?>">
                                                <input type="hidden" name="status" value="<?= (isset($faqItem['is_active']) && $faqItem['is_active']) ? 0 : 1; ?>">
                                                <button type="submit" name="action_toggle_faq_status" class="btn btn-outline-<?= (isset($faqItem['is_active']) && $faqItem['is_active']) ? 'warning' : 'success'; ?> btn-sm me-1" title="<?= (isset($faqItem['is_active']) && $faqItem['is_active']) ? 'Deactivate' : 'Activate'; ?>">
                                                    <i class="fa-solid fa-power-off"></i>
                                                </button>
                                            </form>
                                            <!-- Delete -->
                                            <form action="faqs.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete this FAQ item?');">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="faq_id" value="<?= $faqItem['id']; ?>">
                                                <button type="submit" name="action_delete_faq" class="btn btn-outline-danger btn-sm" title="Delete FAQ">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Info Note -->
            <div class="alert alert-light border rounded-3 mb-4">
                <i class="fa-solid fa-circle-info text-info me-2"></i>
                <strong>Note:</strong> FAQ items are displayed on both the <strong>Home Page</strong> (<code>/#faqs</code>) and the <strong>Contact Page</strong> (<code>/contact#contact-faq</code>). Changes made here will update both pages instantly.
            </div>

        </div>
    </div>
</div>

<!-- Modal: Add New FAQ -->
<div class="modal fade" id="modalAddFaq" tabindex="-1" aria-labelledby="modalAddFaqLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="faqs.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_create_faq" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold" id="modalAddFaqLabel">Create New FAQ Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Question <span class="text-danger">*</span></label>
                            <input type="text" name="question" class="form-control" placeholder="E.g., What architectural approvals do you manage?" maxlength="500" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="Consultation / Execution / General" value="General">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Detailed Answer <span class="text-danger">*</span></label>
                            <textarea name="answer" class="form-control" rows="5" placeholder="Provide a detailed, clear answer that addresses the client's question comprehensively..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check me-1"></i> Save FAQ Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit FAQ -->
<div class="modal fade" id="modalEditFaq" tabindex="-1" aria-labelledby="modalEditFaqLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="faqs.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_faq" value="1">
                <input type="hidden" name="faq_id" id="editFaqId" value="">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold" id="modalEditFaqLabel">Edit FAQ Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Question <span class="text-danger">*</span></label>
                            <input type="text" name="question" id="editFaqQuestion" class="form-control" maxlength="500" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Category</label>
                            <input type="text" name="category" id="editFaqCategory" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Display Order</label>
                            <input type="number" name="display_order" id="editFaqOrder" class="form-control" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Detailed Answer <span class="text-danger">*</span></label>
                            <textarea name="answer" id="editFaqAnswer" class="form-control" rows="5" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check me-1"></i> Update FAQ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Populate Edit Modal with data-* attributes from the triggering button
    function populateEditModal(btn) {
        document.getElementById('editFaqId').value       = btn.getAttribute('data-faq-id');
        document.getElementById('editFaqQuestion').value = btn.getAttribute('data-faq-question');
        document.getElementById('editFaqAnswer').value   = btn.getAttribute('data-faq-answer');
        document.getElementById('editFaqCategory').value = btn.getAttribute('data-faq-category');
        document.getElementById('editFaqOrder').value    = btn.getAttribute('data-faq-order');
    }

    // Toggle answer preview expand/collapse
    function toggleAnswer(elementId, btn) {
        var el = document.getElementById(elementId);
        if (el.classList.contains('expanded')) {
            el.classList.remove('expanded');
            btn.innerHTML = '<i class="fa-solid fa-chevron-down me-1" style="font-size: 0.65rem;"></i> Show answer';
        } else {
            el.classList.add('expanded');
            btn.innerHTML = '<i class="fa-solid fa-chevron-up me-1" style="font-size: 0.65rem;"></i> Hide answer';
        }
    }
</script>
</body>
</html>
