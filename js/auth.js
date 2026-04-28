/* ================================================================
   AUTH.JS  -  Handles modals, login, register, complaint, booking
   All fetch paths are relative to index.html root
================================================================ */

var studentLoggedIn = false;

/* ---- Utilities ---- */
function qid(id){ return document.getElementById(id); }

function showMsg(id, msg, type){
    var el = qid(id);
    if(!el) return;
    el.textContent = msg;
    el.className   = 'form-msg ' + type;
    el.style.display = 'block';
}
function hideMsg(id){
    var el = qid(id);
    if(el) el.style.display = 'none';
}

function openModal(id){
    var m = qid(id);
    if(m){ m.style.display = 'flex'; document.body.style.overflow = 'hidden'; }
}
function closeModal(id){
    var m = qid(id);
    if(m){ m.style.display = 'none'; document.body.style.overflow = ''; }
}

function btnLoad(btn, txt){
    btn.disabled = true;
    btn._orig    = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + txt;
}
function btnReset(btn){
    btn.disabled  = false;
    btn.innerHTML = btn._orig || btn.innerHTML;
}

/* ---- Session check via PHP ---- */
function checkSession(cb){
    fetch('php/check_session.php')
        .then(function(r){ return r.json(); })
        .then(function(d){
            studentLoggedIn = (d.logged_in === true);
            cb();
        })
        .catch(function(){
            studentLoggedIn = false;
            cb();
        });
}

/* ---- Init page based on session ---- */
function initPage(){
    var navBtn = qid('navStudentLoginBtn');
    if(navBtn){
        if(studentLoggedIn){
            navBtn.innerHTML = '<i class="fas fa-tachometer-alt"></i> Dashboard';
            navBtn.href = 'student/dashboard.php';
        } else {
            navBtn.href = '#';
            navBtn.addEventListener('click', function(e){
                e.preventDefault();
                openModal('loginModal');
            });
        }
    }

    /* Booking section */
    var bForm   = qid('bookingForm');
    var bNotice = qid('bookingLoginNotice');
    if(studentLoggedIn){
        if(bForm)   { bForm.style.display   = 'block'; loadRooms(); }
        if(bNotice)   bNotice.style.display  = 'none';
    } else {
        if(bForm)   bForm.style.display   = 'none';
        if(bNotice) bNotice.style.display = 'block';
    }

    /* Set min check-in date */
    var ci = qid('checkIn');
    if(ci) ci.min = new Date().toISOString().split('T')[0];
}

/* ---- Load available rooms ---- */
function loadRooms(){
    var sel = qid('roomSelect');
    if(!sel) return;
    sel.innerHTML = '<option value="">Loading...</option>';
    fetch('php/get_rooms.php')
        .then(function(r){ return r.json(); })
        .then(function(d){
            sel.innerHTML = '<option value="">-- Select a Room --</option>';
            if(d.rooms){
                d.rooms.filter(function(r){ return r.status === 'Available'; })
                    .forEach(function(r){
                        var o = document.createElement('option');
                        o.value = r.id;
                        o.textContent = 'Room ' + r.room_number + ' - ' + r.room_type
                                      + ' (Rs.' + parseFloat(r.price_month).toLocaleString() + '/mo)';
                        sel.appendChild(o);
                    });
            }
            if(sel.options.length === 1){
                sel.innerHTML = '<option value="">No rooms available</option>';
            }
        })
        .catch(function(){
            sel.innerHTML = '<option value="">Error loading rooms</option>';
        });
}

/* ---- Complaint modal ---- */
function openComplaintModal(){
    openModal('complaintModal');
    var notice = qid('complaintGuestNotice');
    var form   = qid('complaintForm');
    if(studentLoggedIn){
        if(notice) notice.style.display = 'none';
        if(form)   form.style.display   = 'block';
    } else {
        if(notice) notice.style.display = 'block';
        if(form)   form.style.display   = 'none';
    }
}

/* ================================================================
   MAIN INIT
================================================================ */
document.addEventListener('DOMContentLoaded', function(){

    /* Check session first, then wire up UI */
    checkSession(initPage);

    /* ---- Modal overlay click to close ---- */
    ['loginModal','registerModal','complaintModal'].forEach(function(id){
        var el = qid(id);
        if(el){
            el.addEventListener('click', function(e){
                if(e.target === el) closeModal(id);
            });
        }
    });

    /* ---- Close buttons ---- */
    var closes = {
        'closeLoginModal':     'loginModal',
        'closeRegisterModal':  'registerModal',
        'closeComplaintModal': 'complaintModal'
    };
    Object.keys(closes).forEach(function(btnId){
        var btn = qid(btnId);
        if(btn){
            btn.addEventListener('click', function(){
                closeModal(closes[btnId]);
            });
        }
    });

    /* ---- Switch between login/register ---- */
    var s2r = qid('switchToRegister');
    if(s2r) s2r.addEventListener('click', function(e){
        e.preventDefault(); closeModal('loginModal'); openModal('registerModal');
    });
    var s2l = qid('switchToLogin');
    if(s2l) s2l.addEventListener('click', function(e){
        e.preventDefault(); closeModal('registerModal'); openModal('loginModal');
    });

    /* ---- Hero register button ---- */
    var hrb = qid('heroRegisterBtn');
    if(hrb) hrb.addEventListener('click', function(e){
        e.preventDefault(); openModal('registerModal');
    });

    /* ---- Nav complaint button ---- */
    var ncb = qid('navComplaintBtn');
    if(ncb) ncb.addEventListener('click', function(e){
        e.preventDefault(); openComplaintModal();
    });

    /* ---- Complaint modal login link ---- */
    var cll = qid('complaintLoginLink');
    if(cll) cll.addEventListener('click', function(e){
        e.preventDefault(); closeModal('complaintModal'); openModal('loginModal');
    });

    /* ---- Booking notice links ---- */
    var bll = qid('bookingLoginLink');
    if(bll) bll.addEventListener('click', function(e){
        e.preventDefault(); openModal('loginModal');
    });
    var brl = qid('bookingRegisterLink');
    if(brl) brl.addEventListener('click', function(e){
        e.preventDefault(); openModal('registerModal');
    });

    /* ==== LOGIN FORM ==== */
    var loginForm = qid('loginForm');
    if(loginForm){
        loginForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('loginMsg');
            var btn = qid('loginSubmitBtn');
            btnLoad(btn, 'Logging in...');

            fetch('php/student_login.php', { method:'POST', body: new FormData(this) })
                .then(function(r){ return r.json(); })
                .then(function(d){
                    if(d.success){
                        showMsg('loginMsg', d.message, 'success');
                        setTimeout(function(){
                            window.location.href = 'student/dashboard.php';
                        }, 800);
                    } else {
                        showMsg('loginMsg', d.message, 'error');
                        btnReset(btn);
                    }
                })
                .catch(function(){
                    showMsg('loginMsg', 'Network error. Is the server running?', 'error');
                    btnReset(btn);
                });
        });
    }

    /* ==== REGISTER FORM ==== */
    var registerForm = qid('registerForm');
    if(registerForm){
        registerForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('registerMsg');
            var btn = qid('registerSubmitBtn');
            btnLoad(btn, 'Registering...');

            fetch('php/student_register.php', { method:'POST', body: new FormData(this) })
                .then(function(r){ return r.json(); })
                .then(function(d){
                    if(d.success){
                        showMsg('registerMsg', d.message + ' Switching to login...', 'success');
                        registerForm.reset();
                        setTimeout(function(){
                            hideMsg('registerMsg');
                            closeModal('registerModal');
                            openModal('loginModal');
                        }, 2000);
                    } else {
                        showMsg('registerMsg', d.message, 'error');
                    }
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('registerMsg', 'Network error. Is the server running?', 'error');
                    btnReset(btn);
                });
        });
    }

    /* ==== COMPLAINT FORM ==== */
    var complaintForm = qid('complaintForm');
    if(complaintForm){
        complaintForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('complaintMsg');
            var btn = qid('complaintSubmitBtn');
            btnLoad(btn, 'Submitting...');

            fetch('php/submit_complaint.php', { method:'POST', body: new FormData(this) })
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('complaintMsg', d.message, d.success ? 'success' : 'error');
                    if(d.success) complaintForm.reset();
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('complaintMsg', 'Network error.', 'error');
                    btnReset(btn);
                });
        });
    }

    /* ==== BOOKING FORM ==== */
    var bookingForm = qid('bookingForm');
    if(bookingForm){
        bookingForm.addEventListener('submit', function(e){
            e.preventDefault();
            hideMsg('bookingFormMsg');
            var btn = qid('bookingSubmitBtn');
            btnLoad(btn, 'Submitting...');

            fetch('php/submit_booking.php', { method:'POST', body: new FormData(this) })
                .then(function(r){ return r.json(); })
                .then(function(d){
                    showMsg('bookingFormMsg', d.message, d.success ? 'success' : 'error');
                    if(d.success) bookingForm.reset();
                    btnReset(btn);
                })
                .catch(function(){
                    showMsg('bookingFormMsg', 'Network error.', 'error');
                    btnReset(btn);
                });
        });
    }

}); // end DOMContentLoaded