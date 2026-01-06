import Alpine from 'alpinejs';
import AOS from 'aos';
import Swal from 'sweetalert2';
import 'flowbite';
import 'aos/dist/aos.css';

window.Alpine = Alpine;
window.Swal = Swal;

Alpine.start();
AOS.init({
    duration: 800,
    once: true
});