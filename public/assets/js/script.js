document.addEventListener("DOMContentLoaded", () => {

  const selProduit = document.getElementById("sel-produit");
  const inpQuantite = document.getElementById("inp-quantite");
  const tbodyArticles = document.getElementById("tbody-articles");
  const totalCell = document.getElementById("total-cell");
  const ticketAmount = document.getElementById("ticket-amount");

  const btnAjouter = document.getElementById("btn-ajouter");
  const btnAnnuler = document.getElementById("btn-annuler");
  const btnCloturer = document.getElementById("btn-cloturer");
  const btnLogout = document.getElementById("btn-logout");
  const alertCloture = document.getElementById("alert-cloture");

  function recalcTotal() {
    const panier = localStorage.getItem("monPanier")? JSON.parse(localStorage.getItem("monPanier")): [];
    let total = 0;

    panier.forEach((item) => {
      total += item.prix * item.quantite;
    });

    const fmt = total.toLocaleString("fr-FR").replace(/,/g, ".");
    totalCell.textContent = fmt;
    ticketAmount.textContent = fmt + " Ar";
  }

  function chargerArticlesHtml() {
    tbodyArticles.innerHTML = "";
    const panier = localStorage.getItem("monPanier")
      ? JSON.parse(localStorage.getItem("monPanier"))
      : [];

    panier.forEach((item) => {
      const mont = item.prix * item.quantite;
      const tr = document.createElement("tr");

      tr.innerHTML =
        "<td>" +
        item.designation +
        "</td>" +
        '<td class="num">' +
        item.prix.toLocaleString("fr-FR") +
        "</td>" +
        '<td class="num">' +
        item.quantite +
        "</td>" +
        '<td class="num">' +
        mont.toLocaleString("fr-FR") +
        "</td>" +
        '<td><button class="btn btn-supprimer" data-id="' +
        item.id_produit +
        '" style="padding:0;border:none;color:#C9342A;height:auto" title="Supprimer cet article"><i class="ti ti-trash" style="font-size:16px"></i></button></td>';

      tbodyArticles.appendChild(tr);
    });

    document.querySelectorAll(".btn-supprimer").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        const idProduit = btn.getAttribute("data-id");
        removeRow(idProduit);
      });
    });

    recalcTotal();
  }

  function addArticle() {
    if (!selProduit.value) {
      selProduit.focus();
      return;
    }

    const idProduit = selProduit.value;
    const qty = parseInt(inpQuantite.value) || 1;

    const optSelected = selProduit.options[selProduit.selectedIndex];
    const nom = optSelected.text.replace(/\s*\(.*\)/, "");
    const prix = parseInt(optSelected.getAttribute("data-prix")) || 0;

    let panier = localStorage.getItem("monPanier")
      ? JSON.parse(localStorage.getItem("monPanier"))
      : [];
    let produitExistant = panier.find((item) => item.id_produit === idProduit);

    if (produitExistant) {
      produitExistant.quantite += qty;
    } else {
      panier.push({
        id_produit: idProduit,
        designation: nom,
        prix: prix,
        quantite: qty,
      });
    }

    localStorage.setItem("monPanier", JSON.stringify(panier));

    chargerArticlesHtml();
    resetForm();
  }

  function removeRow(idProduit) {
    let panier = localStorage.getItem("monPanier")
      ? JSON.parse(localStorage.getItem("monPanier"))
      : [];
    panier = panier.filter((item) => item.id_produit !== String(idProduit));
    localStorage.setItem("monPanier", JSON.stringify(panier));

    chargerArticlesHtml();
  }

  function resetForm() {
    selProduit.value = "";
    inpQuantite.value = "1";
  }

  function cloturerAchat() {
    const panier = localStorage.getItem("monPanier")
      ? JSON.parse(localStorage.getItem("monPanier"))
      : [];

    if (panier.length === 0) {
      alert("Le panier est vide. Impossible de clôturer l'achat.");
      return;
    }

    const donnéesAchat = panier.map((item) => ({
      id_produit: item.id_produit,
      quantite: item.quantite,
    }));

    fetch("/achat/cloture", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-Requested-With": "XMLHttpRequest", 
      },
      body: JSON.stringify(donnéesAchat), 
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error("Erreur lors de l'enregistrement de l'achat.");
        }
        return response.json();
      })
      .then((data) => {
        localStorage.removeItem("monPanier");
        chargerArticlesHtml();

        alertCloture.style.display = "flex";
        setTimeout(function () {
          alertCloture.style.display = "none";
        }, 4000);
      })
      .catch((error) => {
        console.error("Erreur:", error);
        alert(
          "Une erreur est survenue lors de la communication avec le serveur.",
        );
      });
  }

  btnAjouter.addEventListener("click", addArticle);
  btnAnnuler.addEventListener("click", resetForm);
  btnCloturer.addEventListener("click", cloturerAchat);

  chargerArticlesHtml();
});
