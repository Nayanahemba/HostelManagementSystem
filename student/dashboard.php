<?php
require_once '../php/config.php';

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: ../index.html');
    exit;
}

$student_name = htmlspecialchars($_SESSION['student_name'] ?? 'Student');
$student_roll = htmlspecialchars($_SESSION['student_roll'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Hostel Management</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="../css/student_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo"><i class="fas fa-building"></i><span>Nest &amp; Rest Hostel</span></div>
        <ul class="nav-menu">
            <li><a href="../index.html" class="nav-link"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="#" class="nav-link" onclick="showSection('overview');return false;">Dashboard</a></li>
            <li><a href="#" class="nav-link" onclick="showSection('bookings');return false;">My Bookings</a></li>
            <li><a href="#" class="nav-link" onclick="showSection('complaints');return false;">My Complaints</a></li>
            <li><a href="../php/student_logout.php" class="nav-link admin-btn" style="background:#ef4444;">
                <i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
        <div class="hamburger"><span></span><span></span><span></span></div>
    </div>
</nav>

<div class="s-dashboard-wrapper">
    <!-- SIDEBAR -->
    <aside class="s-sidebar">
        <div class="s-sidebar-profile">
            <div class="s-avatar"><i class="fas fa-user-graduate"></i></div>
            <h3><?= $student_name ?></h3>
            <p><?= $student_roll ?></p>
        </div>
        <nav class="s-sidebar-nav">
            <a href="#" class="s-nav-item active" onclick="showSection('overview');return false;">
                <i class="fas fa-chart-pie"></i> Overview</a>
            <a href="#" class="s-nav-item" onclick="showSection('bookings');return false;">
                <i class="fas fa-calendar-check"></i> My Bookings</a>
            <a href="#" class="s-nav-item" onclick="showSection('complaints');return false;">
                <i class="fas fa-comment-dots"></i> My Complaints</a>
            <a href="#" class="s-nav-item" onclick="showSection('profile');return false;">
                <i class="fas fa-user-cog"></i> My Profile</a>
            <hr style="border-color:#374151;margin:.5rem .75rem;">
            <button class="s-nav-item s-nav-btn" onclick="document.getElementById('complaintModal').style.display='flex';">
                <i class="fas fa-plus-circle"></i> New Complaint</button>
            <button class="s-nav-item s-nav-btn" onclick="openBookingModal();">
                <i class="fas fa-bed"></i> New Booking</button>
            <hr style="border-color:#374151;margin:.5rem .75rem;">
            <a href="../php/student_logout.php" class="s-nav-item s-nav-danger">
                <i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="s-main">

        <!-- OVERVIEW -->
        <section id="sec-overview" class="s-section">
            <div class="s-page-header">
                <div>
                    <h1><i class="fas fa-chart-pie"></i> Welcome, <?= $student_name ?>!</h1>
                    <p>Here's a summary of your hostel activities.</p>
                </div>
            </div>
            <div class="s-stats-grid">
                <div class="s-stat-card blue"><i class="fas fa-calendar-check"></i><div><span id="stTotalBk">–</span><p>Total Bookings</p></div></div>
                <div class="s-stat-card green"><i class="fas fa-check-circle"></i><div><span id="stApprBk">–</span><p>Approved</p></div></div>
                <div class="s-stat-card orange"><i class="fas fa-clock"></i><div><span id="stPendBk">–</span><p>Pending</p></div></div>
                <div class="s-stat-card purple"><i class="fas fa-comment-dots"></i><div><span id="stComplaints">–</span><p>Complaints</p></div></div>
            </div>
            <div class="s-quick-actions">
                <h2>Quick Actions</h2>
                <div class="s-action-grid">
                    <button class="s-action-btn" onclick="openBookingModal()">
                        <i class="fas fa-bed"></i> Book a Room</button>
                    <button class="s-action-btn" onclick="document.getElementById('complaintModal').style.display='flex';">
                        <i class="fas fa-comment-alt"></i> File Complaint</button>
                    <button class="s-action-btn" onclick="showSection('bookings')">
                        <i class="fas fa-list"></i> View Bookings</button>
                    <button class="s-action-btn" onclick="showSection('complaints')">
                        <i class="fas fa-history"></i> View Complaints</button>
                </div>
            </div>
        </section>

        <!-- BOOKINGS -->
        <section id="sec-bookings" class="s-section" style="display:none;">
            <div class="s-page-header">
                <h1><i class="fas fa-calendar-check"></i> My Bookings</h1>
                <button class="s-btn-primary" onclick="openBookingModal()"><i class="fas fa-plus"></i> New Booking</button>
            </div>
            <div class="s-table-wrapper">
                <table class="s-table">
                    <thead><tr><th>#</th><th>Room</th><th>Type</th><th>Price/Month</th><th>Check-In</th><th>Booked On</th><th>Status</th><th>Admin Note</th></tr></thead>
                    <tbody id="bookingsTbody"><tr><td colspan="8" class="s-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr></tbody>
                </table>
            </div>
        </section>

        <!-- COMPLAINTS -->
        <section id="sec-complaints" class="s-section" style="display:none;">
            <div class="s-page-header">
                <h1><i class="fas fa-comment-dots"></i> My Complaints</h1>
                <button class="s-btn-primary" onclick="document.getElementById('complaintModal').style.display='flex';"><i class="fas fa-plus"></i> New Complaint</button>
            </div>
            <div class="s-table-wrapper">
                <table class="s-table">
                    <thead><tr><th>#</th><th>Type</th><th>Category</th><th>Priority</th><th>Subject</th><th>Status</th><th>Admin Reply</th><th>Date</th></tr></thead>
                    <tbody id="complaintsTbody"><tr><td colspan="8" class="s-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr></tbody>
                </table>
            </div>
        </section>

        <!-- PROFILE -->
        <section id="sec-profile" class="s-section" style="display:none;">
            <div class="s-page-header"><h1><i class="fas fa-user-cog"></i> My Profile</h1></div>
            <div class="s-profile-card" id="profileDetails">
                <div class="s-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
            </div>
        </section>

    </main>
</div>

<!-- ═══ COMPLAINT POPUP MODAL ═══ -->
<div id="complaintModal" class="modal-overlay">
    <div class="modal-box modal-box-wide">
        <button class="modal-close" onclick="document.getElementById('complaintModal').style.display='none';document.body.style.overflow='';">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-header">
            <i class="fas fa-comment-dots"></i>
            <h2>Submit Complaint / Feedback</h2>
            <p>We resolve all issues promptly</p>
        </div>
        <div id="complaintMsg" class="form-msg" style="display:none;"></div>
        <form id="complaintForm">
            <div class="form-row">
                <div class="form-group">
                    <label class="flabel">Type</label>
                    <select name="type" required class="finput">
                        <option value="">Select Type</option>
                        <option>Complaint</option><option>Feedback</option><option>Suggestion</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="flabel">Category</label>
                    <select name="category" required class="finput">
                        <option value="">Select Category</option>
                        <option>Room Maintenance</option><option>Mess/Food</option>
                        <option>WiFi/Internet</option><option>Electricity/Water</option>
                        <option>Security</option><option>Cleanliness</option>
                        <option>Staff Behaviour</option><option>Other</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="flabel">Priority</label>
                    <select name="priority" required class="finput">
                        <option value="">Select Priority</option>
                        <option>Low</option><option>Medium</option><option>High</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="flabel">Subject</label>
                    <input type="text" name="subject" placeholder="Brief subject" required class="finput">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:1rem;">
                <label class="flabel">Message</label>
                <textarea name="message" rows="4" placeholder="Describe your issue in detail..." required class="finput" style="resize:vertical;"></textarea>
            </div>
            <button type="submit" class="submit-btn" id="complaintSubmitBtn">
                <i class="fas fa-paper-plane"></i> Submit Complaint
            </button>
        </form>
    </div>
</div>

<!-- ═══ BOOKING POPUP MODAL ═══ -->
<div id="bookingModal" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close" onclick="document.getElementById('bookingModal').style.display='none';document.body.style.overflow='';">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-header">
            <i class="fas fa-bed"></i>
            <h2>Book a Room</h2>
            <p>Select an available room and check-in date</p>
        </div>
        <div id="bookingMsg" class="form-msg" style="display:none;"></div>
        <form id="bookingForm">
            <div class="form-group" style="margin-bottom:1.2rem;">
                <label class="flabel">Select Room</label>
                <select name="room_id" id="roomSelectDash" required class="finput">
                    <option value="">Loading rooms...</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:1.4rem;">
                <label class="flabel">Check-in Date</label>
                <input type="date" name="check_in_date" id="checkInDash" required class="finput">
            </div>
            <button type="submit" class="submit-btn" id="bookingSubmitBtn">
                <i class="fas fa-paper-plane"></i> Submit Booking Request
            </button>
        </form>
    </div>
</div>

<script src="../js/student_dashboard.js"></script>
</body>
</html>