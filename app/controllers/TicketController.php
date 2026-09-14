<?php

require_once __DIR__ . '/../helpers/PriorityHelper.php';

/**
 * Ticket Controller
 */
class TicketController
{
    public function dashboard()
    {
        Auth::requireLogin();

        $ticketModel = new Ticket();
        $tickets = $ticketModel->getUserTickets(Auth::userId(), 100, 0);
        $user = (new User())->findById(Auth::userId());

        include '../app/views/user/dashboard.php';
    }

    /**
     * Show create ticket form
     */
    public function create()
    {
        Auth::requireLogin();

        // Fetch help topics for the category dropdown
        $departmentModel = new Department();

        // Which form group? Admins/managers use the "admin" form; everyone else uses "user".
        $formGroup = (Auth::isAdmin() || Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? 'admin' : 'user';

        // Department Managers can only see topics from their departments
        if (Auth::isDepartmentManager() && !Auth::isSuperAdmin()) {
            $userId = Auth::userId();
            $departmentAgentModel = new DepartmentAgent();
            $userDepartmentIds = $departmentAgentModel->getUserDepartmentIds($userId);
            $helpTopics = $departmentModel->getHelpTopicsForDepartments($userDepartmentIds, $formGroup);
        } else {
            // Super Admins and regular users see all topics
            $helpTopics = $departmentModel->getAllHelpTopics($formGroup);
        }

        $formSettings = (new TicketFormSettings())->get($formGroup);
        $formFields = (new TicketFormField())->getActive($formGroup);

        include '../app/views/tickets/create.php';
    }

    /**
     * Store new ticket
     */
    public function store()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Require HTML helper for sanitization
            require_once '../app/helpers/HtmlHelper.php';

            $title = $_POST['title'] ?? '';
            // Support both 'description' and 'message' field names
            $description = HtmlHelper::sanitize($_POST['description'] ?? $_POST['message'] ?? '');
            $priority = $_POST['priority'] ?? PRIORITY_MEDIUM;
            // Support both 'category' and 'help_topic' field names
            $category = $_POST['category'] ?? $_POST['help_topic'] ?? '';

            // Auto-prioritize for non-admin users (admins can manually set priority)
            $matchedKeywords = [];
            $autoAssigned = false;

            if (!Auth::isAdmin() && !Auth::isSuperAdmin()) {
                $priorityInfo = PriorityHelper::suggestPriority($title, $description, $category, true);
                $priority = $priorityInfo['priority'];
                $matchedKeywords = $priorityInfo['matched_keywords'];
                $autoAssigned = $priorityInfo['auto_assigned'];
            }

            // Check for trending issues (don't exclude current user yet since ticket not created)
            $trendingModel = new TrendingIssue();
            $trendCheck = $trendingModel->checkForEscalation($title, $category, null);

            $escalatedByTrend = false;
            $trendReason = null;

            // If trending escalation suggests a higher priority, use it
            if ($trendCheck['should_escalate']) {
                $trendPriority = $trendCheck['priority'];
                $currentPriorityLevel = ['low' => 1, 'medium' => 2, 'high' => 3, 'urgent' => 4][$priority] ?? 2;
                $trendPriorityLevel = ['low' => 1, 'medium' => 2, 'high' => 3, 'urgent' => 4][$trendPriority] ?? 2;

                if ($trendPriorityLevel > $currentPriorityLevel) {
                    $priority = $trendPriority;
                    $escalatedByTrend = true;
                    $trendReason = $trendCheck['reason'];
                }
            }

            // Validation
            $errors = [];

            if (empty($title)) {
                $errors[] = 'Title is required';
            }
            if (empty($description)) {
                $errors[] = 'Description is required';
            }
            if (empty($category)) {
                $errors[] = 'Help Topic is required';
            }

            // Validate custom form fields
            $formGroup = (Auth::isAdmin() || Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? 'admin' : 'user';
            $customFields = [];
            $formFields = (new TicketFormField())->getActive($formGroup);
            if (!empty($formFields)) {
                foreach ($formFields as $field) {
                    $value = trim((string)($_POST['custom_fields'][$field['id']] ?? ''));
                    if ($value !== '') {
                        $customFields[$field['label']] = $value;
                    } elseif ($field['is_required']) {
                        $errors[] = 'Please fill in "' . $field['label'] . '"';
                    }
                }
            }

            // Validate attachments if provided
            if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
                require_once '../app/models/Attachment.php';

                $fileCount = count($_FILES['attachments']['name']);
                for ($i = 0; $i < $fileCount; $i++) {
                    if ($_FILES['attachments']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                        $file = [
                            'name' => $_FILES['attachments']['name'][$i],
                            'type' => $_FILES['attachments']['type'][$i],
                            'tmp_name' => $_FILES['attachments']['tmp_name'][$i],
                            'error' => $_FILES['attachments']['error'][$i],
                            'size' => $_FILES['attachments']['size'][$i]
                        ];

                        $validation = Attachment::validateFile($file);
                        if (!$validation['valid']) {
                            $errors = array_merge($errors, $validation['errors']);
                        }
                    }
                }
            }

            if (empty($errors)) {
                $ticketModel = new Ticket();
                $departmentModel = new Department();
                $userId = $_SESSION['user_id'];

                // Determine department assignment
                // If user is a Department Manager, assign to their first managed department
                // Otherwise, use the help topic's default department
                $department_id = null;

                if (Auth::isDepartmentManager() && !Auth::isSuperAdmin()) {
                    // Get the Department Manager's first managed department
                    $departmentAgentModel = new DepartmentAgent();
                    $userDepartments = $departmentAgentModel->getUserDepartments($userId);

                    // Find their first managed department
                    foreach ($userDepartments as $dept) {
                        if ($dept['is_manager']) {
                            $department_id = $dept['id'];
                            break;
                        }
                    }
                }

                // If no department assigned yet (regular user or super admin), use help topic's department
                if (!$department_id) {
                    $departmentInfo = $departmentModel->getDepartmentByHelpTopic($category);
                    $department_id = $departmentInfo ? $departmentInfo['id'] : null;
                }

                // Get help topic name for category (using helper method)
                $categoryName = $departmentModel->getHelpTopicName($category);

                // Get SLA policy based on priority
                $slaModel = new SLA();
                $slaPolicy = $slaModel->getByPriority($priority);
                $sla_id = $slaPolicy ? $slaPolicy['id'] : null;

                $data = [
                    'user_id' => $userId,
                    'title' => $title,
                    'description' => $description,
                    'custom_fields' => empty($customFields) ? null : json_encode($customFields),
                    'status' => STATUS_OPEN,
                    'priority' => $priority,
                    'category' => $categoryName,
                    'department_id' => $department_id,
                    'sla_id' => $sla_id,
                    'matched_keywords' => $autoAssigned ? implode(', ', $matchedKeywords) : null,
                    'auto_priority' => $autoAssigned ? 1 : 0,
                    'escalated_by_trend' => $escalatedByTrend ? 1 : 0,
                    'trend_reason' => $trendReason
                ];

                $result = $ticketModel->create($data);
                if ($result) {
                    // Record occurrence for trending analysis
                    $trendingModel->recordOccurrence($result['id'], $userId, $title, $category);

                    // Re-check trending AFTER recording this occurrence to see if threshold is NOW met.
                    // The current user is NOT excluded here so this ticket counts toward the threshold
                    // and all matching tickets (existing + this one) can be escalated.
                    $trendCheck = $trendingModel->checkForEscalation($title, $category, null);

                    // If this ticket triggered the trending threshold, escalate related tickets
                    if ($trendCheck['should_escalate']) {
                        $helpTopicId = null;
                        $subjectHash = null;

                        if ($trendCheck['rule_type'] === 'help_topic') {
                            $helpTopicId = $trendCheck['help_topic_id'];
                        } elseif ($trendCheck['rule_type'] === 'subject_pattern') {
                            $subjectHash = $trendCheck['subject_hash'];
                        }

                        $escalatedTicketIds = $trendingModel->escalateExistingTickets(
                            $helpTopicId,
                            $subjectHash,
                            $trendCheck['priority'],
                            $trendCheck['reason'],
                            $trendCheck['time_window_hours'] ?? 24
                        );

                        if (!empty($escalatedTicketIds)) {
                            $activityLog = new ActivityLog();
                            $activityLog->create([
                                'ticket_id' => null,
                                'user_id' => null, // System action
                                'action' => 'trending_batch_escalation',
                                'description' => "Trending threshold reached: " . count($escalatedTicketIds) . " tickets auto-escalated to {$trendCheck['priority']}. Reason: {$trendCheck['reason']}"
                            ]);
                        }
                    }
                    // Handle file attachments
                    if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
                        require_once '../app/models/Attachment.php';
                        $uploadResult = Attachment::uploadMultipleFiles($_FILES['attachments'], $result['id'], $userId);

                        if (!$uploadResult['success']) {
                            $errors = array_merge($errors, $uploadResult['errors']);
                        }
                    }

                    $_SESSION['success'] = 'Ticket created successfully! Your ticket number is: <strong>' . $result['ticket_number'] . '</strong>';
                    $_SESSION['ticket_number'] = $result['ticket_number'];

                    // Send notifications to all agents in the department
                    if ($department_id) {
                        $userModel = new User();
                        $departmentAgents = $userModel->getAgentsByDepartment($department_id);

                        if ($departmentAgents) {
                            $notificationModel = new Notification();
                            foreach ($departmentAgents as $agent) {
                                $notificationModel->create([
                                    'user_id' => $agent['id'],
                                    'type' => 'new_ticket',
                                    'title' => 'New Ticket #' . $result['ticket_number'],
                                    'message' => $_SESSION['firstname'] . ' ' . $_SESSION['lastname'] . ' created ticket: "' . $title . '"',
                                    'related_ticket_id' => $result['id']
                                ]);
                            }
                        }
                    }

                    // Redirect based on user role
                    if (Auth::isAgent() || Auth::isAdmin() || Auth::isSuperAdmin()) {
                        header('Location: ' . APP_URL . 'admin/tickets');
                    } else {
                        header('Location: ' . APP_URL . 'dashboard');
                    }
                    exit;
                } else {
                    $errors[] = 'Failed to create ticket. Please try again.';
                }
            }

            include '../app/views/tickets/create.php';
        }
    }

    /**
     * Show ticket details
     */
    public function view()
    {
        Auth::requireLogin();

        // Prevent caching
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");

        $ticketId = $_GET['id'] ?? null;
        if (!$ticketId) {
            header('Location: ' . APP_URL . 'dashboard');
            exit;
        }

        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($ticketId);

        if (!$ticket) {
            header('HTTP/1.0 404 Not Found');
            die('Ticket not found');
        }

        // Check authorization
        if ($ticket['user_id'] != $_SESSION['user_id'] && !Auth::isAgent() && !Auth::isAdmin()) {
            header('HTTP/1.0 403 Forbidden');
            die('Access Denied');
        }

        $replyModel = new Reply();

        // Only staff (agents/admins) should see internal notes (merge notifications, etc.)
        // Regular users (ticket owners) should NOT see internal notes
        $isStaff = Auth::isAgent() || Auth::isAdmin() || Auth::isSuperAdmin() || Auth::isDepartmentManager();
        $replies = $replyModel->getTicketReplies($ticketId, $isStaff);

        // Load attachments
        require_once '../app/models/Attachment.php';
        $attachmentModel = new Attachment();
        $attachments = $attachmentModel->getByTicketId($ticketId);

        // Organize attachments by reply_id
        $ticketAttachments = [];
        $replyAttachments = [];

        foreach ($attachments as $attachment) {
            if ($attachment['reply_id']) {
                if (!isset($replyAttachments[$attachment['reply_id']])) {
                    $replyAttachments[$attachment['reply_id']] = [];
                }
                $replyAttachments[$attachment['reply_id']][] = $attachment;
            } else {
                $ticketAttachments[] = $attachment;
            }
        }

        include '../app/views/tickets/view.php';
    }

    /**
     * Add reply to ticket
     */
    public function addReply()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Require HTML helper for sanitization
            require_once '../app/helpers/HtmlHelper.php';

            $ticketId = $_POST['ticket_id'] ?? null;
            $message = HtmlHelper::sanitize($_POST['message'] ?? '');

            if (!$ticketId || empty($message)) {
                $_SESSION['error'] = 'Invalid input';
                header('Location: ' . APP_URL . 'ticket?id=' . $ticketId);
                exit;
            }

            // Validate attachments if provided
            $attachmentErrors = [];
            if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
                require_once '../app/models/Attachment.php';

                $fileCount = count($_FILES['attachments']['name']);
                for ($i = 0; $i < $fileCount; $i++) {
                    if ($_FILES['attachments']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                        $file = [
                            'name' => $_FILES['attachments']['name'][$i],
                            'type' => $_FILES['attachments']['type'][$i],
                            'tmp_name' => $_FILES['attachments']['tmp_name'][$i],
                            'error' => $_FILES['attachments']['error'][$i],
                            'size' => $_FILES['attachments']['size'][$i]
                        ];

                        $validation = Attachment::validateFile($file);
                        if (!$validation['valid']) {
                            $attachmentErrors = array_merge($attachmentErrors, $validation['errors']);
                        }
                    }
                }
            }

            if (!empty($attachmentErrors)) {
                $_SESSION['error'] = implode(', ', $attachmentErrors);
                header('Location: ' . APP_URL . 'ticket?id=' . $ticketId);
                exit;
            }

            $replyModel = new Reply();
            $ticketModel = new Ticket();
            $userModel = new User();

            $data = [
                'ticket_id' => $ticketId,
                'user_id' => $_SESSION['user_id'],
                'message' => $message
            ];

            $replyId = $replyModel->create($data);
            if ($replyId) {
                // Handle file attachments for reply
                if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
                    require_once '../app/models/Attachment.php';
                    $uploadResult = Attachment::uploadMultipleFiles($_FILES['attachments'], $ticketId, $_SESSION['user_id'], $replyId);

                    if (!$uploadResult['success']) {
                        $_SESSION['error'] = implode(', ', $uploadResult['errors']);
                    }
                }

                $_SESSION['success'] = 'Reply added successfully!';

                // Get ticket details
                $ticket = $ticketModel->getById($ticketId);

                if ($ticket) {
                    // Send notification to assigned agent if exists
                    if ($ticket['assigned_to']) {
                        $notificationModel = new Notification();
                        $notificationModel->create([
                            'user_id' => $ticket['assigned_to'],
                            'type' => 'reply',
                            'title' => 'New Reply on Ticket #' . $ticket['ticket_number'],
                            'message' => $ticket['firstname'] . ' ' . $ticket['lastname'] . ' replied to ticket "' . $ticket['title'] . '"',
                            'related_ticket_id' => $ticketId
                        ]);
                    }

                    // Send email notification to guest user if agent/admin replied
                    if (Auth::isAgent() || Auth::isAdmin()) {
                        try {
                            require_once __DIR__ . '/../services/EmailService.php';
                            $emailService = new EmailService();

                            // Get the agent/admin who replied
                            $replier = $userModel->findById($_SESSION['user_id']);
                            $replierName = $replier ? $replier['firstname'] . ' ' . $replier['lastname'] : 'Support Team';

                            // Send email to parent ticket creator
                            $guestName = $ticket['firstname'] . ' ' . $ticket['lastname'];
                            $guestEmail = $ticket['email'];

                            $emailService->sendReplyNotification(
                                $ticket,
                                $guestEmail,
                                $guestName,
                                $message
                            );

                            // If this is a parent ticket with merged children, send email to all child ticket creators
                            $mergedTickets = $ticketModel->getMergedTickets($ticketId);
                            if (!empty($mergedTickets)) {
                                foreach ($mergedTickets as $mergedTicket) {
                                    if (!empty($mergedTicket['email'])) {
                                        $childGuestName = $mergedTicket['firstname'] . ' ' . $mergedTicket['lastname'];

                                        // Create a child-specific ticket array with original title
                                        $childTicketData = $ticket;
                                        $childTicketData['ticket_number'] = $mergedTicket['ticket_number'];
                                        $childTicketData['title'] = $mergedTicket['title']; // Use child's original title

                                        $emailService->sendReplyNotification(
                                            $childTicketData,
                                            $mergedTicket['email'],
                                            $childGuestName,
                                            $message
                                        );
                                    }
                                }
                            }

                        } catch (Exception $e) {
                            error_log("Failed to send reply email notification: " . $e->getMessage());
                            // Don't fail the reply if email fails
                        }
                    }
                }
            } else {
                $_SESSION['error'] = 'Failed to add reply';
            }

            header('Location: ' . APP_URL . 'ticket?id=' . $ticketId);
            exit;
        }
    }

    /**
     * Close ticket
     */
    public function close()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketId = $_POST['ticket_id'] ?? null;
            $resolution = $_POST['resolution'] ?? '';

            if (!$ticketId) {
                $_SESSION['error'] = 'Invalid ticket';
                header('Location: ' . APP_URL . 'dashboard');
                exit;
            }

            $ticketModel = new Ticket();

            // Get ticket details before closing
            $ticket = $ticketModel->getById($ticketId);

            if ($ticketModel->close($ticketId, $resolution)) {
                $_SESSION['success'] = 'Ticket closed successfully!';

                // Log the ticket closure
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'ticket_id' => $ticketId,
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'ticket_closed',
                    'description' => 'Ticket #' . $ticket['ticket_number'] . ' (' . $ticket['title'] . ') closed by ticket owner',
                    'old_value' => $ticket['status'],
                    'new_value' => STATUS_CLOSED
                ]);

                // Send email notification to ticket creator
                if ($ticket && isset($ticket['email']) && !empty($ticket['email'])) {
                    try {
                        require_once __DIR__ . '/../services/EmailService.php';
                        $emailService = new EmailService();

                        $guestName = $ticket['firstname'] . ' ' . $ticket['lastname'];
                        $guestEmail = $ticket['email'];

                        // Send email to parent ticket creator
                        $emailService->sendTicketClosureNotification(
                            $ticket,
                            $guestEmail,
                            $guestName,
                            $resolution
                        );

                        // If this is a parent ticket with merged children, send email to all child ticket creators
                        $mergedTickets = $ticketModel->getMergedTickets($ticketId);
                        if (!empty($mergedTickets)) {
                            foreach ($mergedTickets as $mergedTicket) {
                                if (!empty($mergedTicket['email'])) {
                                    $childGuestName = $mergedTicket['firstname'] . ' ' . $mergedTicket['lastname'];

                                    // Create a child-specific ticket array with original title
                                    $childTicketData = $ticket;
                                    $childTicketData['ticket_number'] = $mergedTicket['ticket_number'];
                                    $childTicketData['title'] = $mergedTicket['title']; // Use child's original title

                                    $emailService->sendTicketClosureNotification(
                                        $childTicketData,
                                        $mergedTicket['email'],
                                        $childGuestName,
                                        $resolution
                                    );
                                }
                            }
                        }
                    } catch (Exception $e) {
                        error_log("Failed to send closure email notification: " . $e->getMessage());
                        // Don't fail the closure if email fails
                    }
                }
            } else {
                $_SESSION['error'] = 'Failed to close ticket';
            }

            header('Location: ' . APP_URL . 'ticket?id=' . $ticketId);
            exit;
        }
    }

    /**
     * Download attachment
     */
    public function downloadAttachment()
    {
        Auth::requireLogin();

        $attachmentId = $_GET['id'] ?? null;

        if (!$attachmentId) {
            die('Invalid attachment ID');
        }

        require_once '../app/models/Attachment.php';
        $attachmentModel = new Attachment();
        $attachment = $attachmentModel->findById($attachmentId);

        if (!$attachment) {
            die('Attachment not found');
        }

        // Get ticket details to check authorization
        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($attachment['ticket_id']);

        if (!$ticket) {
            die('Ticket not found');
        }

        // Check authorization - user must be ticket owner or staff
        if ($ticket['user_id'] != $_SESSION['user_id'] && !Auth::isAgent() && !Auth::isAdmin() && !Auth::isSuperAdmin()) {
            die('Access Denied');
        }

        // Check if file exists
        if (!file_exists($attachment['file_path'])) {
            die('File not found on server');
        }

        // Set headers for download
        header('Content-Type: ' . $attachment['mime_type']);
        header('Content-Disposition: attachment; filename="' . $attachment['original_filename'] . '"');
        header('Content-Length: ' . $attachment['file_size']);
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');

        // Output file
        readfile($attachment['file_path']);
        exit;
    }

    /**
     * View attachment inline in browser
     */
    public function viewAttachment()
    {
        Auth::requireLogin();

        $attachmentId = $_GET['id'] ?? null;

        if (!$attachmentId) {
            die('Invalid attachment ID');
        }

        require_once '../app/models/Attachment.php';
        $attachmentModel = new Attachment();
        $attachment = $attachmentModel->findById($attachmentId);

        if (!$attachment) {
            die('Attachment not found');
        }

        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($attachment['ticket_id']);

        if (!$ticket) {
            die('Ticket not found');
        }

        if ($ticket['user_id'] != $_SESSION['user_id'] && !Auth::isAgent() && !Auth::isAdmin() && !Auth::isSuperAdmin()) {
            die('Access Denied');
        }

        if (!file_exists($attachment['file_path'])) {
            die('File not found on server');
        }

        header('Content-Type: ' . $attachment['mime_type']);
        header('Content-Disposition: inline; filename="' . $attachment['original_filename'] . '"');
        header('Content-Length: ' . $attachment['file_size']);
        header('Cache-Control: private, max-age=3600');

        readfile($attachment['file_path']);
        exit;
    }

    /**
     * Get ticket data as JSON for AJAX requests
     */
    public function getTicketData()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');

        $ticketId = $_GET['id'] ?? null;

        if (!$ticketId) {
            echo json_encode(['success' => false, 'message' => 'Invalid ticket ID']);
            exit;
        }

        $ticketModel = new Ticket();
        $replyModel = new Reply();
        $userModel = new User();

        $ticket = $ticketModel->getById($ticketId);

        if (!$ticket) {
            echo json_encode(['success' => false, 'message' => 'Ticket not found']);
            exit;
        }

        // Ensure user info is present
        if (empty($ticket['firstname']) || empty($ticket['lastname'])) {
            $user = $userModel->findById($ticket['user_id']);
            if ($user) {
                $ticket['firstname'] = $user['firstname'] ?? '';
                $ticket['lastname'] = $user['lastname'] ?? '';
                if (empty($ticket['email'])) {
                    $ticket['email'] = $user['email'] ?? '';
                }
                if (empty($ticket['student_id']) && isset($user['student_id'])) {
                    $ticket['student_id'] = $user['student_id'];
                }
            }
        }

        // Make absolutely sure these fields exist (not NULL)
        $ticket['firstname'] = $ticket['firstname'] ?? '';
        $ticket['lastname'] = $ticket['lastname'] ?? '';
        $ticket['email'] = $ticket['email'] ?? '';

        // Get replies
        $replies = $replyModel->getTicketReplies($ticketId);

        $ticket['replies'] = $replies;

        // Get attachments
        require_once '../app/models/Attachment.php';
        $attachmentModel = new Attachment();
        $attachments = $attachmentModel->getByTicketId($ticketId);

        // Organize attachments by reply_id
        $ticketAttachments = [];
        $replyAttachments = [];

        foreach ($attachments as $attachment) {
            if ($attachment['reply_id']) {
                if (!isset($replyAttachments[$attachment['reply_id']])) {
                    $replyAttachments[$attachment['reply_id']] = [];
                }
                $replyAttachments[$attachment['reply_id']][] = $attachment;
            } else {
                $ticketAttachments[] = $attachment;
            }
        }

        $ticket['attachments'] = $ticketAttachments;
        // Ensure reply_attachments is always sent as an object/associative array in JSON
        // Cast empty array to object to force JSON object notation {}
        if (empty($replyAttachments)) {
            $ticket['reply_attachments'] = (object)[];
        } else {
            $ticket['reply_attachments'] = $replyAttachments;
        }

        // Get linked/merged tickets if any
        $mergedTickets = $ticketModel->getMergedTickets($ticketId);
        $ticket['linked_tickets'] = $mergedTickets;

        // Check if this ticket is a child of another ticket
        $mergeInfo = $ticketModel->getMergeInfo($ticketId);
        $ticket['merge_info'] = $mergeInfo;

        echo json_encode(['success' => true, 'ticket' => $ticket]);
        exit;
    }

    /**
     * User reopen ticket - API endpoint for users to reopen their closed tickets
     */
    public function userReopenTicket()
    {
        Auth::requireLogin();
        header('Content-Type: application/json');

        $ticketId = $_POST['id'] ?? null;
        $userId = $_SESSION['user_id'];

        if (!$ticketId) {
            echo json_encode(['success' => false, 'message' => 'Invalid ticket ID']);
            exit;
        }

        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($ticketId);

        if (!$ticket) {
            echo json_encode(['success' => false, 'message' => 'Ticket not found']);
            exit;
        }

        // Verify user owns this ticket
        if ($ticket['user_id'] != $userId) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized - this ticket belongs to another user']);
            exit;
        }

        // Check if ticket can be reopened (closed and within 15 days)
        if (!$ticketModel->canUserReopen($ticketId)) {
            $daysRemaining = $ticketModel->getDaysUntilExpire($ticketId);
            if ($daysRemaining > 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Ticket cannot be reopened - it is not closed or the 15-day window has expired'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Reopen window has expired (15 days since closure). Please create a new ticket instead.'
                ]);
            }
            exit;
        }

        // Reopen the ticket
        if ($ticketModel->reopen($ticketId)) {
            // Log the activity
            $activityModel = new ActivityLog();
            $activityModel->log('ticket_reopened', 'User reopened ticket #' . $ticketId, $ticketId, 'ticket', $userId);

            // Send notification to assigned agent or agents in department
            if ($ticket['assigned_to']) {
                $notificationModel = new Notification();
                $notificationModel->create([
                    'user_id' => $ticket['assigned_to'],
                    'type' => 'ticket_reopened',
                    'title' => 'Ticket Reopened',
                    'message' => 'Ticket ' . $ticket['ticket_number'] . ' has been reopened by the customer',
                    'related_ticket_id' => $ticketId
                ]);
            }

            echo json_encode([
                'success' => true,
                'message' => 'Ticket reopened successfully!',
                'ticket_id' => $ticketId
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to reopen ticket']);
        }
        exit;
    }

    /**
     * Show user profile page
     */
    public function profile()
    {
        Auth::requireLogin();

        $userId = $_SESSION['user_id'];
        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            header('Location: ' . APP_URL . 'dashboard');
            exit;
        }

        include '../app/views/user/profile.php';
    }

    /**
     * Update user profile
     */
    public function updateProfile()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $userModel = new User();

            $data = [
                'firstname' => trim($_POST['firstname'] ?? ''),
                'lastname' => trim($_POST['lastname'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'ext' => trim($_POST['ext'] ?? ''),
                'student_id' => trim($_POST['student_id'] ?? ''),
                'vodafone' => trim($_POST['vodafone'] ?? '')
            ];

            // Validation
            if (empty($data['firstname']) || empty($data['lastname']) || empty($data['email'])) {
                $_SESSION['error'] = 'First name, last name, and email are required';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = 'Invalid email address';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            // Check if email is already taken by another user
            $existingUser = $userModel->findByEmail($data['email']);
            if ($existingUser && $existingUser['id'] != $userId) {
                $_SESSION['error'] = 'Email is already in use by another account';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            // Update user
            if ($userModel->update($userId, $data)) {
                // Update session data
                $_SESSION['firstname'] = $data['firstname'];
                $_SESSION['lastname'] = $data['lastname'];
                $_SESSION['user_name'] = $data['firstname'] . ' ' . $data['lastname'];

                $_SESSION['success'] = 'Profile updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update profile';
            }

            header('Location: ' . APP_URL . 'profile');
            exit;
        }
    }

    /**
     * Update user password
     */
    public function updatePassword()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $userModel = new User();
            $user = $userModel->findById($userId);

            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Validation
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $_SESSION['error'] = 'All password fields are required';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            // Verify current password
            if (!password_verify($currentPassword, $user['password'])) {
                $_SESSION['error'] = 'Current password is incorrect';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            // Check if new passwords match
            if ($newPassword !== $confirmPassword) {
                $_SESSION['error'] = 'New passwords do not match';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            // Check password length
            if (strlen($newPassword) < 6) {
                $_SESSION['error'] = 'Password must be at least 6 characters long';
                header('Location: ' . APP_URL . 'profile');
                exit;
            }

            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            if ($userModel->update($userId, ['password' => $hashedPassword])) {
                $_SESSION['success'] = 'Password changed successfully!';
            } else {
                $_SESSION['error'] = 'Failed to change password';
            }

            header('Location: ' . APP_URL . 'profile');
            exit;
        }
    }
}

