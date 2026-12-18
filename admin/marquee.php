<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN MARQUEE TICKER MANAGEMENT
 * Full CRUD control for Home Page Marquee Ticker items.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle CRUD Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['marquee_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: marquee.php");
        exit();
    }
    if (isset($_POST['action_create_marquee'])) {
        $created = $contentRepo->createMarqueeItem($_POST);
        $_SESSION['marquee_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New Marquee ticker item created successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to create Marquee ticker item. Please enter valid text.'];
    } elseif (isset($_POST['action_update_marquee'])) {
        $updated = $contentRepo->updateMarqueeItem($_POST['item_id'], $_POST);
        $_SESSION['marquee_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Marquee item updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update Marquee item.'];
    } elseif (isset($_POST['action_toggle_marquee_status'])) {
        $updated = $contentRepo->toggleMarqueeStatus($_POST['item_id'], $_POST['status']);
        $_SESSION['marquee_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Marquee item status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update item status.'];
    } elseif (isset($_POST['action_delete_marquee'])) {
        $deleted = $contentRepo->deleteMarqueeItem($_POST['item_id']);
        $_SESSION['marquee_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Marquee item deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete Marquee item.'];
    }

    header("Location: marquee.php");
    exit();
}

// Read flash feedback
if (isset($_SESSION['marquee_feedback'])) {
    $adminFeedback = $_SESSION['marquee_feedback'];
    unset($_SESSION['marquee_feedback']);
}

// Fetch all marquee items (active + inactive)
$allMarqueeItems = $contentRepo->getAllMarqueeItems(false);
$activeTickerTexts = $contentRepo->getMarqueeItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Marquee Ticker — Gilt Edge Architects Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-ivory: #FBF9F5;
            --bg-dark: #141413;
            --accent-terracotta: #C26D47;
            --accent-gold: #C2A05D;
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
        .settings-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        .btn-terracotta {
            background-color: var(--accent-terracotta);
            color: #FFFFFF;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }
        .btn-terracotta:hover {
            opacity: 0.9;
            color: #FFFFFF;
        }

        /* Live Marquee Ticker Preview */
        .marquee-preview-container {
            background-color: var(--bg-dark);
            color: #FFFFFF;
            border-radius: 12px;
            padding: 18px 0;
            overflow: hidden;
            position: relative;
            margin-bottom: 28px;
        }
        .marquee-preview-track {
            display: flex;
            width: max-content;
            animation: marqueeAnimation 24s linear infinite;
        }
        .marquee-preview-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding-right: 2.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.25em;
            text-transform: uppercase;
        }
        .marquee-preview-symbol {
            color: var(--accent-terracotta);
            font-size: 0.75rem;
        }
        @keyframes marqueeAnimation {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-serif fw-bold mb-1">Home Marquee Ticker Controls</h2>
                    <p class="text-muted small mb-0">Manage running marquee ticker items displayed below the hero section on the homepage.</p>
                </div>
                <a href="../#hero" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-eye me-1"></i> View Live Ticker
                </a>
            </div>

            <!-- Live Ticker Bar Preview -->
            <div class="marquee-preview-container shadow-sm">
                <div class="marquee-preview-track">
                    <?php for ($loop = 0; $loop < 2; $loop++): ?>
                        <?php foreach ($activeTickerTexts as $t): ?>
                            <div class="marquee-preview-item">
                                <span><?= htmlspecialchars($t); ?></span>
                                <i class="fa-solid fa-star-of-life marquee-preview-symbol"></i>
                            </div>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="row">
                <!-- Add New Item Form Card -->
                <div class="col-lg-4">
                    <div class="settings-card">
                        <h5 class="font-serif fw-bold mb-3"><i class="fa-solid fa-plus-circle text-success me-2"></i> Add Ticker Item</h5>
                        <form action="marquee.php" method="POST">
                            <?= csrfField(); ?>
                            <input type="hidden" name="action_create_marquee" value="1">
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Item Text</label>
                                <input type="text" name="item_text" class="form-control" placeholder="e.g., LIGHTING ARTISTRY" required>
                                <div class="form-text">Will be automatically uppercase styled on the site.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Display Order</label>
                                <input type="number" name="display_order" class="form-control" value="<?= count($allMarqueeItems) + 1; ?>" min="1" required>
                            </div>

                            <button type="submit" class="btn btn-terracotta w-100">
                                <i class="fa-solid fa-plus me-1"></i> Add Marquee Item
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Ticker Items Data Table -->
                <div class="col-lg-8">
                    <div class="settings-card p-0 overflow-hidden">
                        <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
                            <h5 class="font-serif fw-bold mb-0">Active & Inactive Ticker Items (<?= count($allMarqueeItems); ?>)</h5>
                            <span class="badge bg-secondary"><?= count($activeTickerTexts); ?> Currently Live</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">Order</th>
                                        <th>Ticker Text</th>
                                        <th style="width: 120px;">Status</th>
                                        <th style="width: 160px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($allMarqueeItems)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">No marquee ticker items found. Add one on the left.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($allMarqueeItems as $item): ?>
                                            <tr>
                                                <td class="fw-bold text-muted">#<?= $item['display_order']; ?></td>
                                                <td>
                                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($item['item_text']); ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($item['is_active']): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <!-- Toggle Status Form -->
                                                        <form action="marquee.php" method="POST" class="d-inline">
                                                            <?= csrfField(); ?>
                                                            <input type="hidden" name="action_toggle_marquee_status" value="1">
                                                            <input type="hidden" name="item_id" value="<?= $item['id']; ?>">
                                                            <input type="hidden" name="status" value="<?= $item['is_active'] ? 0 : 1; ?>">
                                                            <button type="submit" class="btn btn-outline-<?= $item['is_active'] ? 'secondary' : 'success'; ?>" title="<?= $item['is_active'] ? 'Deactivate' : 'Activate'; ?>">
                                                                <i class="fa-solid fa-<?= $item['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                            </button>
                                                        </form>

                                                        <!-- Edit Button (Triggers Modal) -->
                                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $item['id']; ?>" title="Edit Item">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>

                                                        <!-- Delete Form -->
                                                        <form action="marquee.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this marquee item?');">
                                                            <?= csrfField(); ?>
                                                            <input type="hidden" name="action_delete_marquee" value="1">
                                                            <input type="hidden" name="item_id" value="<?= $item['id']; ?>">
                                                            <button type="submit" class="btn btn-outline-danger" title="Delete Item">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>

                                                    <!-- Edit Modal for Item -->
                                                    <div class="modal fade text-start" id="editModal<?= $item['id']; ?>" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content rounded-4 border-0 shadow">
                                                                <form action="marquee.php" method="POST">
                                                                    <?= csrfField(); ?>
                                                                    <input type="hidden" name="action_update_marquee" value="1">
                                                                    <input type="hidden" name="item_id" value="<?= $item['id']; ?>">
                                                                    
                                                                    <div class="modal-header border-bottom">
                                                                        <h5 class="modal-title font-serif fw-bold">Edit Marquee Item</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-semibold">Item Text</label>
                                                                            <input type="text" name="item_text" class="form-control" value="<?= htmlspecialchars($item['item_text']); ?>" required>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-semibold">Display Order</label>
                                                                            <input type="number" name="display_order" class="form-control" value="<?= $item['display_order']; ?>" min="1" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer border-top">
                                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit" class="btn btn-terracotta">Save Changes</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
