document.addEventListener('DOMContentLoaded', function () {

    const deleteButtons = document.querySelectorAll('.delete-btn');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const form = this.closest('form');

            Swal.fire({
                title: deleteDialog.title || 'آیا مطمئن هستید؟',
                text: deleteDialog.text || "این مورد برای همیشه حذف خواهد شد!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: deleteDialog.confirmButtonText || 'بله، حذف کن!',
                cancelButtonText: deleteDialog.cancelButtonText || 'انصراف',
                theme: 'dark'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});