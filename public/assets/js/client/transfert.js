document.addEventListener("DOMContentLoaded", async () => {

    const numero = document.getElementById("transfer-phone");
    const montant = document.getElementById("transfer-amount");

    const montantOut = document.getElementById("tr-amt-out");
    const fraisOut = document.getElementById("tr-fee-out");
    const totalOut = document.getElementById("tr-total-out");

    const validBtn = document.getElementById("valid-btn");
    let prefixes = [];

    async function loadPrefixes() {
        try {
            const response = await fetch("/suffix/list");
            if (!response.ok) {
                return;
            }
            const data = await response.json();
            prefixes = Array.isArray(data.prefixes) ? data.prefixes : [];
        } catch (e) {
            prefixes = [];
        }
    }

    await loadPrefixes();

    function buildRegex() {
        if (prefixes.length === 0) {
            return /^0?31\s?\d{2}\s?\d{3}\s?\d{2}$/;
        }
        const variants = new Set();
        prefixes.forEach((prefix) => {
            const value = String(prefix).trim();
            if (!value) {
                return;
            }
            variants.add(value);
            if (value.startsWith("0")) {
                variants.add(value.replace(/^0/, ""));
            }
        });
        const escaped = Array.from(variants).map((p) => p.replace(/[.*+?^${}()|[\]\\]/g, "\\$&"));
        const pattern = escaped.join("|");
        return new RegExp(`^0?(?:${pattern})\\s?\\d{2}\\s?\\d{3}\\s?\\d{2}$`);
    }

    function isNumberValid(){
        return buildRegex().test(numero.value.trim());
    }

    function checkNumber(){
        if(numero.value.trim() == ""){
            alert("Veuillez entrez un numéro de télephone")
            return false;
        }
        if(!isNumberValid()){
            const sample = prefixes.length > 0 ? prefixes.join(" / ") : "31";
            alert(`Le numéro doit être de la forme ${sample} XX XXX XX`);
            return false;
        }
        return true;
    }

    montant.addEventListener("input", () => {
        calcTransferFee(montant.value);
    });

    function formatMontant(nombre) {
        return Number(nombre).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function fraisValide() {

        let frais = fraisOut.textContent;

        frais = frais.substring(3);
        frais = frais.replace(/,/g, "");

        return frais !== "" && parseFloat(frais) > 0;
    }

    async function calcTransferFee(montant) {

        montant = montant.replace(/\s/g, "");

        if (montant == "" || isNaN(montant)) {

            montantOut.textContent = "Ar 0";
            fraisOut.textContent = "Ar 0";
            totalOut.textContent = "Ar 0";

            return;
        }

        const response = await fetch("/client/transfert/api-frais", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                montant: Number(montant)
            })

        });

        const result = await response.json();

        if (!response.ok) {
            return;
        }

        const frais = Number(result.frais);

        montantOut.textContent =
            "Ar " + formatMontant(montant);

        fraisOut.textContent =
            "Ar " + formatMontant(frais);

        totalOut.textContent =
            "Ar " + formatMontant(Number(montant) + frais);

    }

    async function transfert() {
        let numeroDest = "0"+numero.value;
        numeroDest = numeroDest.replace(/\s/g, "");

        let montantEnvoie = montantOut.textContent;

        montantEnvoie = montantEnvoie.substring(3);
        montantEnvoie = montantEnvoie.replace(/,/g, "");

        const response = await fetch("/client/transfert", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                numero: numeroDest,
                montant: Number(montantEnvoie)

            })

        });

        const result = await response.json();

        if (!response.ok) {

            alert(result.message);
            return;
        }

        alert(result.message);

        window.location.reload();

    }

    validBtn.addEventListener("click", () => {

        if(!checkNumber()){
            return;
        }

        if (!fraisValide()) {

            alert("Veuillez saisir un montant valide.");

            return;
        }

        transfert();

    });

});