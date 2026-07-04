'use strict';
const userTypeBtns = document.getElementById('userTypeBtns');
const errorName = document.getElementById('errorName');
const errorEmail = document.getElementById('errorEmail');
const errorPassword = document.getElementById('errorPassword');
const errorConfirmPassword = document.getElementById('errorPasswordConfirm');
const loginCredencials = document.getElementById('loginCredencials');
//login error messages
const emailLogin = document.getElementById('errorEmail');
const passwordLogin = document.getElementById('errorPassword');
let typeUser = 'client';
userTypeBtns.addEventListener('change', function(e)
{
    if(e.target.type==='radio'){
        console.log('role selected: ' + e.target.value);

        typeUser = e.target.value;
    }
})






//FUNCTIONS GO FROM HERE

function iniciarSesion()
{
    const form = document.getElementById('formLogin');
    const formData = new FormData(form);
    fetch(form.getAttribute('action'),
    {
        method: 'POST',
        headers: {'X-CSRF-TOKEN':
                document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'},
        body: formData
    })
    .then(async (response)=> {
        const data = await response.json();
        if(!response.ok)
            {
                //this section is only here for the request validation
                const dataErrors = data.errors;
                emailLogin.textContent = dataErrors?.email?.[0]? dataErrors.email[0]: '';
                passwordLogin.textContent = dataErrors?.password?.[0]? dataErrors.password[0]: '';
                loginCredencials.textContent = dataErrors?.message?data.errors.message:'';

            }else
                {
                    //section for catching the auth::attempt and other messages
                    console.log(data.message);
                    emailLogin.textContent = '';
                    passwordLogin.textContent = '';
                    loginCredencials.textContent = '';
                    

                }
        

    })
    .catch(error=> console.log(error))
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
                    let errors = dataCaught.errors;
                    /************* 
                    //errors?.name?.[0]
                    //If errors exists
                    //AND errors.name exists (usually an array)
                    //THEN take the first item [0]
                    **************/
                    errorName.textContent = errors?.name?.[0] ? errors.name[0]: '';
                    errorEmail.textContent = errors?.email?.[0] ? errors.email[0]: '';
                    errorPassword.textContent = errors?.password?.[0]? errors.password[0]: '';
                    errorConfirmPassword.textContent = errors?.password_confirmation?.[0]? errors.password_confirmation: '';
                    console.log(errors);
                    return;
                }else
                {
                    errorName.textContent = '';
                    errorEmail.textContent = '';
                    errorPassword.textContent = '';
                    errorConfirmPassword.textContent = '';
                    alert('user created successfully');
                }
        })

    .catch(error=> {
        console.log(error);
    });

}

