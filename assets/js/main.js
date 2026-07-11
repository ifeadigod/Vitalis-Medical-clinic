/**
* Template Name: Clinic
* Template URL: https://bootstrapmade.com/clinic-bootstrap-template/
* Updated: Jul 23 2025 with Bootstrap v5.3.7
* Author: BootstrapMade.com
* License: https://bootstrapmade.com/license/
*/
console.log("NEW MAIN.JS LOADED");
(function() {
  "use strict";

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }
  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
  }

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function(e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /**
   * Preloader
   */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.remove();
    });
  }

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  scrollTop.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  window.addEventListener('load', aosInit);

  /**
   * Initiate glightbox
   */
  const glightbox = GLightbox({
    selector: '.glightbox'
  });

  /**
   * Initiate Pure Counter
   */
  new PureCounter();

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
      let config = JSON.parse(
        swiperElement.querySelector(".swiper-config").innerHTML.trim()
      );

      if (swiperElement.classList.contains("swiper-tab")) {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  window.addEventListener("load", initSwiper);

  /**
   * Frequently Asked Questions Toggle
   */
  document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle, .faq-item .faq-header').forEach((faqItem) => {
    faqItem.addEventListener('click', () => {
      faqItem.parentNode.classList.toggle('faq-active');
    });
  });

  // Appointment form
  // Appointment form
const appointmentForm = document.querySelector("#appointmentForm");

if (appointmentForm) {

  // const appointmentType = document.getElementById("appointmentType");
  const appointmentType = document.getElementById("appointmentType");
  console.log("appointmentType =", appointmentType);
  const virtualPlatform = document.getElementById("virtualPlatform");

  // Show/Hide meeting platform
  if (appointmentType && virtualPlatform) {
    appointmentType.addEventListener("change", function () {
      if (this.value === "Virtual") {
        virtualPlatform.style.display = "block";
      } else {
        virtualPlatform.style.display = "none";
      }
    });
  }

  appointmentForm.addEventListener("submit", function (e) {

    e.preventDefault();

    const fullNameEl = document.getElementById("fullName");
    const emailEl = document.getElementById("email");
    const phoneEl = document.getElementById("phone");
    const departmentEl = document.getElementById("department");
    const doctorEl = document.getElementById("doctor");
    const dateEl = document.getElementById("date");
    const notesEl = document.getElementById("notes");

    console.log({
      fullNameEl,
      emailEl,
      phoneEl,
      departmentEl,
      doctorEl,
      dateEl,
      notesEl
    });

    const fullName = fullNameEl.value.trim();
    const email = emailEl.value.trim();
    const phone = phoneEl.value.trim();
    const department = departmentEl.value;
    const doctor = doctorEl.value;
    const date = dateEl.value;
    const notes = notesEl.value.trim();

    // Required fields
    if (
      fullName === "" ||
      email === "" ||
      phone === "" ||
      department === "" ||
      doctor === "" ||
      date === ""
    ) {
      alert("Please fill in all required fields.");
      return;
    }

    // Email validation
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
      alert("Enter a valid email address.");
      return;
    }

    // Phone validation
    if (phone.length < 10) {
      alert("Enter a valid phone number.");
      return;
    }

    // Date validation
    const today = new Date();
    today.setHours(0,0,0,0);

    const selectedDate = new Date(date);

    if (selectedDate < today) {
      alert("Please choose a future appointment date.");
      return;
    }

    // Submit to PHP
    const formData = new FormData(this);

    fetch("forms/appointment.php", {
      method: "POST",
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      console.log("Response:", JSON.stringify(data));

      if (data.trim() === "OK") {

        alert("Appointment booked successfully! Please check your email.");

        this.reset();

        if (virtualPlatform) {
          virtualPlatform.style.display = "none";
        }

      } else {

        alert("Error:\n" + data);

      }

    })
    .catch(error => {

      console.error(error);

      alert("Something went wrong. Please try again.");

    });

  });

}

})();

