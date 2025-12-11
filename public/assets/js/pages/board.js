document.addEventListener('DOMContentLoaded', function () {
    const boardLists = document.querySelector('.board-container');
    const toggleBtn = document.getElementById('toggleSidebar');
    const currentBoardId = boardLists ? boardLists.getAttribute('data-board-id') : null;
    const historyBtn = document.getElementById('showHistory');
    const trans = window.trans || {
        cancel: 'Cancel',
        save: 'Save',
        add: 'Add',
        delete: 'Delete',
        yes_delete: 'Yes, delete it',
        loading_history: 'Loading...',
        no_activity_logs: 'No logs.',
        activity_history: 'History',
        clear_history: 'Clear',
        history_warning: 'Will be deleted.',
        connection_failed: 'Failed',
        title_required: 'Title is required'
    };
    if(toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            document.body.classList.toggle('sidebar-closed');
            const icon = toggleBtn.querySelector('i');
            if(document.body.classList.contains('sidebar-closed')) {
                icon.className = 'bx bx-menu fs-4';
            } else {
                icon.className = 'bx bx-chevron-left fs-4';
            }
        });
    }
    if (!boardLists) return;
    const glassSwal = Swal.mixin({
        customClass: {
            popup: 'glass-effect',
            title: 'fs-5 fw-bold text-primary',
            confirmButton: 'btn btn-primary px-4 mx-2 shadow-sm',
            cancelButton: 'btn btn-light px-4 mx-2 shadow-sm',
            input: 'form-control my-2 shadow-none',
        },
        buttonsStyling: false
    });
    boardLists.addEventListener('click', function(e) {
        if (e.target.closest('.js-delete-list')) {
            e.preventDefault();
            const listWrapper = e.target.closest('.list-wrapper');
            const listId = listWrapper.getAttribute('data-id');
            const listName = listWrapper.querySelector('.list-header h3').innerText;
            glassSwal.fire({
                title: trans.del_list_title + ` "${listName}"`,
                text: trans.del_list_text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: trans.yes_delete,
                cancelButtonText: trans.cancel,
                confirmButtonClass: 'btn btn-danger px-4 mx-2'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/lists/delete/${listId}`, { method: 'POST' })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            listWrapper.style.transition = 'all 0.3s';
                            listWrapper.style.opacity = '0';
                            setTimeout(() => listWrapper.remove(), 300);
                            glassSwal.fire({icon: 'success', title: trans.delete, timer: 1000, showConfirmButton: false});
                        }
                    });
                }
            });
        }
        if (e.target.closest('.js-edit-list')) {
            e.preventDefault();
            const listWrapper = e.target.closest('.list-wrapper');
            const listId = listWrapper.getAttribute('data-id');
            const titleEl = listWrapper.querySelector('.list-header h3');
            glassSwal.fire({
                title: trans.edit_list_title,
                inputPlaceholder: trans.list_title_ph,
                input: 'text',
                inputValue: titleEl.innerText.trim(),
                showCancelButton: true,
                confirmButtonText: trans.save,
                cancelButtonText: trans.cancel
            }).then((res) => {
                if (res.isConfirmed && res.value) {
                    const newName = res.value;
                    fetch(`/admin/lists/update/${listId}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name: newName })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            titleEl.innerText = newName;
                            glassSwal.fire({icon: 'success', title: trans.save, timer: 800, showConfirmButton: false});
                        }
                    });
                }
            });
        }
        if (e.target.closest('.add-card-btn')) {
            e.preventDefault();
            const btn = e.target.closest('.add-card-btn');
            const listContent = btn.closest('.list-content');
            const listCards = listContent.querySelector('.list-cards');
            const listId = listCards.getAttribute('data-list-id');
            glassSwal.fire({
                title: trans.add_card,
                html: `
                <input id="swal-input-title" class="form-control mb-2" placeholder="${trans.card_title_ph}">
                <textarea id="swal-input-desc" class="form-control" rows="3" placeholder="${trans.card_desc_ph}"></textarea>
            `,
                showCancelButton: true,
                confirmButtonText: trans.add,
                cancelButtonText: trans.cancel,
                preConfirm: () => {
                    const title = document.getElementById('swal-input-title').value;
                    const desc = document.getElementById('swal-input-desc').value;
                    if (!title) Swal.showValidationMessage(trans.title_required);
                    return { title: title, description: desc };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const data = result.value;
                    fetch('/admin/cards/store', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ list_id: listId, title: data.title, description: data.description })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if(res.success) {
                            renderCard(listCards, res.id, data.title, data.description);
                        }
                    });
                }
            });
        }
        if (e.target.closest('.js-edit-card')) {
            e.stopPropagation();
            const cardEl = e.target.closest('.list-card');
            const cardId = cardEl.getAttribute('data-id');
            const currentTitle = cardEl.getAttribute('data-title');
            const currentDesc = cardEl.getAttribute('data-description') || '';
            glassSwal.fire({
                title: trans.edit_card,
                html: `
                    <div class="text-start"><label class="small text-muted">${trans.card_title}</label></div>
                    <input id="edit-title" class="form-control mb-2" value="${currentTitle}">
                    <div class="text-start"><label class="small text-muted">${trans.description}</label></div>
                    <textarea id="edit-desc" class="form-control" rows="4">${currentDesc}</textarea>
                `,
                showCancelButton: true,
                confirmButtonText: trans.save,
                cancelButtonText: trans.cancel,
                preConfirm: () => {
                    return {
                        title: document.getElementById('edit-title').value,
                        description: document.getElementById('edit-desc').value
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const newData = result.value;
                    fetch(`/admin/cards/update/${cardId}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(newData)
                    })
                    .then(res => res.json())
                    .then(res => {
                        if(res.success) {
                            cardEl.querySelector('.card-title').innerText = newData.title;
                            cardEl.setAttribute('data-title', newData.title);
                            cardEl.setAttribute('data-description', newData.description);
                            updateCardDescUI(cardEl, newData.description);
                            glassSwal.fire({icon: 'success', title: trans.save, timer: 800, showConfirmButton: false});
                        }
                    });
                }
            });
        }
        if (e.target.closest('.js-delete-card')) {
            e.stopPropagation();
            const cardEl = e.target.closest('.list-card');
            const cardId = cardEl.getAttribute('data-id');
            glassSwal.fire({
                title: trans.delete + '?',
                text: trans.yes_delete + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: trans.yes_delete,
                cancelButtonText: trans.cancel,
                confirmButtonClass: 'btn btn-danger'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/cards/delete/${cardId}`, { method: 'POST' })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            cardEl.style.transition = 'all 0.3s ease';
                            cardEl.style.transform = 'scale(0.9) translateX(-10px)';
                            cardEl.style.opacity = '0';
                            setTimeout(() => cardEl.remove(), 300);
                            glassSwal.fire({icon: 'success', title: trans.delete, timer: 1000, showConfirmButton: false});
                        } else {
                            glassSwal.fire(trans.error, '', 'error');
                        }
                    });
                }
            });
        }
    });
    const addListBtn = document.querySelector('.add-list-btn');
    if (addListBtn) {
        addListBtn.addEventListener('click', function () {
            glassSwal.fire({
                title: trans.add_list,
                input: 'text',
                inputPlaceholder: trans.list_title_ph,
                showCancelButton: true,
                confirmButtonText: trans.add,
                cancelButtonText: trans.cancel,
                inputValidator: (value) => {
                    if (!value) return trans.list_name_req;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/admin/lists/store', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ board_id: currentBoardId, name: result.value })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if(res.success) {
                            createListHTML(res.id, result.value);
                            boardLists.scrollTo({ left: -boardLists.scrollWidth, behavior: 'smooth' });
                            const noListMsg = document.getElementById('no-list-msg');
                            if(noListMsg) noListMsg.remove();
                        }
                    });
                }
            });
        });
    }
    function createListHTML(id, name) {
        const html = `
        <div class="list-wrapper" data-id="${id}">
            <div class="list-content glass-effect">
                <div class="list-header">
                    <h3>${name}</h3>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-link text-dark" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded fs-5'></i></button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item js-edit-list" href="#"><i class='bx bx-pencil me-2'></i>${trans.edit}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger js-delete-list" href="#"><i class='bx bx-trash me-2'></i>${trans.delete}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="list-cards" id="list-${id}" data-list-id="${id}"></div>
                <div class="list-footer">
                    <a href="#" class="add-card-btn"><i class='bx bx-plus'></i> ${trans.add_card}</a>
                </div>
            </div>
        </div>`;
        document.querySelector('.add-list-wrapper').insertAdjacentHTML('beforebegin', html);
        initSortableForCards(document.getElementById(`list-${id}`));
    }
    function renderCard(container, id, title, desc) {
        const hasDesc = (desc && desc.trim().length > 0);
        const descHtml = hasDesc ?
            `<div class="card-meta-desc">
                <i class='bx bx-align-left'></i>
                <span>${desc}</span>
            </div>` : '';
        const html = `
            <div class="list-card" data-id="${id}" data-title="${title}" data-description="${desc || ''}">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="card-title">${title}</span>
                    <div class="card-actions">
                        <i class='bx bx-pencil card-action-btn js-edit-card' title="${trans.edit}"></i>
                        <i class='bx bx-trash card-action-btn text-danger js-delete-card' title="${trans.delete}"></i>
                    </div>
                </div>
                ${descHtml}
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        container.scrollTop = container.scrollHeight;
    }
    function updateCardDescUI(cardEl, desc) {
        const oldMeta = cardEl.querySelector('.card-meta-desc');
        if(oldMeta) oldMeta.remove();
        if (desc && desc.trim() !== "") {
            const metaDiv = document.createElement('div');
            metaDiv.className = 'card-meta-desc';
            metaDiv.innerHTML = `<i class='bx bx-align-left'></i><span>${desc}</span>`;
            cardEl.appendChild(metaDiv);
        }
    }
    new Sortable(boardLists, {
        animation: 150,
        handle: '.list-header',
        draggable: '.list-wrapper',
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onEnd: function (evt) {
            const lists = boardLists.querySelectorAll('.list-wrapper');
            const orderedIds = Array.from(lists).map(list => list.getAttribute('data-id'));
            fetch('/admin/lists/reorder', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order: orderedIds })
            }).then(res => res.json());
        }
    });
    document.querySelectorAll('.list-cards').forEach(list => initSortableForCards(list));
    function initSortableForCards(element) {
        if (!element) return;
        new Sortable(element, {
            group: 'shared-cards',
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            delay: 10,
            delayOnTouchOnly: true,
            onEnd: function (evt) {
                const newList = evt.to;
                const newListId = newList.getAttribute('data-list-id');
                const cardsInNewList = newList.querySelectorAll('.list-card');
                const orderedCardIds = Array.from(cardsInNewList).map(card => card.getAttribute('data-id'));
                fetch('/admin/cards/update-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        list_id: newListId,
                        cards: orderedCardIds
                    })
                }).then(res => res.json());
            }
        });
    }
    if (historyBtn) {
        historyBtn.addEventListener('click', function() {
            const boardId = document.querySelector('.board-container').getAttribute('data-board-id');
            glassSwal.fire({
                title: trans.loading_history,
                didOpen: () => { Swal.showLoading() }
            });
            fetch(`/admin/logs/board/${boardId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        let logsHtml = '<div class="log-list text-start">';
                        if (data.logs.length === 0) {
                            logsHtml += `<div class="text-center text-muted p-3">${trans.no_activity_logs}</div>`;
                        } else {
                            data.logs.forEach(log => {
                                logsHtml += `
                                    <div class="log-item">
                                        <div class="log-icon">
                                            <i class='bx ${log.icon}'></i>
                                        </div>
                                        <div class="log-content">
                                            <div class="log-user">${log.user}</div>
                                            <div class="log-text">${log.text}</div>
                                            <div class="log-time"><i class='bx bx-time-five'></i> ${log.time}</div>
                                        </div>
                                    </div>
                                `;
                            });
                        }
                        logsHtml += '</div>';
                        glassSwal.fire({
                            title: trans.activity_history,
                            html: logsHtml,
                            showCancelButton: true,
                            cancelButtonText: trans.cancel,
                            confirmButtonText: trans.clear_history,
                            confirmButtonClass: 'btn btn-outline-danger btn-sm',
                            showCloseButton: true,
                            width: '450px',
                            padding: '1em'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    title: trans.are_you_sure,
                                    text: trans.history_warning,
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: trans.yes_delete,
                                    cancelButtonText: trans.cancel
                                }).then((delRes) => {
                                    if (delRes.isConfirmed) {
                                        fetch(`/admin/logs/board/${boardId}/clear`, { method: 'POST' })
                                        .then(() => {
                                            glassSwal.fire(trans.success, '', 'success');
                                        });
                                    }
                                });
                            }
                        });
                    } else {
                        glassSwal.fire(trans.error, '', 'error');
                    }
                })
                .catch(err => {
                    glassSwal.fire(trans.error, trans.connection_failed, 'error');
                });
        });
    }
});
document.addEventListener('show.bs.dropdown', function (e) {
    const wrapper = e.target.closest('.list-wrapper');
    if (wrapper) wrapper.style.zIndex = "1000";
});
document.addEventListener('hidden.bs.dropdown', function (e) {
    const wrapper = e.target.closest('.list-wrapper');
    if (wrapper) wrapper.style.zIndex = "";
});