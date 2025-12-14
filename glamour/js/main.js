// Main JavaScript for Glamour Salon Project
// Handles form validation, dynamic content, admin interactions, and UI effects

// ----------------------------
// NAVIGATION TOGGLE (Mobile)
// ----------------------------
const menuBtn = document.querySelector('#menu-btn');
const navMenu = document.querySelector('.nav-menu');

if (menuBtn) {
  menuBtn.addEventListener('click', () => {
    navMenu.classList.toggle('active');
  });
}

// ----------------------------
// APPOINTMENT BOOKING FORM VALIDATION
// ----------------------------
const bookingForm = document.querySelector('#bookingForm');

if (bookingForm) {
  bookingForm.addEventListener('submit', function (e) {
    const name = document.querySelector('#name').value.trim();
    const phone = document.querySelector('#phone').value.trim();
    const date = document.querySelector('#date').value;
    const service = document.querySelector('#service').value;

    let errors = [];

    if (name.length < 3) errors.push('Name must be at least 3 characters');
    if (!/^[0-9]{10}$/.test(phone)) errors.push('Enter a valid 10-digit phone number');
    if (!date) errors.push('Please select a date');
    if (!service) errors.push('Please select a service');

    if (errors.length > 0) {
      alert(errors.join('\n'));
      e.preventDefault();
    }
  });
}

// ----------------------------
// ADMIN LOGIN VALIDATION
// ----------------------------
const adminLoginForm = document.querySelector('#adminLoginForm');

if (adminLoginForm) {
  adminLoginForm.addEventListener('submit', function (e) {
    const user = document.querySelector('#adminUser').value.trim();
    const pass = document.querySelector('#adminPass').value.trim();

    if (user === '' || pass === '') {
      alert('Both fields are required');
      e.preventDefault();
    }
  });
}

// ----------------------------
// ADMIN DASHBOARD – DELETE BOOKING
// ----------------------------
const deleteButtons = document.querySelectorAll('.delete-booking');

deleteButtons.forEach(btn => {
  btn.addEventListener('click', function () {
    const confirmDelete = confirm('Are you sure you want to delete this booking?');
    if (!confirmDelete) {
      event.preventDefault();
    }
  });
});

// ----------------------------
// SMOOTH SCROLLING EFFECT
// ----------------------------
const smoothLinks = document.querySelectorAll('a[href^="#"]');

smoothLinks.forEach(link => {
  link.addEventListener('click', function (e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});

// ----------------------------
// POPUP SUCCESS MESSAGE AFTER BOOKING
// ----------------------------
const popup = document.querySelector('#successPopup');

if (popup) {
  setTimeout(() => {
    popup.classList.add('show');
  }, 400);

  document.querySelector('#closePopup').addEventListener('click', () => {
    popup.classList.remove('show');
  });
}

// ----------------------------
// SERVICE FILTER (Optional UI Enhancement)
// ----------------------------
const filterBtns = document.querySelectorAll('.filter-btn');
const serviceCards = document.querySelectorAll('.service-card');

filterBtns.forEach(btn => {
  btn.addEventListener('click', function () {
    const filter = this.getAttribute('data-filter');

    filterBtns.forEach(b => b.classList.remove('active'));
    this.classList.add('active');

    serviceCards.forEach(card => {
      if (filter === 'all' || card.classList.contains(filter)) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });
  });
});
