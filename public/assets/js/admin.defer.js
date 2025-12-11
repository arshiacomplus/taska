// File: public/assets/js/admin.js
$(document).ready(function() {
    const $menuToggle = $('.menu-toggle');
    const $sidebar = $('.sidebar');
    const $overlay = $('.sidebar-overlay');
    const themeToggleBtn = $('#theme-toggle-btn');
    const htmlTag = $('html');
    const currentTheme = localStorage.getItem('theme') || 'light';
    $menuToggle.on('click', function() {
        $sidebar.toggleClass('is-open');
        $overlay.toggleClass('is-active');
    });
    $overlay.on('click', function() {
        $sidebar.removeClass('is-open');
        $overlay.removeClass('is-active');
    });
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const formAction = form.attr('action');
        $('#confirmDeleteForm').attr('action', formAction);
        const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        deleteModal.show();
    });
    themeToggleBtn.on('click', function() {
        let currentTheme = htmlTag.attr('data-bs-theme') || 'light';
        let newTheme = currentTheme === 'light' ? 'dark' : 'light';
        htmlTag.attr('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    });
    $('body').on('submit', '.delete-form', function(e) {
        var form = $(this);

        if (form.data('confirmed')) {
            form.removeData('confirmed');
            return true;
        }

        e.preventDefault();

        Swal.fire({
            title: deleteDialog.title,
            text: deleteDialog.text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: deleteDialog.confirmButtonText,
            cancelButtonText: deleteDialog.cancelButtonText,
            theme: 'dark'
        }).then((result) => {
            if (result.isConfirmed) {
                form.data('confirmed', true);
                form.submit();
            }
        });
    });
});
