// ===================================
// MAIN JAVASCRIPT - VILLAGE WEBSITE
// ===================================

document.addEventListener('DOMContentLoaded', function() {
  // Initialize all functions
  initMobileMenu();
  initFormValidation();
  initScrollAnimations();
});

// ===== MOBILE MENU TOGGLE =====
function initMobileMenu() {
  const menuBtn = document.getElementById('mobile-menu-btn');
  const navMenu = document.querySelector('nav ul');
  
  if (menuBtn) {
    menuBtn.addEventListener('click', function() {
      navMenu.classList.toggle('active');
      menuBtn.classList.toggle('active');
    });
  }

  // Close menu when link is clicked
  const navLinks = document.querySelectorAll('nav a');
  navLinks.forEach(link => {
    link.addEventListener('click', function() {
      navMenu.classList.remove('active');
      menuBtn.classList.remove('active');
    });
  });
}

// ===== FORM VALIDATION =====
function initFormValidation() {
  const forms = document.querySelectorAll('form');
  
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      if (!validateForm(this)) {
        e.preventDefault();
      }
    });
  });
}

function validateForm(form) {
  let isValid = true;
  const inputs = form.querySelectorAll('input[required], textarea[required];
  
  inputs.forEach(input => {
    if (input.value.trim() === '') {
      input.classList.add('error');
      isValid = false;
    } else {
      input.classList.remove('error');
    }
    
    // Email validation
    if (input.type === 'email') {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(input.value)) {
        input.classList.add('error');
        isValid = false;
      }
    }
  });
  
  return isValid;
}

// ===== SCROLL ANIMATIONS =====
function initScrollAnimations() {
  const elements = document.querySelectorAll('.card, .section-title');
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('fade-in');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1
  });
  
  elements.forEach(el => observer.observe(el));
}

// ===== CONTACT FORM SUBMISSION =====
function submitContactForm(e) {
  e.preventDefault();
  
  const form = e.target;
  const formData = new FormData(form);
  
  fetch('api/submit-contact.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Pesan Anda telah dikirim. Terima kasih!');
      form.reset();
    } else {
      alert('Terjadi kesalahan. Silakan coba lagi.');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Terjadi kesalahan jaringan.');
  });
}

// ===== UTILITY FUNCTIONS =====
function formatDate(date) {
  const options = { year: 'numeric', month: 'long', day: 'numeric' };
  return new Date(date).toLocaleDateString('id-ID', options);
}

function truncateText(text, length) {
  if (text.length > length) {
    return text.substring(0, length) + '...';
  }
  return text;
}