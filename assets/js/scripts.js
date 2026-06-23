document.addEventListener("DOMContentLoaded", function() {
    
    // 1. RECHERCHE EN TEMPS RÉEL DANS LE TABLEAU DES COURRIERS
    const searchInput = document.getElementById("searchCourrier");
    const tableRows = document.querySelectorAll(".table tbody tr");

    if (searchInput) {
        searchInput.addEventListener("keyup", function(e) {
            const text = e.target.value.toLowerCase();
            
            tableRows.forEach(row => {
                // Cherche le texte dans toute la ligne (Expéditeur, Objet, Référence...)
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(text)) {
                    row.style.display = ""; // Reste visible
                } else {
                    row.style.display = "none"; // Cache la ligne
                }
            });
        });
    }

    // 2. CONFIRMATION DE SUPPRESSION
    // Ajoute la classe "btn-delete" sur tes boutons de suppression dans ton HTML
    const deleteButtons = document.querySelectorAll(".btn-delete");
    
    deleteButtons.forEach(button => {
        button.addEventListener("click", function(e) {
            const confirmation = confirm("Êtes-vous sûr de vouloir supprimer définitivement ce courrier ?");
            if (!confirmation) {
                e.preventDefault(); // Annule l'action (le lien ou la soumission du formulaire)
            }
        });
    });

});