<?php
require_once 'includes/session.php';
require_once 'includes/logging.php';

header('Content-Type: text/html; charset=utf-8');

$session = new SessionManager();
if (!$session->validateSession()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $session->getUserRole();
$logger = new Logger();

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("SELECT username, email, role, first_name, last_name, phone, created_at FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        throw new Exception("User not found");
    }
    
    $recent_logs = $logger->getLogs($user_id, 5);
    $stats = getUserStatistics($user_role, $user_id, $db);
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $user = ['username' => 'User', 'role' => $user_role, 'first_name' => 'User'];
    $recent_logs = [];
    $stats = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MicroFinance App</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="user-welcome-card">
                <div class="user-avatar-large">
                    <?php echo strtoupper(substr($user['first_name'] ?: $user['username'], 0, 1)); ?>
                </div>
                <div class="user-welcome-info">
                    <h1 class="welcome-title">Welcome back, <?php echo htmlspecialchars($user['first_name'] ?: $user['username']); ?>!</h1>
                    <div class="user-details">
                        <span class="user-role-badge"><?php echo htmlspecialchars(ucfirst($user['role'])); ?></span>
                        <span class="member-since">Joined <?php echo date('F Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="logout.php" class="logout-btn">Sign Out</a>
                </div>
            </div>
        </div>

        <?php if (!empty($stats)): ?>
        <div class="stats-section">
            <h2 class="section-title">Overview</h2>
            <div class="stats-grid">
                <?php foreach ($stats as $index => $stat): ?>
                <div class="stat-card">
                    <div class="stat-icon-container">
                        <div class="stat-icon-wrapper">
                            <?php echo getStatIcon($stat['label']); ?>
                        </div>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $stat['value']; ?></div>
                        <div class="stat-label"><?php echo $stat['label']; ?></div>
                    </div>
                    <div class="stat-trend">
                        <span class="trend-indicator">↗</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="dashboard-content-grid">
            <div class="content-column main-column">
                <div class="actions-section">
                    <div class="section-header">
                        <h2 class="section-title">Quick Actions</h2>
                    </div>
                    <div class="actions-grid">
                        <?php echo renderQuickActions($user_role); ?>
                    </div>
                </div>

                <div class="recent-transactions">
                    <div class="section-header">
                        <h2 class="section-title">Recent Transactions</h2>
                        <a href="transactions.php" class="view-all-link">View All</a>
                    </div>
                    <div class="transactions-list">
                        <?php echo renderRecentTransactions($user_id, $db); ?>
                    </div>
                </div>
            </div>

            <div class="content-column sidebar-column">
                <div class="activity-section">
                    <div class="section-header">
                        <h2 class="section-title">Recent Activity</h2>
                        <span class="activity-badge"><?php echo count($recent_logs); ?></span>
                    </div>
                    <div class="activity-timeline">
                        <?php if (!empty($recent_logs)): ?>
                            <?php foreach ($recent_logs as $log): ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <?php echo getActivityIcon($log['action']); ?>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title"><?php echo htmlspecialchars($log['action']); ?></div>
                                    <div class="activity-description"><?php echo htmlspecialchars($log['description']); ?></div>
                                    <div class="activity-time"><?php echo date('M j, g:i A', strtotime($log['created_at'])); ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <div class="empty-icon">📝</div>
                                <p>No recent activity</p>
                                <span>Your activity will appear here</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="system-status">
                    <div class="section-header">
                        <h2 class="section-title">System Status</h2>
                    </div>
                    <div class="status-list">
                        <div class="status-item online">
                            <span class="status-indicator"></span>
                            <span class="status-label">Authentication</span>
                            <span class="status-value">Operational</span>
                        </div>
                        <div class="status-item online">
                            <span class="status-indicator"></span>
                            <span class="status-label">Database</span>
                            <span class="status-value">Operational</span>
                        </div>
                        <div class="status-item online">
                            <span class="status-indicator"></span>
                            <span class="status-label">Email Service</span>
                            <span class="status-value">Operational</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/dashboard.js"></script>
</body>
</html>

<?php
function getUserStatistics($role, $user_id, $db) {
    $stats = [];
    
    try {
        switch ($role) {
            case 'admin':
                $queries = [
                    ['Total Users', 'SELECT COUNT(*) FROM users', '👥'],
                    ['Active Loans', 'SELECT COUNT(*) FROM loans WHERE status IN ("active", "pending")', '💰'],
                    ['Total Revenue', 'SELECT COALESCE(SUM(amount_paid), 0) FROM loan_payments WHERE status = "completed"', '💵'],
                    ['Pending Approvals', 'SELECT COUNT(*) FROM loans WHERE status = "pending"', '⏳']
                ];
                break;
                
            case 'loan_officer':
                $queries = [
                    ['My Approvals', 'SELECT COUNT(*) FROM loans WHERE assigned_officer_id = ? AND status = "pending"', '📝'],
                    ['Active Loans', 'SELECT COUNT(*) FROM loans WHERE assigned_officer_id = ? AND status = "active"', '📊'],
                    ['Total Processed', 'SELECT COUNT(*) FROM loans WHERE assigned_officer_id = ? AND status IN ("active", "completed")', '✅'],
                    ['Collections Due', 'SELECT COUNT(*) FROM loan_payments lp JOIN loans l ON lp.loan_id = l.id WHERE l.assigned_officer_id = ? AND lp.due_date <= CURDATE() AND lp.status = "pending"', '⏰']
                ];
                break;
                
            case 'client':
                $queries = [
                    ['My Loans', 'SELECT COUNT(*) FROM loans WHERE user_id = ?', '📑'],
                    ['Active Loans', 'SELECT COUNT(*) FROM loans WHERE user_id = ? AND status = "active"', '🔄'],
                    ['Total Borrowed', 'SELECT COALESCE(SUM(loan_amount), 0) FROM loans WHERE user_id = ? AND status IN ("active", "completed")', '💳'],
                    ['Pending Payments', 'SELECT COUNT(*) FROM loan_payments lp JOIN loans l ON lp.loan_id = l.id WHERE l.user_id = ? AND lp.due_date <= CURDATE() AND lp.status = "pending"', '⏱️']
                ];
                break;
                
            default:
                return $stats;
        }
        
        foreach ($queries as $query) {
            $stmt = $db->prepare($query[1]);
            $params = strpos($query[1], '?') !== false ? [$user_id] : [];
            $stmt->execute($params);
            $result = $stmt->fetchColumn();
            
            $stats[] = [
                'label' => $query[0],
                'value' => $query[0] === 'Total Revenue' ? '$' . number_format($result, 2) : number_format($result),
                'icon' => $query[2]
            ];
        }
        
    } catch (Exception $e) {
        $stats = [
            ['label' => 'Total Users', 'value' => '0', 'icon' => '👥'],
            ['label' => 'Active Loans', 'value' => '0', 'icon' => '💰'],
            ['label' => 'Total Revenue', 'value' => '$0.00', 'icon' => '💵'],
            ['label' => 'Pending Approvals', 'value' => '0', 'icon' => '⏳']
        ];
    }
    
    return $stats;
}

function getStatIcon($label) {
    $icons = [
        'Total Users' => '👥',
        'Active Loans' => '💰',
        'Total Revenue' => '💵',
        'Pending Approvals' => '⏳',
        'My Approvals' => '📝',
        'My Loans' => '📑',
        'Total Borrowed' => '💳',
        'Pending Payments' => '⏱️',
        'Collections Due' => '⏰',
        'Total Processed' => '✅'
    ];
    
    return $icons[$label] ?? '📊';
}

function getActivityIcon($action) {
    $icons = [
        'LOGIN_SUCCESS' => '🔐',
        'USER_REGISTER' => '👤',
        'LOGOUT' => '🚪',
        'EMAIL_SENT' => '✉️'
    ];
    
    return $icons[$action] ?? '📝';
}

function renderQuickActions($role) {
    $actions = [];
    
    switch ($role) {
        case 'admin':
            $actions = [
                ['users.php', '👥', 'Manage Users', 'User management and permissions'],
                ['loans.php', '💰', 'Loan Portfolio', 'View and manage all loans'],
                ['reports.php', '📊', 'Analytics', 'System reports and insights'],
                ['settings.php', '⚙️', 'Settings', 'System configuration']
            ];
            break;
            
        case 'loan_officer':
            $actions = [
                ['loan-applications.php', '📝', 'Applications', 'Review loan applications'],
                ['my-loans.php', '💼', 'My Portfolio', 'Manage assigned loans'],
                ['collections.php', '📋', 'Collections', 'Payment collections'],
                ['reports.php', '📈', 'Reports', 'Performance metrics']
            ];
            break;
            
        case 'client':
            $actions = [
                ['apply-loan.php', '➕', 'Apply Loan', 'Submit new loan application'],
                ['my-loans.php', '📊', 'My Loans', 'View loan status and details'],
                ['make-payment.php', '💳', 'Make Payment', 'Pay loan installments'],
                ['profile.php', '👤', 'Profile', 'Update personal information']
            ];
            break;
            
        default:
            $actions = [
                ['profile.php', '👤', 'Profile', 'Manage account settings'],
                ['help.php', '❓', 'Help Center', 'Get support and guidance']
            ];
    }
    
    $html = '';
    foreach ($actions as $action) {
        $html .= "
            <a href='{$action[0]}' class='action-card'>
                <div class='action-icon-wrapper'>
                    <span class='action-icon'>{$action[1]}</span>
                </div>
                <div class='action-content'>
                    <h3 class='action-title'>{$action[2]}</h3>
                    <p class='action-description'>{$action[3]}</p>
                </div>
                <div class='action-arrow'>→</div>
            </a>
        ";
    }
    
    return $html;
}

function renderRecentTransactions($user_id, $db) {
    try {
        $stmt = $db->prepare("
            SELECT description, amount, transaction_type, created_at 
            FROM transactions 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $stmt->execute([$user_id]);
        $transactions = $stmt->fetchAll();
        
        if (empty($transactions)) {
            return '
                <div class="empty-state">
                    <div class="empty-icon">💸</div>
                    <p>No transactions yet</p>
                    <span>Your transactions will appear here</span>
                </div>
            ';
        }
        
        $html = '';
        foreach ($transactions as $transaction) {
            $amount_class = $transaction['transaction_type'] === 'debit' ? 'negative' : 'positive';
            $html .= "
                <div class='transaction-item'>
                    <div class='transaction-info'>
                        <div class='transaction-title'>{$transaction['description']}</div>
                        <div class='transaction-date'>" . date('M j, g:i A', strtotime($transaction['created_at'])) . "</div>
                    </div>
                    <div class='transaction-amount {$amount_class}'>
                        " . ($transaction['transaction_type'] === 'debit' ? '-' : '+') . " \$" . number_format($transaction['amount'], 2) . "
                    </div>
                </div>
            ";
        }
        return $html;
        
    } catch (Exception $e) {
        return '
            <div class="empty-state">
                <div class="empty-icon">💸</div>
                <p>No transactions yet</p>
                <span>Your transactions will appear here</span>
            </div>
        ';
    }
}
?>