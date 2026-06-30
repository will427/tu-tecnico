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
    const formData = new FormData(formLogin);
    fetch(formLogin.getAttribute('action'),{
        method: 'POST',
        headers:{
            'X-CSRF-TOKEN':
                document.querySelector('meta[name="csrf-token"]').content,
                'Accept': "application/json"
        },
        body: formData
    })
    .then( async (response) =>
        {
            const dataCaught = await response.json();

            if(!response.ok)
                {
                    console.log(dataCaught.errors);
                    return;
                }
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
                document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
        },
        body: getDataForm
    })
    .then(async (response)=>
        {
            const dataCaught = await response.json();
            if(!response.ok)
                {
                    //error 422 caught in here when the validation fails
                    console.log(response.errors);
                }
        })

    .catch(error=> {
        console.log(error);
    });

}

