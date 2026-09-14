<?php

require_once __DIR__ . '/../helpers/Cache.php';

/**
 * Admin Controller
 */
class AdminController
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        // Agents and Admins can access
        Auth::requireAgent();

        $ticketModel = new Ticket();
        $userModel = new User();
        $notificationModel = new Notification();

        $totalTickets = $ticketModel->countTotal();
        $recentTickets = $ticketModel->getAll(5, 0);
        
        // Count only staff users (users with admin, agent, or department_manager roles)
        $roleModel = new Role();
        $staffRoles = ['super_admin', 'admin', 'agent', 'department_manager'];
        $totalUsers = $roleModel->countUsersWithRoles($staffRoles);
        
        $openTickets = $ticketModel->countOpen();
        
        // Get tickets assigned to current agent or in their departments
        $myAssignedTickets = $ticketModel->getAll(100, 0, $_SESSION['user_id'], true);
        
        // Get notifications for current user
        $notifications = $notificationModel->getNotifications($_SESSION['user_id'], 10, 0);
        $unreadCount = $notificationModel->countUnread($_SESSION['user_id']);
        
        // Get all tickets for analytics
        $allTickets = $ticketModel->getAll(1000, 0); // Get all tickets

        // Resolve custom date range for analytics/reporting (start_date -> end_date)
        list($analyticsStart, $analyticsEnd) = $this->resolveDateRange();

        // Prepare chart data - tickets created and closed by date
        $chartData = $this->generateChartData($analyticsStart, $analyticsEnd);
        
        // Prepare statistics data
        $statisticsData = $this->generateStatisticsData($analyticsStart, $analyticsEnd);

        // Default values for the dashboard date range controls
        $defaultStartDate = $analyticsStart;
        $defaultEndDate = $analyticsEnd;
        $statsRangeLabel = date('F d, Y', strtotime($analyticsStart)) . ' - ' . date('F d, Y', strtotime($analyticsEnd));
        
        // Get SLA metrics by department
        $departmentMetrics = $this->getDepartmentMetrics();

        // Get all SLA metrics in one optimized query
        $slaMetrics = $this->getAllSLAMetrics();
        $topicResponseMetrics = $slaMetrics['topic_response'];
        $topicServiceMetrics = $slaMetrics['topic_service'];
        $topicAwaitingCounts = $slaMetrics['topic_awaiting'];
        $agentResponseMetrics = $slaMetrics['agent_response'];
        $agentServiceMetrics = $slaMetrics['agent_service'];
        $agentAwaitingCounts = $slaMetrics['agent_awaiting'];
        $departmentAwaitingCounts = $slaMetrics['department_awaiting'];

        // True "overdue" = open ticket with no staff reply yet that has exceeded its SLA response deadline
        $overdueByDepartment = [];
        foreach ($ticketModel->countAwaitingResponseByDepartment() as $row) {
            $overdueByDepartment[$row['name']] = (int)$row['awaiting_count'];
        }
        $overdueByTopic = [];
        foreach ($ticketModel->countAwaitingResponseByTopic() as $row) {
            $overdueByTopic[$row['topic_name']] = (int)$row['awaiting_count'];
        }
        $overdueByAgent = [];
        foreach ($ticketModel->countAwaitingResponseByAgent() as $row) {
            $overdueByAgent[$row['agent_name']] = (int)$row['awaiting_count'];
        }
        
        // Debug: Log the awaiting counts
        error_log("Topic Awaiting Counts: " . print_r($topicAwaitingCounts, true));
        error_log("Agent Awaiting Counts: " . print_r($agentAwaitingCounts, true));
        error_log("Department Awaiting Counts: " . print_r($departmentAwaitingCounts, true));

        include '../app/views/admin/dashboard.php';
    }

    /**
     * Resolve a custom date range from GET parameters (or sensible defaults)
     *
     * @return array [start_date Y-m-d, end_date Y-m-d]
     */
    private function resolveDateRange()
    {
        $startDate = $_GET['start_date'] ?? '';
        $endDate = $_GET['end_date'] ?? '';

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = date('Y-m-d', strtotime('-29 days'));
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = date('Y-m-d');
        }

        // Swap if end is before start
        if (strtotime($endDate) < strtotime($startDate)) {
            list($startDate, $endDate) = [$endDate, $startDate];
        }

        return [$startDate, $endDate];
    }

    /**
     * Get all SLA metrics in one optimized query with caching
     */
    private function getAllSLAMetrics()
    {
        $cacheKey = 'dashboard_sla_metrics';
        $cached = Cache::get($cacheKey);

        if ($cached !== false) {
            return $cached;
        }

        $db = new Database();
        $pdo = $db->getConnection();

        $metrics = [
            'topic_response' => [],
            'topic_service' => [],
            'topic_awaiting' => [],
            'agent_response' => [],
            'agent_service' => [],
            'agent_awaiting' => [],
            'department_awaiting' => []
        ];

        // Combined query for topic metrics (response time, service time, awaiting count)
        $topicQuery = "
            SELECT
                COALESCE(NULLIF(t.category, ''), 'Uncategorized') as topic_name,
                AVG(CASE WHEN r.created_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, t.created_at, r.created_at) END) as avg_response_hours,
                AVG(CASE WHEN t.status = 'closed' AND t.closed_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at) END) as avg_service_hours,
                COUNT(CASE WHEN t.status IN ('open', 'pending') THEN 1 END) as awaiting_count
            FROM tickets t
            LEFT JOIN (
                SELECT ticket_id, MIN(created_at) as created_at
                FROM replies
                WHERE user_id IN (
                    SELECT DISTINCT ur.user_id
                    FROM user_roles ur
                    JOIN roles r ON ur.role_id = r.id
                    WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                )
                GROUP BY ticket_id
            ) r ON t.id = r.ticket_id
            WHERE t.merged_into IS NULL
            GROUP BY COALESCE(NULLIF(t.category, ''), 'Uncategorized')
            ORDER BY topic_name
        ";

        $stmt = $pdo->prepare($topicQuery);
        $stmt->execute();
        $topicResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($topicResults as $result) {
            $topicName = $result['topic_name'];

            $metrics['topic_response'][$topicName] = [
                'avg_hours' => $result['avg_response_hours'] ? round($result['avg_response_hours'], 2) : null,
                'formatted' => Ticket::formatTime($result['avg_response_hours'])
            ];

            $metrics['topic_service'][$topicName] = [
                'avg_hours' => $result['avg_service_hours'] ? round($result['avg_service_hours'], 2) : null,
                'formatted' => Ticket::formatTime($result['avg_service_hours'])
            ];

            $metrics['topic_awaiting'][$topicName] = (int)$result['awaiting_count'];
        }

        // Combined query for agent metrics
        $agentQuery = "
            SELECT
                COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned') as agent_name,
                AVG(CASE WHEN r.created_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, t.created_at, r.created_at) END) as avg_response_hours,
                AVG(CASE WHEN t.status = 'closed' AND t.closed_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at) END) as avg_service_hours,
                COUNT(CASE WHEN t.status IN ('open', 'pending') THEN 1 END) as awaiting_count
            FROM tickets t
            LEFT JOIN users u ON t.assigned_to = u.id
            LEFT JOIN (
                SELECT ticket_id, MIN(created_at) as created_at
                FROM replies
                WHERE user_id IN (
                    SELECT DISTINCT ur.user_id
                    FROM user_roles ur
                    JOIN roles r ON ur.role_id = r.id
                    WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                )
                GROUP BY ticket_id
            ) r ON t.id = r.ticket_id
            WHERE t.merged_into IS NULL
            GROUP BY COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned')
            ORDER BY agent_name
        ";

        $stmt = $pdo->prepare($agentQuery);
        $stmt->execute();
        $agentResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($agentResults as $result) {
            $agentName = $result['agent_name'];

            $metrics['agent_response'][$agentName] = [
                'avg_hours' => $result['avg_response_hours'] ? round($result['avg_response_hours'], 2) : null,
                'formatted' => Ticket::formatTime($result['avg_response_hours'])
            ];

            $metrics['agent_service'][$agentName] = [
                'avg_hours' => $result['avg_service_hours'] ? round($result['avg_service_hours'], 2) : null,
                'formatted' => Ticket::formatTime($result['avg_service_hours'])
            ];

            $metrics['agent_awaiting'][$agentName] = (int)$result['awaiting_count'];
        }

        // Query for department awaiting counts
        $deptQuery = "
            SELECT
                d.id,
                d.name,
                COUNT(CASE WHEN t.status IN ('open', 'pending') THEN 1 END) as awaiting_count
            FROM departments d
            LEFT JOIN tickets t ON d.id = t.department_id AND t.merged_into IS NULL
            GROUP BY d.id, d.name
            ORDER BY d.name
        ";

        $stmt = $pdo->prepare($deptQuery);
        $stmt->execute();
        $deptResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($deptResults as $result) {
            $metrics['department_awaiting'][$result['id']] = [
                'name' => $result['name'],
                'awaiting_count' => (int)$result['awaiting_count']
            ];
        }

        // Cache for 5 minutes
        Cache::set($cacheKey, $metrics, 300);

        return $metrics;
    }

    /**
     * Get department metrics using optimized single query with caching
     */
    private function getDepartmentMetrics()
    {
        $cacheKey = 'dashboard_department_metrics';
        $cached = Cache::get($cacheKey);

        if ($cached !== false) {
            return $cached;
        }

        $db = new Database();
        $pdo = $db->getConnection();

        // Single optimized query for all department metrics
        $query = "
            SELECT
                d.id,
                d.name,
                COUNT(CASE WHEN t.status IN ('open', 'pending') THEN 1 END) as awaiting_count,
                AVG(CASE WHEN r.created_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, t.created_at, r.created_at) END) as avg_response_hours,
                AVG(CASE WHEN t.status = 'closed' AND t.closed_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at) END) as avg_service_hours
            FROM departments d
            LEFT JOIN tickets t ON d.id = t.department_id AND t.merged_into IS NULL
            LEFT JOIN (
                SELECT ticket_id, MIN(created_at) as created_at
                FROM replies
                WHERE user_id IN (
                    SELECT DISTINCT ur.user_id
                    FROM user_roles ur
                    JOIN roles r ON ur.role_id = r.id
                    WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                )
                GROUP BY ticket_id
            ) r ON t.id = r.ticket_id
            GROUP BY d.id, d.name
            ORDER BY d.name
        ";

        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $metrics = [];
        foreach ($results as $result) {
            $metrics[] = [
                'id' => $result['id'],
                'name' => $result['name'],
                'overdue_count' => 0, // Would need due_date field to calculate
                'awaiting_count' => (int)$result['awaiting_count'],
                'avg_response_time' => $result['avg_response_hours'] ? round($result['avg_response_hours'], 2) : null,
                'avg_service_time' => $result['avg_service_hours'] ? round($result['avg_service_hours'], 2) : null,
                'response_time_formatted' => Ticket::formatTime($result['avg_response_hours']),
                'service_time_formatted' => Ticket::formatTime($result['avg_service_hours'])
            ];
        }

        // Cache for 5 minutes
        Cache::set($cacheKey, $metrics, 300);

        return $metrics;
    }

    /**
     * Generate chart data from tickets using database aggregation with caching
     */
    private function generateChartData($startDate = null, $endDate = null)
    {
        if (!$startDate) {
            $startDate = date('Y-m-d', strtotime('-29 days'));
        }
        if (!$endDate) {
            $endDate = date('Y-m-d');
        }

        $cacheKey = 'dashboard_chart_data_' . $startDate . '_' . $endDate;
        $cached = Cache::get($cacheKey);

        if ($cached !== false) {
            return $cached;
        }

        $db = new Database();
        $pdo = $db->getConnection();

        $created = [];
        $closed = [];
        $labels = [];

        // Generate date range (inclusive)
        $cursor = new DateTime($startDate);
        $end = new DateTime($endDate);
        while ($cursor <= $end) {
            $labels[] = $cursor->format('M d');
            $cursor->modify('+1 day');
        }

        // Query for tickets created per day within the range
        $createdQuery = "
            SELECT
                DATE(created_at) as date,
                COUNT(*) as count
            FROM tickets
            WHERE created_at >= :start_date
                AND created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
                AND merged_into IS NULL
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at)
        ";

        $stmt = $pdo->prepare($createdQuery);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $createdResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Query for tickets closed per day within the range
        $closedQuery = "
            SELECT
                DATE(closed_at) as date,
                COUNT(*) as count
            FROM tickets
            WHERE closed_at >= :start_date
                AND closed_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
                AND status = 'closed'
                AND merged_into IS NULL
            GROUP BY DATE(closed_at)
            ORDER BY DATE(closed_at)
        ";

        $stmt = $pdo->prepare($closedQuery);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $closedResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Build lookup maps for created/closed counts
        $createdMap = [];
        foreach ($createdResults as $result) {
            $createdMap[$result['date']] = (int)$result['count'];
        }
        $closedMap = [];
        foreach ($closedResults as $result) {
            $closedMap[$result['date']] = (int)$result['count'];
        }

        // Fill arrays for each day in range
        $cursor = new DateTime($startDate);
        while ($cursor <= $end) {
            $dateStr = $cursor->format('Y-m-d');
            $createdData[] = $createdMap[$dateStr] ?? 0;
            $closedData[] = $closedMap[$dateStr] ?? 0;
            $cursor->modify('+1 day');
        }

        $result = [
            'labels' => $labels,
            'created' => $createdData,
            'closed' => $closedData
        ];

        // Cache for 5 minutes
        Cache::set($cacheKey, $result, 300);

        return $result;
    }    /**
     * Generate statistics data using database aggregation with caching
     */
    private function generateStatisticsData($startDate = null, $endDate = null)
    {
        if (!$startDate) {
            $startDate = date('Y-m-d', strtotime('-29 days'));
        }
        if (!$endDate) {
            $endDate = date('Y-m-d');
        }

        $cacheKey = 'dashboard_statistics_data_' . $startDate . '_' . $endDate;
        $cached = Cache::get($cacheKey);

        if ($cached !== false) {
            return $cached;
        }

        $db = new Database();
        $pdo = $db->getConnection();

        $stats = [
            'department' => [],
            'topic' => [],
            'agent' => []
        ];

        // Get department statistics using aggregation
        $deptQuery = "
            SELECT
                d.id,
                d.name,
                COUNT(CASE WHEN t.status = 'open' THEN 1 END) as opened,
                COUNT(CASE WHEN t.status = 'in_progress' THEN 1 END) as assigned,
                COUNT(CASE WHEN t.status = 'closed' THEN 1 END) as closed,
                COUNT(CASE WHEN t.status = 'reopened' THEN 1 END) as reopened
            FROM departments d
            LEFT JOIN tickets t ON d.id = t.department_id AND t.merged_into IS NULL
                AND t.created_at >= :start_date AND t.created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
            GROUP BY d.id, d.name
            ORDER BY d.name
        ";

        $stmt = $pdo->prepare($deptQuery);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $departmentStats = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $departmentStats[$row['id']] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'opened' => (int)$row['opened'],
                'assigned' => (int)$row['assigned'],
                'overdue' => 0, // Would need due_date field
                'closed' => (int)$row['closed'],
                'reopened' => (int)$row['reopened'],
                'deleted' => 0 // Would need soft delete
            ];
        }

        // Get topic statistics using aggregation
        $topicQuery = "
            SELECT
                COALESCE(NULLIF(t.category, ''), 'Uncategorized') as category,
                COUNT(CASE WHEN t.status = 'open' THEN 1 END) as opened,
                COUNT(CASE WHEN t.status = 'in_progress' THEN 1 END) as assigned,
                COUNT(CASE WHEN t.status = 'closed' THEN 1 END) as closed,
                COUNT(CASE WHEN t.status = 'reopened' THEN 1 END) as reopened
            FROM tickets t
            WHERE t.merged_into IS NULL
                AND t.created_at >= :start_date AND t.created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
            GROUP BY COALESCE(NULLIF(t.category, ''), 'Uncategorized')
            ORDER BY category
        ";

        $stmt = $pdo->prepare($topicQuery);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $topicStats = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $topicStats[$row['category']] = [
                'name' => $row['category'],
                'opened' => (int)$row['opened'],
                'assigned' => (int)$row['assigned'],
                'overdue' => 0,
                'closed' => (int)$row['closed'],
                'reopened' => (int)$row['reopened'],
                'deleted' => 0
            ];
        }

        // Get agent statistics using aggregation
        $agentQuery = "
            SELECT
                COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned') as agent_name,
                COUNT(CASE WHEN t.status = 'open' AND t.assigned_to IS NULL THEN 1 END) as opened,
                COUNT(CASE WHEN t.status = 'in_progress' THEN 1 END) as assigned,
                COUNT(CASE WHEN t.status = 'closed' THEN 1 END) as closed,
                COUNT(CASE WHEN t.status = 'reopened' THEN 1 END) as reopened
            FROM tickets t
            LEFT JOIN users u ON t.assigned_to = u.id
            WHERE t.merged_into IS NULL
                AND t.created_at >= :start_date AND t.created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
            GROUP BY COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned')
            ORDER BY agent_name
        ";

        $stmt = $pdo->prepare($agentQuery);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $agentStats = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $agentStats[$row['agent_name']] = [
                'name' => $row['agent_name'],
                'opened' => (int)$row['opened'],
                'assigned' => (int)$row['assigned'],
                'overdue' => 0,
                'closed' => (int)$row['closed'],
                'reopened' => (int)$row['reopened'],
                'deleted' => 0
            ];
        }

        // Get summary totals
        $summaryQuery = "
            SELECT
                COUNT(CASE WHEN status = 'open' THEN 1 END) as opened,
                COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as assigned,
                COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed,
                COUNT(CASE WHEN status = 'reopened' THEN 1 END) as reopened
            FROM tickets
            WHERE merged_into IS NULL
                AND created_at >= :start_date AND created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
        ";

        $stmt = $pdo->prepare($summaryQuery);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $summary = $stmt->fetch(PDO::FETCH_ASSOC);

        $result = [
            'department' => $departmentStats,
            'topic' => $topicStats,
            'agent' => $agentStats,
            'summary' => [
                'opened' => (int)$summary['opened'],
                'assigned' => (int)$summary['assigned'],
                'closed' => (int)$summary['closed'],
                'reopened' => (int)$summary['reopened']
            ]
        ];

        // Cache for 5 minutes
        Cache::set($cacheKey, $result, 300);

        return $result;
    }

    /**
     * Show all tickets
     */
    public function tickets()
    {
        Auth::requireAgent();  // Allow both admin and agent

        $ticketModel = new Ticket();
        $replyModel = new Reply();
        $userModel = new User();
        $roleModel = new Role();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['per_page']) && (int)$_GET['per_page'] > 0 ? (int)$_GET['per_page'] : TICKET_PER_PAGE;
        $offset = ($page - 1) * $limit;

        // Get current user
        $currentUser = Auth::user();
        $userId = $currentUser['id'];
        
        // Check if user is Super Admin, Admin, or Department Manager
        $userRoles = $roleModel->getUserRoles($userId);
        $isSuperAdminOrAdmin = false;
        $isDepartmentManager = false;
        
        foreach ($userRoles as $role) {
            if (in_array($role['name'], ['super_admin', 'admin'])) {
                $isSuperAdminOrAdmin = true;
                break;
            }
            if ($role['name'] === 'department_manager') {
                $isDepartmentManager = true;
            }
        }
        
        // Super Admin and Admin see all tickets
        // Department Managers see tickets in their departments
        // Agents see only tickets assigned to them or in their departments
        if ($isSuperAdminOrAdmin) {
            $tickets = $ticketModel->getAll($limit, $offset);
        } else {
            // Department Managers and Agents see only tickets in their departments or assigned to them
            $tickets = $ticketModel->getAll($limit, $offset, $userId, true);
        }
        
        $totalTickets = $ticketModel->countTotal();
        $totalPages = ceil($totalTickets / $limit);
        
        // Fetch all replies for each ticket and ensure user info is present
        $allReplies = [];
        foreach ($tickets as &$ticket) {
            $allReplies[$ticket['id']] = $replyModel->getTicketReplies($ticket['id']);
            
            // Check if this ticket has linked tickets (is a parent)
            $linkedTickets = $ticketModel->getMergedTickets($ticket['id']);
            $ticket['linked_tickets'] = $linkedTickets;
            
            // Construct assignee_name from assigned_agent_firstname and assigned_agent_lastname
            if (!empty($ticket['assigned_agent_firstname']) || !empty($ticket['assigned_agent_lastname'])) {
                $ticket['assignee_name'] = trim($ticket['assigned_agent_firstname'] . ' ' . $ticket['assigned_agent_lastname']);
            } else {
                $ticket['assignee_name'] = 'Unassigned';
            }
            
            // Ensure user info is present (fallback if query doesn't include it)
            if (empty($ticket['firstname']) || empty($ticket['lastname'])) {
                $user = $userModel->findById($ticket['user_id']);
                if ($user) {
                    $ticket['firstname'] = $user['firstname'];
                    $ticket['lastname'] = $user['lastname'];
                    if (empty($ticket['email'])) {
                        $ticket['email'] = $user['email'];
                    }
                    if (empty($ticket['student_id']) && isset($user['student_id'])) {
                        $ticket['student_id'] = $user['student_id'];
                    }
                }
            }
        }
        unset($ticket);  // Break the reference to avoid side effects in the view

        include '../app/views/admin/tickets.php';
    }

    /**
     * Get help topics for department managers (only their departments)
     */
    public function getHelpTopicsForUser()
    {
        header('Content-Type: application/json');
        
        $departmentModel = new Department();
        $userId = Auth::userId();
        
        // Department Managers can only see topics from their departments
        if (Auth::isDepartmentManager() && !Auth::isSuperAdmin()) {
            $departmentAgentModel = new DepartmentAgent();
            $userDepartmentIds = $departmentAgentModel->getUserDepartmentIds($userId);
            $helpTopics = $departmentModel->getHelpTopicsForDepartments($userDepartmentIds, 'admin');
        } else {
            // Super Admins and Administrators see all topics
            $helpTopics = $departmentModel->getAllHelpTopics('admin');
        }
        
        echo json_encode(['success' => true, 'helpTopics' => $helpTopics]);
        exit;
    }

    /**
     * Get users for ticket creation (admin only)
     */
    public function getUsersForTicketCreation()
    {
        header('Content-Type: application/json');
        
        Auth::requireAdmin();
        
        $userModel = new User();
        $users = $userModel->getAll();
        
        // Format users for the dropdown
        $formattedUsers = array_map(function($user) {
            $fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
            return [
                'id' => $user['id'],
                'name' => $fullName ?: $user['email'],
                'email' => $user['email']
            ];
        }, $users);
        
        echo json_encode(['success' => true, 'users' => $formattedUsers]);
        exit;
    }

    /**
     * Show all users
     */
    public function users()
    {
        Auth::requirePermission('user.view_all');

        $userModel = new User();
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $users = $userModel->getAll($limit, $offset);
        $totalUsers = count($userModel->getAll());
        $totalPages = ceil($totalUsers / $limit);

        $staffTotal = $userModel->countByRole(ROLE_ADMIN) + $userModel->countByRole(ROLE_AGENT);
        $clientTotal = $userModel->countRegisteredUsers();
        $guestTotal = $userModel->countGuestUsers();

        include '../app/views/admin/users.php';
    }

    /**
     * Show a single user's detail page
     */
    public function viewUser()
    {
        Auth::requirePermission('user.view_all');

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'User ID required';
            header('Location: ' . APP_URL . 'admin/users');
            exit;
        }

        $userModel = new User();
        $user = $userModel->findById($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            header('Location: ' . APP_URL . 'admin/users');
            exit;
        }

        $ticketModel = new Ticket();
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $page = max($page, 1);
        $offset = ($page - 1) * $limit;
        $tickets = $ticketModel->getUserTickets($id, $limit, $offset);
        $totalTickets = (int)$ticketModel->countUserTickets($id);
        $totalPages = ceil($totalTickets / $limit);

        include '../app/views/admin/view-user.php';
    }

    /**
     * Update ticket
     */
    public function updateTicket()
    {
        Auth::requireAgent();  // Allow both admin and agent

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketId = $_POST['ticket_id'] ?? null;
            $status = $_POST['status'] ?? '';
            $priority = $_POST['priority'] ?? '';
            $assignedTo = $_POST['assigned_to'] ?? null;

            if (!$ticketId) {
                $_SESSION['error'] = 'Invalid ticket';
                header('Location: ' . APP_URL . 'admin/tickets');
                exit;
            }

            $ticketModel = new Ticket();
            $ticket = $ticketModel->getById($ticketId);

            if (!$ticket) {
                $_SESSION['error'] = 'Ticket not found';
                header('Location: ' . APP_URL . 'admin/tickets');
                exit;
            }

            $data = [
                'title' => $ticket['title'],
                'description' => $ticket['description'],
                'status' => $status ?: $ticket['status'],
                'priority' => $priority ?: $ticket['priority'],
                'category' => $ticket['category'],
                'assigned_to' => $assignedTo
            ];

            if ($ticketModel->update($ticketId, $data)) {
                $_SESSION['success'] = 'Ticket updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update ticket';
            }

            header('Location: ' . APP_URL . 'admin/tickets');
            exit;
        }
    }

    /**
     * Delete user
     */
    public function deleteUser()
    {
        Auth::requirePermission('user.delete');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;

            if (!$userId) {
                $_SESSION['error'] = 'Invalid user';
                header('Location: ' . APP_URL . 'admin/users');
                exit;
            }

            $userModel = new User();
            if ($userModel->delete($userId)) {
                $_SESSION['success'] = 'User deleted successfully!';
            } else {
                $_SESSION['error'] = 'Failed to delete user';
            }

            header('Location: ' . APP_URL . 'admin/users');
            exit;
        }
    }

    /**
     * Reset agent password
     */
    public function resetAgentPassword()
    {
        Auth::requirePermission('user.reset_password');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $userId = $_POST['user_id'] ?? null;
        $password = $_POST['password'] ?? null;

        if (!$userId || !$password) {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            exit;
        }

        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }

        // Prevent users from resetting their own password (use profile instead)
        if ($user['id'] === $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Cannot reset your own password. Use your profile page instead.']);
            exit;
        }

        // Prevent admins from resetting super admin passwords (only super admins can reset super admin passwords)
        if (!Auth::isSuperAdmin() && $user['role'] === 'super_admin') {
            echo json_encode(['success' => false, 'message' => 'Only Super Admins can reset Super Admin passwords.']);
            exit;
        }

        // Hash the password before updating
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Only update the password field (other fields remain unchanged)
        $updateData = [
            'password' => $hashedPassword
        ];

        if ($userModel->update($userId, $updateData)) {
            // Log the password reset
            $activityLog = new ActivityLog();
            $activityLog->create([
                'ticket_id' => null,
                'user_id' => $_SESSION['user_id'],
                'action' => 'password_reset',
                'description' => 'Admin reset password for user: ' . $user['email'],
                'old_value' => null,
                'new_value' => 'User ID: ' . $userId
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Password reset successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to reset password']);
        }
        exit;
    }

    /**
     * Send password reset link to agent
     */
    public function sendResetLink()
    {
        Auth::requirePermission('user.reset_password');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $userId = $_POST['user_id'] ?? null;
        $email = $_POST['email'] ?? null;

        if (!$userId || !$email) {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            exit;
        }

        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }

        // Only agents can receive reset links
        if ($user['role'] !== ROLE_AGENT) {
            echo json_encode(['success' => false, 'message' => 'Only agents can receive reset links']);
            exit;
        }

        // Generate reset token
        $resetToken = bin2hex(random_bytes(32));
        $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));

        // Store reset token (we'll use a simple approach - store in user table with expiry)
        $updateData = [
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'password' => $user['password'],
            'role' => $user['role'],
            'reset_token' => $resetToken,
            'reset_token_expires' => $expiryTime
        ];

        if ($userModel->update($userId, $updateData)) {
            // Generate reset link
            $resetLink = APP_URL . 'reset-password?token=' . $resetToken . '&id=' . $userId;

            // Send email with reset link
            $subject = 'Password Reset Request - ' . APP_NAME;
            $message = "Hello " . $user['firstname'] . " " . $user['lastname'] . ",\n\n";
            $message .= "An administrator has requested a password reset for your account.\n\n";
            $message .= "Click the link below to set a new password:\n";
            $message .= $resetLink . "\n\n";
            $message .= "This link will expire in 24 hours.\n\n";
            $message .= "If you did not request this, please contact your administrator.\n\n";
            $message .= "Best regards,\n" . APP_NAME;

            $headers = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
            $headers .= "Reply-To: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            if (mail($email, $subject, $message, $headers)) {
                echo json_encode(['success' => true, 'message' => 'Reset link sent successfully']);
            } else {
                echo json_encode(['success' => true, 'message' => 'Token generated but email could not be sent. Please check email configuration.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to generate reset link']);
        }
        exit;
    }

    /**
     * Close a ticket
     */
    public function closeTicket()
    {
        Auth::requirePermission('ticket.close');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');

            $ticketId = $_POST['ticket_id'] ?? null;

            if (!$ticketId) {
                echo json_encode(['success' => false, 'message' => 'Invalid ticket']);
                exit;
            }

            $ticketModel = new Ticket();
            $ticket = $ticketModel->getById($ticketId);

            if (!$ticket) {
                echo json_encode(['success' => false, 'message' => 'Ticket not found']);
                exit;
            }

            // Update ticket status to closed
            $data = [
                'title' => $ticket['title'],
                'description' => $ticket['description'],
                'status' => STATUS_CLOSED,
                'priority' => $ticket['priority'],
                'category' => $ticket['category'],
                'assigned_to' => $ticket['assigned_to']
            ];

            if ($ticketModel->update($ticketId, $data)) {
                // Log the ticket closure
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'ticket_id' => $ticketId,
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'ticket_closed',
                    'description' => 'Ticket #' . $ticket['ticket_number'] . ' (' . $ticket['title'] . ') closed by agent/admin',
                    'old_value' => $ticket['status'],
                    'new_value' => STATUS_CLOSED
                ]);
                
                // If this is a parent ticket, also close all linked child tickets
                $mergedTickets = $ticketModel->getMergedTickets($ticketId);
                if (!empty($mergedTickets)) {
                    foreach ($mergedTickets as $mergedTicket) {
                        // Get the child ticket data to preserve other fields
                        $childTicket = $ticketModel->getById($mergedTicket['id']);
                        if ($childTicket) {
                            $childData = [
                                'title' => $childTicket['title'],
                                'description' => $childTicket['description'],
                                'status' => STATUS_CLOSED,
                                'priority' => $childTicket['priority'],
                                'category' => $childTicket['category'],
                                'assigned_to' => $childTicket['assigned_to']
                            ];
                            $ticketModel->update($mergedTicket['id'], $childData);
                            
                            // Log child ticket closure
                            $activityLog->create([
                                'ticket_id' => $mergedTicket['id'],
                                'user_id' => $_SESSION['user_id'],
                                'action' => 'ticket_closed',
                                'description' => 'Merged ticket #' . $childTicket['ticket_number'] . ' closed automatically with parent ticket',
                                'old_value' => $childTicket['status'],
                                'new_value' => STATUS_CLOSED
                            ]);
                        }
                    }
                }
                
                // Send email notification to ticket creator
                if ($ticket && isset($ticket['email']) && !empty($ticket['email'])) {
                    try {
                        require_once __DIR__ . '/../services/EmailService.php';
                        $emailService = new EmailService();
                        
                        $guestName = $ticket['firstname'] . ' ' . $ticket['lastname'];
                        $guestEmail = $ticket['email'];
                        $resolution = ''; // No resolution notes from admin close
                        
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
                
                echo json_encode(['success' => true, 'message' => 'Ticket closed successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to close ticket']);
            }
            exit;
        }
    }

    /**
     * Delete a ticket
     */
    public function deleteTicket()
    {
        // Require ticket.delete permission
        Auth::requirePermission('ticket.delete');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketId = $_POST['ticket_id'] ?? null;

            if (!$ticketId) {
                $_SESSION['error'] = 'Invalid ticket';
                header('Location: ' . APP_URL . 'admin/tickets');
                exit;
            }

            $ticketModel = new Ticket();
            $ticket = $ticketModel->getById($ticketId);

            if (!$ticket) {
                $_SESSION['error'] = 'Ticket not found';
                header('Location: ' . APP_URL . 'admin/tickets');
                exit;
            }

            // Log the deletion BEFORE deleting the ticket (to avoid foreign key constraint)
            $activityLog = new ActivityLog();
            
            // Log parent ticket deletion
            $logResult = $activityLog->create([
                'ticket_id' => $ticketId,
                'user_id' => $_SESSION['user_id'],
                'action' => 'ticket_deleted',
                'description' => 'Ticket #' . $ticket['ticket_number'] . ' (' . $ticket['title'] . ') deleted by ' . $_SESSION['user_role'],
                'old_value' => json_encode(['id' => $ticket['id'], 'number' => $ticket['ticket_number'], 'title' => $ticket['title']])
            ]);
            
            // Log merged child tickets deletion
            $mergedTickets = $ticketModel->getMergedTickets($ticketId);
            if (!empty($mergedTickets)) {
                foreach ($mergedTickets as $mergedTicket) {
                    $activityLog->create([
                        'ticket_id' => $mergedTicket['id'],
                        'user_id' => $_SESSION['user_id'],
                        'action' => 'ticket_deleted',
                        'description' => 'Merged ticket #' . $mergedTicket['ticket_number'] . ' (' . $mergedTicket['title'] . ') deleted as part of parent ticket deletion',
                        'old_value' => json_encode(['id' => $mergedTicket['id'], 'number' => $mergedTicket['ticket_number'], 'title' => $mergedTicket['title']])
                    ]);
                }
            }

            if ($ticketModel->delete($ticketId)) {
                $deletedCount = 1 + count($mergedTickets);
                $_SESSION['success'] = $deletedCount > 1 
                    ? "Ticket and {$deletedCount} merged ticket(s) deleted successfully!" 
                    : 'Ticket deleted successfully!';
            } else {
                $_SESSION['error'] = 'Failed to delete ticket';
            }

            header('Location: ' . APP_URL . 'admin/tickets');
            exit;
        }
    }

    /**
     * Delete multiple tickets
     */
    public function deleteTickets()
    {
        // Require ticket.delete permission
        Auth::requirePermission('ticket.delete');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');
            
            $ticketIdsJson = $_POST['ticket_ids'] ?? null;
            
            if (!$ticketIdsJson) {
                echo json_encode(['success' => false, 'message' => 'No tickets selected']);
                exit;
            }

            $ticketIds = json_decode($ticketIdsJson, true);

            if (!is_array($ticketIds) || empty($ticketIds)) {
                echo json_encode(['success' => false, 'message' => 'Invalid ticket IDs']);
                exit;
            }

            $ticketModel = new Ticket();
            $activityLog = new ActivityLog();
            $userId = Auth::userId();
            
            $deletedCount = 0;
            $failedCount = 0;

            foreach ($ticketIds as $ticketId) {
                // Get ticket info before deletion
                $ticket = $ticketModel->getById($ticketId);
                
                if (!$ticket) {
                    $failedCount++;
                    continue;
                }

                // Log the deletion BEFORE deleting the ticket (to avoid foreign key constraint)
                $logResult = $activityLog->create([
                    'ticket_id' => $ticketId,
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'ticket_deleted',
                    'description' => 'Ticket #' . $ticketId . ' (' . ($ticket['title'] ?? 'Unknown') . ') deleted by ' . $_SESSION['user_role'],
                    'old_value' => json_encode(['id' => $ticketId, 'number' => $ticket['ticket_number'] ?? '', 'title' => $ticket['title'] ?? ''])
                ]);
                
                if ($ticketModel->delete($ticketId)) {
                    $deletedCount++;
                } else {
                    $failedCount++;
                }
            }

            if ($deletedCount > 0) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Deleted ' . $deletedCount . ' ticket(s)' . ($failedCount > 0 ? ' (' . $failedCount . ' failed)' : '')
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete tickets']);
            }
            exit;
        }
    }

    /**
     * Reopen a closed/resolved ticket
     */
    public function reopenTicket()
    {
        Auth::requirePermission('ticket.reopen');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');

            $ticketId = $_POST['ticket_id'] ?? null;

            if (!$ticketId) {
                echo json_encode(['success' => false, 'message' => 'Invalid ticket']);
                exit;
            }

            $ticketModel = new Ticket();
            $ticket = $ticketModel->getById($ticketId);

            if (!$ticket) {
                echo json_encode(['success' => false, 'message' => 'Ticket not found']);
                exit;
            }

            // Check if ticket is closed or resolved
            if ($ticket['status'] !== 'closed' && $ticket['status'] !== 'resolved') {
                echo json_encode(['success' => false, 'message' => 'Can only reopen closed or resolved tickets']);
                exit;
            }

            if ($ticketModel->reopen($ticketId)) {
                // Log the reopen action
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'ticket_id' => $ticketId,
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'ticket_reopened',
                    'description' => 'Ticket #' . $ticket['id'] . ' (' . $ticket['title'] . ') reopened by ' . $_SESSION['user_role'],
                    'old_value' => json_encode(['status' => $ticket['status']]),
                    'new_value' => json_encode(['status' => 'reopened'])
                ]);

                echo json_encode(['success' => true, 'message' => 'Ticket reopened successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to reopen ticket']);
            }
            exit;
        }
    }

    /**
     * Show all departments
     */
    public function departments()
    {
        // Only allow admins and department managers
        if (!Auth::isAdmin() && !Auth::isDepartmentManager()) {
            Auth::denyAccess("You don't have permission to manage departments.");
            return;
        }

        try {
            $departmentModel = new Department();
            $departmentAgentModel = new DepartmentAgent();
            $departments = []; // Initialize to prevent undefined variable errors

            if (Auth::isAdmin()) {
                // Admins see all departments
                $departments = $departmentModel->getAllWithAgentInfo();
            } elseif (Auth::isDepartmentManager()) {
                // Department managers only see their departments
                $userId = Auth::userId();
                $userDepartments = $departmentAgentModel->getUserDepartments($userId);

                // Filter to only show departments where user is manager
                $departments = [];
                foreach ($userDepartments as $dept) {
                    if ($dept['is_manager']) {
                        // getUserDepartments already returns full department data
                        // Just get the additional agent info
                        $deptId = $dept['id'];
                        $deptDetails = $departmentModel->getByIdWithAgentInfo($deptId);
                        if ($deptDetails) {
                            $departments[] = $deptDetails;
                        }
                    }
                }
            }

            include '../app/views/admin/departments.php';
        } catch (Exception $e) {
            error_log("Error in departments() method: " . $e->getMessage());
            $_SESSION['error'] = "An error occurred while loading departments. Please try again.";
            header('Location: ' . APP_URL . 'admin/dashboard');
            exit;
        }
    }

    /**
     * Add department
     */
    public function addDepartment()
    {
        Auth::requirePermission('department.create');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $departmentModel = new Department();
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? ''
            ];
            if ($data['name'] && $departmentModel->create($data)) {
                $_SESSION['success'] = 'Department created successfully!';
                header('Location: ' . APP_URL . 'admin/departments');
                exit;
            }
            $_SESSION['error'] = 'Failed to create department';
        }
        include '../app/views/admin/add-department.php';
    }

    /**
     * Edit department
     */
    public function editDepartment()
    {
        Auth::requireAgent(); // Base requirement
        
        $departmentModel = new Department();
        $departmentAgentModel = new DepartmentAgent();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Department ID required';
            header('Location: ' . APP_URL . 'admin/departments');
            exit;
        }

        // Check permissions
        if (!Auth::isAdmin() && !Auth::isDepartmentManagerOf($id)) {
            Auth::denyAccess("You don't have permission to edit this department.");
            return;
        }

        $department = $departmentModel->getById($id);

        if (!$department) {
            $_SESSION['error'] = 'Department not found';
            header('Location: ' . APP_URL . 'admin/departments');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'email' => $_POST['email'] ?? ''
            ];

            if ($data['name'] && $departmentModel->update($id, $data)) {
                $_SESSION['success'] = 'Department updated successfully!';
                header('Location: ' . APP_URL . 'admin/departments');
                exit;
            }
            $_SESSION['error'] = 'Failed to update department';
        }

        include '../app/views/admin/edit-department.php';
    }

    /**
     * Delete department
     */
    public function deleteDepartment()
    {
        Auth::requirePermission('department.delete');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $departmentModel = new Department();
            if ($departmentModel->delete($_POST['id'] ?? 0)) {
                $_SESSION['success'] = 'Department deleted!';
            }
            header('Location: ' . APP_URL . 'admin/departments');
            exit;
        }
    }

    /**
     * Show all help topics
     */
    public function helpTopics()
    {
        Auth::requirePermission('help_topic.view');
        
        // Handle AJAX actions for trending rules and analytics
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'get-trending-rules':
                    $this->getTrendingRules();
                    return;
                case 'get-trending-rule':
                    $this->getTrendingRule();
                    return;
                case 'create-trending-rule':
                    $this->createTrendingRule();
                    return;
                case 'update-trending-rule':
                    $this->updateTrendingRule();
                    return;
                case 'delete-trending-rule':
                    $this->deleteTrendingRule();
                    return;
                case 'get-trending-analytics':
                    $this->getTrendingAnalytics();
                    return;
                case 'download-trending-report':
                    $this->downloadTrendingReport();
                    return;
            }
        }
        
        $topicModel = new HelpTopic();
        $activeGroup = isset($_GET['group']) && in_array($_GET['group'], ['user', 'admin', 'guest'], true) ? $_GET['group'] : 'user';
        $topics = $topicModel->getAllForGroup($activeGroup);
        $formSettings = (new TicketFormSettings())->get($activeGroup);
        $formFields = (new TicketFormField())->getAll($activeGroup);
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        include '../app/views/admin/help-topics.php';
    }

    /**
     * Add help topic
     */
    public function addHelpTopic()
    {
        Auth::requirePermission('help_topic.create');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $topicModel = new HelpTopic();
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? ''
            ];
            if ($data['name'] && $topicModel->create($data)) {
                $_SESSION['success'] = 'Help topic created successfully!';
                header('Location: ' . APP_URL . 'admin/help-topics');
                exit;
            }
            $_SESSION['error'] = 'Failed to create help topic';
        }
        include '../app/views/admin/add-help-topic.php';
    }

    /**
     * Delete help topic
     */
    public function deleteHelpTopic()
    {
        Auth::requirePermission('help_topic.delete');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $topicModel = new HelpTopic();
            if ($topicModel->delete($_POST['id'] ?? 0)) {
                $_SESSION['success'] = 'Help topic deleted!';
            }
            header('Location: ' . APP_URL . 'admin/help-topics');
            exit;
        }
    }

    /**
     * Edit help topic
     */
    public function editHelpTopic()
    {
        Auth::requirePermission('help_topic.edit');
        
        if (!isset($_GET['id'])) {
            $_SESSION['error'] = 'Invalid help topic ID';
            header('Location: ' . APP_URL . 'admin/help-topics');
            exit;
        }

        $topicModel = new HelpTopic();
        $topic = $topicModel->getById($_GET['id']);

        if (!$topic) {
            $_SESSION['error'] = 'Help topic not found';
            header('Location: ' . APP_URL . 'admin/help-topics');
            exit;
        }

        include '../app/views/admin/edit-help-topic.php';
    }

    /**
     * Update help topic
     */
    public function updateHelpTopic()
    {
        Auth::requirePermission('help_topic.edit');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? '')
            ];

            if (empty($data['name'])) {
                $_SESSION['error'] = 'Topic name is required';
                header('Location: ' . APP_URL . 'admin/edit-help-topic?id=' . ($_POST['id'] ?? ''));
                exit;
            }

            $topicModel = new HelpTopic();
            if ($topicModel->update($_POST['id'], $data)) {
                $_SESSION['success'] = 'Help topic updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update help topic';
            }

            header('Location: ' . APP_URL . 'admin/help-topics');
            exit;
        }
    }

    /**
     * Update help topic keywords (AJAX)
     */
    public function updateHelpTopicKeywords()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $topic_id = $_POST['topic_id'] ?? 0;
        $keywordsJson = trim($_POST['keywords'] ?? '');

        if (!$topic_id) {
            echo json_encode(['success' => false, 'message' => 'Missing topic ID']);
            exit;
        }

        // Validate JSON format
        if ($keywordsJson) {
            $decoded = json_decode($keywordsJson, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['success' => false, 'message' => 'Invalid JSON format']);
                exit;
            }
            
            // Validate each keyword object has required fields
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (!isset($item['keyword']) || !isset($item['priority'])) {
                        echo json_encode(['success' => false, 'message' => 'Each keyword must have keyword and priority fields']);
                        exit;
                    }
                }
            }
        }

        $topicModel = new HelpTopic();
        if ($topicModel->updateKeywords($topic_id, $keywordsJson ?: null)) {
            echo json_encode(['success' => true, 'message' => 'Keywords updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update keywords']);
        }
        exit;
    }

    /**
     * Update help topic predefined subjects (AJAX)
     * Accepts JSON array of strings: ["Internet is down", "Cannot login"]
     */
    public function updateHelpTopicSubjects()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $topic_id = $_POST['topic_id'] ?? 0;
        $subjectsJson = trim($_POST['subjects'] ?? '');
        $group = isset($_POST['group']) && in_array($_POST['group'], ['user', 'admin', 'guest'], true) ? $_POST['group'] : 'user';

        if (!$topic_id) {
            echo json_encode(['success' => false, 'message' => 'Missing topic ID']);
            exit;
        }

        $toStore = $subjectsJson ?: null;

        // Validate JSON format
        if ($subjectsJson) {
            $decoded = json_decode($subjectsJson, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['success' => false, 'message' => 'Invalid JSON format']);
                exit;
            }

            // Each entry must be a string
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (!is_string($item) || trim($item) === '') {
                        echo json_encode(['success' => false, 'message' => 'Each subject must be a non-empty string']);
                        exit;
                    }
                }
                if (empty($decoded)) {
                    $toStore = null;
                }
            }
        }

        $topicModel = new HelpTopic();
        if ($topicModel->updateSubjects($topic_id, $toStore, $group)) {
            echo json_encode(['success' => true, 'message' => 'Subjects updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update subjects']);
        }
        exit;
    }

    /**
     * Append subject options to a help topic (AJAX)
     * Accepts a JSON array of strings; appends (without duplicates) to any existing subjects.
     */
    public function addHelpTopicSubjects()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $topic_id = $_POST['topic_id'] ?? 0;
        $subjectsJson = trim($_POST['subjects'] ?? '');
        $group = isset($_POST['group']) && in_array($_POST['group'], ['user', 'admin', 'guest'], true) ? $_POST['group'] : 'user';

        if (!$topic_id) {
            echo json_encode(['success' => false, 'message' => 'Missing topic ID']);
            exit;
        }

        $newSubjects = [];
        if ($subjectsJson) {
            $decoded = json_decode($subjectsJson, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                echo json_encode(['success' => false, 'message' => 'Invalid subjects format']);
                exit;
            }
            foreach ($decoded as $item) {
                $item = trim((string)$item);
                if ($item !== '') {
                    $newSubjects[] = $item;
                }
            }
        }

        if (empty($newSubjects)) {
            echo json_encode(['success' => false, 'message' => 'Please enter at least one subject']);
            exit;
        }

        $topicModel = new HelpTopic();
        $topic = $topicModel->getById($topic_id);
        $existingRaw = $topicModel->getSubjectsForGroup($topic_id, $group);
        $existing = $existingRaw !== null ? json_decode($existingRaw, true) : [];
        if (!is_array($existing)) {
            $existing = [];
        }

        $added = 0;
        foreach ($newSubjects as $s) {
            if (!in_array($s, $existing, true)) {
                $existing[] = $s;
                $added++;
            }
        }
        if ($added === 0) {
            echo json_encode(['success' => true, 'message' => 'All subjects already exist']);
            exit;
        }

        if ($topicModel->updateSubjects($topic_id, json_encode($existing), $group)) {
            echo json_encode(['success' => true, 'message' => $added . ' subject(s) added to "' . ($topic['name'] ?? 'topic') . '"']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save subjects']);
        }
        exit;
    }

    /**
     * Remove a single subject option from a help topic (AJAX)
     */
    public function removeHelpTopicSubject()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $topic_id = $_POST['topic_id'] ?? 0;
        $subject = trim((string)($_POST['subject'] ?? ''));
        $group = isset($_POST['group']) && in_array($_POST['group'], ['user', 'admin', 'guest'], true) ? $_POST['group'] : 'user';

        if (!$topic_id || $subject === '') {
            echo json_encode(['success' => false, 'message' => 'Missing topic or subject']);
            exit;
        }

        $topicModel = new HelpTopic();
        $topic = $topicModel->getById($topic_id);
        $existingRaw = $topicModel->getSubjectsForGroup($topic_id, $group);
        $existing = $existingRaw !== null ? json_decode($existingRaw, true) : [];
        if (!is_array($existing)) {
            $existing = [];
        }

        $filtered = array_values(array_filter($existing, function ($s) use ($subject) {
            return (string)$s !== $subject;
        }));

        if (count($filtered) === count($existing)) {
            echo json_encode(['success' => false, 'message' => 'Subject not found on this topic']);
            exit;
        }

        if ($topicModel->updateSubjects($topic_id, empty($filtered) ? null : json_encode($filtered), $group)) {
            echo json_encode([
                'success' => true,
                'message' => empty($filtered)
                    ? 'All subjects removed from "' . ($topic['name'] ?? 'topic') . '"'
                    : 'Subject removed from "' . ($topic['name'] ?? 'topic') . '"',
                'remaining' => $filtered,
                'cleared' => empty($filtered)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove subject']);
        }
        exit;
    }

    /**
     * Update ticket form settings (AJAX)
     */
    public function updateTicketFormSettings()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $subject_type = $_POST['subject_type'] ?? 'text';
        if (!in_array($subject_type, ['text', 'select'], true)) {
            $subject_type = 'text';
        }

        $group = isset($_POST['group']) && in_array($_POST['group'], ['user', 'admin', 'guest'], true) ? $_POST['group'] : 'user';

        $data = [
            'subject_type' => $subject_type,
            'show_phone' => isset($_POST['show_phone']) ? 1 : 0,
            'show_ext' => isset($_POST['show_ext']) ? 1 : 0,
            'show_student_id' => isset($_POST['show_student_id']) ? 1 : 0,
            'show_vodafone' => isset($_POST['show_vodafone']) ? 1 : 0,
            'show_attachments' => isset($_POST['show_attachments']) ? 1 : 0,
            'show_priority' => isset($_POST['show_priority']) ? 1 : 0
        ];

        $settingsModel = new TicketFormSettings();
        if ($settingsModel->update($data, $group)) {
            echo json_encode(['success' => true, 'message' => 'Ticket form settings saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save settings']);
        }
        exit;
    }

    /**
     * Save a custom form field (insert or update) — AJAX
     */
    public function saveTicketFormField()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $label = trim($_POST['label'] ?? '');
        $field_type = $_POST['field_type'] ?? 'text';

        if ($label === '') {
            echo json_encode(['success' => false, 'message' => 'Label is required']);
            exit;
        }
        if (!in_array($field_type, TicketFormField::allowedTypes(), true)) {
            echo json_encode(['success' => false, 'message' => 'Invalid field type']);
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $options_raw = trim($_POST['options'] ?? '');
        if ($field_type === 'select' && $options_raw === '') {
            echo json_encode(['success' => false, 'message' => 'Select fields need options (one per line)']);
            exit;
        }

        $data = [
            'label' => $label,
            'field_type' => $field_type,
            'options' => TicketFormField::parseOptions($options_raw),
            'is_required' => isset($_POST['is_required']) ? 1 : 0,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        $group = isset($_POST['group']) && in_array($_POST['group'], ['user', 'admin', 'guest'], true) ? $_POST['group'] : 'user';

        $fieldModel = new TicketFormField();
        if ($fieldModel->save($data, $id ?: null, $group)) {
            echo json_encode(['success' => true, 'message' => 'Field saved']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save field']);
        }
        exit;
    }

    /**
     * Delete a custom form field — AJAX
     */
    public function deleteTicketFormField()
    {
        Auth::requirePermission('help_topic.edit');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Missing field ID']);
            exit;
        }

        $fieldModel = new TicketFormField();
        if ($fieldModel->delete($id)) {
            echo json_encode(['success' => true, 'message' => 'Field deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete field']);
        }
        exit;
    }

    /**
     * Assign agent to department (AJAX)
     */
    public function assignAgent()
    {
        Auth::requirePermission('department.assign_agents');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $department_id = $input['department_id'] ?? 0;
        $agent_id = $input['agent_id'] ?? 0;
        $is_manager = $input['is_manager'] ?? false;

        if (!$department_id || !$agent_id) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $departmentModel = new Department();
        if ($departmentModel->assignAgent($department_id, $agent_id, $is_manager)) {
            echo json_encode(['success' => true, 'message' => 'Agent assigned successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to assign agent']);
        }
        exit;
    }

    /**
     * Remove agent from department (AJAX)
     */
    public function removeAgent()
    {
        Auth::requirePermission('department.assign_agents');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $department_id = $input['department_id'] ?? 0;
        $agent_id = $input['agent_id'] ?? 0;

        if (!$department_id || !$agent_id) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $departmentModel = new Department();
        if ($departmentModel->removeAgent($department_id, $agent_id)) {
            echo json_encode(['success' => true, 'message' => 'Agent removed successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove agent']);
        }
        exit;
    }

    /**
     * Assign help topic to department (AJAX)
     */
    public function assignHelpTopic()
    {
        Auth::requirePermission('help_topic.assign');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $department_id = $input['department_id'] ?? 0;
        $help_topic_id = $input['help_topic_id'] ?? 0;
        $is_default = $input['is_default'] ?? false;

        if (!$department_id || !$help_topic_id) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $departmentModel = new Department();
        if ($departmentModel->assignHelpTopic($department_id, $help_topic_id, $is_default)) {
            echo json_encode(['success' => true, 'message' => 'Help topic assigned successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to assign help topic']);
        }
        exit;
    }

    /**
     * Remove help topic from department (AJAX)
     */
    public function removeHelpTopic()
    {
        Auth::requirePermission('help_topic.assign');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $department_id = $input['department_id'] ?? 0;
        $help_topic_id = $input['help_topic_id'] ?? 0;

        if (!$department_id || !$help_topic_id) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $departmentModel = new Department();
        if ($departmentModel->removeHelpTopic($department_id, $help_topic_id)) {
            echo json_encode(['success' => true, 'message' => 'Help topic removed successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove help topic']);
        }
        exit;
    }

    /**
     * Get department details with agents and help topics (AJAX)
     */
    public function getDepartmentDetails()
    {
        // Check permission first
        if (!Auth::hasPermission('department.view_all')) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Access denied: insufficient permissions']);
            exit;
        }

        header('Content-Type: application/json');

        $department_id = $_GET['id'] ?? 0;
        if (!$department_id) {
            echo json_encode(['success' => false, 'message' => 'Department ID required']);
            exit;
        }

        $departmentModel = new Department();
        $department = $departmentModel->getById($department_id);
        
        if (!$department) {
            echo json_encode(['success' => false, 'message' => 'Department not found']);
            exit;
        }

        $agents = $departmentModel->getAgentsByDepartment($department_id);
        $helpTopics = $departmentModel->getHelpTopicsByDepartment($department_id);
        $allAgents = $departmentModel->getAllAgents();
        $allHelpTopics = $departmentModel->getAllHelpTopics();

        // Filter out already assigned agents and help topics
        $assignedAgentIds = array_column($agents, 'id');
        $availableAgents = array_filter($allAgents, function($agent) use ($assignedAgentIds) {
            return !in_array($agent['id'], $assignedAgentIds);
        });

        $assignedTopicIds = array_column($helpTopics, 'id');
        $availableHelpTopics = array_filter($allHelpTopics, function($topic) use ($assignedTopicIds) {
            return !in_array($topic['id'], $assignedTopicIds);
        });

        echo json_encode([
            'success' => true,
            'department' => $department,
            'agents' => $agents,
            'helpTopics' => $helpTopics,
            'availableAgents' => array_values($availableAgents),
            'availableHelpTopics' => array_values($availableHelpTopics)
        ]);
        exit;
    }

    /**
     * Show activity logs
     */
    public function activityLogs()
    {
        Auth::requirePermission('activity.view_all');

        $activityLogModel = new ActivityLog();
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 50;
        $offset = ($page - 1) * $limit;

        $logs = $activityLogModel->getAll($limit, $offset);
        $totalLogs = $activityLogModel->countTotal();
        $totalPages = ceil($totalLogs / $limit);
        
        // Get deletion logs
        $deletionLogs = $activityLogModel->getDeletionLogs($limit, $offset);
        $totalDeletions = $activityLogModel->countDeletions();
        $deletionPages = ceil($totalDeletions / $limit);

        include '../app/views/admin/activity-logs.php';
    }

    /**
     * Mark notification as read
     */
    public function markNotificationAsRead()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');

        $notificationId = $_POST['id'] ?? null;

        if (!$notificationId) {
            echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
            exit;
        }

        $notificationModel = new Notification();
        if ($notificationModel->markAsRead($notificationId)) {
            echo json_encode(['success' => true, 'message' => 'Notification marked as read']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark notification']);
        }
        exit;
    }

    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsAsRead()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');

        $userId = $_SESSION['user_id'];
        $notificationModel = new Notification();

        if ($notificationModel->markAllAsRead($userId)) {
            echo json_encode(['success' => true, 'message' => 'All notifications marked as read']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark notifications']);
        }
        exit;
    }

    /**
     * Get unread notifications count
     */
    public function getNotificationsCount()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');

        $userId = $_SESSION['user_id'];
        $notificationModel = new Notification();
        $count = $notificationModel->countUnread($userId);

        echo json_encode(['success' => true, 'unread_count' => $count]);
        exit;
    }

    /**
     * Get list of agents
     */
    public function getAgents()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');

        $userModel = new User();
        $agents = $userModel->getAll();
        
        // Filter to only agents and admins
        $agents = array_filter($agents, function($user) {
            return $user['role'] === ROLE_AGENT || $user['role'] === ROLE_ADMIN;
        });
        
        echo json_encode(['success' => true, 'agents' => array_values($agents)]);
        exit;
    }

    /**
     * Assign ticket to agent
     */
    public function assignTicket()
    {
        Auth::requirePermission('ticket.assign');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $ticketId = $_POST['ticket_id'] ?? null;
        $agentId = $_POST['agent_id'] ?? null;

        if (!$ticketId || !$agentId) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($ticketId);

        if (!$ticket) {
            echo json_encode(['success' => false, 'message' => 'Ticket not found']);
            exit;
        }

        // Check authorization - only agent/admin of same department can assign
        if (!Auth::isAdmin() && $ticket['department_id'] != $_SESSION['user_department_id'] ?? null) {
            echo json_encode(['success' => false, 'message' => 'Not authorized']);
            exit;
        }

        if ($ticketModel->assignTicket($ticketId, $agentId)) {
            // Log the assignment action
            $activityLog = new ActivityLog();
            $activityLog->create([
                'ticket_id' => $ticketId,
                'user_id' => $_SESSION['user_id'],
                'action' => 'ticket_assigned',
                'description' => 'Ticket assigned to agent ID ' . $agentId,
                'new_value' => $agentId
            ]);

            // Send notification to the assigned agent
            $notificationModel = new Notification();
            $currentUser = Auth::user();
            $assignedBy = $currentUser['firstname'] . ' ' . $currentUser['lastname'];
            
            $notificationModel->create([
                'user_id' => $agentId,
                'type' => 'ticket_assigned',
                'title' => 'New Ticket Assigned',
                'message' => "Ticket #{$ticket['ticket_number']} has been assigned to you by {$assignedBy}",
                'related_ticket_id' => $ticketId,
                'is_read' => 0
            ]);

            echo json_encode(['success' => true, 'message' => 'Ticket assigned successfully']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Failed to assign ticket']);
        exit;
    }

    /**
     * Unassign a ticket from an agent
     */
    public function unassignTicket()
    {
        Auth::requirePermission('ticket.assign');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $ticketId = $_POST['ticket_id'] ?? null;

        if (!$ticketId) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($ticketId);

        if (!$ticket) {
            echo json_encode(['success' => false, 'message' => 'Ticket not found']);
            exit;
        }

        // Check authorization - only agent/admin of same department can unassign
        if (!Auth::isAdmin() && $ticket['department_id'] != $_SESSION['user_department_id'] ?? null) {
            echo json_encode(['success' => false, 'message' => 'Not authorized']);
            exit;
        }

        if ($ticketModel->unassignTicket($ticketId)) {
            // Log the unassignment action
            $activityLog = new ActivityLog();
            $activityLog->create([
                'ticket_id' => $ticketId,
                'user_id' => $_SESSION['user_id'],
                'action' => 'ticket_unassigned',
                'description' => 'Ticket unassigned from agent',
                'old_value' => $ticket['assigned_to']
            ]);

            // Send notification to the previously assigned agent
            if ($ticket['assigned_to']) {
                $notificationModel = new Notification();
                $currentUser = Auth::user();
                $unassignedBy = $currentUser['firstname'] . ' ' . $currentUser['lastname'];
                
                $notificationModel->create([
                    'user_id' => $ticket['assigned_to'],
                    'type' => 'ticket_unassigned',
                    'title' => 'Ticket Unassigned',
                    'message' => "Ticket #{$ticket['ticket_number']} has been unassigned from you by {$unassignedBy}",
                    'related_ticket_id' => $ticketId,
                    'is_read' => 0
                ]);
            }

            echo json_encode(['success' => true, 'message' => 'Ticket unassigned successfully']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Failed to unassign ticket']);
        exit;
    }

    /**
     * Send welcome email to guest-created user
     */
    public function sendWelcomeEmail()
    {
        Auth::requirePermission('user.edit_all');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $userId = $_POST['user_id'] ?? null;
        $email = $_POST['email'] ?? null;

        if (!$userId || !$email) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }

        // Generate password reset token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

        // Save token to user
        $updateData = [
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'reset_token' => $token,
            'reset_token_expires' => $expires
        ];

        if ($userModel->update($userId, $updateData)) {
            // In a real application, you would send an actual email here
            // For now, we'll just return the link
            $resetLink = APP_URL . 'reset-password?token=' . $token;
            
            // TODO: Send actual email using PHPMailer or similar
            // For now, just log success
            
            echo json_encode([
                'success' => true, 
                'message' => 'Password setup link generated',
                'link' => $resetLink,
                'note' => 'In production, this would be sent via email. Link: ' . $resetLink
            ]);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Failed to generate reset token']);
        exit;
    }

    /**
     * Add new staff member (agent or admin)
     */
    public function addStaff()
    {
        Auth::requirePermission('user.create');
        header('Content-Type: application/json');

        // Debug: Log received POST data
        error_log("POST data received: " . print_r($_POST, true));

        // Validate required fields (role is now optional, defaults to 'agent')
        if (!isset($_POST['firstname']) || !isset($_POST['lastname']) || 
            !isset($_POST['email']) || !isset($_POST['password']) || 
            !isset($_POST['confirm_password'])) {
            $missing = [];
            if (!isset($_POST['firstname'])) $missing[] = 'firstname';
            if (!isset($_POST['lastname'])) $missing[] = 'lastname';
            if (!isset($_POST['email'])) $missing[] = 'email';
            if (!isset($_POST['password'])) $missing[] = 'password';
            if (!isset($_POST['confirm_password'])) $missing[] = 'confirm_password';
            
            echo json_encode(['success' => false, 'message' => 'Missing fields: ' . implode(', ', $missing)]);
            exit;
        }

        $firstname = trim($_POST['firstname']);
        $lastname = trim($_POST['lastname']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        // Default to 'agent' if role not provided
        $role = isset($_POST['role']) && !empty($_POST['role']) ? $_POST['role'] : 'agent';
        
        // Debug: Log processed data
        error_log("Processed data - firstname: $firstname, lastname: $lastname, email: $email, role: $role");

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address']);
            exit;
        }

        // Validate role
        if (!in_array($role, ['agent', 'admin'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid role']);
            exit;
        }

        // Validate passwords match
        if ($password !== $confirmPassword) {
            echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
            exit;
        }

        // Validate password length
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
            exit;
        }

        $userModel = new User();

        // Check if email already exists
        $existingUser = $userModel->findByEmail($email);
        if ($existingUser) {
            echo json_encode(['success' => false, 'message' => 'Email address already exists']);
            exit;
        }

        // Create the staff member
        $data = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => $password,  // Don't hash here, User::create() will hash it
            'role' => $role
        ];

        $userId = $userModel->create($data);

        if ($userId) {
            // Assign role in RBAC system
            $roleModel = new Role();
            $roleInfo = $roleModel->getByName($role);
            if ($roleInfo) {
                $roleModel->assignToUser($userId, $roleInfo['id'], Auth::userId());
            }
            
            echo json_encode(['success' => true, 'message' => 'Staff member added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add staff member']);
        }
        exit;
    }

    /**
     * Get user roles for management modal
     */
    public function getUserRoles()
    {
        Auth::requirePermission('user.manage_roles');
        header('Content-Type: application/json');

        $userId = $_GET['user_id'] ?? 0;
        
        $roleModel = new Role();
        $deptAgentModel = new DepartmentAgent();
        $deptModel = new Department();
        $userModel = new User();

        // Get user info
        $userInfo = $userModel->findById($userId);
        
        // Get all available roles
        $allRoles = $roleModel->getAll();
        
        // Get user's current roles
        $userRoles = $roleModel->getUserRoles($userId);
        
        // Get user's departments
        $userDepartments = $deptAgentModel->getUserDepartments($userId);
        
        // Get available departments (not assigned to user)
        $assignedDeptIds = array_column($userDepartments, 'id');
        $allDepartments = $deptModel->getAll();
        $availableDepartments = array_filter($allDepartments, function($dept) use ($assignedDeptIds) {
            return !in_array($dept['id'], $assignedDeptIds);
        });

        echo json_encode([
            'success' => true,
            'user_info' => $userInfo,
            'all_roles' => $allRoles,
            'user_roles' => $userRoles,
            'user_departments' => $userDepartments,
            'available_departments' => array_values($availableDepartments)
        ]);
        exit;
    }

    /**
     * Manage user role (assign/remove)
     */
    public function manageUserRole()
    {
        Auth::requirePermission('user.manage_roles');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $userId = $_POST['user_id'] ?? 0;
        $roleId = $_POST['role_id'] ?? 0;
        $action = $_POST['action'] ?? '';

        // Validate inputs
        if (empty($userId) || empty($roleId) || empty($action)) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
            exit;
        }

        try {
            $roleModel = new Role();

            if ($action === 'assign') {
                $result = $roleModel->assignToUser($userId, $roleId, Auth::userId());
                echo json_encode([
                    'success' => $result, 
                    'message' => $result ? 'Role assigned successfully' : 'Failed to assign role',
                    'debug' => ['userId' => $userId, 'roleId' => $roleId, 'action' => $action]
                ]);
            } elseif ($action === 'remove') {
                $result = $roleModel->removeFromUser($userId, $roleId);
                echo json_encode([
                    'success' => $result, 
                    'message' => $result ? 'Role removed successfully' : 'Failed to remove role',
                    'debug' => ['userId' => $userId, 'roleId' => $roleId, 'action' => $action]
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        exit;
    }

    /**
     * Assign user to department
     */
    public function assignUserDepartment()
    {
        Auth::requirePermission('department.assign_agents');
        header('Content-Type: application/json');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                exit;
            }

            $userId = $_POST['user_id'] ?? 0;
            $departmentId = $_POST['department_id'] ?? 0;
            $isManager = isset($_POST['is_manager']) && $_POST['is_manager'] == '1';

            error_log("Assigning user $userId to department $departmentId as " . ($isManager ? 'manager' : 'agent'));

            if (empty($userId) || empty($departmentId)) {
                echo json_encode(['success' => false, 'message' => 'User ID and Department ID are required']);
                exit;
            }

            $deptAgentModel = new DepartmentAgent();
            $result = $deptAgentModel->assignAgent($departmentId, $userId, $isManager, true, false);

            error_log("Assignment result: " . ($result ? 'success' : 'failed'));

            // Sync RBAC roles based on department assignments
            if ($result) {
                $this->syncUserRbacRoles($userId);
            }

            echo json_encode([
                'success' => $result, 
                'message' => $result ? 'Department assigned successfully' : 'Failed to assign department',
                'debug' => [
                    'user_id' => $userId,
                    'department_id' => $departmentId,
                    'is_manager' => $isManager
                ]
            ]);
        } catch (Exception $e) {
            error_log("Error in assignUserDepartment: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        exit;
    }

    /**
     * Remove user from department
     */
    public function removeUserDepartment()
    {
        Auth::requirePermission('department.assign_agents');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $userId = $_POST['user_id'] ?? 0;
        $departmentId = $_POST['department_id'] ?? 0;

        $deptAgentModel = new DepartmentAgent();
        $result = $deptAgentModel->removeAgent($departmentId, $userId);

        // Sync RBAC roles based on remaining department assignments
        if ($result) {
            $this->syncUserRbacRoles($userId);
        }

        echo json_encode(['success' => $result, 'message' => $result ? 'Department removed' : 'Failed to remove department']);
        exit;
    }

    /**
     * Update department permission for user
     */
    public function updateDepartmentPermission()
    {
        Auth::requirePermission('department.assign_agents');
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        // Read JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        
        $userId = $input['user_id'] ?? $_POST['user_id'] ?? 0;
        $departmentId = $input['department_id'] ?? $_POST['department_id'] ?? 0;
        $permission = $input['permission'] ?? $_POST['permission'] ?? '';
        $value = $input['value'] ?? $_POST['value'] ?? 0;

        error_log("updateDepartmentPermission: userId=$userId, deptId=$departmentId, perm=$permission, val=$value");

        $deptAgentModel = new DepartmentAgent();
        
        // Get current permissions
        $current = $deptAgentModel->getAgentPermissions($userId, $departmentId);
        
        if (!$current) {
            error_log("User $userId not found in department $departmentId");
            echo json_encode(['success' => false, 'message' => 'User not assigned to department']);
            exit;
        }

        // Update the specific permission
        $isManager = $current['is_manager'];
        $canAssign = $current['can_assign_tickets'];
        $canClose = $current['can_close_tickets'];

        if ($permission === 'is_manager') {
            $isManager = $value;
        } elseif ($permission === 'can_assign') {
            $canAssign = $value;
        } elseif ($permission === 'can_close') {
            $canClose = $value;
        }

        $result = $deptAgentModel->updateAgentPermissions($departmentId, $userId, $isManager, $canAssign, $canClose);

        // Sync RBAC roles based on department assignments
        if ($result) {
            $this->syncUserRbacRoles($userId);
        }

        echo json_encode(['success' => $result, 'message' => $result ? 'Permission updated' : 'Failed to update permission']);
        exit;
    }

    /**
     * Sync user's RBAC roles based on their department assignments
     * This auto-assigns/removes Department Manager and Agent roles
     */
    private function syncUserRbacRoles($userId)
    {
        try {
            $deptAgentModel = new DepartmentAgent();
            $roleModel = new Role();
            
            // Get current admin user ID
            $currentUser = Auth::user();
            $assignedBy = isset($currentUser['id']) ? $currentUser['id'] : $userId;
            
            // Get all user's departments
            $departments = $deptAgentModel->getUserDepartments($userId);
            
            // Check if user is a manager in ANY department
            $isManagerAnywhere = false;
            $hasAnyDepartment = count($departments) > 0;
            
            foreach ($departments as $dept) {
                if ($dept['is_manager']) {
                    $isManagerAnywhere = true;
                    break;
                }
            }
            
            // Get role IDs
            $deptManagerRole = $roleModel->getByName('department_manager');
            $agentRole = $roleModel->getByName('agent');
            
            if ($isManagerAnywhere) {
                // User is a manager in at least one department
                // Assign Department Manager role, remove Agent role
                if ($deptManagerRole) {
                    $roleModel->assignToUser($deptManagerRole['id'], $userId, $assignedBy);
                }
                if ($agentRole) {
                    $roleModel->removeFromUser($agentRole['id'], $userId);
                }
            } elseif ($hasAnyDepartment) {
                // User has departments but is not a manager anywhere
                // Assign Agent role, remove Department Manager role
                if ($agentRole) {
                    $roleModel->assignToUser($agentRole['id'], $userId, $assignedBy);
                }
                if ($deptManagerRole) {
                    $roleModel->removeFromUser($deptManagerRole['id'], $userId);
                }
            } else {
                // User has no department assignments
                // Remove both Department Manager and Agent roles
                if ($deptManagerRole) {
                    $roleModel->removeFromUser($deptManagerRole['id'], $userId);
                }
                if ($agentRole) {
                    $roleModel->removeFromUser($agentRole['id'], $userId);
                }
            }
        } catch (Exception $e) {
            error_log("Error syncing RBAC roles for user $userId: " . $e->getMessage());
        }
    }

    /**
     * Get all SLA policies (AJAX)
     */
    public function getSLAPolicies()
    {
        header('Content-Type: application/json');
        try {
            Auth::requirePermission('sla.view');
            $slaModel = new SLA();
            $policies = $slaModel->getAll();
            echo json_encode(['success' => true, 'policies' => $policies]);
        } catch (Exception $e) {
            error_log("Error getting SLA policies: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Update SLA policy (AJAX)
     */
    public function updateSLA()
    {
        header('Content-Type: application/json');
        try {
            // Check permission
            Auth::requirePermission('sla.edit');
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                return;
            }

            // Get and validate input
            $id = intval($_POST['id'] ?? 0);
            $responseTime = intval($_POST['response_time_hours'] ?? 0);
            $resolutionTime = intval($_POST['resolution_time_hours'] ?? 0);
            
            // Log received data for debugging
            error_log("SLA Update Request - ID: $id, Response: $responseTime, Resolution: $resolutionTime");

            // Validation
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid SLA ID']);
                return;
            }

            if ($responseTime <= 0 || $resolutionTime <= 0) {
                echo json_encode(['success' => false, 'message' => 'Times must be positive integers']);
                return;
            }

            if ($responseTime > $resolutionTime) {
                echo json_encode(['success' => false, 'message' => 'Response time cannot exceed resolution time']);
                return;
            }

            $slaModel = new SLA();
            $data = [
                'response_time_hours' => $responseTime,
                'resolution_time_hours' => $resolutionTime
            ];

            // Attempt update
            $updateResult = $slaModel->update($id, $data);
            error_log("SLA Update Result: " . ($updateResult ? 'true' : 'false'));
            
            if ($updateResult) {
                // Log the activity
                ActivityLog::log(Auth::getUserId(), 'update_sla', 'Updated SLA policy ID: ' . $id);
                echo json_encode(['success' => true, 'message' => 'SLA policy updated successfully']);
            } else {
                error_log("SLA Update failed for ID: $id");
                echo json_encode(['success' => false, 'message' => 'Failed to update SLA policy']);
            }
        } catch (Exception $e) {
            error_log("Error updating SLA: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Merge multiple tickets into one parent ticket
     */
    public function mergeTickets()
    {
        header('Content-Type: application/json');

        // Require ticket.merge permission
        Auth::requirePermission('ticket.merge');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                return;
            }

            // Get form data
            $ticketIdsString = $_POST['ticket_ids'] ?? '';
            $mergeReason = trim($_POST['merge_reason'] ?? '');

            // Validate input
            if (empty($ticketIdsString)) {
                echo json_encode(['success' => false, 'message' => 'No tickets selected']);
                return;
            }

            // Parse ticket IDs
            $allTicketIds = array_map('intval', explode(',', $ticketIdsString));

            if (count($allTicketIds) < 2) {
                echo json_encode(['success' => false, 'message' => 'At least 2 tickets required for merge']);
                return;
            }

            // Automatically select the first ticket as parent (could be changed to oldest, etc.)
            $parentTicketId = $allTicketIds[0];

            // Get child tickets (all except parent)
            $childTicketIds = array_filter($allTicketIds, function($id) use ($parentTicketId) {
                return $id !== $parentTicketId;
            });

            if (empty($childTicketIds)) {
                echo json_encode(['success' => false, 'message' => 'No child tickets to merge']);
                return;
            }

            // If department manager, verify they have access to all tickets
            if (Auth::isDepartmentManager() && !Auth::isSuperAdmin()) {
                $ticketModel = new Ticket();
                $userDepartments = DepartmentAgent::getUserDepartments(Auth::userId());

                foreach ($allTicketIds as $ticketId) {
                    $ticket = $ticketModel->getById($ticketId);
                    if (!$ticket) {
                        echo json_encode(['success' => false, 'message' => 'Ticket not found: ' . $ticketId]);
                        return;
                    }

                    // Check if ticket is in user's departments
                    if (!in_array($ticket['department_id'], $userDepartments)) {
                        echo json_encode(['success' => false, 'message' => 'You do not have access to all selected tickets']);
                        return;
                    }
                }
            }

            // Perform the merge
            $ticketModel = new Ticket();
            $result = $ticketModel->mergeTickets(
                $parentTicketId,
                $childTicketIds,
                Auth::userId(),
                $mergeReason
            );

            if ($result) {
                // Log the activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => Auth::userId(),
                    'action' => 'merge_tickets',
                    'description' => 'Linked ' . count($childTicketIds) . ' ticket(s) with parent ticket ID: ' . $parentTicketId
                ]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Successfully linked ' . count($childTicketIds) . ' ticket(s). Replies to the main ticket will now be sent to all linked tickets.'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to merge tickets. Please try again.']);
            }

        } catch (Exception $e) {
            error_log("Error merging tickets: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Unmerge tickets - remove merge relationships
     */
    public function unmergeTickets()
    {
        header('Content-Type: application/json');
        
        // Require ticket.merge permission (same as merge)
        Auth::requirePermission('ticket.merge');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                return;
            }

            // Get form data
            $ticketIdsString = $_POST['ticket_ids'] ?? '';

            // Validate input
            if (empty($ticketIdsString)) {
                echo json_encode(['success' => false, 'message' => 'No tickets selected']);
                return;
            }

            // Parse ticket IDs
            $ticketIds = array_map('intval', explode(',', $ticketIdsString));
            
            if (empty($ticketIds)) {
                echo json_encode(['success' => false, 'message' => 'No valid tickets selected']);
                return;
            }

            // If department manager, verify they have access to all tickets
            if (Auth::isDepartmentManager() && !Auth::isSuperAdmin()) {
                $ticketModel = new Ticket();
                $userDepartments = DepartmentAgent::getUserDepartments(Auth::userId());
                
                foreach ($ticketIds as $ticketId) {
                    $ticket = $ticketModel->getById($ticketId);
                    if (!$ticket) {
                        echo json_encode(['success' => false, 'message' => 'Ticket not found: ' . $ticketId]);
                        return;
                    }
                    
                    // Check if ticket is in user's departments
                    if (!in_array($ticket['department_id'], $userDepartments)) {
                        echo json_encode(['success' => false, 'message' => 'You do not have access to all selected tickets']);
                        return;
                    }
                }
            }

            // Perform the unmerge
            $ticketModel = new Ticket();
            $result = $ticketModel->unmergeTickets($ticketIds, Auth::userId());

            if ($result) {
                // Log the activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => Auth::userId(),
                    'action' => 'unmerge_tickets',
                    'description' => 'Unmerged ' . count($ticketIds) . ' ticket(s)'
                ]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Successfully unmerged ' . count($ticketIds) . ' ticket(s). They are now independent tickets.'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to unmerge tickets. Please try again.']);
            }

        } catch (Exception $e) {
            error_log("Error unmerging tickets: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete data from database (Super Admin Only)
     */
    public function deleteData()
    {
        // Super Admin only
        Auth::requirePermission('admin.system_maintenance');

        try {
            $dataType = $_POST['data_type'] ?? '';
            $db = (new Database())->connect();
            $deletedCount = 0;
            $message = '';

            switch ($dataType) {
                case 'tickets':
                    // Delete all replies first (foreign key constraint)
                    $stmt = $db->prepare("DELETE FROM replies");
                    $stmt->execute();
                    
                    // Delete all tickets
                    $stmt = $db->prepare("DELETE FROM tickets");
                    $result = $stmt->execute();
                    $deletedCount = $stmt->rowCount();
                    
                    // Delete ticket merges (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM ticket_merges");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    $message = "Deleted {$deletedCount} tickets and all their replies";
                    break;

                case 'users':
                    // Delete all users except super admin (admin@helpdesk.local)
                    $stmt = $db->prepare("DELETE FROM users WHERE email != 'admin@helpdesk.local'");
                    $result = $stmt->execute();
                    $deletedCount = $stmt->rowCount();
                    
                    // Note: Tickets will be deleted by cascade
                    $message = "Deleted {$deletedCount} users (super admin preserved)";
                    break;

                case 'departments':
                    // Delete department agents first (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM department_agents");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // Delete all departments
                    $stmt = $db->prepare("DELETE FROM departments");
                    $result = $stmt->execute();
                    $deletedCount = $stmt->rowCount();
                    
                    $message = "Deleted {$deletedCount} departments";
                    break;

                case 'help_topics':
                    // Delete SLA policies first (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM sla_policies");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // Delete help topics
                    $stmt = $db->prepare("DELETE FROM help_topics");
                    $result = $stmt->execute();
                    $deletedCount = $stmt->rowCount();
                    
                    $message = "Deleted {$deletedCount} help topics and all SLA policies";
                    break;

                case 'logs':
                    // Delete activity logs (if table exists)
                    $activityCount = 0;
                    try {
                        $stmt = $db->prepare("DELETE FROM activity_logs");
                        $stmt->execute();
                        $activityCount = $stmt->rowCount();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // Delete deletion logs (if table exists)
                    $deletionCount = 0;
                    try {
                        $stmt = $db->prepare("DELETE FROM deletion_logs");
                        $stmt->execute();
                        $deletionCount = $stmt->rowCount();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    if ($activityCount > 0 && $deletionCount > 0) {
                        $message = "Deleted {$activityCount} activity logs and {$deletionCount} deletion logs";
                    } elseif ($activityCount > 0) {
                        $message = "Deleted {$activityCount} activity logs (deletion_logs table not found)";
                    } elseif ($deletionCount > 0) {
                        $message = "Deleted {$deletionCount} deletion logs (activity_logs table not found)";
                    } else {
                        $message = "No logs found to delete (both tables may not exist)";
                    }
                    break;

                case 'all':
                    // Delete everything in correct order (foreign key constraints)
                    
                    // 1. Replies
                    $stmt = $db->prepare("DELETE FROM replies");
                    $stmt->execute();
                    
                    // 2. Ticket merges (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM ticket_merges");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // 3. Tickets
                    $stmt = $db->prepare("DELETE FROM tickets");
                    $stmt->execute();
                    
                    // 4. Users (except super admin)
                    $stmt = $db->prepare("DELETE FROM users WHERE email != 'admin@helpdesk.local'");
                    $stmt->execute();
                    
                    // 5. Department agents (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM department_agents");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // 6. Departments
                    $stmt = $db->prepare("DELETE FROM departments");
                    $stmt->execute();
                    
                    // 7. SLA policies (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM sla_policies");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // 8. Help topics
                    $stmt = $db->prepare("DELETE FROM help_topics");
                    $stmt->execute();
                    
                    // 9. Activity logs (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM activity_logs");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // 10. Deletion logs (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM deletion_logs");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    // 11. Notifications (if table exists)
                    try {
                        $stmt = $db->prepare("DELETE FROM notifications");
                        $stmt->execute();
                    } catch (Exception $e) {
                        // Table might not exist, skip
                    }
                    
                    $message = "Successfully deleted ALL DATA from the system (super admin preserved)";
                    break;

                default:
                    echo json_encode(['success' => false, 'message' => 'Invalid data type']);
                    return;
            }

            // Log the action
            $activityLog = new ActivityLog();
            $activityLog->create([
                'user_id' => $_SESSION['user_id'],
                'action' => 'bulk_delete_data',
                'description' => "Super Admin deleted: {$dataType} - {$message}"
            ]);

            echo json_encode([
                'success' => true,
                'message' => $message
            ]);

        } catch (Exception $e) {
            error_log("Error deleting data: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Get all trending escalation rules (AJAX)
     */
    public function getTrendingRules()
    {
        Auth::requirePermission('settings.view');
        header('Content-Type: application/json');

        try {
            $trendingModel = new TrendingIssue();
            $rules = $trendingModel->getAllRules();
            
            echo json_encode([
                'success' => true,
                'rules' => $rules
            ]);
        } catch (Exception $e) {
            error_log("Error loading trending rules: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error loading rules']);
        }
    }

    /**
     * Get single trending rule (AJAX)
     */
    public function getTrendingRule()
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        $ruleId = $_GET['id'] ?? 0;
        if (!$ruleId) {
            echo json_encode(['success' => false, 'message' => 'Missing rule ID']);
            exit;
        }

        try {
            $trendingModel = new TrendingIssue();
            $rule = $trendingModel->getRuleById($ruleId);
            
            if ($rule) {
                echo json_encode(['success' => true, 'rule' => $rule]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Rule not found']);
            }
        } catch (Exception $e) {
            error_log("Error loading rule: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error loading rule']);
        }
    }

    /**
     * Create trending escalation rule (AJAX)
     */
    public function createTrendingRule()
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $data = [
            'rule_name' => trim($_POST['rule_name'] ?? ''),
            'rule_type' => $_POST['rule_type'] ?? 'help_topic',
            'occurrence_count' => (int)($_POST['occurrence_count'] ?? 5),
            'time_window_hours' => (int)($_POST['time_window_hours'] ?? 24),
            'escalate_to_priority' => strtoupper($_POST['escalate_to_priority'] ?? 'HIGH'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'specific_topic_id' => !empty($_POST['specific_topic_id']) ? (int)$_POST['specific_topic_id'] : null
        ];

        // Validate
        if (empty($data['rule_name'])) {
            echo json_encode(['success' => false, 'message' => 'Rule name is required']);
            exit;
        }

        if (!in_array($data['rule_type'], ['help_topic', 'any_help_topic', 'subject_pattern'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid rule type']);
            exit;
        }

        // Validate specific_topic_id for help_topic rules
        if ($data['rule_type'] === 'help_topic' && empty($data['specific_topic_id'])) {
            echo json_encode(['success' => false, 'message' => 'Specific help topic is required for help_topic rule type']);
            exit;
        }

        if ($data['occurrence_count'] < 2 || $data['occurrence_count'] > 100) {
            echo json_encode(['success' => false, 'message' => 'Occurrence count must be between 2 and 100']);
            exit;
        }

        if ($data['time_window_hours'] < 1 || $data['time_window_hours'] > 720) {
            echo json_encode(['success' => false, 'message' => 'Time window must be between 1 and 720 hours']);
            exit;
        }

        if (!in_array($data['escalate_to_priority'], ['LOW', 'MEDIUM', 'HIGH', 'URGENT'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid priority level']);
            exit;
        }

        try {
            $trendingModel = new TrendingIssue();
            $ruleId = $trendingModel->createRule($data);
            
            if ($ruleId) {
                // Log the action
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'create_trending_rule',
                    'description' => "Created trending escalation rule: {$data['rule_name']}"
                ]);

                echo json_encode(['success' => true, 'message' => 'Rule created successfully!', 'rule_id' => $ruleId]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create rule']);
            }
        } catch (Exception $e) {
            error_log("Error creating trending rule: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error creating rule']);
        }
    }

    /**
     * Update trending escalation rule (AJAX)
     */
    public function updateTrendingRule()
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $ruleId = $_POST['id'] ?? 0;
        if (!$ruleId) {
            echo json_encode(['success' => false, 'message' => 'Missing rule ID']);
            exit;
        }

        $data = [
            'rule_name' => trim($_POST['rule_name'] ?? ''),
            'rule_type' => $_POST['rule_type'] ?? 'help_topic',
            'occurrence_count' => (int)($_POST['occurrence_count'] ?? 5),
            'time_window_hours' => (int)($_POST['time_window_hours'] ?? 24),
            'escalate_to_priority' => strtoupper($_POST['escalate_to_priority'] ?? 'HIGH'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'specific_topic_id' => !empty($_POST['specific_topic_id']) ? (int)$_POST['specific_topic_id'] : null
        ];

        // Validate
        if (empty($data['rule_name'])) {
            echo json_encode(['success' => false, 'message' => 'Rule name is required']);
            exit;
        }

        if (!in_array($data['rule_type'], ['help_topic', 'any_help_topic', 'subject_pattern'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid rule type']);
            exit;
        }

        // Validate specific_topic_id for help_topic rules
        if ($data['rule_type'] === 'help_topic' && empty($data['specific_topic_id'])) {
            echo json_encode(['success' => false, 'message' => 'Specific help topic is required for help_topic rule type']);
            exit;
        }

        if ($data['occurrence_count'] < 2 || $data['occurrence_count'] > 100) {
            echo json_encode(['success' => false, 'message' => 'Occurrence count must be between 2 and 100']);
            exit;
        }

        if ($data['time_window_hours'] < 1 || $data['time_window_hours'] > 720) {
            echo json_encode(['success' => false, 'message' => 'Time window must be between 1 and 720 hours']);
            exit;
        }

        if (!in_array($data['escalate_to_priority'], ['LOW', 'MEDIUM', 'HIGH', 'URGENT'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid priority level']);
            exit;
        }

        try {
            $trendingModel = new TrendingIssue();
            $result = $trendingModel->updateRule($ruleId, $data);
            
            if ($result) {
                // Log the action
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'update_trending_rule',
                    'description' => "Updated trending escalation rule: {$data['rule_name']}"
                ]);

                echo json_encode(['success' => true, 'message' => 'Rule updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update rule']);
            }
        } catch (Exception $e) {
            error_log("Error updating trending rule: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error updating rule']);
        }
    }

    /**
     * Delete trending escalation rule (AJAX)
     */
    public function deleteTrendingRule()
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $ruleId = $_GET['id'] ?? 0;
        if (!$ruleId) {
            echo json_encode(['success' => false, 'message' => 'Missing rule ID']);
            exit;
        }

        try {
            $trendingModel = new TrendingIssue();
            $rule = $trendingModel->getRuleById($ruleId);
            
            if (!$rule) {
                echo json_encode(['success' => false, 'message' => 'Rule not found']);
                exit;
            }

            $result = $trendingModel->deleteRule($ruleId);
            
            if ($result) {
                // Log the action
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'delete_trending_rule',
                    'description' => "Deleted trending escalation rule: {$rule['rule_name']}"
                ]);

                echo json_encode(['success' => true, 'message' => 'Rule deleted successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete rule']);
            }
        } catch (Exception $e) {
            error_log("Error deleting trending rule: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error deleting rule']);
        }
    }

    /**
     * Get trending analytics data (AJAX)
     */
    public function getTrendingAnalytics()
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        list($startDate, $endDate) = $this->resolveDateRange();

        try {
            $trendingModel = new TrendingIssue();
            
            $trendingTopics = $trendingModel->getTrendingHelpTopics($startDate, $endDate, 20);
            $trendingSubjects = $trendingModel->getTrendingSubjects($startDate, $endDate, 20);
            
            // Calculate summary statistics
            $totalOccurrences = 0;
            $uniqueUsers = [];
            
            foreach ($trendingTopics as $topic) {
                $totalOccurrences += $topic['occurrence_count'] ?? 0;
                // Note: unique_users is already calculated per topic
            }
            
            foreach ($trendingSubjects as $subject) {
                $totalOccurrences += $subject['occurrence_count'] ?? 0;
            }
            
            // Count unique users from issue_occurrences table within the range
            $database = new Database();
            $db = $database->getConnection();
            $stmt = $db->prepare("
                SELECT COUNT(DISTINCT user_id) as unique_count
                FROM issue_occurrences
                WHERE created_at >= :start_date AND created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
            ");
            $stmt->bindParam(':start_date', $startDate);
            $stmt->bindParam(':end_date', $endDate);
            $stmt->execute();
            $uniqueUserCount = $stmt->fetch(PDO::FETCH_ASSOC)['unique_count'] ?? 0;
            
            $summary = [
                'total_occurrences' => $totalOccurrences,
                'unique_users' => $uniqueUserCount,
                'trending_topics_count' => count($trendingTopics),
                'trending_subjects_count' => count($trendingSubjects)
            ];
            
            echo json_encode([
                'success' => true,
                'summary' => $summary,
                'trending_topics' => $trendingTopics,
                'trending_subjects' => $trendingSubjects
            ]);
            
        } catch (Exception $e) {
            error_log("Error loading trending analytics: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error loading analytics']);
        }
    }

    /**
     * Download trending analytics report
     */
    public function downloadTrendingReport()
    {
        Auth::requireAdmin();

        list($startDate, $endDate) = $this->resolveDateRange();

        try {
            $trendingModel = new TrendingIssue();
            
            $trendingTopics = $trendingModel->getTrendingHelpTopics($startDate, $endDate, 100);
            $trendingSubjects = $trendingModel->getTrendingSubjects($startDate, $endDate, 100);
            
            // Set headers for CSV download
            $filename = 'trending_issues_report_' . date('Y-m-d_His') . '.csv';
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            // Create output stream
            $output = fopen('php://output', 'w');
            
            // Write BOM for Excel UTF-8 support
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Write header info
            fputcsv($output, ['Trending Issues Report']);
            fputcsv($output, ['Generated', date('Y-m-d H:i:s')]);
            fputcsv($output, ['Time Range', "From {$startDate} to {$endDate}"]);
            fputcsv($output, []);
            
            // Write trending help topics section
            fputcsv($output, ['TRENDING HELP TOPICS']);
            fputcsv($output, ['Help Topic', 'Unique Users', 'Total Occurrences', 'Last Reported']);
            
            foreach ($trendingTopics as $topic) {
                fputcsv($output, [
                    $topic['topic_name'] ?? 'Unknown Topic',
                    $topic['unique_users'],
                    $topic['occurrence_count'],
                    $topic['last_occurrence']
                ]);
            }
            
            if (empty($trendingTopics)) {
                fputcsv($output, ['No trending topics in this time range']);
            }
            
            fputcsv($output, []);
            fputcsv($output, []);
            
            // Write trending subjects section
            fputcsv($output, ['TRENDING SUBJECT PATTERNS']);
            fputcsv($output, ['Subject Pattern', 'Unique Users', 'Total Occurrences', 'Last Reported']);
            
            foreach ($trendingSubjects as $subject) {
                fputcsv($output, [
                    $subject['subject_normalized'],
                    $subject['unique_users'],
                    $subject['occurrence_count'],
                    $subject['last_occurrence']
                ]);
            }
            
            if (empty($trendingSubjects)) {
                fputcsv($output, ['No trending subject patterns in this time range']);
            }
            
            fclose($output);
            exit;
            
        } catch (Exception $e) {
            error_log("Error generating trending report: " . $e->getMessage());
            $_SESSION['error'] = 'Error generating report';
            header('Location: ' . APP_URL . 'admin/help-topics');
            exit;
        }
    }
    
    /**
     * Email Settings Page
     */
    public function emailSettings()
    {
        Auth::requirePermission('settings.edit');
        
        // Handle AJAX actions
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'get-settings':
                    $this->getEmailSettings();
                    return;
                case 'save-settings':
                    $this->saveEmailSettings();
                    return;
                case 'activate-settings':
                    $this->activateEmailSettings();
                    return;
                case 'delete-settings':
                    $this->deleteEmailSettings();
                    return;
                case 'test-connection':
                    $this->testEmailConnection();
                    return;
            }
        }
        
        $emailSettingsModel = new EmailSettings();
        $settings = $emailSettingsModel->getAll();
        $activeSettings = $emailSettingsModel->getActive();
        
        include '../app/views/admin/email-settings.php';
    }
    
    /**
     * Get all email settings (AJAX)
     */
    private function getEmailSettings()
    {
        header('Content-Type: application/json');
        
        $emailSettingsModel = new EmailSettings();
        $settings = $emailSettingsModel->getAll();
        
        echo json_encode([
            'success' => true,
            'settings' => $settings
        ]);
        exit;
    }
    
    /**
     * Save email settings (AJAX)
     */
    private function saveEmailSettings()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        $emailSettingsModel = new EmailSettings();
        
        $data = [
            'provider_name' => $_POST['provider_name'] ?? '',
            'smtp_host' => $_POST['smtp_host'] ?? '',
            'smtp_port' => $_POST['smtp_port'] ?? 587,
            'smtp_username' => $_POST['smtp_username'] ?? null,
            'smtp_password' => $_POST['smtp_password'] ?? '',
            'smtp_encryption' => $_POST['smtp_encryption'] ?? 'tls',
            'from_email' => $_POST['from_email'] ?? '',
            'from_name' => $_POST['from_name'] ?? '',
            'reply_to_email' => $_POST['reply_to_email'] ?? null,
            'reply_to_name' => $_POST['reply_to_name'] ?? null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'test_mode' => isset($_POST['test_mode']) ? 1 : 0
        ];
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Update existing
            $result = $emailSettingsModel->update($_POST['id'], $data);
            $message = $result ? 'Settings updated successfully' : 'Failed to update settings';
        } else {
            // Create new
            $result = $emailSettingsModel->create($data);
            $message = $result ? 'Settings created successfully' : 'Failed to create settings';
        }
        
        echo json_encode([
            'success' => (bool)$result,
            'message' => $message
        ]);
        exit;
    }
    
    /**
     * Activate email settings (AJAX)
     */
    private function activateEmailSettings()
    {
        header('Content-Type: application/json');
        
        if (!isset($_POST['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID required']);
            exit;
        }
        
        $emailSettingsModel = new EmailSettings();
        $result = $emailSettingsModel->activate($_POST['id']);
        
        echo json_encode([
            'success' => (bool)$result,
            'message' => $result ? 'Settings activated successfully' : 'Failed to activate settings'
        ]);
        exit;
    }
    
    /**
     * Delete email settings (AJAX)
     */
    private function deleteEmailSettings()
    {
        header('Content-Type: application/json');
        
        if (!isset($_POST['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID required']);
            exit;
        }
        
        $emailSettingsModel = new EmailSettings();
        $result = $emailSettingsModel->delete($_POST['id']);
        
        echo json_encode([
            'success' => (bool)$result,
            'message' => $result ? 'Settings deleted successfully' : 'Cannot delete active settings'
        ]);
        exit;
    }
    
    /**
     * Test email connection (AJAX)
     */
    private function testEmailConnection()
    {
        header('Content-Type: application/json');
        
        if (!isset($_POST['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID required']);
            exit;
        }
        
        $emailSettingsModel = new EmailSettings();
        $result = $emailSettingsModel->testConnection($_POST['id']);
        
        echo json_encode($result);
        exit;
    }

    /**
     * Canned Responses Management
     */
    public function cannedResponses()
    {
        Auth::requireAgent(); // Agents and above can access
        
        $cannedResponseModel = new CannedResponse();
        $departmentModel = new Department();
        
        // Get filter parameters
        $category = $_GET['category'] ?? '';
        $departmentId = $_GET['department_id'] ?? '';
        
        $filters = [];
        if (!empty($category)) {
            $filters['category'] = $category;
        }
        if (!empty($departmentId)) {
            $filters['department_id'] = $departmentId;
        }
        
        $responses = $cannedResponseModel->getAll($filters);
        $categories = $cannedResponseModel->getCategories();
        $departments = $departmentModel->getAll();
        
        include '../app/views/admin/canned-responses.php';
    }

    /**
     * Create canned response
     */
    public function createCannedResponse()
    {
        Auth::requireAgent();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $departmentId = !empty($_POST['department_id']) ? $_POST['department_id'] : null;
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            
            // Validation
            if (empty($title)) {
                $_SESSION['error'] = 'Title is required';
                header('Location: ' . APP_URL . 'admin/canned-responses');
                exit;
            }
            
            if (empty($content)) {
                $_SESSION['error'] = 'Response content is required';
                header('Location: ' . APP_URL . 'admin/canned-responses');
                exit;
            }
            
            $cannedResponseModel = new CannedResponse();
            $data = [
                'title' => $title,
                'content' => $content,
                'category' => !empty($category) ? $category : null,
                'department_id' => $departmentId,
                'is_active' => $isActive,
                'created_by' => $_SESSION['user_id']
            ];
            
            if ($cannedResponseModel->create($data)) {
                $_SESSION['success'] = 'Canned response created successfully!';
            } else {
                $_SESSION['error'] = 'Failed to create canned response';
            }
            
            header('Location: ' . APP_URL . 'admin/canned-responses');
            exit;
        }
    }

    /**
     * Update canned response
     */
    public function updateCannedResponse()
    {
        Auth::requireAgent();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $departmentId = !empty($_POST['department_id']) ? $_POST['department_id'] : null;
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            
            if (!$id) {
                $_SESSION['error'] = 'Invalid canned response';
                header('Location: ' . APP_URL . 'admin/canned-responses');
                exit;
            }
            
            // Validation
            if (empty($title)) {
                $_SESSION['error'] = 'Title is required';
                header('Location: ' . APP_URL . 'admin/canned-responses');
                exit;
            }
            
            if (empty($content)) {
                $_SESSION['error'] = 'Response content is required';
                header('Location: ' . APP_URL . 'admin/canned-responses');
                exit;
            }
            
            $cannedResponseModel = new CannedResponse();
            $data = [
                'title' => $title,
                'content' => $content,
                'category' => !empty($category) ? $category : null,
                'department_id' => $departmentId,
                'is_active' => $isActive
            ];
            
            if ($cannedResponseModel->update($id, $data)) {
                $_SESSION['success'] = 'Canned response updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update canned response';
            }
            
            header('Location: ' . APP_URL . 'admin/canned-responses');
            exit;
        }
    }

    /**
     * Delete canned response
     */
    public function deleteCannedResponse()
    {
        Auth::requireAgent();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            
            if (!$id) {
                $_SESSION['error'] = 'Invalid canned response';
                header('Location: ' . APP_URL . 'admin/canned-responses');
                exit;
            }
            
            $cannedResponseModel = new CannedResponse();
            
            if ($cannedResponseModel->delete($id)) {
                $_SESSION['success'] = 'Canned response deleted successfully!';
            } else {
                $_SESSION['error'] = 'Failed to delete canned response';
            }
            
            header('Location: ' . APP_URL . 'admin/canned-responses');
            exit;
        }
    }

    /**
     * Toggle canned response active status
     */
    public function toggleCannedResponse()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');
        
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit;
        }
        
        $cannedResponseModel = new CannedResponse();
        
        if ($cannedResponseModel->toggleActive($id)) {
            echo json_encode(['success' => true, 'message' => 'Status updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        exit;
    }

    /**
     * Get canned response by ID (AJAX)
     */
    public function getCannedResponse()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit;
        }
        
        $cannedResponseModel = new CannedResponse();
        $response = $cannedResponseModel->getById($id);
        
        if ($response) {
            echo json_encode(['success' => true, 'response' => $response]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Response not found']);
        }
        exit;
    }

    /**
     * Get canned responses for reply interface (AJAX)
     */
    public function getCannedResponsesForReply()
    {
        Auth::requireAgent();
        header('Content-Type: application/json');
        
        $departmentId = $_GET['department_id'] ?? null;
        
        $cannedResponseModel = new CannedResponse();
        $responses = $cannedResponseModel->getActive($departmentId);
        
        echo json_encode(['success' => true, 'responses' => $responses]);
        exit;
    }

    /**
     * Send password reset link to agent/admin
     */
    public function sendPasswordResetLink()
    {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $userId = $_POST['user_id'] ?? null;
        $email = $_POST['email'] ?? null;

        if (!$userId || !$email) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields (user_id or email)']);
            exit;
        }

        if (empty(trim($email))) {
            echo json_encode(['success' => false, 'message' => 'Email address is empty. Please update the user profile first.']);
            exit;
        }

        // Verify user exists
        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }

        if (empty($user['email']) || trim($user['email']) === '') {
            echo json_encode(['success' => false, 'message' => 'This user does not have an email address set. Please update their profile first.']);
            exit;
        }

        if ($user['email'] !== $email) {
            echo json_encode(['success' => false, 'message' => 'Email mismatch - the provided email does not match the user\'s email in the database']);
            exit;
        }

        try {
            // Generate unique token
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;

            // Store token in database
            $db = (new Database())->getConnection();
            $query = "INSERT INTO password_reset_tokens (user_id, token, expires_at, ip_address) 
                      VALUES (:user_id, :token, :expires_at, :ip_address)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':expires_at', $expiresAt);
            $stmt->bindParam(':ip_address', $ipAddress);
            $stmt->execute();

            // Send email with reset link
            require_once __DIR__ . '/../services/EmailService.php';
            $emailService = new EmailService();
            
            $resetLink = APP_URL . 'reset-password?token=' . $token;
            $userName = $user['firstname'] . ' ' . $user['lastname'];

            $emailService->sendPasswordResetLink($email, $userName, $resetLink, $expiresAt);

            // Log activity
            $activityLog = new ActivityLog();
            $activityLog->create([
                'user_id' => $_SESSION['user_id'],
                'action' => 'password_reset_link_sent',
                'description' => 'Password reset link sent to ' . $email,
                'ip_address' => $ipAddress
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Password reset link sent successfully',
                'expires_at' => $expiresAt
            ]);
        } catch (Exception $e) {
            error_log("Password reset link error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Failed to send reset link: ' . $e->getMessage()
            ]);
        }

        exit;
    }

    /**
     * Roles & Permissions Management Page
     */
    public function rolesPermissions()
    {
        Auth::requireSuperAdmin();
        
        $roleModel = new Role();
        $permissionModel = new Permission();
        
        // Get all roles with their permissions
        $roles = $roleModel->getAllWithPermissions();
        
        // Get all permissions grouped by module
        $permissions = $permissionModel->getAllGroupedByModule();
        
        // Get all permissions (flat list for easier manipulation)
        $allPermissions = $permissionModel->getAll();
        
        include '../app/views/admin/roles-permissions.php';
    }

    /**
     * Add new role
     */
    public function addRole()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $name = trim($_POST['name'] ?? '');
            $displayName = trim($_POST['display_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $level = intval($_POST['level'] ?? 0);
            
            if (empty($name) || empty($displayName)) {
                throw new Exception('Role name and display name are required');
            }
            
            // Validate name format (lowercase, underscores only)
            if (!preg_match('/^[a-z_]+$/', $name)) {
                throw new Exception('Role name must be lowercase letters and underscores only');
            }
            
            $roleModel = new Role();
            $roleId = $roleModel->create([
                'name' => $name,
                'display_name' => $displayName,
                'description' => $description,
                'level' => $level
            ]);
            
            if ($roleId) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'role_created',
                    'description' => "Created new role: {$displayName}"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Role created successfully',
                    'role_id' => $roleId
                ]);
            } else {
                throw new Exception('Failed to create role');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Edit existing role
     */
    public function editRole()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $roleId = intval($_POST['role_id'] ?? 0);
            $displayName = trim($_POST['display_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $level = intval($_POST['level'] ?? 0);
            
            if ($roleId <= 0) {
                throw new Exception('Invalid role ID');
            }
            
            if (empty($displayName)) {
                throw new Exception('Display name is required');
            }
            
            $roleModel = new Role();
            $role = $roleModel->findById($roleId);
            
            if (!$role) {
                throw new Exception('Role not found');
            }
            
            // Prevent editing critical system roles (optional protection)
            if (in_array($role['name'], ['super_admin'])) {
                throw new Exception('Cannot edit system role: super_admin');
            }
            
            $success = $roleModel->update($roleId, [
                'display_name' => $displayName,
                'description' => $description,
                'level' => $level
            ]);
            
            if ($success) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'role_updated',
                    'description' => "Updated role: {$displayName}"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Role updated successfully'
                ]);
            } else {
                throw new Exception('Failed to update role');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Delete role
     */
    public function deleteRole()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $roleId = intval($_POST['role_id'] ?? 0);
            
            if ($roleId <= 0) {
                throw new Exception('Invalid role ID');
            }
            
            $roleModel = new Role();
            $role = $roleModel->findById($roleId);
            
            if (!$role) {
                throw new Exception('Role not found');
            }
            
            // Prevent deleting critical system roles
            if (in_array($role['name'], ['super_admin', 'admin', 'agent', 'user'])) {
                throw new Exception('Cannot delete system role: ' . $role['name']);
            }
            
            // Check if any users have this role
            $userCount = $roleModel->getUserCount($roleId);
            if ($userCount > 0) {
                throw new Exception("Cannot delete role. {$userCount} user(s) are assigned this role.");
            }
            
            $success = $roleModel->delete($roleId);
            
            if ($success) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'role_deleted',
                    'description' => "Deleted role: {$role['display_name']}"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Role deleted successfully'
                ]);
            } else {
                throw new Exception('Failed to delete role');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Update role permissions
     */
    public function updateRolePermissions()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $roleId = intval($_POST['role_id'] ?? 0);
            $permissionIds = $_POST['permission_ids'] ?? [];
            
            if ($roleId <= 0) {
                throw new Exception('Invalid role ID');
            }
            
            // Ensure it's an array
            if (!is_array($permissionIds)) {
                $permissionIds = [];
            }
            
            // Convert to integers
            $permissionIds = array_map('intval', $permissionIds);
            
            $roleModel = new Role();
            $role = $roleModel->findById($roleId);
            
            if (!$role) {
                throw new Exception('Role not found');
            }
            
            $success = $roleModel->updatePermissions($roleId, $permissionIds);
            
            if ($success) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'role_permissions_updated',
                    'description' => "Updated permissions for role: {$role['display_name']} (" . count($permissionIds) . " permissions)"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Role permissions updated successfully'
                ]);
            } else {
                throw new Exception('Failed to update role permissions');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Add new permission
     */
    public function addPermission()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $name = trim($_POST['name'] ?? '');
            $displayName = trim($_POST['display_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $module = trim($_POST['module'] ?? '');
            
            if (empty($name) || empty($displayName) || empty($module)) {
                throw new Exception('Permission name, display name, and module are required');
            }
            
            // Validate name format (module.action)
            if (!preg_match('/^[a-z_]+\.[a-z_]+$/', $name)) {
                throw new Exception('Permission name must be in format: module.action (e.g., ticket.create)');
            }
            
            $permissionModel = new Permission();
            $permissionId = $permissionModel->create([
                'name' => $name,
                'display_name' => $displayName,
                'description' => $description,
                'module' => $module
            ]);
            
            if ($permissionId) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'permission_created',
                    'description' => "Created new permission: {$displayName}"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Permission created successfully',
                    'permission_id' => $permissionId
                ]);
            } else {
                throw new Exception('Failed to create permission');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Edit existing permission
     */
    public function editPermission()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $permissionId = intval($_POST['permission_id'] ?? 0);
            $displayName = trim($_POST['display_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $module = trim($_POST['module'] ?? '');
            
            if ($permissionId <= 0) {
                throw new Exception('Invalid permission ID');
            }
            
            if (empty($displayName) || empty($module)) {
                throw new Exception('Display name and module are required');
            }
            
            $permissionModel = new Permission();
            $permission = $permissionModel->findById($permissionId);
            
            if (!$permission) {
                throw new Exception('Permission not found');
            }
            
            $success = $permissionModel->update($permissionId, [
                'display_name' => $displayName,
                'description' => $description,
                'module' => $module
            ]);
            
            if ($success) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'permission_updated',
                    'description' => "Updated permission: {$displayName}"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Permission updated successfully'
                ]);
            } else {
                throw new Exception('Failed to update permission');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Delete permission
     */
    public function deletePermission()
    {
        Auth::requireSuperAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $permissionId = intval($_POST['permission_id'] ?? 0);
            
            if ($permissionId <= 0) {
                throw new Exception('Invalid permission ID');
            }
            
            $permissionModel = new Permission();
            $permission = $permissionModel->findById($permissionId);
            
            if (!$permission) {
                throw new Exception('Permission not found');
            }
            
            // Check if any roles have this permission
            $roleCount = $permissionModel->getRoleCount($permissionId);
            if ($roleCount > 0) {
                throw new Exception("Cannot delete permission. {$roleCount} role(s) have this permission assigned.");
            }
            
            $success = $permissionModel->delete($permissionId);
            
            if ($success) {
                // Log activity
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => $_SESSION['user_id'],
                    'action' => 'permission_deleted',
                    'description' => "Deleted permission: {$permission['display_name']}"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Permission deleted successfully'
                ]);
            } else {
                throw new Exception('Failed to delete permission');
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }
    
    /**
     * Show anonymization settings page
     */
    public function anonymizationSettings()
    {
        Auth::requirePermission('settings.manage_anonymization');
        
        // Get eligible tickets count for display
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        $eligibleTickets = $anonModel->getEligibleTickets();
        $eligibleCount = count($eligibleTickets);
        
        define('INCLUDED', true);
        require_once __DIR__ . '/../views/admin/anonymization-settings.php';
    }
    
    /**
     * Save anonymization settings
     */
    public function saveAnonymizationSettings()
    {
        Auth::requirePermission('settings.manage_anonymization');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . 'admin/anonymization-settings?error=1');
            exit;
        }
        
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        $userId = $_SESSION['user_id'];
        
        try {
            // Log what we're receiving
            error_log("Saving anonymization settings - POST data: " . print_r($_POST, true));
            
            // Update each setting
            $anonModel->updateSetting('auto_anonymize_enabled', isset($_POST['auto_anonymize_enabled']) ? '1' : '0', $userId);
            $anonModel->updateSetting('auto_anonymize_days', (int)$_POST['auto_anonymize_days'], $userId);
            $anonModel->updateSetting('allow_permanent_deletion', isset($_POST['allow_permanent_deletion']) ? '1' : '0', $userId);
            $anonModel->updateSetting('anonymized_user_name', $_POST['anonymized_user_name'], $userId);
            $anonModel->updateSetting('anonymized_user_email', $_POST['anonymized_user_email'], $userId);
            
            error_log("Settings saved successfully");
            header('Location: ' . APP_URL . 'admin/anonymization-settings?success=1');
        } catch (Exception $e) {
            error_log("Error saving anonymization settings: " . $e->getMessage());
            header('Location: ' . APP_URL . 'admin/anonymization-settings?error=1');
        }
        exit;
    }
    
    /**
     * Manually run the anonymization process
     */
    public function runAnonymization()
    {
        Auth::requirePermission('settings.manage_anonymization');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        
        try {
            // Check if auto-anonymization is enabled
            $autoEnabled = $anonModel->getSetting('auto_anonymize_enabled', '0');
            
            if ($autoEnabled !== '1') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Auto-anonymization is disabled. Please enable it in settings first.'
                ]);
                exit;
            }
            
            // Get eligible tickets
            $eligibleTickets = $anonModel->getEligibleTickets();
            $totalEligible = count($eligibleTickets);
            
            if ($totalEligible === 0) {
                echo json_encode([
                    'success' => true,
                    'total' => 0,
                    'success_count' => 0,
                    'error_count' => 0,
                    'message' => 'No tickets are currently eligible for anonymization'
                ]);
                exit;
            }
            
            // Process each ticket
            $successCount = 0;
            $errorCount = 0;
            
            foreach ($eligibleTickets as $ticket) {
                $result = $anonModel->anonymizeTicket($ticket['id'], $_SESSION['user_id'], false);
                if ($result) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }
            
            // Update last cron run
            $anonModel->updateSetting('last_cron_run', date('Y-m-d H:i:s'), $_SESSION['user_id']);
            
            echo json_encode([
                'success' => true,
                'total' => $totalEligible,
                'success_count' => $successCount,
                'error_count' => $errorCount
            ]);
            
        } catch (Exception $e) {
            error_log("Error running manual anonymization: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
        
        exit;
    }
    
    /**
     * Manually anonymize a ticket
     */
    public function anonymizeTicket()
    {
        Auth::requirePermission('ticket.anonymize');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        $ticketId = (int)$_POST['ticket_id'];
        $permanent = isset($_POST['permanent']) && $_POST['permanent'] === 'true';
        
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        
        $result = $anonModel->anonymizeTicket($ticketId, $_SESSION['user_id'], $permanent);
        
        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Ticket anonymized successfully' : 'Failed to anonymize ticket'
        ]);
        exit;
    }
    
    /**
     * Restore anonymized ticket data
     */
    public function restoreTicket()
    {
        Auth::requirePermission('ticket.anonymize');
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        $ticketId = (int)$_POST['ticket_id'];
        
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        
        $result = $anonModel->restoreTicket($ticketId, $_SESSION['user_id']);
        
        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Ticket data restored successfully' : 'Failed to restore ticket data'
        ]);
        exit;
    }
    
    /**
     * Toggle prevent anonymization flag
     */
    public function togglePreventAnonymization()
    {
        Auth::requirePermission('ticket.prevent_anonymization');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        $ticketId = (int)$_POST['ticket_id'];
        $prevent = isset($_POST['prevent']) && $_POST['prevent'] === 'true';
        
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        
        $result = $anonModel->togglePreventAnonymization($ticketId, $prevent, $_SESSION['user_id']);
        
        echo json_encode([
            'success' => $result,
            'message' => $result ? ($prevent ? 'Ticket protected from anonymization' : 'Protection removed') : 'Failed to update setting'
        ]);
        exit;
    }
    
    /**
     * Permanently delete original user data
     */
    public function permanentlyDeleteData()
    {
        Auth::requirePermission('ticket.anonymize');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        $ticketId = (int)$_POST['ticket_id'];
        
        require_once __DIR__ . '/../models/Anonymization.php';
        $anonModel = new Anonymization();
        
        // Check if permanent deletion is allowed
        $allowPermanent = $anonModel->getSetting('allow_permanent_deletion', '0');
        if ($allowPermanent !== '1') {
            echo json_encode(['success' => false, 'message' => 'Permanent deletion is disabled in system settings']);
            exit;
        }
        
        $result = $anonModel->permanentlyDeleteData($ticketId, $_SESSION['user_id']);
        
        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Original data permanently deleted' : 'Failed to delete data'
        ]);
        exit;
    }

    /**
     * Get active account lockouts (AJAX)
     */
    public function getLockouts()
    {
        if (!Auth::isSuperAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Access denied. Super Admin privileges required.']);
            exit;
        }

        header('Content-Type: application/json');

        try {
            $db = new Database();
            $pdo = $db->getConnection();
            $rateLimiter = new RateLimiter($pdo, 'ticketing');

            $lockouts = $rateLimiter->getActiveLockouts();

            echo json_encode([
                'success' => true,
                'lockouts' => $lockouts
            ]);
        } catch (Exception $e) {
            error_log("Error getting lockouts: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error loading lockouts'
            ]);
        }
        exit;
    }

    /**
     * Manually unlock an account (AJAX)
     */
    public function unlockAccount()
    {
        if (!Auth::isSuperAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Access denied. Super Admin privileges required.']);
            exit;
        }

        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        // Read JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        $identifier = $input['identifier'] ?? '';
        $csrfToken = $input['csrf_token'] ?? '';

        // Validate CSRF token
        if (!CSRFHelper::validateToken($csrfToken)) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            exit;
        }

        if (empty($identifier)) {
            echo json_encode(['success' => false, 'message' => 'Account identifier required']);
            exit;
        }

        try {
            $db = new Database();
            $pdo = $db->getConnection();
            $rateLimiter = new RateLimiter($pdo, 'ticketing');

            $success = $rateLimiter->manualUnlock($identifier, Auth::userId());

            if ($success) {
                // Log the unlock action
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'user_id' => Auth::userId(),
                    'action' => 'account_unlocked',
                    'description' => 'Manually unlocked account: ' . $identifier,
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
                ]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Account unlocked successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to unlock account or account not found'
                ]);
            }
        } catch (Exception $e) {
            error_log("Error unlocking account: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error unlocking account'
            ]);
        }
        exit;
    }
}







