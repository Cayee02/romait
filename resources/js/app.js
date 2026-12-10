import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';

window.Swal = Swal;

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
    didOpen: (el) => {
        el.addEventListener('mouseenter', Swal.stopTimer);
        el.addEventListener('mouseleave', Swal.resumeTimer);
    },
});

window.notify = (type, message) => {
    toast.fire({ icon: type, title: message });
};

document.addEventListener('livewire:init', () => {
    Livewire.on('notify', ({ type, message }) => {
        window.notify(type, message);
    });

    Livewire.directive('confirm', ({ el, directive, cleanup }) => {
        const content = directive.expression;
        const isDanger = directive.modifiers.includes('danger')
            || /eliminar|desactivar/i.test(content);

        const onClick = (e) => {
            if (el.__swalBypass) {
                el.__swalBypass = false;
                return;
            }

            e.preventDefault();
            e.stopImmediatePropagation();

            Swal.fire({
                title: '¿Confirmás esta acción?',
                text: content,
                icon: isDanger ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: isDanger ? '#dc3545' : '#2f5fa8',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                focusCancel: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    el.__swalBypass = true;
                    el.click();
                }
            });
        };

        el.addEventListener('click', onClick, { capture: true });

        cleanup(() => el.removeEventListener('click', onClick, { capture: true }));
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const banner = document.getElementById('server-flash');

    if (banner) {
        const type = banner.dataset.type;
        const message = banner.dataset.message;

        if (message) {
            window.notify(type === 'error' ? 'error' : 'success', message);
        }
    }
});
