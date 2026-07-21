document.addEventListener("DOMContentLoaded", async () => {
    const numero = document.querySelector("#numero");
    const logButton = document.querySelector("#log-btn");
    const error = document.querySelector("#numero-error");
    let prefixes = [];

    async function loadPrefixes() {
        try {
            // IMPORTANT : on ne veut QUE nos propres préfixes ici (033, 037...).
            // Un numéro appartenant à un autre opérateur (032, 031...) n'a
            // jamais de compte MoneyLink et ne doit pas pouvoir se connecter.
            const response = await fetch("/prefix/list-own");
            if (!response.ok) return;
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
            showError("Veuillez entrez un numéro de télephone")
            return false;
        }
        if(!isNumberValid()){
            const sample = prefixes.length > 0 ? prefixes.join(" / ") : "31";
            showError(`Le numéro doit être de la forme ${sample} XX XXX XX`);
            return false;
        }
        return true;
    }

    function showError(message){
        error.textContent = message;
        setTimeout(()=>{
            error.textContent = "";
        }, 5000);
    }

    async function clientLogin(){
        let num = "0" + numero.value;
        num = num.replace(/\s/g, "");
        const request = {"numero": num};
        const response = await fetch("/login", {
            method:"POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(request)
        });
        if(!response.ok){
            showError("Une erreur est survenue");
            return;
        }
        const result = await response.json();
        if(result.error){
            showError(result.error);
        }
        else if(result.success){
            window.location.href = result.redirect;
        }
    }

    logButton.addEventListener("click", async ()=>{
        if(!checkNumber()){
            return;
        }
        await clientLogin();
    });
});