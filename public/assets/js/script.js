'use strict'; // Mengaktifkan mode ketat untuk menangkap kesalahan umum



/**
 * add event on element
 */

// Fungsi untuk menambahkan event listener ke satu atau beberapa elemen
const addEventOnElem = function (elem, type, callback) {
  if (elem.length > 1) { // Jika elem adalah array atau NodeList
    for (let i = 0; i < elem.length; i++) { // Loop melalui setiap elemen
      elem[i].addEventListener(type, callback); // Tambahkan event listener ke setiap elemen
    }
  } else {
    elem.addEventListener(type, callback); // Jika hanya satu elemen, langsung tambahkan event listener
  }
}



/**
 * navbar toggle
 */

const navbar = document.querySelector("[data-navbar]"); // Ambil elemen navbar dengan atribut data-navbar
const navTogglers = document.querySelectorAll("[data-nav-toggler]"); // Ambil semua elemen yang berfungsi sebagai toggle navbar
const navLinks = document.querySelectorAll("[data-nav-link]"); // Ambil semua link dalam navbar

const toggleNavbar = function () { navbar.classList.toggle("active"); } // Fungsi untuk toggle class 'active' pada navbar

addEventOnElem(navTogglers, "click", toggleNavbar); // Tambahkan event toggle ke semua tombol navbar

const closeNavbar = function () { navbar.classList.remove("active"); } // Fungsi untuk menutup navbar (hapus class 'active')

addEventOnElem(navLinks, "click", closeNavbar); // Tambahkan event untuk menutup navbar ketika link diklik



/**
 * header & back top btn active
 */

const header = document.querySelector("[data-header]"); // Ambil elemen header dengan atribut data-header
const backTopBtn = document.querySelector("[data-back-top-btn]"); // Ambil tombol back-to-top dengan atribut data-back-top-btn

// Tambahkan event scroll pada window
window.addEventListener("scroll", function () {
  if (window.scrollY >= 100) { // Jika scroll vertical lebih dari atau sama dengan 100px
    header.classList.add("active"); // Tambahkan class 'active' ke header
    backTopBtn.classList.add("active"); // Tambahkan class 'active' ke tombol back-to-top
  } else {
    header.classList.remove("active"); // Hapus class 'active' dari header
    backTopBtn.classList.remove("active"); // Hapus class 'active' dari tombol back-to-top
  }
});
