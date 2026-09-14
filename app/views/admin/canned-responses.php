<?php
/**
 * Canned Responses Management Page
 */
$pageTitle = 'Canned Responses';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canned Responses - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container-custom {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            font-size: 20px;
            font-weight: bold;
            padding: 0 20px 20px;
            border-bottom: 1px solid #34495e;
            margin-bottom: 20px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li a {
            display: block;
            color: #ecf0f1;
            padding: 12px 20px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: #34495e;
            border-left: 3px solid #3498db;
            padding-left: 17px;
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>

<div class="container-custom">
    <div class="sidebar">
        <div class="sidebar-brand"><?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>admin/dashboard">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/canned-responses" class="active">Canned Responses</a></li>
            <?php if (Auth::isSuperAdmin()): ?>
            <li><a href="<?php echo APP_URL; ?>admin/roles-permissions">Roles & Permissions</a></li>
            <?php endif; ?>
            <li><a href="<?php echo APP_URL; ?>admin/activity-logs">Activity Logs</a></li>
            <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-comment-dots me-2"></i>Canned Responses
                    </h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createResponseModal">
                        <i class="fas fa-plus me-1"></i>New Response
                    </button>
                </div>

                <!-- Filters -->
                <div class="card-body border-bottom">
                    <form method="GET" action="<?= APP_URL ?>admin/canned-responses" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small">Filter by Category</label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= (isset($_GET['category']) && $_GET['category'] == $cat) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Filter by Department</label>
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>" <?= (isset($_GET['department_id']) && $_GET['department_id'] == $dept['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-dark me-2">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <a href="<?= APP_URL ?>admin/canned-responses" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-redo me-1"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <?php if (empty($responses)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No canned responses found. Create one to get started!</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 5%">#</th>
                                        <th style="width: 20%">Title</th>
                                        <th style="width: 35%">Content Preview</th>
                                        <th style="width: 12%">Category</th>
                                        <th style="width: 12%">Department</th>
                                        <th style="width: 8%">Status</th>
                                        <th style="width: 8%" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($responses as $index => $response): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($response['title']) ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    By <?= htmlspecialchars($response['firstname'] . ' ' . $response['lastname']) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div style="max-height: 60px; overflow: hidden;">
                                                    <?= nl2br(htmlspecialchars(substr($response['content'], 0, 150))) ?>
                                                    <?= strlen($response['content']) > 150 ? '...' : '' ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($response['category']): ?>
                                                    <span class="badge bg-info">
                                                        <?= htmlspecialchars($response['category']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($response['department_name']): ?>
                                                    <span class="badge bg-secondary">
                                                        <?= htmlspecialchars($response['department_name']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">All Departments</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input toggle-active" 
                                                           type="checkbox" 
                                                           data-id="<?= $response['id'] ?>"
                                                           <?= $response['is_active'] ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-primary me-1 view-response" 
                                                        data-id="<?= $response['id'] ?>"
                                                        title="View/Preview">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning me-1 edit-response" 
                                                        data-id="<?= $response['id'] ?>"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger delete-response" 
                                                        data-id="<?= $response['id'] ?>"
                                                        data-title="<?= htmlspecialchars($response['title']) ?>"
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Response Modal -->
<div class="modal fade" id="createResponseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= APP_URL ?>admin/create-canned-response">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Create Canned Response
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required 
                               placeholder="e.g., Welcome Message">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="6" required 
                                  placeholder="Enter the canned response text..."></textarea>
                        <small class="text-muted">This is the text that will be inserted when the response is selected.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" 
                                   list="categoryList"
                                   placeholder="e.g., Greeting, Technical, Closing">
                            <datalist id="categoryList">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>">
                                <?php endforeach; ?>
                            </datalist>
                            <small class="text-muted">Optional: Helps organize responses</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>">
                                        <?= htmlspecialchars($dept['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Optional: Restrict to specific department</small>
                        </div>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active_create" checked>
                        <label class="form-check-label" for="is_active_create">
                            Active (available for use)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Create Response
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Response Modal -->
<div class="modal fade" id="editResponseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= APP_URL ?>admin/update-canned-response">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Canned Response
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" id="edit_content" class="form-control" rows="6" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" id="edit_category" class="form-control" list="categoryList">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" id="edit_department_id" class="form-select">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>">
                                        <?= htmlspecialchars($dept['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="edit_is_active">
                        <label class="form-check-label" for="edit_is_active">
                            Active (available for use)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Update Response
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Response Modal -->
<div class="modal fade" id="viewResponseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Preview Canned Response
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6 class="mb-3" id="view_title"></h6>
                <div class="border rounded p-3 bg-light" style="white-space: pre-wrap;" id="view_content"></div>
                <div class="mt-3">
                    <small class="text-muted">
                        <strong>Category:</strong> <span id="view_category"></span><br>
                        <strong>Department:</strong> <span id="view_department"></span><br>
                        <strong>Status:</strong> <span id="view_status"></span>
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteResponseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= APP_URL ?>admin/delete-canned-response">
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this canned response?</p>
                    <p class="fw-bold" id="delete_title"></p>
                    <p class="text-danger small">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle active status
    $('.toggle-active').on('change', function() {
        const id = $(this).data('id');
        const checkbox = $(this);
        
        $.post('<?= APP_URL ?>admin/toggle-canned-response', {id: id})
            .done(function(response) {
                if (response.success) {
                    showNotification('success', 'Status updated successfully');
                } else {
                    showNotification('error', response.message);
                    checkbox.prop('checked', !checkbox.prop('checked'));
                }
            })
            .fail(function() {
                showNotification('error', 'Failed to update status');
                checkbox.prop('checked', !checkbox.prop('checked'));
            });
    });
    
    // View response
    $('.view-response').on('click', function() {
        const id = $(this).data('id');
        
        $.get('<?= APP_URL ?>admin/get-canned-response?id=' + id)
            .done(function(response) {
                if (response.success) {
                    const r = response.response;
                    $('#view_title').text(r.title);
                    $('#view_content').text(r.content);
                    $('#view_category').text(r.category || 'None');
                    $('#view_department').text(r.department_name || 'All Departments');
                    $('#view_status').html(r.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>');
                    $('#viewResponseModal').modal('show');
                } else {
                    showNotification('error', response.message);
                }
            })
            .fail(function() {
                showNotification('error', 'Failed to load response');
            });
    });
    
    // Edit response
    $('.edit-response').on('click', function() {
        const id = $(this).data('id');
        
        $.get('<?= APP_URL ?>admin/get-canned-response?id=' + id)
            .done(function(response) {
                if (response.success) {
                    const r = response.response;
                    $('#edit_id').val(r.id);
                    $('#edit_title').val(r.title);
                    $('#edit_content').val(r.content);
                    $('#edit_category').val(r.category || '');
                    $('#edit_department_id').val(r.department_id || '');
                    $('#edit_is_active').prop('checked', r.is_active == 1);
                    $('#editResponseModal').modal('show');
                } else {
                    showNotification('error', response.message);
                }
            })
            .fail(function() {
                showNotification('error', 'Failed to load response');
            });
    });
    
    // Delete response
    $('.delete-response').on('click', function() {
        const id = $(this).data('id');
        const title = $(this).data('title');
        
        $('#delete_id').val(id);
        $('#delete_title').text(title);
        $('#deleteResponseModal').modal('show');
    });
});

function showNotification(type, message) {
    // Simple notification (you can replace with your preferred notification library)
    alert(message);
}
</script>

    </div><!-- main-content -->
</div><!-- container-custom -->

</body>
</html>
