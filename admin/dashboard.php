<?php
require_once '../php/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – Hostel Management</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="admin_extra.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="dashboard-container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-user-shield"></i>
            <h3>Hostel Admin</h3>
            <small>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></small>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active" data-section="overview">
                <i class="fas fa-chart-line"></i> Overview</a>
            <a href="#" class="nav-item" data-section="students">
                <i class="fas fa-users"></i> Students</a>
            <a href="#" class="nav-item" data-section="rooms">
                <i class="fas fa-bed"></i> Manage Rooms</a>
            <a href="#" class="nav-item" data-section="bookings">
                <i class="fas fa-calendar-check"></i> Bookings</a>
            <a href="#" class="nav-item" data-section="complaints">
                <i class="fas fa-comment-dots"></i> Complaints</a>
            <a href="logout.php" class="nav-item" style="margin-top:auto;color:#fca5a5;">
                <i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <header class="dashboard-header">
            <h1 id="sectionTitle"><i class="fas fa-chart-line"></i> Overview</h1>
            <span><?= date('l, d M Y') ?></span>
        </header>

        <!-- ── OVERVIEW ── -->
        <section id="overview" class="admin-section">
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card blue"><i class="fas fa-users"></i><div><span id="stStudents">–</span><p>Total Students</p></div></div>
                <div class="stat-card green"><i class="fas fa-bed"></i><div><span id="stAvailRooms">–</span><p>Available Rooms</p></div></div>
                <div class="stat-card orange"><i class="fas fa-clock"></i><div><span id="stPendBookings">–</span><p>Pending Bookings</p></div></div>
                <div class="stat-card red"><i class="fas fa-comment-dots"></i><div><span id="stPendComplaints">–</span><p>Pending Complaints</p></div></div>
                <div class="stat-card purple"><i class="fas fa-door-open"></i><div><span id="stTotalRooms">–</span><p>Total Rooms</p></div></div>
                <div class="stat-card teal"><i class="fas fa-check-circle"></i><div><span id="stApprBookings">–</span><p>Approved Bookings</p></div></div>
            </div>
        </section>

        <!-- ── STUDENTS ── -->
        <section id="students" class="admin-section" style="display:none;">
            <div class="section-toolbar">
                <h2><i class="fas fa-users"></i> All Students</h2>
            </div>
            <div class="a-table-wrapper">
                <table class="a-table">
                    <thead><tr><th>#</th><th>Name</th><th>Roll No</th><th>Email</th><th>Phone</th><th>Course</th><th>Year</th><th>Guardian</th><th>Registered</th></tr></thead>
                    <tbody id="studentsTableBody"><tr><td colspan="9" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr></tbody>
                </table>
            </div>
        </section>

        <!-- ── ROOMS ── -->
        <section id="rooms" class="admin-section" style="display:none;">
            <div class="section-toolbar">
                <h2><i class="fas fa-bed"></i> Manage Rooms</h2>
                <button class="a-btn-primary" id="openAddRoomBtn"><i class="fas fa-plus"></i> Add Room</button>
            </div>
            <div class="a-table-wrapper">
                <table class="a-table">
                    <thead><tr><th>#</th><th>Room No</th><th>Type</th><th>Floor</th><th>Capacity</th><th>Price/Month</th><th>Amenities</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="roomsTableBody"><tr><td colspan="9" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr></tbody>
                </table>
            </div>
        </section>

        <!-- ── BOOKINGS ── -->
        <section id="bookings" class="admin-section" style="display:none;">
            <div class="section-toolbar">
                <h2><i class="fas fa-calendar-check"></i> All Bookings</h2>
            </div>
            <div class="a-table-wrapper">
                <table class="a-table">
                    <thead><tr><th>#</th><th>Student</th><th>Roll No</th><th>Room</th><th>Check-In</th><th>Booked On</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="bookingsTableBody"><tr><td colspan="8" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr></tbody>
                </table>
            </div>
        </section>

        <!-- ── COMPLAINTS ── -->
        <section id="complaints" class="admin-section" style="display:none;">
            <div class="section-toolbar">
                <h2><i class="fas fa-comment-dots"></i> Complaints &amp; Feedback</h2>
            </div>
            <div class="a-table-wrapper">
                <table class="a-table">
                    <thead><tr><th>#</th><th>Student</th><th>Type</th><th>Category</th><th>Priority</th><th>Subject</th><th>Status</th><th>Submitted</th><th>Actions</th></tr></thead>
                    <tbody id="complaintsTableBody"><tr><td colspan="9" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr></tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<!-- ═══ ADD ROOM MODAL ═══ -->
<div id="addRoomModal" class="a-modal-overlay" style="display:none;">
    <div class="a-modal-box">
        <button class="a-modal-close" id="closeAddRoomModal"><i class="fas fa-times"></i></button>
        <div class="a-modal-header"><i class="fas fa-plus-circle"></i><h2>Add New Room</h2></div>
        <div id="addRoomMsg" class="a-form-msg" style="display:none;"></div>
        <form id="addRoomForm">
            <div class="a-form-row">
                <div class="a-form-group">
                    <label>Room Number</label>
                    <input type="text" name="room_number" placeholder="e.g. 104" required>
                </div>
                <div class="a-form-group">
                    <label>Room Type</label>
                    <select name="room_type" required>
                        <option value="">Select</option>
                        <option>Single</option><option>Double</option><option>Triple</option>
                    </select>
                </div>
            </div>
            <div class="a-form-row">
                <div class="a-form-group">
                    <label>Floor</label>
                    <input type="number" name="floor" value="1" min="0" required>
                </div>
                <div class="a-form-group">
                    <label>Capacity</label>
                    <input type="number" name="capacity" value="1" min="1" max="4" required>
                </div>
            </div>
            <div class="a-form-row">
                <div class="a-form-group">
                    <label>Price / Month (₹)</label>
                    <input type="number" name="price_month" placeholder="e.g. 4500" step="0.01" required>
                </div>
                <div class="a-form-group">
                    <label>Status</label>
                    <select name="status">
                        <option>Available</option><option>Maintenance</option>
                    </select>
                </div>
            </div>
            <div class="a-form-group">
                <label>Amenities (comma-separated)</label>
                <input type="text" name="amenities" placeholder="AC, WiFi, Attached Bathroom">
            </div>
            <div class="a-form-group">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Brief description..."></textarea>
            </div>
            <button type="submit" class="a-submit-btn" id="addRoomSubmitBtn">
                <i class="fas fa-plus"></i> Add Room
            </button>
        </form>
    </div>
</div>

<!-- ═══ BOOKING RESPOND MODAL ═══ -->
<div id="bookingModal" class="a-modal-overlay" style="display:none;">
    <div class="a-modal-box">
        <button class="a-modal-close" id="closeBookingModal"><i class="fas fa-times"></i></button>
        <div class="a-modal-header"><i class="fas fa-calendar-check"></i><h2>Update Booking</h2></div>
        <div id="bookingModalMsg" class="a-form-msg" style="display:none;"></div>
        <form id="bookingModalForm">
            <input type="hidden" name="action"     value="update">
            <input type="hidden" name="booking_id" id="bookingModalId">
            <div class="a-form-group">
                <label>Status</label>
                <select name="status" required>
                    <option>Pending</option><option>Approved</option>
                    <option>Rejected</option><option>Checked Out</option>
                </select>
            </div>
            <div class="a-form-group">
                <label>Admin Note (optional)</label>
                <textarea name="admin_note" rows="3" placeholder="Optional note for student..."></textarea>
            </div>
            <button type="submit" class="a-submit-btn" id="bookingModalSubmitBtn">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
    </div>
</div>

<!-- ═══ COMPLAINT RESPOND MODAL ═══ -->
<div id="complaintRespondModal" class="a-modal-overlay" style="display:none;">
    <div class="a-modal-box">
        <button class="a-modal-close" id="closeComplaintModal"><i class="fas fa-times"></i></button>
        <div class="a-modal-header"><i class="fas fa-reply"></i><h2>Respond to Complaint</h2></div>
        <div id="complaintModalMsg" class="a-form-msg" style="display:none;"></div>
        <form id="complaintRespondForm">
            <input type="hidden" name="action"       value="respond">
            <input type="hidden" name="complaint_id" id="complaintModalId">
            <div class="a-form-group">
                <label>Complaint Details</label>
                <div id="complaintModalDetails" class="a-detail-box"></div>
            </div>
            <div class="a-form-group">
                <label>Status</label>
                <select name="status" required>
                    <option>Pending</option>
                    <option>In Progress</option>
                    <option>Resolved</option>
                </select>
            </div>
            <div class="a-form-group">
                <label>Admin Response</label>
                <textarea name="admin_response" rows="4" placeholder="Write your response to the student..."></textarea>
            </div>
            <button type="submit" class="a-submit-btn" id="complaintRespondSubmitBtn">
                <i class="fas fa-paper-plane"></i> Send Response
            </button>
        </form>
    </div>
</div>

<script src="../js/admin_dashboard.js"></script>
</body>
</html>