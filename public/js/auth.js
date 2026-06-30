'use strict';
const userTypeBtns = document.getElementById('userTypeBtns');
let typeUser = 'client';
userTypeBtns.addEventListener('change', function(e)
{
    if(e.target.type==='radio'){
        console.log('role selected: ' + e.target.value);

        typeUser = e.target.value;
    }
})





























//FUNCTIONS GO FROM HERE




    function iniciarSesion(event)
    {
    const formLogin = document.getElementById('formLogin');
    const formDate = new FormData(formLogin);
    fetch(formLogin.getAttribute('action'),{
        method: 'POST',
        headers:{
            'X-CSRF-TOKEN':
                document.querySelector('meta[name="csrf-token"]').content
        },
        body: formDate
    })
    .then(response=>response.json())
    .then(success=>
        {
            
            console.log(success);
        })
    .catch(error=>console.error(error));


}

function registrarse(){

    const formRegister = document.getElementById('formRegister');
    const getDataForm = new FormData(formRegister);
    getDataForm.append('role',typeUser)
    fetch(formRegister.getAttribute('action'),{
        method: "POST",
        headers: {
            'X-CSRF-TOKEN':
                document.querySelector('meta[name="csrf-token"]').content
        },
        body: getDataForm
    })
    .then(response=>response.json())
    .then(success=>{
        console.log(success);
    })
    .catch(error=> {
        console.log(error);
    });

}

