/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
import Splide from '@splidejs/splide';
import '@splidejs/splide/css';
import Alpine from "alpinejs";
import.meta.glob(["../meta/**", "../media/**"]);
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
    var elms = document.getElementsByClassName('splide');

    for (var i = 0; i < elms.length; i++) {
        new Splide(elms[i], {
            type: 'loop',
            autoplay: true,
            interval: 3000,
        }).mount();
    }
});
