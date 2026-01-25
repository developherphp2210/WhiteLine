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