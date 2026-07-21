document.addEventListener("DOMContentLoaded", ()=>{
    
    const depot = document.getElementById("depot");
    const confimModal = document.getElementById("confirm");
    const cancelModal = document.getElementById("cancel");
    const cancelButton = document.getElementById("cancel-btn");
    const confirmDepot = document.getElementById("confirm-depot");
    const confirmButton = document.getElementById("confirm-btn");
    const solde = document.getElementById("solde");

    function openModal(id){
      const ov = document.getElementById('modal-overlay-'+id.replace('modal-',''));
      if(ov) ov.classList.add('open');
      confirmDepot.textContent = depot.value;
    }

    function closeModal(id){
      const ov = document.getElementById('modal-overlay-'+id.replace('modal-',''));
      if(ov) ov.classList.remove('open');
    }

    function checkValue(){
        return depot.value.trim() === "";
    }

    function formatMontant(nombre) {
        return Number(nombre).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    document.querySelectorAll('.modal-overlay').forEach(ov=>{
        ov.addEventListener('click', e=>{ if(e.target===ov) ov.classList.remove('open'); });
    });

    cancelModal.addEventListener("click", (e)=>{
        closeModal('modal-deposit-confirm');
        e.stopPropagation();
    });

    cancelButton.addEventListener("click", (e)=>{
        closeModal('modal-deposit-confirm');
        e.stopPropagation();
    })

    confimModal.addEventListener("click", (e)=>{
        if(checkValue()){
            alert("Veuillez entrer une valeur");
            return;
        }
        openModal('modal-deposit-confirm');
        e.stopPropagation();
    });
    confirmButton.addEventListener("click", async ()=>{
        const data =  {"montant": parseFloat(depot.value)};
        const response = await fetch("/client/depot", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        alert(result.message);
        if(result.success){
            solde.textContent = `Ar ${formatMontant(result.nouveauSolde)}`;
        }
    });
});
