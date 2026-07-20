document.addEventListener("DOMContentLoaded", () => {
  const montant = document.getElementById("withdraw-amount");
  const montantTotal = document.getElementById("wd-total-out");
  const validBtn = document.getElementById("valid-btn");
  const montantFrais = document.getElementById("wd-fee-out");

  montant.addEventListener("input", () => {
    calcWithdrawalFee(montant.value);
  });

  function formatMontant(nombre) {
    return Number(nombre).toLocaleString("en-US", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  }

  function isFraisValid(){
    let f = montantFrais.textContent;
    f = f.substring(3);
    f = f.replace(/,/g, "");
    return f !== "" || parseFloat(f) > 0;
  }

  async function retrait() {
    // Récupère le texte affiché : "Ar 251,000.00"
    let montant = montantTotal.textContent;

    montant = montant.substring(3);

    montant = montant.replace(/,/g, "");

    const response = await fetch("/client/retrait", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        montant: Number(montant),
      }),
    });

    const result = await response.json();

    if (!response.ok) {
      alert("Erreur", result.error ?? result.message);
      return;
    }

    alert("Succès", result.message);
    window.location.reload();
  }

  async function calcWithdrawalFee(montant) {
    montant = montant.replace(/\s/g, "");

    if (montant === "" || isNaN(montant)) {
      document.getElementById("wd-amt-out").textContent = "Ar 0";
      montantFrais.textContent = "Ar 0";
      montantTotal.textContent = "Ar 0";

      return;
    }

    const response = await fetch("/client/retrait/api-frais", {
      method: "POST",

      headers: {
        "Content-Type": "application/json",
      },

      body: JSON.stringify({
        montant: Number(montant),
      }),
    });

    const data = await response.json();

    if (!response.ok) {
      return;
    }

    const frais = Number(data.frais);
    const total = Number(montant) + frais;

    document.getElementById("wd-amt-out").textContent =
      "Ar " + formatMontant(montant);

    montantFrais.textContent =
      "Ar " + formatMontant(frais);

    montantTotal.textContent = "Ar " + formatMontant(total);
  }

  validBtn.addEventListener("click", ()=>{
    if(!isFraisValid()){
        alert("Veuillez entrez un nombre valide pour le retrait");
    }
    retrait();
  })
});
