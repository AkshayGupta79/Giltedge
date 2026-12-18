<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN CLIENT PROJECT INQUIRIES MANAGEMENT
 * Dedicated admin console for reviewing client leads, consultation requests, budget ranges, and project briefs.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = $_SESSION['inquiries_feedback'] ?? null;
unset($_SESSION['inquiries_feedback']);

// Handle Admin Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['inquiries_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: inquiries.php");
        exit();
    }

    if (isset($_POST['action_update_inquiry_status'])) {
        $updated = $contentRepo->updateContactInquiryStatus($_POST['inquiry_id'], $_POST['status']);
        $_SESSION['inquiries_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Client inquiry status updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update inquiry status.'];
    } elseif (isset($_POST['action_delete_inquiry'])) {
        $deleted = $contentRepo->deleteContactInquiry($_POST['inquiry_id']);
        $_SESSION['inquiries_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Client inquiry record deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete inquiry record.'];
    }

    header("Location: inquiries.php");
    exit();
}

// Fetch All Inquiries
$allInquiries = $contentRepo->getContactInquiries();

// Filter Inquiries by Status Parameter if passed (?status=New, ?status=In Discussion, etc.)
$currentFilter = isset($_GET['status']) ? trim($_GET['status']) : 'all';
$filteredInquiries = $allInquiries;
if ($currentFilter !== 'all' && !empty($currentFilter)) {
    $filteredInquiries = array_filter($allInquiries, function($item) use ($currentFilter) {
        return strtolower(trim($item['status'])) === strtolower($currentFilter);
    });
}

// Calculate Statistics
$totalInquiries      = count($allInquiries);
$newCount            = count(array_filter($allInquiries, fn($e) => strtolower($e['status']) === 'new'));
$contactedCount      = count(array_filter($allInquiries, fn($e) => strtolower($e['status']) === 'contacted'));
$inDiscussionCount   = count(array_filter($allInquiries, fn($e) => strtolower($e['status']) === 'in discussion'));
$convertedCount      = count(array_filter($allInquiries, fn($e) => strtolower($e['status']) === 'converted'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GILT EDGE ARCHITECTS — Client Project Inquiries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-ivory: #FBF9F5;
            --bg-dark: #141413;
            --accent-terracotta: #C26D47;
            --accent-gold: #D4AF37;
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
        .admin-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 24px;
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
        .table-custom {
            vertical-align: middle;
        }
        .table-custom th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #686663;
            font-weight: 700;
            background: #FAF7F2;
            border-bottom: 1px solid var(--border-subtle);
            padding: 14px 16px;
        }
        .table-custom td {
            padding: 16px;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 0.9rem;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
        .status-badge.new {
            background: rgba(194, 109, 71, 0.15);
            color: var(--accent-terracotta);
            border: 1px solid rgba(194, 109, 71, 0.3);
        }
        .status-badge.contacted {
            background: rgba(13, 110, 253, 0.12);
            color: #0d6efd;
            border: 1px solid rgba(13, 110, 253, 0.25);
        }
        .status-badge.indiscussion {
            background: rgba(255, 193, 7, 0.2);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.4);
        }
        .status-badge.converted {
            background: rgba(25, 135, 84, 0.15);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.3);
        }
        .status-badge.closed {
            background: rgba(108, 117, 125, 0.15);
            color: #6c757d;
            border: 1px solid rgba(108, 117, 125, 0.3);
        }
        .lead-action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            color: #1A1918;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .lead-action-btn:hover {
            background: var(--accent-terracotta);
            color: #FFFFFF;
            border-color: var(--accent-terracotta);
        }
        .lead-action-btn.whatsapp:hover {
            background: #25D366;
            color: #FFFFFF;
            border-color: #25D366;
        }
        .font-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar Navigation -->
        <div class="col-lg-2">
            <?php include_once __DIR__ . '/includes/sidebar.php'; ?>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-10 p-4 p-md-5">
            <!-- Header Title -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <div>
                    <h2 class="font-serif fw-bold mb-1">Client Project Inquiries &amp; Leads</h2>
                    <p class="text-muted small mb-0">High-ticket architectural and luxury interior design client briefs submitted via the website.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="../contact" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Form
                    </a>
                </div>
            </div>

            <!-- Feedback Alert Banner -->
            <?php if ($adminFeedback): ?>
                <div class="alert alert-<?= htmlspecialchars($adminFeedback['type']); ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
                    <i class="fa-solid <?= $adminFeedback['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?> me-2"></i>
                    <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- KPI Metric Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalInquiries; ?></div>
                        <div class="stat-label">Total Inquiries</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $newCount; ?></div>
                        <div class="stat-label">New Direct Leads</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $inDiscussionCount; ?></div>
                        <div class="stat-label">In Discussion / Pitch</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $convertedCount; ?></div>
                        <div class="stat-label">Commissions Won</div>
                    </div>
                </div>
            </div>

            <!-- Inquiries Table Card -->
            <div class="admin-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <!-- Status Filter Tabs -->
                    <div class="btn-group btn-group-sm flex-wrap" role="group">
                        <a href="inquiries.php?status=all" class="btn btn-outline-dark <?= $currentFilter === 'all' ? 'active' : ''; ?>">All (<?= $totalInquiries; ?>)</a>
                        <a href="inquiries.php?status=New" class="btn btn-outline-dark <?= strtolower($currentFilter) === 'new' ? 'active' : ''; ?>">New (<?= $newCount; ?>)</a>
                        <a href="inquiries.php?status=Contacted" class="btn btn-outline-dark <?= strtolower($currentFilter) === 'contacted' ? 'active' : ''; ?>">Contacted (<?= $contactedCount; ?>)</a>
                        <a href="inquiries.php?status=In Discussion" class="btn btn-outline-dark <?= strtolower($currentFilter) === 'in discussion' ? 'active' : ''; ?>">In Discussion (<?= $inDiscussionCount; ?>)</a>
                        <a href="inquiries.php?status=Converted" class="btn btn-outline-dark <?= strtolower($currentFilter) === 'converted' ? 'active' : ''; ?>">Converted (<?= $convertedCount; ?>)</a>
                    </div>

                    <!-- Client-Side Search Bar -->
                    <div style="min-width: 260px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" id="inquiryTableSearch" class="form-control bg-light border-start-0" placeholder="Filter by client, city, or service...">
                        </div>
                    </div>
                </div>

                <!-- Responsive Table -->
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0" id="inquiriesTable">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Client Details</th>
                                <th>Quick Connect</th>
                                <th>Service &amp; Budget</th>
                                <th>Location &amp; Source</th>
                                <th>Status</th>
                                <th style="width: 140px;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($filteredInquiries)): ?>
                                <?php foreach ($filteredInquiries as $idx => $inq): 
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $inq['phone']);
                                    $statusClass = strtolower(str_replace(' ', '', $inq['status'] ?? 'new'));
                                ?>
                                    <tr class="inquiry-row" data-search="<?= htmlspecialchars(strtolower($inq['client_name'] . ' ' . $inq['email'] . ' ' . $inq['phone'] . ' ' . ($inq['project_location'] ?? '') . ' ' . ($inq['service_type'] ?? ''))); ?>">
                                        <td class="text-muted small">#<?= (int)$inq['id']; ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($inq['client_name']); ?></div>
                                            <div class="small text-muted"><?= date('d M Y, h:i A', strtotime($inq['created_at'])); ?></div>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="tel:<?= htmlspecialchars($inq['phone']); ?>" class="lead-action-btn" title="Call Client">
                                                    <i class="fa-solid fa-phone"></i>
                                                </a>
                                                <a href="https://wa.me/<?= htmlspecialchars($cleanPhone); ?>?text=Dear%20<?= urlencode($inq['client_name']); ?>,%20thank%20you%20for%20contacting%20Gilt%20Edge%20Architects." target="_blank" rel="noopener noreferrer" class="lead-action-btn whatsapp" title="WhatsApp Message">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                </a>
                                                <a href="mailto:<?= htmlspecialchars($inq['email']); ?>?subject=Gilt%20Edge%20Architects%20Consultation" class="lead-action-btn" title="Send Email">
                                                    <i class="fa-regular fa-envelope"></i>
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($inq['service_type']); ?></span>
                                            <div class="x-small text-muted mt-1"><i class="fa-solid fa-coins me-1 text-warning"></i> <?= htmlspecialchars($inq['budget_range'] ?? 'Unspecified'); ?></div>
                                        </td>
                                        <td>
                                            <div class="small text-dark"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <?= htmlspecialchars($inq['project_location'] ?? 'Not Specified'); ?></div>
                                            <div class="x-small text-muted mt-1"><i class="fa-solid fa-globe me-1"></i> <?= htmlspecialchars($inq['source_page'] ?? 'Contact Page'); ?></div>
                                        </td>
                                        <td>
                                            <form method="POST" action="inquiries.php" class="d-inline">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="action_update_inquiry_status" value="1">
                                                <input type="hidden" name="inquiry_id" value="<?= (int)$inq['id']; ?>">
                                                <select name="status" class="form-select form-select-sm status-badge <?= $statusClass; ?>" onchange="this.form.submit()" style="cursor: pointer;">
                                                    <option value="New" <?= $inq['status'] === 'New' ? 'selected' : ''; ?>>New</option>
                                                    <option value="Contacted" <?= $inq['status'] === 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                                                    <option value="In Discussion" <?= $inq['status'] === 'In Discussion' ? 'selected' : ''; ?>>In Discussion</option>
                                                    <option value="Converted" <?= $inq['status'] === 'Converted' ? 'selected' : ''; ?>>Converted</option>
                                                    <option value="Closed" <?= $inq['status'] === 'Closed' ? 'selected' : ''; ?>>Closed</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 me-1 view-brief-btn"
                                                    data-id="<?= (int)$inq['id']; ?>"
                                                    data-name="<?= htmlspecialchars($inq['client_name']); ?>"
                                                    data-email="<?= htmlspecialchars($inq['email']); ?>"
                                                    data-phone="<?= htmlspecialchars($inq['phone']); ?>"
                                                    data-service="<?= htmlspecialchars($inq['service_type']); ?>"
                                                    data-budget="<?= htmlspecialchars($inq['budget_range'] ?? 'Unspecified'); ?>"
                                                    data-location="<?= htmlspecialchars($inq['project_location'] ?? 'Not Specified'); ?>"
                                                    data-source="<?= htmlspecialchars($inq['source_page'] ?? 'Contact Page'); ?>"
                                                    data-date="<?= date('d M Y, h:i A', strtotime($inq['created_at'])); ?>"
                                                    data-message="<?= htmlspecialchars($inq['project_message']); ?>"
                                                    data-bs-toggle="modal" data-bs-target="#modalViewBrief"
                                                    title="View Full Brief">
                                                    <i class="fa-solid fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-2 delete-inquiry-btn"
                                                    data-id="<?= (int)$inq['id']; ?>"
                                                    data-name="<?= htmlspecialchars($inq['client_name']); ?>"
                                                    data-bs-toggle="modal" data-bs-target="#modalDeleteInquiry"
                                                    title="Delete Inquiry">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-inbox display-6 mb-2 d-block"></i>
                                        No client inquiries found under this filter.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View Project Brief Details -->
<div class="modal fade" id="modalViewBrief" tabindex="-1" aria-labelledby="modalViewBriefLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title font-serif fw-bold" id="modalViewBriefLabel">
                    <i class="fa-solid fa-file-lines me-2 text-accent"></i> Client Architectural Brief
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Client Name</label>
                        <div class="fw-bold fs-6" id="viewBriefName"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Submission Date</label>
                        <div class="text-muted" id="viewBriefDate"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Contact Email</label>
                        <div id="viewBriefEmail"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Phone Number</label>
                        <div id="viewBriefPhone"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Practice Area / Service</label>
                        <div class="fw-semibold text-accent" id="viewBriefService"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Estimated Budget</label>
                        <div class="fw-semibold" id="viewBriefBudget"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Project Location</label>
                        <div id="viewBriefLocation"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted text-uppercase fw-bold">Inquiry Source</label>
                        <div id="viewBriefSource"></div>
                    </div>
                </div>

                <div class="p-3 bg-light rounded-3 border">
                    <label class="form-label small text-muted text-uppercase fw-bold mb-2">Project Brief / Client Requirements</label>
                    <div class="lh-base text-dark" id="viewBriefMessage" style="white-space: pre-wrap;"></div>
                </div>
            </div>
            <div class="modal-footer border-top p-3">
                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Delete Inquiry Confirmation -->
<div class="modal fade" id="modalDeleteInquiry" tabindex="-1" aria-labelledby="modalDeleteInquiryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="inquiries.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_delete_inquiry" value="1">
                <input type="hidden" name="inquiry_id" id="deleteInquiryId">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold text-danger" id="modalDeleteInquiryLabel">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Confirm Lead Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">Are you sure you want to permanently delete the inquiry from <strong id="deleteInquiryName"></strong>?</p>
                    <p class="small text-muted mb-0">This lead record and contact brief will be removed permanently.</p>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Delete Lead</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // View Brief Modal Populator
    document.querySelectorAll('.view-brief-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('viewBriefName').textContent     = btn.getAttribute('data-name') || '';
            document.getElementById('viewBriefDate').textContent     = btn.getAttribute('data-date') || '';
            document.getElementById('viewBriefEmail').textContent    = btn.getAttribute('data-email') || '';
            document.getElementById('viewBriefPhone').textContent    = btn.getAttribute('data-phone') || '';
            document.getElementById('viewBriefService').textContent  = btn.getAttribute('data-service') || '';
            document.getElementById('viewBriefBudget').textContent   = btn.getAttribute('data-budget') || '';
            document.getElementById('viewBriefLocation').textContent = btn.getAttribute('data-location') || '';
            document.getElementById('viewBriefSource').textContent   = btn.getAttribute('data-source') || '';
            document.getElementById('viewBriefMessage').textContent  = btn.getAttribute('data-message') || '';
        });
    });

    // Delete Modal Populator
    document.querySelectorAll('.delete-inquiry-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('deleteInquiryId').value         = btn.getAttribute('data-id') || '';
            document.getElementById('deleteInquiryName').textContent = btn.getAttribute('data-name') || 'this client';
        });
    });

    // Table Search Filter
    const searchInput = document.getElementById('inquiryTableSearch');
    const rows = document.querySelectorAll('.inquiry-row');
    if (searchInput && rows.length > 0) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLowerCase();
            rows.forEach(row => {
                const text = row.getAttribute('data-search') || '';
                row.style.display = (!query || text.includes(query)) ? '' : 'none';
            });
        });
    }
});
</script>
</body>
</html>
