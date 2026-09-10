<?php

/**
 * Application Constants
 */

// User Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_AGENT', 'agent');
define('ROLE_USER', 'user');

// Ticket Status
define('STATUS_OPEN', 'open');
define('STATUS_IN_PROGRESS', 'in_progress');
define('STATUS_PENDING', 'pending');
define('STATUS_RESOLVED', 'resolved');
define('STATUS_CLOSED', 'closed');
define('STATUS_REOPENED', 'reopened');

// Ticket Priority
define('PRIORITY_LOW', 'low');
define('PRIORITY_MEDIUM', 'medium');
define('PRIORITY_HIGH', 'high');
define('PRIORITY_URGENT', 'urgent');

// Departments
define('DEPT_SUPPORT', 'Support');

// Categories
define('CATEGORY_UNCATEGORIZED', 'Uncategorized');

// Response messages
define('MSG_SUCCESS', 'Operation completed successfully');
define('MSG_ERROR', 'An error occurred. Please try again');
define('MSG_INVALID_INPUT', 'Invalid input provided');
define('MSG_UNAUTHORIZED', 'You are not authorized to perform this action');
define('MSG_NOT_FOUND', 'Resource not found');
