const cambioPsw = document.querySelector('#cambioPsw');
if (cambioPsw){
    cambioPsw.addEventListener('click',(e) => {
        // e.preventDefault();
        // e.stopPropagation();
        const newpsw = document.querySelector('#inputPassword');
        const confpsw = document.querySelector('#inputPassword2');
        if ( newpsw.value == confpsw.value) {
            if(document.querySelector('#registryform').checkValidity()){
                document.querySelector('#registryform').submit();
            }
        }else {
            alert('Controlla la Password di Conferma');
        }
    });
}

let upload = document.getElementById('uploadFile');
if (upload){
    upload.addEventListener('change',function(e){    
        var selectedFile = e.target.files[0];
        var reader = new FileReader();    
        var imgtag = document.getElementById('imgaccount');
        imgtag.title = selectedFile.name;
        reader.onload = function (e) {
            imgtag.src = e.target.result;
        };
        reader.readAsDataURL(selectedFile);    
});
}

function confermaCli(id,descrizione){
    var descCli = document.querySelector('#descCli');
    descCli.value = descrizione;
    var idCli = document.querySelector('#idCli');
    idCli.value = id;
    $('#RicercaClienti').modal('hide');
    // const MyModal = document.querySelector('#RicercaClienti');
    // MyModal.modal('hide');
}

function Totali(totali)
{
    var grtot = document.querySelector('#grtot');
    grtot.innerHTML = `€ ${parseFloat(totali['totale']).toFixed(2)}`;                        
    var sbt = document.querySelector('#sbt');
    sbt.innerHTML = `€ ${parseFloat(totali['totale']).toFixed(2)}`;                       
    var totale = document.querySelector('#totale');
    totale.innerHTML = `€ ${parseFloat(totali['totale']).toFixed(2)}`;
}

function TotRigo(idrigo,totale)
{
    document.querySelector('#totale'+idrigo).innerHTML = `€ ${parseFloat(totale).toFixed(2)}`;
}
// const baseUrl = 'www.softwarehouserionero.it/whiteline';
function rileva_qrcode()
{
    Html5Qrcode.getCameras().then(cameras => {

        const html5QrCode = new Html5Qrcode("reader");

        html5QrCode.start(            
            { facingMode: "environment" },
            { fps: 10, qrbox: 250 },
            (decodedText) => {                
                const params = new URLSearchParams(decodedText);                
                var qt = prompt("Quantita ?",'1');
                var id = params.get("codiceId");
                var pos = {    
                    'articolo_id' : id,
                    'qt' : qt,
                    'user_id' : document.querySelector('#user_id').value,                            
                };
                fetch('/whiteline/api/articoloID',{
                    method: 'post', 
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(pos)
                })
                .then((response) => {
                    return response.json();
                }).then((resp) => {
                    if (resp['result'] == 'true'){
                        var dati = resp['items'];                                                
                        const div = document.querySelector('#bodyList');                                                  
                        var IDtmp = resp['tmpOrder'];
                        div.innerHTML = div.innerHTML + `<tr>
                                                    <td class="text-body">${dati['id']}</td> 
                                                    <td class="text-body">
                                                        <div class="d-flex align-items-center">
                                                            <a href="/schedaarticolo/${dati['id']}" class="flex-shrink-0">
                                                                <img src="../../../storage/${dati['image']}" style="width: 50px; height: 50px;" class="rounded-circle" alt="product6">
                                                            </a>
                                                            <div class="flex-grow-1 ms-12">
                                                                <a href="/schedaarticolo/${dati['id']}" class="fs-16 text-secondary text-decoration-none hover-text fw-medium">${dati['descrizione']}</a>
                                                            </div>
                                                        </div>
                                                    </td> 
                                                    <td class="text-body">
                                                        <a title="Diminuisci Quantita" href="javascript:void(0)" onclick="DiminuisciQt(${IDtmp['dati']['id']})"><div class="btn btn-items btn-items-decrease">-</div></a>    
                                                            <span id="qt${IDtmp['dati']['id']}">${qt}</span> 
                                                        <a title="Aumenta Quantita" href="javascript:void(0)" onclick="AumentaQt(${IDtmp['dati']['id']})"><div class="btn btn-items btn-items-increase">+</div></a>
                                                    </td> 
                                                    <td class="text-body">€ ${dati['prezzo']}</td> 
                                                    <td class="text-body text-start">€ ${(parseFloat(dati['prezzo']) * parseFloat(qt)).toFixed(2)}</td>
                                                    <td><a onclick="return confirm('Sei sicuro di voler cancellare il rigo selezionato ? ')" href="/rigotmpdelete/${IDtmp['dati']['id']}" title="Elimina Rigo">
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Elimina">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </a>
                                                    </td> 
                                                </tr>`;
                        Totali(resp['totali']);                             
                    }else{
                        alert('ARTICOLO NON PRESENTE IN ANAGRAFICA');
                    }
                });                
                html5QrCode.stop();
                html5QrCode.clear();
            },
            (error) => {}
        );

    }).catch(err => {
        console.error(err);
    });    
}

function AumentaQt(id)
{
    var qt = document.querySelector('#qt'+id).innerHTML;
    var pos = {    
        'rigo_id' : id,
        'user_id' : document.querySelector('#user_id').value,                            
    };
    fetch('/whiteline/api/aumentaID',{
        method: 'post', 
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(pos)
    })
    .then((response) => {
        return response.json();
    }).then((resp) => {
        if (resp['result'] == 'true'){
            document.querySelector('#qt'+id).innerHTML = parseFloat(qt) + 1;
            Totali(resp['totali']);
            TotRigo(id,resp['totrigo']['totrigo']);
        }
    });
}

function DiminuisciQt(id)
{
    var qt = document.querySelector('#qt'+id).innerHTML;
    if (parseFloat(qt) > 1){
        var pos = {    
            'rigo_id' : id,
            'user_id' : document.querySelector('#user_id').value,                            
        };
        fetch('/whiteline/api/diminuisciID',{
            method: 'post', 
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(pos)
        })
        .then((response) => {
            return response.json();
        }).then((resp) => {
            if (resp['result'] == 'true'){
                document.querySelector('#qt'+id).innerHTML = parseFloat(qt) - 1;
                Totali(resp['totali']);
                TotRigo(id,resp['totrigo']['totrigo']);
            }
        });
    }
}

function confermaOrdine()
{
    var formOrdine = document.querySelector('#formOrdine');
    var idCli = document.querySelector('#idCli');
    if (idCli.value != '')
    {
        formOrdine.submit();
    }else{
        alert("Indicare un cliente da Associare all'ordine");
    }
}