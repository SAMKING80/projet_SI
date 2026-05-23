document.addEventListener('DOMContentLoaded', function() {
    
    const checkAll = document.getElementById('selectAll');
    const batchForm = document.getElementById('batchForm');
    const tbody = document.querySelector('tbody');

    // 1. Gestion intelligente de la sélection globale (Uniquement le filtrage visible)
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            const visibleCheckboxes = document.querySelectorAll('tbody tr:not([style*="display: none"]) .doc-checkbox');
            visibleCheckboxes.forEach(checkbox => {
                checkbox.checked = checkAll.checked;
                checkbox.dispatchEvent(new Event('change'));
            });
        });
    }

    // 2. Coloration dynamique des lignes cochées
    if (tbody) {
        tbody.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('doc-checkbox')) {
                const checkbox = e.target;
                const row = checkbox.closest('tr');
                if (checkbox.checked) {
                    row.classList.add('table-row-selected');
                } else {
                    row.classList.remove('table-row-selected');
                    if (checkAll) checkAll.checked = false;
                }
            }
        });
    }

    // 3. Sécurité avant soumission du formulaire de versement
    if (batchForm) {
        batchForm.addEventListener('submit', function(e) {
            const checkedCount = document.querySelectorAll('tbody .doc-checkbox:checked').length;
            
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Veuillez sélectionner au moins un document pour générer un bordereau.');
                return;
            }

            const listeAttenteDestruction = document.querySelectorAll('tbody .doc-checkbox:checked');
            let contientDestruction = false;

            listeAttenteDestruction.forEach(cb => {
                if(cb.dataset.status === 'A_Destruire') {
                    contientDestruction = true;
                }
            });

            if(contientDestruction) {
                if(!confirm('Attention : Votre sélection contient des documents marqués "À Détruire". Voulez-vous vraiment les inclure dans ce bordereau de transfert ?')) {
                    e.preventDefault();
                }
            }
        });
    }

    // ========================================================
    // 4. SYSTÈME DE FILTRES EN TEMPS RÉEL DU DASHBOARD
    // ========================================================
    const searchDoc = document.getElementById('searchDocument');
    const filterStatus = document.getElementById('filterStatus');
    const docRows = document.querySelectorAll('tbody tr.document-row');

    function filtrerDocuments() {
        if (docRows.length === 0) return; // Sécurité si on n'est pas sur le dashboard

        const query = searchDoc ? searchDoc.value.toLowerCase().trim() : '';
        const status = filterStatus ? filterStatus.value : 'TOUT';

        if (checkAll) checkAll.checked = false;

        docRows.forEach(row => {
            const titleElement = row.querySelector('.doc-title');
            const title = titleElement ? titleElement.textContent.toLowerCase() : '';
            const rowStatus = row.dataset.status || ''; 

            const matchQuery = title.includes(query);
            const matchStatus = (status === 'TOUT' || rowStatus === status);

            if (matchQuery && matchStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
                
                const cb = row.querySelector('.doc-checkbox');
                if (cb && cb.checked) {
                    cb.checked = false;
                    row.classList.remove('table-row-selected');
                }
            }
        });
    }

    if (searchDoc) searchDoc.addEventListener('input', filtrerDocuments);
    if (filterStatus) filterStatus.addEventListener('change', filtrerDocuments);


    // ========================================================
    // 5. FILTRAGE DE LA LISTE DES BORDEREAUX PAR DATE
    // ========================================================
    const filterBordereauDate = document.getElementById('filterBordereauDate');
    const clearDateFilter = document.getElementById('clearDateFilter');
    const borderRows = document.querySelectorAll('tbody tr.bordereau-row');

    if (filterBordereauDate) {
        filterBordereauDate.addEventListener('change', function() {
            const selectedDate = this.value; // Format natif : "YYYY-MM-DD"

            borderRows.forEach(row => {
                const rowDate = row.dataset.date || '';

                // Si aucune date sélectionnée ou si la date de la ligne correspond exactement
                if (selectedDate === '' || rowDate === selectedDate) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Gestion du bouton Réinitialiser (Efface le filtre date)
    if (clearDateFilter && filterBordereauDate) {
        clearDateFilter.addEventListener('click', function() {
            filterBordereauDate.value = '';
            // Déclenche manuellement l'événement change pour actualiser l'affichage
            filterBordereauDate.dispatchEvent(new Event('change'));
        });
    }
});
