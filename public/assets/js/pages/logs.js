function confirmClearAll() {
    const trans = window.logTrans || {
        title: 'Are you sure?',
        text: 'This cannot be undone.',
        confirm: 'Yes, delete it',
        cancel: 'Cancel'
    };
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    Swal.fire({
        title: trans.title,
        text: trans.text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: trans.confirm,
        cancelButtonText: trans.cancel,
        background: isDark ? '#1f2937' : '#fff',
        color: isDark ? '#fff' : '#000'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('clearAllLogsForm').submit();
        }
    });
}