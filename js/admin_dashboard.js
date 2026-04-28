/* ================================================================
   ADMIN_DASHBOARD.JS
   Paths: dashboard.php lives in /admin/, so PHP files are at ../php/
================================================================ */

/* ---- Utilities ---- */
function qid(id){ return document.getElementById(id); }

function showMsg(id, msg, type){
    var el=qid(id); if(!el) return;
    el.textContent=msg; el.className='a-form-msg '+type; el.style.display='block';
}
function hideMsg(id){ var el=qid(id); if(el) el.style.display='none'; }

function openModal(id){
    var m=qid(id); if(m) m.style.display='flex';
}
function closeModal(id){
    var m=qid(id); if(m) m.style.display='none';
}

function btnLoad(btn,txt){
    btn.disabled=true; btn._orig=btn.innerHTML;
    btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> '+txt;
}
function btnReset(btn){ btn.disabled=false; btn.innerHTML=btn._orig||btn.innerHTML; }

function mkFD(obj){
    var fd=new FormData();
    Object.keys(obj).forEach(function(k){ fd.append(k,obj[k]); });
    return fd;
}

function badge(text,cls){ return '<span class="badge '+cls+'">'+text+'</span>'; }

function roomBadge(s){
    var m={Available:'badge-available',Occupied:'badge-occupied',Maintenance:'badge-maintenance'};
    return badge(s, m[s]||'badge-pending');
}
function bookingBadge(s){
    var m={Pending:'badge-pending',Approved:'badge-approved',Rejected:'badge-rejected','Checked Out':'badge-resolved'};
    return badge(s, m[s]||'badge-pending');
}
function complaintBadge(s){
    var m={Pending:'badge-pending','In Progress':'badge-progress',Resolved:'badge-resolved'};
    return badge(s, m[s]||'badge-pending');
}
function priorityBadge(p){
    return badge(p,'badge-'+p.toLowerCase());
}

/* ================================================================
   SECTION NAVIGATION
================================================================ */
var sectionTitles = {
    overview:   '<i class="fas fa-chart-line"></i> Overview',
    students:   '<i class="fas fa-users"></i> All Students',
    rooms:      '<i class="fas fa-bed"></i> Manage Rooms',
    bookings:   '<i class="fas fa-calendar-check"></i> All Bookings',
    complaints: '<i class="fas fa-comment-dots"></i> Complaints & Feedback'
};

function showSection(sec){
    /* hide all */
    document.querySelectorAll('.admin-section').forEach(function(s){
        s.style.display='none';
    });
    /* remove active from all nav items */
    document.querySelectorAll('.sidebar-nav a.nav-item').forEach(function(n){
        n.classList.remove('active');
    });
    /* show target */
    var el=qid(sec);
    if(el) el.style.display='block';

    /* mark active nav */
    var navEl=document.querySelector('.sidebar-nav a.nav-item[data-section="'+sec+'"]');
    if(navEl) navEl.classList.add('active');

    /* update header title */
    var title=qid('sectionTitle');
    if(title) title.innerHTML=sectionTitles[sec]||sec;

    /* lazy-load data */
    if(sec==='overview')   loadStats();
    if(sec==='students')   loadStudents();
    if(sec==='rooms')      loadRooms();
    if(sec==='bookings')   loadBookings();
    if(sec==='complaints') loadComplaints();
}

document.addEventListener('DOMContentLoaded', function(){

    /* Wire sidebar nav */
    document.querySelectorAll('.sidebar-nav a.nav-item[data-section]').forEach(function(item){
        item.addEventListener('click', function(e){
            e.preventDefault();
            showSection(this.getAttribute('data-section'));
        });
    });

    /* Modal close buttons */
    var closeMap={
        'closeAddRoomModal':   'addRoomModal',
        'closeBookingModal':   'bookingModal',
        'closeComplaintModal': 'complaintRespondModal'
    };
    Object.keys(closeMap).forEach(function(btnId){
        var btn=qid(btnId);
        if(btn) btn.addEventListener('click', function(){ closeModal(closeMap[btnId]); });
    });

    /* Overlay click to close */
    ['addRoomModal','bookingModal','complaintRespondModal'].forEach(function(id){
        var el=qid(id);
        if(el) el.addEventListener('click', function(e){ if(e.target===el) closeModal(id); });
    });

    /* Open Add Room */
    var oar=qid('openAddRoomBtn');
    if(oar) oar.addEventListener('click', function(){ openModal('addRoomModal'); });

    /* Add Room form */
    var addRoomForm=qid('addRoomForm');
    if(addRoomForm){
        addRoomForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('addRoomMsg');
            var btn=qid('addRoomSubmitBtn');
            btnLoad(btn,'Adding...');
            var fd=new FormData(this);
            fd.append('action','add');
            fetch('../php/admin_rooms.php',{method:'POST',body:fd})
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('addRoomMsg',d.message,d.success?'success':'error');
                    if(d.success){ addRoomForm.reset(); loadRooms(); }
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('addRoomMsg','Network error.','error');
                    btnReset(btn);
                });
        });
    }

    /* Booking modal form */
    var bkForm=qid('bookingModalForm');
    if(bkForm){
        bkForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('bookingModalMsg');
            var btn=qid('bookingModalSubmitBtn');
            btnLoad(btn,'Saving...');
            fetch('../php/admin_bookings.php',{method:'POST',body:new FormData(this)})
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('bookingModalMsg',d.message,d.success?'success':'error');
                    if(d.success){ loadBookings(); loadStats(); }
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('bookingModalMsg','Network error.','error');
                    btnReset(btn);
                });
        });
    }

    /* Complaint respond form */
    var cpForm=qid('complaintRespondForm');
    if(cpForm){
        cpForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('complaintModalMsg');
            var btn=qid('complaintRespondSubmitBtn');
            btnLoad(btn,'Sending...');
            fetch('../php/admin_complaints.php',{method:'POST',body:new FormData(this)})
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('complaintModalMsg',d.message,d.success?'success':'error');
                    if(d.success){ loadComplaints(); loadStats(); }
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('complaintModalMsg','Network error.','error');
                    btnReset(btn);
                });
        });
    }

    /* Load overview on page load */
    loadStats();
});

/* ================================================================
   DATA LOADERS
================================================================ */

function loadStats(){
    fetch('../php/admin_stats.php')
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(!d.success) return;
            var s=d.stats;
            setText('stStudents',     s.total_students);
            setText('stAvailRooms',   s.available_rooms);
            setText('stPendBookings', s.pending_bookings);
            setText('stPendComplaints',s.pending_complaints);
            setText('stTotalRooms',   s.total_rooms);
            setText('stApprBookings', s.approved_bookings);
        })
        .catch(function(e){ console.error('Stats error',e); });
}

function setText(id,val){
    var el=qid(id); if(el) el.textContent=val;
}

function loadStudents(){
    var tbody=qid('studentsTableBody');
    if(!tbody) return;
    tbody.innerHTML='<tr><td colspan="9" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    fetch('../php/get_students.php')
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(!d.students||d.students.length===0){
                tbody.innerHTML='<tr><td colspan="9" class="a-loading">No students registered yet.</td></tr>';
                return;
            }
            tbody.innerHTML=d.students.map(function(s,i){
                return '<tr>'
                    +'<td>'+(i+1)+'</td>'
                    +'<td><strong>'+esc(s.full_name)+'</strong></td>'
                    +'<td>'+esc(s.roll_number)+'</td>'
                    +'<td>'+esc(s.email)+'</td>'
                    +'<td>'+esc(s.phone)+'</td>'
                    +'<td>'+esc(s.course)+'</td>'
                    +'<td>'+esc(s.year)+'</td>'
                    +'<td>'+esc(s.guardian_name)+' ('+esc(s.guardian_phone)+')</td>'
                    +'<td>'+(s.created_at?s.created_at.split(' ')[0]:'–')+'</td>'
                    +'</tr>';
            }).join('');
        })
        .catch(function(){
            tbody.innerHTML='<tr><td colspan="9" class="a-loading">Error loading students.</td></tr>';
        });
}

function loadRooms(){
    var tbody=qid('roomsTableBody');
    if(!tbody) return;
    tbody.innerHTML='<tr><td colspan="9" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    fetch('../php/admin_rooms.php',{method:'POST',body:mkFD({action:'get_all'})})
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(!d.rooms||d.rooms.length===0){
                tbody.innerHTML='<tr><td colspan="9" class="a-loading">No rooms found.</td></tr>';
                return;
            }
            tbody.innerHTML=d.rooms.map(function(r,i){
                return '<tr>'
                    +'<td>'+(i+1)+'</td>'
                    +'<td><strong>'+esc(r.room_number)+'</strong></td>'
                    +'<td>'+esc(r.room_type)+'</td>'
                    +'<td>'+esc(r.floor)+'</td>'
                    +'<td>'+esc(r.capacity)+'</td>'
                    +'<td>Rs.'+parseFloat(r.price_month).toLocaleString()+'</td>'
                    +'<td>'+(r.amenities||'–')+'</td>'
                    +'<td>'+roomBadge(r.status)+'</td>'
                    +'<td>'
                    +'<button class="a-btn-danger" onclick="deleteRoom('+r.id+',\''+esc(r.room_number)+'\')">'
                    +'<i class="fas fa-trash"></i> Delete</button>'
                    +'</td>'
                    +'</tr>';
            }).join('');
        })
        .catch(function(){
            tbody.innerHTML='<tr><td colspan="9" class="a-loading">Error loading rooms.</td></tr>';
        });
}

function deleteRoom(roomId, roomNum){
    if(!confirm('Delete Room '+roomNum+'? This cannot be undone.')) return;
    fetch('../php/admin_rooms.php',{method:'POST',body:mkFD({action:'delete',room_id:roomId})})
        .then(function(r){ return r.json(); })
        .then(function(d){ alert(d.message); if(d.success){ loadRooms(); loadStats(); } })
        .catch(function(){ alert('Network error.'); });
}

function loadBookings(){
    var tbody=qid('bookingsTableBody');
    if(!tbody) return;
    tbody.innerHTML='<tr><td colspan="8" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    fetch('../php/admin_bookings.php',{method:'POST',body:mkFD({action:'get_all'})})
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(!d.bookings||d.bookings.length===0){
                tbody.innerHTML='<tr><td colspan="8" class="a-loading">No bookings found.</td></tr>';
                return;
            }
            tbody.innerHTML=d.bookings.map(function(b,i){
                return '<tr>'
                    +'<td>'+(i+1)+'</td>'
                    +'<td><strong>'+esc(b.full_name)+'</strong><br><small>'+esc(b.email)+'</small></td>'
                    +'<td>'+esc(b.roll_number)+'</td>'
                    +'<td>Room '+esc(b.room_number)+' ('+esc(b.room_type)+')</td>'
                    +'<td>'+esc(b.check_in_date)+'</td>'
                    +'<td>'+(b.booking_date?b.booking_date.split(' ')[0]:'–')+'</td>'
                    +'<td>'+bookingBadge(b.status)+'</td>'
                    +'<td>'
                    +'<button class="a-btn-edit" onclick="openBookingModal('+b.id+',\''+b.status+'\')"><i class="fas fa-edit"></i> Update</button> '
                    +'<button class="a-btn-danger" onclick="deleteBooking('+b.id+')"><i class="fas fa-trash"></i></button>'
                    +'</td>'
                    +'</tr>';
            }).join('');
        })
        .catch(function(){
            tbody.innerHTML='<tr><td colspan="8" class="a-loading">Error loading bookings.</td></tr>';
        });
}

function openBookingModal(id,status){
    qid('bookingModalId').value=id;
    var sel=document.querySelector('#bookingModalForm select[name="status"]');
    if(sel) sel.value=status;
    hideMsg('bookingModalMsg');
    openModal('bookingModal');
}

function deleteBooking(id){
    if(!confirm('Delete this booking?')) return;
    fetch('../php/admin_bookings.php',{method:'POST',body:mkFD({action:'delete',booking_id:id})})
        .then(function(r){ return r.json(); })
        .then(function(d){ alert(d.message); if(d.success){ loadBookings(); loadStats(); } })
        .catch(function(){ alert('Network error.'); });
}

function loadComplaints(){
    var tbody=qid('complaintsTableBody');
    if(!tbody) return;
    tbody.innerHTML='<tr><td colspan="9" class="a-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    fetch('../php/admin_complaints.php',{method:'POST',body:mkFD({action:'get_all'})})
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(!d.complaints||d.complaints.length===0){
                tbody.innerHTML='<tr><td colspan="9" class="a-loading">No complaints found.</td></tr>';
                return;
            }
            tbody.innerHTML=d.complaints.map(function(c,i){
                var safeMsg=(c.message||'').replace(/'/g,"\\'").replace(/"/g,'&quot;').substring(0,200);
                var safeSubject=(c.subject||'').replace(/'/g,"\\'");
                var safeResp=(c.admin_response||'').replace(/'/g,"\\'");
                return '<tr>'
                    +'<td>'+(i+1)+'</td>'
                    +'<td><strong>'+esc(c.full_name)+'</strong><br><small>'+esc(c.roll_number)+'</small></td>'
                    +'<td>'+esc(c.type)+'</td>'
                    +'<td>'+esc(c.category)+'</td>'
                    +'<td>'+priorityBadge(c.priority)+'</td>'
                    +'<td title="'+esc(c.message)+'">'+esc(c.subject)+'</td>'
                    +'<td>'+complaintBadge(c.status)+'</td>'
                    +'<td>'+(c.submitted_date?c.submitted_date.split(' ')[0]:'–')+'</td>'
                    +'<td>'
                    +'<button class="a-btn-edit" onclick="openComplaintModal('+c.id+',\''+c.status+'\',\''+safeSubject+'\',\''+safeMsg+'\',\''+safeResp+'\')">'
                    +'<i class="fas fa-reply"></i> Respond</button> '
                    +'<button class="a-btn-danger" onclick="deleteComplaint('+c.id+')"><i class="fas fa-trash"></i></button>'
                    +'</td>'
                    +'</tr>';
            }).join('');
        })
        .catch(function(){
            tbody.innerHTML='<tr><td colspan="9" class="a-loading">Error loading complaints.</td></tr>';
        });
}

function openComplaintModal(id,status,subject,message,adminResp){
    qid('complaintModalId').value=id;
    var det=qid('complaintModalDetails');
    if(det) det.innerHTML='<strong>Subject:</strong> '+subject+'<br><strong>Message:</strong> '+message;
    var sel=document.querySelector('#complaintRespondForm select[name="status"]');
    if(sel) sel.value=status;
    var ta=document.querySelector('#complaintRespondForm textarea[name="admin_response"]');
    if(ta) ta.value=adminResp||'';
    hideMsg('complaintModalMsg');
    openModal('complaintRespondModal');
}

function deleteComplaint(id){
    if(!confirm('Delete this complaint?')) return;
    fetch('../php/admin_complaints.php',{method:'POST',body:mkFD({action:'delete',complaint_id:id})})
        .then(function(r){ return r.json(); })
        .then(function(d){ alert(d.message); if(d.success){ loadComplaints(); loadStats(); } })
        .catch(function(){ alert('Network error.'); });
}

/* ---- XSS escape helper ---- */
function esc(str){
    if(str===null||str===undefined) return '';
    return String(str)
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;');
}