/* ===== PASSWORD TOGGLE ===== */
function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}

// =============================
// FADE-IN ON SCROLL ANIMATION
// =============================
document.addEventListener('DOMContentLoaded', function() {
    const fadeEls = document.querySelectorAll('.fade-in');
    const onScroll = () => {
        fadeEls.forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight - 60) {
                el.classList.add('visible');
            }
        });
    };
    window.addEventListener('scroll', onScroll);
    onScroll();
});

// =============================
// FILTER PANEL MICRO-INTERACTION
// =============================
document.addEventListener('DOMContentLoaded', function() {
    const filterBtn = document.getElementById('filterBtn');
    const filterPanel = document.getElementById('filterPanel');
    if (filterBtn && filterPanel) {
        filterBtn.addEventListener('click', function() {
            filterPanel.classList.toggle('open');
        });
    }
});
/* ===== ROLE BASED FORM DISPLAY ===== */
function showRoleFields(role) {

    document.querySelectorAll('.role-fields').forEach(div => {
        div.style.display = 'none';
    });

    if (role) {
        const section = document.getElementById(role + "-fields");
        if (section) section.style.display = 'block';
    }
}

/* ===== SIMPLE FORM VALIDATION ===== */
function validateForm() {
    const required = document.querySelectorAll('[required]');
    for (let field of required) {
        if (!field.value.trim()) {
            alert("Please fill all required fields");
            field.focus();
            return false;
        }
    }
    return true;
}

/* ===== GOOGLE MAP PLACEHOLDER ===== */
function initMap() {
    console.log("Google Map Loaded (API Key Required)");
}

/* ===== IMAGE PREVIEW ===== */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function () {
            preview.src = reader.result;
            preview.style.display = "block";
        };
        reader.readAsDataURL(file);
    }
}

// =============================
// 3D TILT EFFECT FOR REGISTER FORM
// =============================
document.addEventListener('DOMContentLoaded', function() {
    const tilt = document.querySelector('.register-tilt-container');
    if (!tilt) return;
    tilt.addEventListener('mousemove', function(e) {
        const rect = tilt.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const cx = rect.width / 2;
        const cy = rect.height / 2;
        const dx = (x - cx) / cx;
        const dy = (y - cy) / cy;
        tilt.style.transform = `rotateY(${dx * 10}deg) rotateX(${-dy * 10}deg)`;
    });
    tilt.addEventListener('mouseleave', function() {
        tilt.style.transform = '';
    });
});
}
