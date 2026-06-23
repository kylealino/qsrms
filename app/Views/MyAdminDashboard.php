<?php
// =============================================
// QCPD SHOOTING RANGE - OPERATIONS DASHBOARD
// =============================================

$this->request = \Config\Services::request();
$this->db = \Config\Database::connect();
$this->session = session();
$this->cuser = $this->session->get('__xsys_myuserzicas__');

// Get current user info
$query = $this->db->query("
    SELECT 
        `full_name`, 
        `division`,
        `section`, 
        `position`,
        `username`
    FROM `myua_user` 
    WHERE `username` = '$this->cuser'
");
$data = $query->getRowArray();
$full_name = $data['full_name'] ?? 'User';
$position = $data['position'] ?? '';
$section = $data['section'] ?? '';
$division = $data['division'] ?? '';

// =============================================
// FILTER PARAMETERS
// =============================================
$selectedMonth = $this->request->getGet('filter_month') ?? date('m');
$selectedYear = $this->request->getGet('filter_year') ?? date('Y');
$selectedDate = $this->request->getGet('filter_date') ?? date('Y-m-d');

// =============================================
// TIME HELPERS
// =============================================
$currentHour = (int)date('H');
$currentMinute = (int)date('i');
$currentTime = $currentHour + ($currentMinute / 60);

// Parse time slot to decimal for comparison
function timeToDecimal($timeStr) {
    $parts = explode(':', $timeStr);
    return (int)$parts[0] + ((int)$parts[1] / 60);
}

// Check if time slot has passed
function isTimePassed($timeStr) {
    global $currentTime;
    return timeToDecimal($timeStr) < $currentTime;
}

// =============================================
// RANGE METRICS
// =============================================
$totalRevenue = 284500;
$prevMonthRevenue = 253200;
$revenueGrowth = round((($totalRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1);

$totalTransactions = 1284;
$prevTransactions = 1180;
$transactionsGrowth = round((($totalTransactions - $prevTransactions) / $prevTransactions) * 100, 1);

$totalBays = 10;
$availableBays = 4;
$occupiedBays = 5;
$reservedBays = 1;
$totalShootersToday = 42;
$currentlyOnRange = 6;
$totalQualified = 247;
$totalFirearms = 156;

$rangeOpen = '08:00';
$rangeClose = '17:00';

// Bay Status Data
$bayStatus = [
    1 => 'occupied', 2 => 'available', 3 => 'occupied',
    4 => 'occupied', 5 => 'available', 6 => 'occupied',
    7 => 'available', 8 => 'reserved', 9 => 'occupied',
    10 => 'available'
];

// Bay Schedule Details
$baySchedules = [
    1 => [
        '08:00' => 'Juan Dela Cruz (Civilian) - 2hrs',
        '09:00' => 'Juan Dela Cruz (Civilian) - 2hrs',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    2 => [
        '08:00' => 'Available',
        '09:00' => 'Available',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'PO1 Mark Tan (PNP) - 1hr',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    3 => [
        '08:00' => 'PO3 David Cruz (PNP) - 1hr',
        '09:00' => 'Available',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    4 => [
        '08:00' => 'Maria Santos (Civilian) - 3hrs',
        '09:00' => 'Maria Santos (Civilian) - 3hrs',
        '10:00' => 'Maria Santos (Civilian) - 3hrs',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    5 => [
        '08:00' => 'Available',
        '09:00' => 'Available',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'PO2 Sofia Mendoza (PNP) - 1hr',
        '16:00' => 'Available'
    ],
    6 => [
        '08:00' => 'Available',
        '09:00' => 'PO2 James Reyes (PNP) - 2hrs',
        '10:00' => 'PO2 James Reyes (PNP) - 2hrs',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    7 => [
        '08:00' => 'Available',
        '09:00' => 'Available',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    8 => [
        '08:00' => 'Available',
        '09:00' => 'Available',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Capt. Lim (PNP) - 1hr',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    9 => [
        '08:00' => 'Available',
        '09:00' => 'Available',
        '10:00' => 'Available',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ],
    10 => [
        '08:00' => 'Available',
        '09:00' => 'Available',
        '10:00' => 'PO1 James Reyes (PNP) - 1hr',
        '11:00' => 'Available',
        '13:00' => 'Available',
        '14:00' => 'Available',
        '15:00' => 'Available',
        '16:00' => 'Available'
    ]
];

$timeSlots = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];

// Schedule Data
$schedule = [
    ['time' => '08:00', 'name' => 'Juan Dela Cruz', 'badge' => 'Civilian', 'bay' => '01', 'detail' => '2hrs - Basic Training', 'status' => 'active', 'rank' => 'Civilian'],
    ['time' => '08:00', 'name' => 'PO3 David Cruz', 'badge' => '#1245', 'bay' => '03', 'detail' => '1hr - Qualification', 'status' => 'active', 'rank' => 'Senior PO'],
    ['time' => '08:00', 'name' => 'Maria Santos', 'badge' => 'Civilian', 'bay' => '04', 'detail' => '3hrs - Advanced Training', 'status' => 'active', 'rank' => 'Civilian'],
    ['time' => '09:00', 'name' => 'PO2 James Reyes', 'badge' => '#2341', 'bay' => '06', 'detail' => '2hrs - Tactical Drills', 'status' => 'active', 'rank' => 'PO II'],
    ['time' => '10:00', 'name' => 'PO1 James Reyes', 'badge' => '#2341', 'bay' => '10', 'detail' => '1hr - Marksmanship', 'status' => 'active', 'rank' => 'PO I'],
    ['time' => '11:00', 'name' => 'PO3 Anna Fernandez', 'badge' => '#1567', 'bay' => '04', 'detail' => 'Next in queue', 'status' => 'pending', 'rank' => 'Senior PO'],
    ['time' => '12:00', 'name' => 'RANGE BREAK', 'badge' => '—', 'bay' => '—', 'detail' => 'Range closed 12:00–13:00', 'status' => 'break', 'rank' => ''],
    ['time' => '13:00', 'name' => 'PO1 Mark Tan', 'badge' => '#3421', 'bay' => '02', 'detail' => '1hr - Next in queue', 'status' => 'pending', 'rank' => 'PO I'],
    ['time' => '14:00', 'name' => 'Capt. Lim', 'badge' => '#0017', 'bay' => '08', 'detail' => '1hr - Command Inspection', 'status' => 'pending', 'rank' => 'Captain'],
    ['time' => '15:00', 'name' => 'PO2 Sofia Mendoza', 'badge' => '#2109', 'bay' => '05', 'detail' => '1hr - Next in queue', 'status' => 'pending', 'rank' => 'PO II'],
    ['time' => '16:00', 'name' => 'OPEN SLOT', 'badge' => '—', 'bay' => '—', 'detail' => 'Available for booking', 'status' => 'open', 'rank' => '']
];

// Recent Activity
// Recent Activity with Payment Amounts
$recentActivity = [
    ['shooter' => 'Juan Dela Cruz', 'badge' => 'Civilian', 'bay' => '01', 'checkin' => '08:00 AM', 'checkout' => '—', 'duration' => '2hrs', 'status' => 'on range', 'rank' => 'Civilian', 'amount' => 250.00],
    ['shooter' => 'PO3 David Cruz', 'badge' => '#1245', 'bay' => '03', 'checkin' => '08:02 AM', 'checkout' => '—', 'duration' => '1hr', 'status' => 'on range', 'rank' => 'Senior PO', 'amount' => 150.00],
    ['shooter' => 'Maria Santos', 'badge' => 'Civilian', 'bay' => '04', 'checkin' => '08:00 AM', 'checkout' => '—', 'duration' => '3hrs', 'status' => 'on range', 'rank' => 'Civilian', 'amount' => 375.00],
    ['shooter' => 'PO2 James Reyes', 'badge' => '#2341', 'bay' => '06', 'checkin' => '09:10 AM', 'checkout' => '—', 'duration' => '2hrs', 'status' => 'on range', 'rank' => 'PO II', 'amount' => 200.00],
    ['shooter' => 'PO1 James Reyes', 'badge' => '#2341', 'bay' => '10', 'checkin' => '10:05 AM', 'checkout' => '—', 'duration' => '1hr', 'status' => 'on range', 'rank' => 'PO I', 'amount' => 150.00],
    ['shooter' => 'PO3 Anna Fernandez', 'badge' => '#1567', 'bay' => '04', 'checkin' => '—', 'checkout' => '—', 'duration' => '—', 'status' => 'scheduled', 'rank' => 'Senior PO', 'amount' => 0.00],
    ['shooter' => 'PO1 John Dela Cruz', 'badge' => '#8765', 'bay' => '07', 'checkin' => '07:30 AM', 'checkout' => '08:15 AM', 'duration' => '45 min', 'status' => 'completed', 'rank' => 'PO I', 'amount' => 120.00],
    ['shooter' => 'PO2 Rachel Tan', 'badge' => '#5432', 'bay' => '09', 'checkin' => '07:45 AM', 'checkout' => '08:30 AM', 'duration' => '45 min', 'status' => 'completed', 'rank' => 'PO II', 'amount' => 120.00]
];

// =============================================
// REVENUE DATA
// =============================================
$allMonths = [
    '01' => 'January', '02' => 'February', '03' => 'March', 
    '04' => 'April', '05' => 'May', '06' => 'June',
    '07' => 'July', '08' => 'August', '09' => 'September',
    '10' => 'October', '11' => 'November', '12' => 'December'
];

$revenueTrend = [];
$monthsToShow = ($selectedMonth == 'all') ? array_keys($allMonths) : [$selectedMonth];

foreach($monthsToShow as $m) {
    $monthName = $allMonths[$m] ?? $m;
    $baseRevenue = rand(150, 350);
    $revenueTrend[] = [
        'month' => substr($monthName, 0, 3),
        'revenue' => round($baseRevenue + (rand(-20, 40)), 1)
    ];
}

if($selectedMonth == 'all') {
    $revenueTrend = [];
    foreach($allMonths as $num => $name) {
        $baseRevenue = rand(150, 350);
        $revenueTrend[] = [
            'month' => substr($name, 0, 3),
            'revenue' => round($baseRevenue + (rand(-20, 40)), 1)
        ];
    }
}

$qualifications = [
    ['level' => 'Expert', 'count' => 89, 'color' => '#2d3748'],
    ['level' => 'Advanced', 'count' => 112, 'color' => '#4a5568'],
    ['level' => 'Intermediate', 'count' => 46, 'color' => '#718096'],
    ['level' => 'Basic', 'count' => 0, 'color' => '#a0aec0']
];

// =============================================
// RANGE ASSISTANTS DATA
// =============================================
$rangeAssistants = [
    [
        'name' => 'PO1 Mark Reyes',
        'badge' => '#2345',
        'status' => 'on_duty',
        'location' => 'Bay 01-03'
    ],
    [
        'name' => 'PO2 Sarah Cruz',
        'badge' => '#6789',
        'status' => 'on_duty',
        'location' => 'Bay 04-06'
    ],
    [
        'name' => 'PO3 John Santos',
        'badge' => '#3456',
        'status' => 'break',
        'location' => 'Break Room'
    ],
    [
        'name' => 'PO1 Mike Tan',
        'badge' => '#7890',
        'status' => 'on_duty',
        'location' => 'Bay 07-10'
    ],
    [
        'name' => 'PO2 Anna Garcia',
        'badge' => '#4567',
        'status' => 'off_duty',
        'location' => '—'
    ],
    [
        'name' => 'PO3 David Lim',
        'badge' => '#8901',
        'status' => 'on_duty',
        'location' => 'Range Office'
    ],
    [
        'name' => 'PO1 Rachel Mendoza',
        'badge' => '#5678',
        'status' => 'off_duty',
        'location' => '—'
    ]
];
echo view('templates/myheader.php');
?>

<style>
    /* ============================================ */
    /* QCPD SHOOTING RANGE - MINIMALIST DASHBOARD */
    /* ============================================ */
    :root {
        --bg-primary: #f7fafc;
        --bg-card: #ffffff;
        --text-primary: #1a202c;
        --text-secondary: #4a5568;
        --text-muted: #718096;
        --border-color: #e2e8f0;
        --accent: #2b6cb0;
        --accent-light: #ebf4ff;
        --success: #2f855a;
        --warning: #b7791f;
        --danger: #c53030;
        --disabled: #e2e8f0;
        --disabled-text: #a0aec0;
        --mono: 'SF Mono', 'Menlo', 'Monaco', monospace;
    }

    * {
        box-sizing: border-box;
    }

    body {
        background: var(--bg-primary);
        color: var(--text-primary);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* ============================================ */
    /* STATUS BADGES - Updated */
    /* ============================================ */
    .status-badge {
        font-size: 8px;
        font-weight: 600;
        text-transform: uppercase;
        padding: 3px 12px;
        border-radius: 4px;
        letter-spacing: 0.3px;
    }

    .status-badge.on-range,
    .status-badge.on-duty {
        background: #f0fff4;
        color: var(--success);
        border: 1px solid #c6f6d5;
    }

    .status-badge.scheduled,
    .status-badge.break {
        background: #fffbeb;
        color: var(--warning);
        border: 1px solid #fef3c7;
    }

    .status-badge.completed,
    .status-badge.off-duty {
        background: var(--bg-primary);
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }

    /* ============================================ */
    /* HEADER - BLUE BACKGROUND */
    /* ============================================ */
    .qcpd-top-header {
        background: #1a365d;
        background: linear-gradient(135deg, #1a365d 0%, #2b6cb0 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 16px 24px;
        margin: -24px -24px 24px -24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .qcpd-top-header .brand-section {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 200px;
    }

    .qcpd-top-header .brand-section h2 {
        font-size: 17px;
        font-weight: 600;
        color: #ffffff;
        margin: 0;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .qcpd-top-header .brand-section h2 .welcome-icon {
        color: #90cdf4;
        font-size: 18px;
        margin-right: 6px;
    }

    .qcpd-top-header .brand-section h2 .user-name {
        color: #90cdf4;
        font-weight: 600;
    }

    .qcpd-top-header .brand-section .user-meta {
        color: #bee3f8;
        font-size: 12px;
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .qcpd-top-header .brand-section .user-meta .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #e2e8f0;
        font-weight: 500;
        font-size: 11px;
    }

    .qcpd-top-header .brand-section .user-meta .role-badge i {
        font-size: 11px;
        color: #90cdf4;
    }

    .qcpd-top-header .brand-section .user-meta .divider {
        color: rgba(255, 255, 255, 0.15);
    }

    .qcpd-top-header .brand-section .user-meta .info-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        color: #e2e8f0;
    }

    .qcpd-top-header .brand-section .user-meta .info-item i {
        color: #90cdf4;
        font-size: 11px;
    }

    .qcpd-top-header .brand-section .user-meta .live-clock {
        color: #ffffff;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.12);
        padding: 2px 10px;
        border-radius: 4px;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .qcpd-top-header .brand-section .user-meta .live-clock i {
        color: #90cdf4;
    }

    /* ============================================ */
    /* FILTER SECTION - FIXED */
    /* ============================================ */
    .header-filter {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        background: rgba(255, 255, 255, 0.06);
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .header-filter .filter-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .header-filter .filter-group label {
        color: #bee3f8;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
        white-space: nowrap;
    }

    .header-filter .filter-group select,
    .header-filter .filter-group input[type="date"] {
        padding: 5px 10px;
        border-radius: 4px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        font-size: 12px;
        font-weight: 500;
        outline: none;
        transition: all 0.2s;
        min-width: 90px;
        cursor: pointer;
        font-family: inherit;
        height: 32px;
    }

    .header-filter .filter-group select:hover,
    .header-filter .filter-group input[type="date"]:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .header-filter .filter-group select:focus,
    .header-filter .filter-group input[type="date"]:focus {
        border-color: #90cdf4;
        box-shadow: 0 0 0 3px rgba(144, 205, 244, 0.15);
        background: rgba(255, 255, 255, 0.15);
    }

    .header-filter .filter-group select option {
        background: #1a365d;
        color: #ffffff;
        padding: 4px;
    }

    .header-filter .filter-group select option:hover {
        background: #2b6cb0;
    }

    .header-filter .filter-group input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        opacity: 0.7;
        cursor: pointer;
    }

    .header-filter .filter-group input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }

    .header-filter .btn-filter-header {
        padding: 5px 18px;
        border-radius: 4px;
        border: none;
        background: #ffffff;
        color: #1a365d;
        font-weight: 600;
        font-size: 11px;
        transition: all 0.2s;
        cursor: pointer;
        white-space: nowrap;
        height: 32px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .header-filter .btn-filter-header:hover {
        background: #90cdf4;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .header-filter .btn-filter-header i {
        font-size: 12px;
    }

    .header-filter .btn-reset-header {
        padding: 5px 14px;
        border-radius: 4px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: transparent;
        color: #bee3f8;
        font-weight: 500;
        font-size: 11px;
        transition: all 0.2s;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        height: 32px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .header-filter .btn-reset-header:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .header-filter .btn-reset-header i {
        font-size: 12px;
    }

    /* ============================================ */
    /* STAT CARDS - FLAT & MINIMAL */
    /* ============================================ */
    .stat-card {
        background: var(--bg-card);
        border-radius: 8px;
        padding: 20px 24px;
        border: 1px solid var(--border-color);
        height: 100%;
        position: relative;
        transition: border-color 0.2s;
    }

    .stat-card:hover {
        border-color: var(--accent);
    }

    .stat-label {
        font-size: 10px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stat-label i {
        color: var(--accent);
        font-size: 12px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 600;
        color: var(--text-primary);
        font-family: var(--mono);
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: -0.5px;
    }

    .stat-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .stat-sub .up { color: var(--success); }
    .stat-sub .down { color: var(--danger); }

    /* ============================================ */
    /* SECTION TITLES */
    /* ============================================ */
    .section-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        flex-wrap: wrap;
    }

    .section-title i {
        color: var(--accent);
        font-size: 14px;
    }

    .section-title .badge-count {
        background: var(--bg-primary);
        color: var(--text-secondary);
        font-size: 9px;
        padding: 2px 10px;
        border-radius: 20px;
        margin-left: 4px;
        font-weight: 600;
        border: 1px solid var(--border-color);
    }

    .section-title .badge-count.current-time {
        background: var(--accent-light);
        color: var(--accent);
        border-color: var(--accent);
    }

    .card-container {
        background: var(--bg-card);
        border-radius: 8px;
        padding: 20px 24px;
        border: 1px solid var(--border-color);
        transition: border-color 0.2s;
    }

    .card-container:hover {
        border-color: var(--accent);
    }

    /* ============================================ */
    /* BAY SCHEDULE TABLE */
    /* ============================================ */
    .bay-schedule-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .bay-schedule-table th {
        background: var(--bg-primary);
        color: var(--text-muted);
        font-weight: 600;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 8px 6px;
        text-align: center;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .bay-schedule-table th .time-label {
        display: block;
    }

    .bay-schedule-table th .time-status {
        display: block;
        font-size: 7px;
        font-weight: 400;
        text-transform: none;
        letter-spacing: 0;
        margin-top: 2px;
    }

    .bay-schedule-table th .time-status.passed {
        color: var(--disabled-text);
    }

    .bay-schedule-table th .time-status.current {
        color: var(--accent);
        font-weight: 600;
    }

    .bay-schedule-table th .time-status.upcoming {
        color: var(--success);
    }

    .bay-schedule-table td {
        padding: 6px 4px;
        text-align: center;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        transition: background-color 0.2s;
    }

    .bay-schedule-table td.passed {
        background: #f7fafc;
        opacity: 0.5;
        position: relative;
    }

    .bay-schedule-table td.passed::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 5px,
            rgba(226, 232, 240, 0.3) 5px,
            rgba(226, 232, 240, 0.3) 6px
        );
        pointer-events: none;
    }

    .bay-schedule-table td.passed .slot-shooter,
    .bay-schedule-table td.passed .slot-available,
    .bay-schedule-table td.passed .slot-occupied,
    .bay-schedule-table td.passed .slot-reserved {
        opacity: 0.4;
    }

    .bay-schedule-table td.current-slot {
        background: var(--accent-light);
        border-left: 2px solid var(--accent);
        border-right: 2px solid var(--accent);
    }

    .bay-schedule-table td.current-slot .slot-shooter,
    .bay-schedule-table td.current-slot .slot-available,
    .bay-schedule-table td.current-slot .slot-occupied,
    .bay-schedule-table td.current-slot .slot-reserved {
        font-weight: 600;
    }

    .bay-schedule-table .bay-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 12px;
        min-width: 50px;
        background: var(--bg-card);
        position: sticky;
        left: 0;
        z-index: 5;
    }

    .bay-schedule-table .bay-label .status-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        margin-right: 6px;
    }

    .bay-schedule-table .bay-label .status-dot.available { background: var(--success); }
    .bay-schedule-table .bay-label .status-dot.occupied { background: var(--danger); }
    .bay-schedule-table .bay-label .status-dot.reserved { background: var(--warning); }

    .slot-available {
        color: var(--success);
        font-weight: 500;
        font-size: 10px;
    }

    .slot-occupied {
        color: var(--danger);
        font-weight: 500;
        font-size: 10px;
    }

    .slot-reserved {
        color: var(--warning);
        font-weight: 500;
        font-size: 10px;
    }

    .slot-shooter {
        font-size: 10px;
        font-weight: 500;
        color: var(--text-primary);
        line-height: 1.3;
    }

    .slot-shooter .duration-badge {
        display: inline-block;
        font-size: 8px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 4px;
        margin-left: 2px;
        background: var(--bg-primary);
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }

    .slot-shooter .type-badge {
        display: inline-block;
        font-size: 7px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 4px;
        margin-left: 2px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .slot-shooter .type-badge.pnp {
        background: var(--accent-light);
        color: var(--accent);
    }

    .slot-shooter .type-badge.civilian {
        background: #f7fafc;
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }

    .bay-schedule-table .time-header {
        font-family: var(--mono);
        font-size: 10px;
        font-weight: 500;
        color: var(--text-secondary);
    }

    .bay-schedule-wrap {
        max-height: 500px;
        overflow-y: auto;
        border-radius: 8px;
        border: 1px solid var(--border-color);
    }

    .bay-schedule-wrap::-webkit-scrollbar {
        width: 4px;
    }

    .bay-schedule-wrap::-webkit-scrollbar-track {
        background: var(--bg-primary);
        border-radius: 4px;
    }

    .bay-schedule-wrap::-webkit-scrollbar-thumb {
        background: var(--border-color);
        border-radius: 4px;
    }

    .time-indicator {
        display: inline-block;
        font-size: 9px;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 4px;
        margin-left: 8px;
    }

    .time-indicator.passed {
        color: var(--disabled-text);
        background: var(--bg-primary);
    }

    .time-indicator.current {
        color: var(--accent);
        background: var(--accent-light);
        border: 1px solid var(--accent);
    }

    .time-indicator.upcoming {
        color: var(--success);
        background: #f0fff4;
        border: 1px solid #c6f6d5;
    }


    /* ============================================ */
    /* TABLES */
    /* ============================================ */
    .table td, .table th {
        padding: 10px 8px;
        vertical-align: middle;
        font-size: 13px;
        border-bottom: 1px solid var(--border-color);
    }

    .table thead th {
        background: var(--bg-primary);
        color: var(--text-muted);
        font-weight: 600;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border-color);
    }

    .table tbody tr:hover {
        background: var(--bg-primary);
    }

    .text-muted-light { color: var(--text-muted); }

    /* ============================================ */
    /* LEGEND */
    /* ============================================ */
    .legend {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        font-size: 11px;
        color: var(--text-muted);
        padding-top: 12px;
        margin-top: 12px;
        border-top: 1px solid var(--border-color);
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .legend-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 4px;
    }

    .legend-dot.passed {
        background: var(--disabled);
        border: 1px solid var(--border-color);
    }

    /* ============================================ */
    /* QUALIFICATION BADGES */
    /* ============================================ */
    .qual-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        border: 1px solid var(--border-color);
        background: var(--bg-primary);
    }

    /* ============================================ */
    /* RESPONSIVE */
    /* ============================================ */
    @media (max-width: 992px) {
        .qcpd-top-header {
            flex-direction: column;
            align-items: stretch;
            padding: 16px 20px;
            gap: 12px;
        }
        
        .header-filter {
            justify-content: flex-start;
            flex-wrap: wrap;
            padding: 10px 12px;
            width: 100%;
        }
        
        .header-filter .filter-group select,
        .header-filter .filter-group input[type="date"] {
            min-width: 80px;
            font-size: 11px;
            padding: 4px 8px;
            height: 30px;
        }
        
        .bay-schedule-table {
            font-size: 10px;
        }
        .bay-schedule-table td, .bay-schedule-table th {
            padding: 4px 3px;
        }
        .slot-shooter {
            font-size: 9px;
        }
    }

    @media (max-width: 768px) {
        .stat-value { font-size: 22px; }
        .qcpd-top-header .brand-section h2 {
            font-size: 16px;
        }
        .qcpd-top-header .brand-section h2 .welcome-icon {
            font-size: 16px;
            margin-right: 4px;
        }
        .qcpd-top-header .brand-section .user-meta {
            font-size: 11px;
            gap: 6px;
        }
        
        .header-filter {
            padding: 8px 10px;
            gap: 6px;
        }
        
        .header-filter .filter-group select,
        .header-filter .filter-group input[type="date"] {
            min-width: 70px;
            font-size: 10px;
            padding: 4px 6px;
            height: 28px;
        }
        
        .header-filter .filter-group label {
            font-size: 9px;
        }
        
        .header-filter .btn-filter-header,
        .header-filter .btn-reset-header {
            font-size: 10px;
            padding: 4px 12px;
            height: 28px;
        }
        
        .bay-schedule-wrap {
            max-height: 350px;
        }
        .bay-schedule-table .time-header {
            font-size: 9px;
        }
        .slot-available, .slot-occupied, .slot-reserved {
            font-size: 8px;
        }
    }

    @media (max-width: 480px) {
        .qcpd-top-header .brand-section h2 {
            font-size: 14px;
        }
        .qcpd-top-header .brand-section h2 .welcome-icon {
            font-size: 14px;
            margin-right: 4px;
        }
        .qcpd-top-header .brand-section .user-meta {
            font-size: 10px;
            gap: 4px;
        }
        .qcpd-top-header .brand-section .user-meta .divider {
            display: none;
        }
        
        .header-filter {
            flex-wrap: wrap;
            gap: 4px;
            padding: 6px 8px;
        }
        
        .header-filter .filter-group {
            flex: 1 1 auto;
            min-width: 60px;
        }
        
        .header-filter .filter-group select,
        .header-filter .filter-group input[type="date"] {
            min-width: 55px;
            font-size: 9px;
            padding: 3px 5px;
            height: 26px;
        }
        
        .header-filter .filter-group label {
            font-size: 8px;
            letter-spacing: 0.3px;
        }
        
        .header-filter .btn-filter-header,
        .header-filter .btn-reset-header {
            font-size: 9px;
            padding: 3px 10px;
            height: 26px;
        }
        
        .bay-schedule-table {
            font-size: 8px;
        }
        .bay-schedule-table td, .bay-schedule-table th {
            padding: 3px 2px;
        }
        .bay-schedule-table .bay-label {
            font-size: 10px;
            min-width: 35px;
        }
        .slot-shooter {
            font-size: 7px;
        }
        .slot-shooter .duration-badge {
            font-size: 6px;
            padding: 0 4px;
        }
        .slot-shooter .type-badge {
            font-size: 6px;
            padding: 0 4px;
        }
        .time-indicator {
            font-size: 7px;
            padding: 1px 6px;
        }
    }
</style>

<div class="container-fluid px-0">

    <!-- ============================================ -->
    <!-- HEADER -->
    <!-- ============================================ -->
    <div class="qcpd-top-header">
        <div class="brand-section">
            <div>
                <h2>
                    <i class="bi bi-person-circle welcome-icon"></i>
                    <span>Welcome, <span class="user-name"><?= htmlspecialchars($full_name) ?></span></span>
                </h2>
                <div class="user-meta">
                    <span class="role-badge">
                        <i class="bi bi-shield-check"></i> 
                        <?= htmlspecialchars($position) ?>
                    </span>
                    <span class="divider">|</span>
                    <span class="info-item">
                        <i class="bi bi-clock"></i> 
                        <?= $rangeOpen ?> – <?= $rangeClose ?>
                    </span>
                    <span class="divider">|</span>
                    <span class="info-item">
                        <i class="bi bi-calendar3"></i> 
                        <?= date('F d, Y') ?>
                    </span>
                    <span class="divider">|</span>
                    <span class="info-item live-clock">
                        <i class="bi bi-clock-history"></i> 
                        <span id="liveClock"><?= date('h:i A') ?></span>
                    </span>
                </div>
            </div>
        </div>

        <!-- FILTER -->
        <form method="GET" action="" class="header-filter">
            <div class="filter-group">
                <label for="filter_date">Date</label>
                <input type="date" name="filter_date" id="filter_date" value="<?= $selectedDate ?>">
            </div>

            <div class="filter-group">
                <label for="filter_month">Month</label>
                <select name="filter_month" id="filter_month">
                    <option value="all" <?= $selectedMonth == 'all' ? 'selected' : '' ?>>All</option>
                    <?php foreach($allMonths as $num => $name): ?>
                    <option value="<?= $num ?>" <?= $selectedMonth == $num ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="filter_year">Year</label>
                <select name="filter_year" id="filter_year">
                    <?php for($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?= $y ?>" <?= $selectedYear == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <button type="submit" class="btn-filter-header">
                <i class="bi bi-check2"></i> Apply
            </button>
            <a href="<?= current_url() ?>" class="btn-reset-header">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        </form>
    </div>

    <!-- ============================================ -->
    <!-- METRICS -->
    <!-- ============================================ -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-label"><i class="bi bi-coin"></i> Revenue</div>
                <div class="stat-value">₱<?= number_format($totalRevenue) ?></div>
                <div class="stat-sub"><span class="up">↑ <?= $revenueGrowth ?>%</span> vs last month</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-label"><i class="bi bi-receipt"></i> Transactions</div>
                <div class="stat-value"><?= number_format($totalTransactions) ?></div>
                <div class="stat-sub"><span class="up">↑ <?= $transactionsGrowth ?>%</span> this month</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-label"><i class="bi bi-layers"></i> Available Bays</div>
                <div class="stat-value"><?= $availableBays ?>/<?= $totalBays ?></div>
                <div class="stat-sub">
                    <span class="text-danger">●</span> <?= $occupiedBays ?> occupied · 
                    <span class="text-warning">●</span> <?= $reservedBays ?> reserved
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-label"><i class="bi bi-person-badge"></i> On Range</div>
                <div class="stat-value"><?= $currentlyOnRange ?></div>
                <div class="stat-sub"><?= $totalShootersToday ?> total today</div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- BAY SCHEDULE -->
    <!-- ============================================ -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card-container">
                <div class="section-title">
                    <i class="bi bi-table"></i> Bay Schedule
                    <span class="badge-count"><?= $totalBays ?> Bays</span>
                    <span class="badge-count">Available: <?= $availableBays ?></span>
                    <span class="badge-count">Occupied: <?= $occupiedBays ?></span>
                    <span class="badge-count">Reserved: <?= $reservedBays ?></span>
                    <span class="badge-count current-time">
                        <i class="bi bi-clock"></i> <?= date('h:i A') ?>
                    </span>
                    <span class="time-indicator <?= 
                        date('H') < 8 ? 'upcoming' : 
                        (date('H') >= 8 && date('H') < 17 ? 'current' : 'passed') 
                    ?>">
                        <?= date('H') < 8 ? '⏳ Not yet open' : (date('H') >= 8 && date('H') < 17 ? '🟢 Live' : '🔒 Closed') ?>
                    </span>
                </div>
                
                <div class="bay-schedule-wrap">
                    <table class="bay-schedule-table">
                        <thead>
                            <tr>
                                <th style="min-width: 70px; position: sticky; left: 0; z-index: 11; background: var(--bg-primary);">Bay</th>
                                <?php foreach($timeSlots as $time): 
                                    $timePassed = isTimePassed($time);
                                    $timeDecimal = timeToDecimal($time);
                                    $isCurrent = abs($timeDecimal - $currentTime) < 0.5;
                                ?>
                                <th>
                                    <span class="time-label"><?= $time ?></span>
                                    <span class="time-status <?= $timePassed ? 'passed' : ($isCurrent ? 'current' : 'upcoming') ?>">
                                        <?= $timePassed ? '✓ passed' : ($isCurrent ? '● current' : '⌛ upcoming') ?>
                                    </span>
                                </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for($bay = 1; $bay <= $totalBays; $bay++): 
                                $status = $bayStatus[$bay] ?? 'available';
                                $schedules = $baySchedules[$bay] ?? [];
                            ?>
                            <tr>
                                <td class="bay-label">
                                    <span class="status-dot <?= $status ?>"></span>
                                    <?= str_pad($bay, 2, '0', STR_PAD_LEFT) ?>
                                </td>
                                <?php foreach($timeSlots as $time): 
                                    $slotValue = $schedules[$time] ?? 'Available';
                                    $isAvailable = ($slotValue == 'Available' || $slotValue == 'Open Slot');
                                    $isReserved = ($slotValue == 'Reserved' || strpos($slotValue, 'Reserved') !== false);
                                    $timePassed = isTimePassed($time);
                                    $timeDecimal = timeToDecimal($time);
                                    $isCurrent = abs($timeDecimal - $currentTime) < 0.5;
                                    
                                    $tdClass = '';
                                    if($timePassed) {
                                        $tdClass = 'passed';
                                    } elseif($isCurrent) {
                                        $tdClass = 'current-slot';
                                    }
                                ?>
                                <td class="<?= $tdClass ?>">
                                    <?php if($timePassed): ?>
                                        <span style="color: var(--disabled-text); font-size: 9px;">—</span>
                                    <?php elseif(!$isAvailable && !$isReserved): ?>
                                        <?php 
                                            $parts = explode(' - ', $slotValue);
                                            $name = $parts[0] ?? $slotValue;
                                            $duration = $parts[1] ?? '1hr';
                                            
                                            $type = 'PNP';
                                            $typeClass = 'pnp';
                                            if(strpos($name, 'Civilian') !== false) {
                                                $type = 'Civilian';
                                                $typeClass = 'civilian';
                                            }
                                            
                                            $displayName = str_replace(' (Civilian)', '', $name);
                                            $displayName = str_replace(' (PNP)', '', $displayName);
                                        ?>
                                        <div class="slot-shooter">
                                            <?= htmlspecialchars($displayName) ?>
                                            <span class="type-badge <?= $typeClass ?>"><?= $type ?></span>
                                            <span class="duration-badge"><?= htmlspecialchars($duration) ?></span>
                                        </div>
                                    <?php elseif($isReserved): ?>
                                        <span class="slot-reserved">Reserved</span>
                                    <?php else: ?>
                                        <span class="slot-available">Available</span>
                                    <?php endif; ?>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="legend">
                    <span class="legend-item"><span class="legend-dot" style="background: var(--success);"></span> Available</span>
                    <span class="legend-item"><span class="legend-dot" style="background: var(--danger);"></span> Occupied</span>
                    <span class="legend-item"><span class="legend-dot" style="background: var(--warning);"></span> Reserved</span>
                    <span class="legend-item"><span class="legend-dot passed"></span> Passed</span>
                    <span class="legend-item"><span class="legend-dot" style="background: var(--accent); border: 2px solid var(--accent);"></span> Current</span>
                    <span class="legend-item"><i class="bi bi-clock me-1"></i> Each slot = 1 hour</span>
                    <span class="legend-item"><span class="duration-badge">1hr</span> <span class="duration-badge">2hr</span> <span class="duration-badge">3hr</span> Duration</span>
                    <span class="legend-item"><span class="type-badge pnp">PNP</span> <span class="type-badge civilian">Civilian</span> Type</span>
                </div>
            </div>
        </div>
    </div>

        <!-- ============================================ -->
    <!-- RECENT ACTIVITY -->
    <!-- ============================================ -->
    <div class="row g-4">
        <!-- ============================================ -->
        <!-- RECENT TRANSACTIONS WITH PAYMENTS -->
        <!-- ============================================ -->
        <div class="col-6">
            <div class="card-container">
                <div class="section-title">
                    <i class="bi bi-activity"></i> Recent Transactions 
                    <span class="badge-count">live</span>
                    <span class="badge-count" style="background: var(--success); color: white; border-color: var(--success);">
                        ₱<?= number_format(array_sum(array_column($recentActivity, 'amount')), 2) ?>
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Shooter</th>
                                <th>Type</th>
                                <th>Bay</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Duration</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentActivity as $act): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($act['shooter']) ?></strong></td>
                                <td><span class="type-badge <?= strtolower($act['rank']) == 'civilian' ? 'civilian' : 'pnp' ?>"><?= htmlspecialchars($act['rank']) ?></span></td>
                                <td><?= $act['bay'] ?></td>
                                <td><?= $act['checkin'] ?></td>
                                <td><?= $act['checkout'] ?></td>
                                <td><?= $act['duration'] ?></td>
                                <td>
                                    <span style="font-family: var(--mono); font-weight: 600; color: var(--text-primary); font-size: 12px;">
                                        ₱<?= number_format($act['amount'], 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge <?= 
                                        $act['status'] == 'on range' ? 'on-range' : 
                                        ($act['status'] == 'scheduled' ? 'scheduled' : 'completed') 
                                    ?>"><?= $act['status'] ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background: var(--bg-primary); font-weight: 600;">
                                <td colspan="6" style="text-align: right; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">
                                    Total Revenue:
                                </td>
                                <td style="font-family: var(--mono); color: var(--success); font-size: 13px;">
                                    ₱<?= number_format(array_sum(array_column($recentActivity, 'amount')), 2) ?>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-sm-6">

            <div class="card-container">
                <div class="section-title">
                    <i class="bi bi-people"></i> Range Assistants 
                    <span class="badge-count"><?= count($rangeAssistants) ?> Total</span>
                    <span class="badge-count" style="background: var(--success); color: white; border-color: var(--success);">
                        <?= count(array_filter($rangeAssistants, function($a) { return $a['status'] == 'on_duty'; })) ?> On Duty
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($rangeAssistants as $assistant): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($assistant['name']) ?></strong>
                                    <div style="font-size: 9px; color: var(--text-muted);">
                                        <?= htmlspecialchars($assistant['badge']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge <?= $assistant['status'] == 'on_duty' ? 'on-range' : ($assistant['status'] == 'break' ? 'scheduled' : 'completed') ?>">
                                        <?= $assistant['status'] == 'on_duty' ? '● On Duty' : ($assistant['status'] == 'break' ? '⏸ Break' : '◌ Off Duty') ?>
                                    </span>
                                </td>
                                <td style="font-size: 11px; color: var(--text-secondary);">
                                    <?= htmlspecialchars($assistant['location']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2 small text-muted" style="border-top: 1px solid var(--border-color); padding-top: 8px;">
                    <i class="bi bi-info-circle"></i> <?= count(array_filter($rangeAssistants, function($a) { return $a['status'] == 'on_duty'; })) ?> assistants currently on duty
                </div>
            </div>

        </div>
    </div>


</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Revenue Chart
    const revenueData = <?= json_encode($revenueTrend) ?>;
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: revenueData.map(d => d.month),
            datasets: [{
                label: 'Revenue (₱K)',
                data: revenueData.map(d => d.revenue),
                borderColor: '#2b6cb0',
                backgroundColor: 'rgba(43, 108, 176, 0.04)',
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: '#2b6cb0',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1.5,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '₱' + context.parsed.y + 'K';
                        }
                    }
                }
            },
            scales: { 
                y: { 
                    ticks: { callback: (v) => '₱' + v + 'K' },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Live Clock Update
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        const elements = document.querySelectorAll('.info-item .bi-clock-history');
        elements.forEach(el => {
            if (el.parentElement) {
                el.parentElement.innerHTML = '<i class="bi bi-clock-history"></i> ' + timeStr;
            }
        });
    }
    updateClock();
    setInterval(updateClock, 30000);
</script>

<?php echo view('templates/myfooter.php'); ?>