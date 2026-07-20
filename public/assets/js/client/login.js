document.addEventListener("DOMContentLoaded", ()=>{
    const numero = document.querySelector("#numero");
    const logButton = document.querySelector("#log-btn");
    const error = document.querySelector("#numero-error");
    const regex = /^0?31\s?\d{2}\s?\d{3}\s?\d{2}$/;

    function isNumberValid(){
        return numero.value.match(regex);
    }

    function checkNumber(){
        if(numero.value.trim() == ""){
            showError("Veuillez entrez un numéro de télephone")
            return false;
        }
        if(!isNumberValid()){
            showError("Le numéro doit être de la forme 31 XX XXX XX");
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