document.addEventListener("DOMContentLoaded", async () => {


    const phoneContainer = document.getElementById("phone-container");
    const addPhoneBtn = document.getElementById("add-phone");

    const montant = document.getElementById("transfer-amount");
    const includeRetraitFee = document.getElementById("include-retrait-fee");

    const montantOut = document.getElementById("tr-amt-out");
    const fraisOut = document.getElementById("tr-fee-out");
    const totalOut = document.getElementById("tr-total-out");

    const validBtn = document.getElementById("valid-btn");

    let prefixes = [];
    addPhoneBtn.addEventListener("click", () => {

        const row = document.createElement("div");

        row.className = "phone-row";


        row.innerHTML = `

            <div class="input-prefix-wrap">

                <span class="prefix-slug">
                    +261
                </span>

                <input 
                    class="input transfer-phone"
                    placeholder="33 98 765 43">

            </div>


            <button 
                type="button"
                class="remove-phone-btn">

                −

            </button>

        `;
        phoneContainer.appendChild(row);

        row.querySelector(".remove-phone-btn")
        .addEventListener("click", () => {

            row.remove();

        });


    });



    async function loadPrefixes() {

        try {
            const response = await fetch("/prefix/list");
            if (!response.ok) {
                return;
            }
            const data = await response.json();
            prefixes = Array.isArray(data.prefixes)
                ? data.prefixes
                : [];
        } catch (e) {

            prefixes = [];

        }

    }
    await loadPrefixes();
    function buildRegex() {

        return /^0\d{2}\d{2}\d{3}\d{2}$/;

    }

    function getPhoneInputs(){

        return document.querySelectorAll(".transfer-phone");

    }

    function checkNumber(){
        const regex = buildRegex();
        let valid = true;
        getPhoneInputs().forEach(input=>{


            const value = input.value.trim();
            const normalizedValue = value.replace(/\s/g, "");
            const candidate = normalizedValue.startsWith("0")
                ? normalizedValue
                : `0${normalizedValue}`;

            if(value === ""){

                alert("Veuillez entrer tous les numéros de téléphone");

                valid = false;

                return;

            }



            if(!regex.test(candidate)){

                alert("Le numéro doit être de la forme 0XX XX XXX XX");

                valid = false;

            }


        });



        return valid;

    }




    montant.addEventListener("input", () => {

        calcTransferFee(montant.value);

    });




    function formatMontant(nombre) {

        return Number(nombre).toLocaleString("en-US", {

            minimumFractionDigits:2,

            maximumFractionDigits:2

        });

    }

    function fraisValide() {
        let frais = fraisOut.textContent;

        frais = frais.substring(3);

        frais = frais.replace(/,/g,"");

        return frais !== "" && parseFloat(frais) > 0;

    }

    async function calcTransferFee(montant) {

        montant = montant.replace(/\s/g,"");

        if(montant === "" || isNaN(montant)){


            montantOut.textContent = "Ar 0";

            fraisOut.textContent = "Ar 0";

            totalOut.textContent = "Ar 0";

            return;
        }

        const response = await fetch(
            "/client/transfert/api-frais",
            {

                method:"POST",

                headers:{
                    "Content-Type":"application/json"
                },


                body:JSON.stringify({

                    montant:Number(montant)

                })
            }
        );

        const result = await response.json();

        if(!response.ok){

            return;
        }

        const frais = Number(result.frais);

        montantOut.textContent =
            "Ar " + formatMontant(montant);

        fraisOut.textContent =
            "Ar " + formatMontant(frais);

        totalOut.textContent =
            "Ar " + formatMontant(
                Number(montant)+frais
            );
    }
    async function transfert(){
        const numeros = [];

        getPhoneInputs().forEach(input=>{

            let numero = "0" + input.value;

            numero = numero.replace(/\s/g,"");

            numeros.push(numero);
        });

        let montantEnvoie = montantOut.textContent;
        montantEnvoie = montantEnvoie.substring(3);
        montantEnvoie = montantEnvoie.replace(/,/g,"");

        const response = await fetch(
            "/client/transfert",
            {

                method:"POST",

                headers:{
                    "Content-Type":"application/json"
                },

                body:JSON.stringify({

                    numeros:numeros,

                    montant:Number(montantEnvoie),

                    inclureFraisRetrait: includeRetraitFee ? includeRetraitFee.checked : false
                })
            }
        );

        const result = await response.json();

        if(!response.ok){

            alert(result.message);

            return;
        }
        alert(result.message);


        window.location.reload();


    }

    validBtn.addEventListener("click",()=>{
        if(!checkNumber()){

            return;
        }
        if(!fraisValide()){
            alert(
                "Veuillez saisir un montant valide."
            );
            return;
        }
        transfert();
    });
});