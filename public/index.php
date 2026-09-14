<?php

/**
 * Main Router for the Application
 */

// Session timeout: 15 minutes of inactivity
$timeout_duration = 15 * 60; // 15 minutes in seconds (change this value to adjust timeout)

// Configure session settings
ini_set('session.gc_maxlifetime', $timeout_duration); // Automatically match timeout duration
ini_set('session.cookie_lifetime', 0); // Cookie expires when browser closes
session_start();

// Load configuration first (needed for APP_URL)
require_once('../config/Config.php');
require_once('../config/Constants.php');
require_once('../config/Database.php');
require_once('../app/config/Email.php');

// Get the request URI early to check if this is a guest route
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_check = str_replace('/ticketing_system/public', '', $request_uri);
$request_check = trim($request_check, '/');
$is_guest_route = (strpos($request_check, 'guest/') === 0 || 
                    $request_check === 'view-ticket-status' || 
                    $request_check === 'guest-add-reply');

// Check if user is logged in and session has timed out
// Guest users (viewing tickets without login) should NEVER be timed out to login page
if (isset($_SESSION['user_id']) && isset($_SESSION['LAST_ACTIVITY']) && !$is_guest_route) {
    $inactive_time = time() - $_SESSION['LAST_ACTIVITY'];
    
    // Debug logging (can be removed later)
    error_log("Session Check - User ID: " . $_SESSION['user_id'] . ", Inactive time: " . $inactive_time . " seconds, Timeout: " . $timeout_duration . " seconds");
    
    if ($inactive_time > $timeout_duration) {
        // Session has expired due to inactivity
        $user_id = $_SESSION['user_id'];
        $user_email = $_SESSION['user_email'] ?? 'unknown';
        
        error_log("SESSION TIMEOUT - User ID: $user_id, Inactive: " . round($inactive_time / 60) . " minutes");
        
        // Log the session timeout
        try {
            require_once('../app/models/ActivityLog.php');
            $activityLog = new ActivityLog();
            $activityLog->create([
                'ticket_id' => null,
                'user_id' => $user_id,
                'action' => 'session_timeout',
                'description' => 'User session expired due to ' . round($inactive_time / 60) . ' minutes of inactivity',
                'old_value' => 'Last activity: ' . date('Y-m-d H:i:s', $_SESSION['LAST_ACTIVITY']),
                'new_value' => 'Logged out at: ' . date('Y-m-d H:i:s')
            ]);
        } catch (Exception $e) {
            error_log("Failed to log session timeout: " . $e->getMessage());
        }
        
        // Destroy the session
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['session_expired'] = 'Your session has expired due to ' . round($inactive_time / 60) . ' minutes of inactivity. Please login again.';
        
        // Redirect to login
        header('Location: ' . APP_URL . 'login');
        exit;
    }
}

// For guest users viewing tickets, clear their session data after timeout but redirect to tracking page
if (!isset($_SESSION['user_id']) && isset($_SESSION['LAST_ACTIVITY'])) {
    $inactive_time = time() - $_SESSION['LAST_ACTIVITY'];
    
    if ($inactive_time > $timeout_duration) {
        // Clear guest session data but redirect to tracking page, not login
        $was_viewing_ticket = isset($_SESSION['guest_ticket_id']) || isset($_SESSION['guest_email']);
        
        session_unset();
        session_destroy();
        session_start();
        
        // Only redirect if they were actually viewing a ticket
        if ($was_viewing_ticket) {
            $_SESSION['info'] = 'Your session has expired. Please enter your ticket information again.';
            header('Location: ' . APP_URL . 'guest/track');
            exit;
        }
    }
}

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// Load helpers
require_once('../app/helpers/DateHelper.php');
require_once('../app/helpers/CSRFHelper.php');

// Load services
require_once('../app/services/EmailService.php');

// Load middleware
require_once('../app/middleware/Auth.php');

// Load models
require_once('../app/models/User.php');
require_once('../app/models/Ticket.php');
require_once('../app/models/Reply.php');
require_once('../app/models/Department.php');
require_once('../app/models/SLA.php');
require_once('../app/models/HelpTopic.php');
require_once('../app/models/GuestTicket.php');
require_once('../app/models/ActivityLog.php');
require_once('../app/models/Notification.php');
require_once('../app/models/Role.php');
require_once('../app/models/Permission.php');
require_once('../app/models/DepartmentAgent.php');
require_once('../app/models/TrendingIssue.php');
require_once('../app/models/EmailSettings.php');
require_once('../app/models/CannedResponse.php');
require_once('../app/models/TicketFormSettings.php');
require_once('../app/models/TicketFormField.php');

// Load controllers
require_once('../app/controllers/AuthController.php');
require_once('../app/controllers/TicketController.php');
require_once('../app/controllers/AdminController.php');
require_once('../app/controllers/GuestController.php');

// Get the request URI
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request = str_replace('/ticketing_system/public', '', $request);
$request = trim($request, '/');

// Update last activity timestamp for logged-in users
// Exclude background/polling requests that shouldn't reset the timeout
$non_activity_routes = [
    'admin/get-notifications-count',
    'admin/mark-notification-as-read',
    'get-ticket' // AJAX ticket updates
];

$current_route = $request;
$is_background_request = false;

foreach ($non_activity_routes as $route) {
    if (strpos($current_route, $route) !== false) {
        $is_background_request = true;
        break;
    }
}

// Only update LAST_ACTIVITY for actual user interactions, not background polling
if (isset($_SESSION['user_id']) && !$is_background_request) {
    $_SESSION['LAST_ACTIVITY'] = time();
}

// Route handling
$parts = explode('/', $request);
$action = $parts[0] ?? '';
$id = $parts[1] ?? null;

// Clear any old messages after displaying
function getSessionMessage($type)
{
    $message = $_SESSION[$type] ?? null;
    if ($message) {
        unset($_SESSION[$type]);
    }
    return $message;
}

// Route dispatcher
switch ($action) {
    // Authentication routes
    case 'login':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->handleLogin();
        } else {
            $controller->login();
        }
        break;

    case 'register':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->handleRegister();
        } else {
            $controller->register();
        }
        break;

    case 'forgot-password':
        $controller = new AuthController();
        $controller->forgotPassword();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'reset-password':
        $controller = new AuthController();
        $controller->showResetPassword();
        break;

    case 'reset-password-submit':
        $controller = new AuthController();
        $controller->submitPasswordReset();
        break;

    // User ticket routes
    case 'dashboard':
        $controller = new TicketController();
        $controller->dashboard();
        break;

    case 'create-ticket':
        $controller = new TicketController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        break;

    case 'ticket':
        $controller = new TicketController();
        // Handle both /ticket/123 and /ticket?id=123
        if (!isset($_GET['id']) && isset($parts[1])) {
            $_GET['id'] = $parts[1];
        }
        $controller->view();
        break;

    case 'add-reply':
        $controller = new TicketController();
        $controller->addReply();
        break;

    case 'download-attachment':
        $controller = new TicketController();
        $controller->downloadAttachment();
        break;

    case 'view-attachment':
        $controller = new TicketController();
        $controller->viewAttachment();
        break;

    case 'close-ticket':
        $controller = new TicketController();
        $controller->close();
        break;

    case 'get-ticket':
        $controller = new TicketController();
        $controller->getTicketData();
        break;

    case 'user-reopen-ticket':
        $controller = new TicketController();
        $controller->userReopenTicket();
        break;

    case 'profile':
        $controller = new TicketController();
        $controller->profile();
        break;

    case 'update-profile':
        $controller = new TicketController();
        $controller->updateProfile();
        break;

    case 'update-password':
        $controller = new TicketController();
        $controller->updatePassword();
        break;

    // Guest routes
    case 'guest':
        $subaction = $parts[1] ?? 'tracking';
        $controller = new GuestController();

        switch ($subaction) {
            case 'create-ticket':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->storeTicket();
                } else {
                    $controller->createTicketForm();
                }
                break;
            case 'ticket-confirmation':
                $controller->ticketConfirmation();
                break;
            case 'view-ticket-status':
                $controller->viewTicketStatus();
                break;
            case 'add-reply':
                $controller->addReply();
                break;
            case 'tracking':
            default:
                $controller->tracking();
                break;
        }
        break;

    // Admin/Agent routes
    case 'admin':
        Auth::requireAgent();  // Allow both admin and agent
        $subaction = $parts[1] ?? 'dashboard';
        $controller = new AdminController();

        switch ($subaction) {
            case 'tickets':
                $controller->tickets();
                break;
            case 'users':
                // Permission check handled in controller method
                $controller->users();
                break;
            case 'user':
                // Permission check handled in controller method
                $controller->viewUser();
                break;
            case 'departments':
                $controller->departments();
                break;
            case 'add-department':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->addDepartment();
                } else {
                    $controller->addDepartment();
                }
                break;
            case 'delete-department':
                $controller->deleteDepartment();
                break;
            case 'edit-department':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->editDepartment();
                } else {
                    $controller->editDepartment();
                }
                break;
            case 'help-topics':
                $controller->helpTopics();
                break;
            case 'get-sla-policies':
                $controller->getSLAPolicies();
                break;
            case 'update-sla':
                $controller->updateSLA();
                break;
            case 'add-help-topic':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->addHelpTopic();
                } else {
                    $controller->addHelpTopic();
                }
                break;
            case 'delete-help-topic':
                $controller->deleteHelpTopic();
                break;
            case 'edit-help-topic':
                $controller->editHelpTopic();
                break;
            case 'update-help-topic':
                $controller->updateHelpTopic();
                break;
            case 'update-help-topic-keywords':
                $controller->updateHelpTopicKeywords();
                break;
            case 'update-help-topic-subjects':
                $controller->updateHelpTopicSubjects();
                break;
            case 'add-help-topic-subjects':
                $controller->addHelpTopicSubjects();
                break;
            case 'remove-help-topic-subject':
                $controller->removeHelpTopicSubject();
                break;
            case 'update-ticket-form-settings':
                $controller->updateTicketFormSettings();
                break;
            case 'save-ticket-form-field':
                $controller->saveTicketFormField();
                break;
            case 'delete-ticket-form-field':
                $controller->deleteTicketFormField();
                break;
            case 'assign-agent':
                $controller->assignAgent();
                break;
            case 'remove-agent':
                $controller->removeAgent();
                break;
            case 'assign-help-topic':
                $controller->assignHelpTopic();
                break;
            case 'remove-help-topic':
                $controller->removeHelpTopic();
                break;
            case 'get-department-details':
                $controller->getDepartmentDetails();
                break;
            case 'activity-logs':
                $controller->activityLogs();
                break;
            case 'mark-notification-as-read':
                $controller->markNotificationAsRead();
                break;
            case 'mark-all-notifications-as-read':
                $controller->markAllNotificationsAsRead();
                break;
            case 'get-notifications-count':
                $controller->getNotificationsCount();
                break;
            case 'get-agents':
                $controller->getAgents();
                break;
            case 'assign-ticket':
                $controller->assignTicket();
                break;
            case 'send-welcome-email':
                $controller->sendWelcomeEmail();
                break;
            case 'add-staff':
                $controller->addStaff();
                break;
            case 'roles-permissions':
                // Only super admin can manage roles & permissions
                Auth::requireSuperAdmin();
                $controller->rolesPermissions();
                break;
            case 'add-role':
                Auth::requireSuperAdmin();
                $controller->addRole();
                break;
            case 'edit-role':
                Auth::requireSuperAdmin();
                $controller->editRole();
                break;
            case 'delete-role':
                Auth::requireSuperAdmin();
                $controller->deleteRole();
                break;
            case 'update-role-permissions':
                Auth::requireSuperAdmin();
                $controller->updateRolePermissions();
                break;
            case 'add-permission':
                Auth::requireSuperAdmin();
                $controller->addPermission();
                break;
            case 'edit-permission':
                Auth::requireSuperAdmin();
                $controller->editPermission();
                break;
            case 'delete-permission':
                Auth::requireSuperAdmin();
                $controller->deletePermission();
                break;
            case 'get-user-roles':
                $controller->getUserRoles();
                break;
            case 'manage-user-role':
                $controller->manageUserRole();
                break;
            case 'assign-user-department':
                $controller->assignUserDepartment();
                break;
            case 'remove-user-department':
                $controller->removeUserDepartment();
                break;
            case 'update-department-permission':
                $controller->updateDepartmentPermission();
                break;
            case 'get-help-topics-for-user':
                $controller->getHelpTopicsForUser();
                break;
            case 'merge-tickets':
                $controller->mergeTickets();
                break;
            case 'unmerge-tickets':
                $controller->unmergeTickets();
                break;
            case 'delete-data':
                // Super admin only
                Auth::requireSuperAdmin();
                $controller->deleteData();
                break;
            case 'email-settings':
                // Permission check handled in controller method
                $controller->emailSettings();
                break;
            case 'anonymization-settings':
                $controller->anonymizationSettings();
                break;
            case 'save-anonymization-settings':
            case 'admin/save-anonymization-settings':
                $controller->saveAnonymizationSettings();
                break;
            case 'run-anonymization':
            case 'admin/run-anonymization':
                $controller->runAnonymization();
                break;
            case 'anonymize-ticket':
                $controller->anonymizeTicket();
                break;
            case 'restore-ticket':
                $controller->restoreTicket();
                break;
            case 'toggle-prevent-anonymization':
                $controller->togglePreventAnonymization();
                break;
            case 'permanently-delete-data':
                $controller->permanentlyDeleteData();
                break;
            case 'canned-responses':
                $controller->cannedResponses();
                break;
            case 'create-canned-response':
                $controller->createCannedResponse();
                break;
            case 'update-canned-response':
                $controller->updateCannedResponse();
                break;
            case 'delete-canned-response':
                $controller->deleteCannedResponse();
                break;
            case 'toggle-canned-response':
                $controller->toggleCannedResponse();
                break;
            case 'get-canned-response':
                $controller->getCannedResponse();
                break;
            case 'get-canned-responses-for-reply':
                $controller->getCannedResponsesForReply();
                break;
            case 'dashboard':
            default:
                $controller->dashboard();
                break;
        }
        break;

    case 'admin-send-reset-link':
        $controller = new AdminController();
        $controller->sendPasswordResetLink();
        break;

    case 'admin-update-ticket':
        $controller = new AdminController();
        $controller->updateTicket();
        break;

    case 'admin-delete-user':
        $controller = new AdminController();
        $controller->deleteUser();
        break;

    case 'admin-reset-agent-password':
        $controller = new AdminController();
        $controller->resetAgentPassword();
        break;

    case 'admin-close-ticket':
        $controller = new AdminController();
        $controller->closeTicket();
        break;

    case 'admin-delete-ticket':
        $controller = new AdminController();
        $controller->deleteTicket();
        break;

    case 'admin-delete-tickets':
        $controller = new AdminController();
        $controller->deleteTickets();
        break;

    case 'admin-reopen-ticket':
        $controller = new AdminController();
        $controller->reopenTicket();
        break;

    // Default - redirect to appropriate dashboard based on role
    default:
        if (Auth::isLoggedIn()) {
            if (Auth::isAdmin()) {
                header('Location: ' . APP_URL . 'admin/dashboard');
            } elseif (Auth::isAgent()) {
                header('Location: ' . APP_URL . 'admin/dashboard');
            } else {
                header('Location: ' . APP_URL . 'dashboard');
            }
        } else {
            header('Location: ' . APP_URL . 'login');
        }
        exit;
}

?>
