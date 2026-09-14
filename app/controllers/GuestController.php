<?php

require_once __DIR__ . '/../helpers/PriorityHelper.php';

/**
 * Guest Controller - Handle ticket creation for guest users
 */
class GuestController
{
    /**
     * Show guest ticket creation form
     */
    public function createTicketForm()
    {
        // Fetch help topics for the category dropdown
        $departmentModel = new Department();
        $helpTopics = $departmentModel->getAllHelpTopics('guest');

        $formSettings = (new TicketFormSettings())->get('guest');
        $formFields = (new TicketFormField())->getActive('guest');

        include '../app/views/guest/create-ticket.php';
    }

    /**
     * Handle guest ticket creation
     */
    public function storeTicket()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formFields = (new TicketFormField())->getActive('guest');
            $email = $_POST['email'] ?? '';
            $fullname = $_POST['fullname'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $ext = $_POST['ext'] ?? '';
            $student_id = $_POST['student_id'] ?? '';
            $vodafone = $_POST['vodafone'] ?? '';
            $category = $_POST['category'] ?? '';
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $priority = $_POST['priority'] ?? PRIORITY_MEDIUM;

            // Auto-prioritize guest tickets based on keywords
            $priorityInfo = PriorityHelper::suggestPriority($title, $description, $category, true);
            $priority = $priorityInfo['priority'];
            $matchedKeywords = $priorityInfo['matched_keywords'];
            $autoAssigned = $priorityInfo['auto_assigned'];
            
            // Check for trending issues (but don't exclude any user yet since ticket not created)
            $trendingModel = new TrendingIssue();
            $trendCheck = $trendingModel->checkForEscalation($title, $category, null);
            
            $escalatedByTrend = false;
            $trendReason = null;
            
            // If trending escalation suggests higher priority, use it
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

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email address is required';
            }
            if (empty($fullname)) {
                $errors[] = 'Full name is required';
            }
            if (empty($category)) {
                $errors[] = 'Help topic is required';
            }
            if (empty($title)) {
                $errors[] = 'Subject is required';
            }
            if (empty($description)) {
                $errors[] = 'Description is required';
            }

            // Validate custom form fields
            $customFields = [];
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

            if (!empty($errors)) {
                include '../app/views/guest/create-ticket.php';
                return;
            }

            // Get category name from help topics (using helper method)
            $departmentModel = new Department();
            $categoryName = $departmentModel->getHelpTopicName($category);

            // Check if guest user already exists
            $userModel = new User();
            $existingUser = $userModel->findByEmail($email);

            if (!$existingUser) {
                // Create guest user with all captured information
                // Split fullname into first and last name
                $nameParts = explode(' ', trim($fullname), 2);
                $firstname = $nameParts[0];
                $lastname = isset($nameParts[1]) ? $nameParts[1] : '';
                
                $data = [
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'email' => $email,
                    'password' => password_hash('guest_' . uniqid(), PASSWORD_DEFAULT),
                    'role' => ROLE_USER,
                    'guest_origin' => 1,
                    'student_id' => $student_id ?: null,
                    'phone' => $phone ?: null,
                    'ext' => $ext ?: null,
                    'vodafone' => $vodafone ?: null
                ];

                $userId = $userModel->create($data);
                if (!$userId) {
                    $errors[] = 'Failed to create user account';
                    include '../app/views/guest/create-ticket.php';
                    return;
                }
            } else {
                $userId = $existingUser['id'];
            }

            // Create ticket
            $ticketModel = new Ticket();
            
            // Get the department for this help topic (category contains the topic ID)
            $departmentInfo = $departmentModel->getDepartmentByHelpTopic($category);
            $department_id = $departmentInfo ? $departmentInfo['id'] : null;
            
            // Get SLA policy based on priority
            $slaModel = new SLA();
            $slaPolicy = $slaModel->getByPriority($priority);
            $sla_id = $slaPolicy ? $slaPolicy['id'] : null;
            
            $ticketData = [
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

            $ticketId = $ticketModel->create($ticketData);

            if ($ticketId) {
                // Extract ticket ID from array (create() now returns array with id and ticket_number)
                $actualTicketId = is_array($ticketId) ? $ticketId['id'] : $ticketId;
                
                // Record occurrence for trending analysis
                $trendingModel->recordOccurrence($actualTicketId, $userId, $title, $category);
                
                // Re-check trending AFTER recording this occurrence to see if threshold is NOW met.
                // The current user is NOT excluded here, so this ticket counts toward the threshold
                // and the batch escalation below can escalate ALL matching tickets (existing + this one).
                $trendCheck = $trendingModel->checkForEscalation($title, $category, null);
                
                // Check if this ticket triggered trending threshold - if so, escalate related tickets
                if ($trendCheck['should_escalate']) {
                    // Determine which parameters to use based on rule type
                    $helpTopicId = null;
                    $subjectHash = null;
                    
                    if ($trendCheck['rule_type'] === 'help_topic') {
                        $helpTopicId = $trendCheck['help_topic_id'];
                    } elseif ($trendCheck['rule_type'] === 'subject_pattern') {
                        $subjectHash = $trendCheck['subject_hash'];
                    }
                    
                    $escalatedTicketIds = $trendingModel->escalateExistingTickets(
                        $helpTopicId,  // helpTopicId (null if subject pattern rule)
                        $subjectHash,  // subjectHash (null if help topic rule)
                        $trendCheck['priority'],  // newPriority
                        $trendCheck['reason'],  // reason
                        $trendCheck['time_window_hours'] ?? 24  // hoursBack (use time window from rule)
                    );
                    
                    // Log escalation activity if tickets were escalated
                    if (!empty($escalatedTicketIds)) {
                        $activityLog = new ActivityLog();
                        $activityLog->create([
                            'ticket_id' => null, // Batch action, not specific to one ticket
                            'user_id' => null, // System action
                            'action' => 'trending_batch_escalation',
                            'description' => "Trending threshold reached: " . count($escalatedTicketIds) . " tickets auto-escalated to {$trendCheck['priority']}. Reason: {$trendCheck['reason']}"
                        ]);
                    }
                }
                
                // Store complete guest ticket information
                $guestTicketModel = new GuestTicket();
                $guestTicketData = [
                    'ticket_id' => $actualTicketId,
                    'email' => $email,
                    'fullname' => $fullname,
                    'phone' => $phone,
                    'ext' => $ext,
                    'student_id' => $student_id,
                    'vodafone' => $vodafone,
                    'category' => $category,
                    'title' => $title,
                    'description' => $description,
                    'priority' => $priority
                ];
                $guestTicketModel->create($guestTicketData);

                // Store guest contact info for reference
                $_SESSION['guest_ticket_id'] = $actualTicketId;
                $_SESSION['guest_email'] = $email;

                // Get the created ticket to display in confirmation email
                $ticketModel = new Ticket();
                $ticket = $ticketModel->getById($actualTicketId);

                $passwordSetupToken = $userModel->createPasswordSetupToken($userId);
                $passwordSetupLink = APP_URL . 'reset-password?token=' . rawurlencode($passwordSetupToken) . '&mode=setup';

                // Send confirmation email to guest user
                try {
                    $emailService = new EmailService();
                    $emailService->sendTicketCreationConfirmation($ticket, $email, $fullname, $passwordSetupLink);
                } catch (Exception $e) {
                    // Log error but don't fail ticket creation
                    error_log("Failed to send guest confirmation email: " . $e->getMessage());
                }

                // Send notifications to all agents in the department
                if ($department_id) {
                    $userModel = new User();
                    $departmentAgents = $userModel->getAgentsByDepartment($department_id);
                    
                    if ($departmentAgents) {
                        $notificationModel = new Notification();
                        foreach ($departmentAgents as $agent) {
                            // Create in-app notification
                            $notificationModel->create([
                                'user_id' => $agent['id'],
                                'type' => 'new_ticket',
                                'title' => 'New Ticket #' . $ticketId['ticket_number'],
                                'message' => $fullname . ' created ticket: "' . $title . '"',
                                'related_ticket_id' => $actualTicketId
                            ]);
                            
                            // Send email notification to agent
                            if (!empty($agent['email'])) {
                                try {
                                    $emailService = new EmailService();
                                    $emailService->sendNewTicketNotification($ticket, $agent);
                                } catch (Exception $e) {
                                    error_log("Failed to send agent notification email: " . $e->getMessage());
                                }
                            }
                        }
                    }
                }

                // Store ticket data in session for the confirmation page
                $_SESSION['ticket_created'] = [
                    'ticket' => $ticket,
                    'email' => $email,
                    'fullname' => $fullname,
                    'student_id' => $student_id
                ];

                // Redirect to confirmation page (PRG pattern)
                header('Location: ' . APP_URL . 'guest/ticket-confirmation?id=' . $actualTicketId);
                exit;
            } else {
                $errors[] = 'Failed to create ticket. Please try again.';
                include '../app/views/guest/create-ticket.php';
            }
        }
    }

    /**
     * Show ticket confirmation page for guests
     */
    public function ticketConfirmation()
    {
        // Check if we have session data from the redirect (PRG pattern)
        if (!isset($_SESSION['ticket_created'])) {
            header('Location: ' . APP_URL . 'guest/tracking');
            exit;
        }

        // Retrieve ticket data from session
        $ticket = $_SESSION['ticket_created']['ticket'];
        $email = $_SESSION['ticket_created']['email'];
        $fullname = $_SESSION['ticket_created']['fullname'];
        $student_id = $_SESSION['ticket_created']['student_id'];

        // Clear the session data after retrieving it
        unset($_SESSION['ticket_created']);

        include '../app/views/guest/ticket-confirmation.php';
    }

    /**
     * Show guest tracking/dashboard page
     */
    public function tracking()
    {
        include '../app/views/guest/tracking.php';
    }

    /**
     * Show guest ticket search/view page
     */
    public function viewTicketStatus()
    {
        $ticket = null;
        $replies = [];
        $error = null;
        $ticketId = null;
        $searchEmail = null;

        // First check if we have ticket info stored in session (from reply submission or previous search)
        if (isset($_SESSION['guest_view_ticket'])) {
            $searchEmail = $_SESSION['guest_view_ticket']['email'];
            $ticketId = $_SESSION['guest_view_ticket']['ticket_id'];
            // Clear the session data after retrieving
            unset($_SESSION['guest_view_ticket']);
        }
        // Then check if both email and ticket_id are provided in POST
        elseif ((isset($_POST['email']) && !empty($_POST['email'])) && 
            (isset($_POST['ticket_id']) && !empty($_POST['ticket_id']))) {
            
            $searchEmail = trim($_POST['email']);
            $ticketId = trim($_POST['ticket_id']);
        }
        
        // If we have search criteria, process the ticket lookup
        if ($searchEmail && $ticketId) {
            
            // Validate email format
            if (!filter_var($searchEmail, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                // Search for ticket by ticket_number (including merged child tickets)
                $ticketModel = new Ticket();
                $replyModel = new Reply();
                
                // Use getByTicketNumber which doesn't filter out merged tickets
                $ticket = $ticketModel->getByTicketNumber($ticketId);
                
                if (!$ticket) {
                    $error = 'No ticket found with the provided email and ticket number. Please check your details.';
                } else {
                    // Check if the email matches the ticket creator's email
                    if (strtolower($ticket['email']) !== strtolower($searchEmail)) {
                        $ticket = null;
                        $error = 'No ticket found with the provided email and ticket number. Please check your details.';
                    } else {
                        // Check if this ticket was merged into another ticket
                        if (!empty($ticket['merged_into'])) {
                            // This is a child ticket - get the parent ticket for replies
                            $parentTicket = $ticketModel->getById($ticket['merged_into']);
                            
                            if ($parentTicket) {
                                // Store the parent ticket ID for fetching replies
                                $ticket['parent_ticket_id'] = $parentTicket['id'];
                            }
                        }
                        
                        // Get replies - use parent ticket ID if this is a merged child ticket
                        $ticketIdForReplies = isset($ticket['parent_ticket_id']) ? $ticket['parent_ticket_id'] : $ticket['id'];
                        $replies = $replyModel->getByTicketId($ticketIdForReplies);
                        
                        // Load attachments
                        require_once '../app/models/Attachment.php';
                        $attachmentModel = new Attachment();
                        $attachments = $attachmentModel->getByTicketId($ticketIdForReplies);
                        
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
                    }
                }
            }
        }

        include '../app/views/guest/view-ticket-status.php';
    }

    /**
     * Add a reply to a guest ticket
     */
    public function addReply()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Require HTML helper for sanitization
            require_once '../app/helpers/HtmlHelper.php';
            
            $ticketId = $_POST['ticket_id'] ?? null;
            $email = $_POST['email'] ?? null;
            $message = HtmlHelper::sanitize($_POST['message'] ?? '');

            // Validation
            $errors = [];

            if (!$ticketId) {
                $errors[] = 'Invalid ticket ID';
            }
            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email address';
            }
            if (empty($message)) {
                $errors[] = 'Reply message is required';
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

            if (!empty($errors)) {
                $_SESSION['error'] = implode(', ', $errors);
                // Store ticket info in session for POST redirect
                $_SESSION['guest_view_ticket'] = [
                    'ticket_id' => $ticketId,
                    'email' => $email
                ];
                header('Location: ' . APP_URL . 'guest/view-ticket-status');
                exit;
            }

            // Verify ticket exists and email matches
            $ticketModel = new Ticket();
            $ticket = $ticketModel->getById($ticketId);

            if (!$ticket || strtolower($ticket['email']) !== strtolower($email)) {
                $_SESSION['error'] = 'Unauthorized access';
                header('Location: ' . APP_URL . 'guest/view-ticket-status');
                exit;
            }

            // Create reply (using the guest's user account)
            $replyModel = new Reply();
            $replyData = [
                'ticket_id' => $ticketId,
                'user_id' => $ticket['user_id'],
                'message' => $message
            ];

            $replyId = $replyModel->create($replyData);
            if ($replyId) {
                // Handle file attachments for reply
                if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
                    require_once '../app/models/Attachment.php';
                    $uploadResult = Attachment::uploadMultipleFiles($_FILES['attachments'], $ticketId, $ticket['user_id'], $replyId);
                    
                    if (!$uploadResult['success']) {
                        $_SESSION['error'] = implode(', ', $uploadResult['errors']);
                    }
                }
                
                // Store success message and ticket info in session
                $_SESSION['success'] = 'Your reply has been submitted successfully!';
                $_SESSION['guest_view_ticket'] = [
                    'ticket_id' => $ticket['ticket_number'],
                    'email' => $email
                ];
                header('Location: ' . APP_URL . 'guest/view-ticket-status');
                exit;
            } else {
                $_SESSION['error'] = 'Failed to submit reply';
                $_SESSION['guest_view_ticket'] = [
                    'ticket_id' => $ticket['ticket_number'],
                    'email' => $email
                ];
                header('Location: ' . APP_URL . 'guest/view-ticket-status');
                exit;
            }
        }

        // If not POST, redirect to view ticket
        header('Location: ' . APP_URL . 'guest/view-ticket-status');
        exit;
    }
}
?>
