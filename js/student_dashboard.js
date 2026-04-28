/* ================================================================
   STUDENT_DASHBOARD.JS
   Paths: dashboard.php lives in /student/, PHP at ../php/
================================================================ */

/* ---- Utilities ---- */
function qid(id){ return document.getElementById(id); }

function showMsg(id, msg, type){
    var el=qid(id); if(!el) return;
    el.textContent=msg; el.className='form-msg '+type; el.style.display='block';
}
function hideMsg(id){ var el=qid(id); if(el) el.style.display='none'; }

function btnLoad(btn,txt){
    btn.disabled=true; btn._orig=btn.innerHTML;
    btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> '+txt;
}
function btnReset(btn){ btn.disabled=false; btn.innerHTML=btn._orig||btn.innerHTML; }

function badge(text,cls){ return '<span class="badge '+cls+'">'+text+'</span>'; }

function statusBadge(s){
    var m={Pending:'badge-pending',Approved:'badge-approved',Rejected:'badge-rejected',
           'In Progress':'badge-progress',Resolved:'badge-resolved','Checked Out':'badge-approved'};
    return badge(s, m[s]||'badge-pending');
}
function priorityBadge(p){ return badge(p,'badge-'+p.toLowerCase()); }

function esc(str){
    if(!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

/* ================================================================
   SECTION NAVIGATION
================================================================ */
function showSection(sec){
    /* hide all sections */
    document.querySelectorAll('.s-section').forEach(function(s){
        s.style.display='none';
    });
    /* remove active from sidebar items */
    document.querySelectorAll('.s-nav-item').forEach(function(n){
        n.classList.remove('active');
    });
    /* show target section */
    var el=qid('sec-'+sec);
    if(el) el.style.display='block';
    /* mark active sidebar link */
    var navEl=document.querySelector('.s-nav-item[data-sec="'+sec+'"]');
    if(navEl) navEl.classList.add('active');
    /* lazy load data */
    if(sec==='overview')   loadDashboardData();
    if(sec==='bookings')   loadDashboardData();
    if(sec==='complaints') loadDashboardData();
    if(sec==='profile')    loadDashboardData();
}

/* ================================================================
   LOAD ALL DASHBOARD DATA
================================================================ */
var dataLoaded=false;

function loadDashboardData(){
    fetch('../php/get_student_data.php')
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(!d.success) return;
            renderStats(d.bookings, d.complaints);
            renderBookings(d.bookings);
            renderComplaints(d.complaints);
            renderProfile(d.profile);
        })
        .catch(function(e){ console.error('Dashboard data error',e); });
}

function renderStats(bookings, complaints){
    var el;
    el=qid('stTotalBk');   if(el) el.textContent=bookings.length;
    el=qid('stApprBk');    if(el) el.textContent=bookings.filter(function(b){return b.status==='Approved';}).length;
    el=qid('stPendBk');    if(el) el.textContent=bookings.filter(function(b){return b.status==='Pending';}).length;
    el=qid('stComplaints');if(el) el.textContent=complaints.length;
}

function renderBookings(bookings){
    var tbody=qid('bookingsTbody');
    if(!tbody) return;
    if(!bookings||bookings.length===0){
        tbody.innerHTML='<tr><td colspan="8" class="s-loading">No bookings found. <a href="#" onclick="openBookingModal();return false;">Book a room</a></td></tr>';
        return;
    }
    tbody.innerHTML=bookings.map(function(b,i){
        return '<tr>'
            +'<td>'+(i+1)+'</td>'
            +'<td><strong>Room '+esc(b.room_number)+'</strong></td>'
            +'<td>'+esc(b.room_type)+'</td>'
            +'<td>Rs.'+parseFloat(b.price_month).toLocaleString()+'/mo</td>'
            +'<td>'+esc(b.check_in_date)+'</td>'
            +'<td>'+(b.booking_date?b.booking_date.split(' ')[0]:'–')+'</td>'
            +'<td>'+statusBadge(b.status)+'</td>'
            +'<td>'+(b.admin_note||'<span style="color:#9ca3af">–</span>')+'</td>'
            +'</tr>';
    }).join('');
}

function renderComplaints(complaints){
    var tbody=qid('complaintsTbody');
    if(!tbody) return;
    if(!complaints||complaints.length===0){
        tbody.innerHTML='<tr><td colspan="8" class="s-loading">No complaints filed yet.</td></tr>';
        return;
    }
    tbody.innerHTML=complaints.map(function(c,i){
        return '<tr>'
            +'<td>'+(i+1)+'</td>'
            +'<td>'+esc(c.type)+'</td>'
            +'<td>'+esc(c.category)+'</td>'
            +'<td>'+priorityBadge(c.priority)+'</td>'
            +'<td>'+esc(c.subject)+'</td>'
            +'<td>'+statusBadge(c.status)+'</td>'
            +'<td>'+(c.admin_response||'<span style="color:#9ca3af">Awaiting response</span>')+'</td>'
            +'<td>'+(c.submitted_date?c.submitted_date.split(' ')[0]:'–')+'</td>'
            +'</tr>';
    }).join('');
}

function renderProfile(p){
    var el=qid('profileDetails');
    if(!el||!p) return;
    el.innerHTML='<div class="s-profile-grid">'
        +pItem('fas fa-user','Full Name',p.full_name)
        +pItem('fas fa-id-card','Roll Number',p.roll_number)
        +pItem('fas fa-envelope','Email',p.email)
        +pItem('fas fa-phone','Phone',p.phone)
        +pItem('fas fa-graduation-cap','Course',p.course)
        +pItem('fas fa-layer-group','Year',p.year)
        +pItem('fas fa-map-marker-alt','Address',p.address)
        +pItem('fas fa-user-friends','Guardian Name',p.guardian_name)
        +pItem('fas fa-phone-square','Guardian Phone',p.guardian_phone)
        +'</div>';
}

function pItem(icon,label,value){
    return '<div class="s-profile-item">'
        +'<label><i class="'+icon+'"></i> '+label+'</label>'
        +'<span>'+esc(value||'–')+'</span>'
        +'</div>';
}

/* ================================================================
   BOOKING MODAL
================================================================ */
function openBookingModal(){
    var modal=qid('bookingModal');
    if(modal){ modal.style.display='flex'; document.body.style.overflow='hidden'; }
    loadRoomsForSelect();
    var ci=qid('checkInDash');
    if(ci) ci.min=new Date().toISOString().split('T')[0];
}

function loadRoomsForSelect(){
    var sel=qid('roomSelectDash');
    if(!sel) return;
    sel.innerHTML='<option value="">Loading...</option>';
    fetch('../php/get_rooms.php')
        .then(function(r){ return r.json(); })
        .then(function(d){
            sel.innerHTML='<option value="">-- Select a Room --</option>';
            if(d.rooms){
                d.rooms.filter(function(r){ return r.status==='Available'; }).forEach(function(r){
                    var o=document.createElement('option');
                    o.value=r.id;
                    o.textContent='Room '+r.room_number+' - '+r.room_type+' (Rs.'+parseFloat(r.price_month).toLocaleString()+'/mo)';
                    sel.appendChild(o);
                });
            }
            if(sel.options.length===1) sel.innerHTML='<option value="">No rooms available</option>';
        })
        .catch(function(){ sel.innerHTML='<option value="">Error loading rooms</option>'; });
}

/* ================================================================
   FORM SUBMISSIONS
================================================================ */
document.addEventListener('DOMContentLoaded', function(){

    /* Load data on page load */
    loadDashboardData();

    /* ---- Complaint form ---- */
    var cpForm=qid('complaintForm');
    if(cpForm){
        cpForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('complaintMsg');
            var btn=qid('complaintSubmitBtn');
            btnLoad(btn,'Submitting...');
            fetch('../php/submit_complaint.php',{method:'POST',body:new FormData(this)})
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('complaintMsg',d.message,d.success?'success':'error');
                    if(d.success){ cpForm.reset(); loadDashboardData(); }
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('complaintMsg','Network error.','error');
                    btnReset(btn);
                });
        });
    }

    /* ---- Booking form ---- */
    var bkForm=qid('bookingForm');
    if(bkForm){
        bkForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('bookingMsg');
            var btn=qid('bookingSubmitBtn');
            btnLoad(btn,'Submitting...');
            fetch('../php/submit_booking.php',{method:'POST',body:new FormData(this)})
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('bookingMsg',d.message,d.success?'success':'error');
                    if(d.success){ bkForm.reset(); loadDashboardData(); }
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('bookingMsg','Network error.','error');
                    btnReset(btn);
                });
        });
    }

    /* Mobile hamburger */
    var hamburger=document.querySelector('.hamburger');
    var navMenu=document.querySelector('.nav-menu');
    if(hamburger && navMenu){
        hamburger.addEventListener('click', function(){
            navMenu.classList.toggle('active');
        });
    }
});