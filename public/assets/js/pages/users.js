$(document).ready(function() {
    let searchTimer;
    const searchInput = $('input[name="search_query"]');
    const searchColumn = $('select[name="search_column"]');
    const tableBody = $('.table tbody');
    const paginationContainer = $('.pagination-container');
    function performSearch() {
        const query = searchInput.val();
        const column = searchColumn.val();
        tableBody.html('<tr><td colspan="6" class="text-center">در حال جستجو...</td></tr>');
        paginationContainer.html('');
        $.ajax({
            url: '/admin/users/search',
            type: 'GET',
            data: {
                search_query: query,
                search_column: column,
                perPage: $('select[name="perPage"]').val()
            },
            dataType: 'json',
            success: function(response) {
                tableBody.html(response.table);
                paginationContainer.html(response.pagination);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error:", textStatus, errorThrown);
                tableBody.html('<tr><td colspan="6" class="text-center">خطایی در پردازش پاسخ رخ داد.</td></tr>');
            }
        });
    }
    searchInput.on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(performSearch, 500);
    });
    searchColumn.on('change', performSearch);
});