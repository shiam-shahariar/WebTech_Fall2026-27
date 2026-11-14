function validationForm(){
    let fname = document.getElementById("fname").value;
    let lname = document.getElementById("lname").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let pass = document.getElementById("pass").value;
    let conpass = document.getElementById("conpass").value;

    let valid = true;

    if(fname == "") {

        const fnameErr = document.getElementById("fnameErr");
        fnameErr.innerHTML = "first name cannot be empty*";
        valid = false;

    }
    else{

        const fnameErr = document.getElementById("fnameErr");
        fnameErr.innerHTML = "";

        if(fname[0] != fname[0].toUpperCase()) {

            const fnameErr = document.getElementById("fnameErr");
            fnameErr.innerHTML = "first character must be capital letter*";
            valid = false;
            
        }

    }

    if(lname == ""){

        const lnameErr = document.getElementById("lnameErr");
        lnameErr.innerHTML = "last name can't be empty*";
        valid = false;
    }
    else{

        const lnameErr = document.getElementById("lnameErr");
        lname.innerHTML = "";

        if(lname[0] != lname[0].toUpperCase()){

            const lnameErr = document.getElementById("lnameErr");
            lnameErr.innerHTML = "first character must be capital letter*";
            valid = false;
        }
    }

    if(email == ""){

        const emailErr = document.getElementById("emailErr");
        emailErr.innerHTML = "e-mail field can't be empty*";

    }
    else{

        const emailErr = document.getElementById("emailErr");
        emailErr.innerHTML = "";

        let emailPattern = /@gmail\.com/;

        if(!emailPattern.test(email)){

            const emailErr = document.getElementById("emailErr");
            emailErr.innerHTML = "enter a valid e-mail address*";
            valid = false;

        }
    }

    if(phone == ""){

        const phoneErr = document.getElementById("phoneErr");
        phoneErr.innerHTML = "phone field can't be empty*";
        valid = false;

    }
    else{
        const phoneErr = document.getElementById("phoneErr");
        phoneErr.innerHTMl = "";

        if(isNaN(phone) || phone.length != 11) {

            const phoneErr = document.getElementById("phoneErr");
            phoneErr.innerHTML = "enter valid phone number*";
            valid = false;

        }
    }

    if(pass == ""){

        const passErr = document.getElementById("passErr");
        passErr.innerHTML = "password can't be empty*";
        valid = false;

    }
    else{

        const passErr = document.getElementById("passErr");
        passErr.innerHTML = "";

        let specialChar = /[@!#%]/;

        if(!specialChar.test(pass)) {

            const passErr = document.getElementById("passErr");
            passErr.innerHTML = "enter a strong password*";
            valid = false;

        }

    }

    if(conpass == ""){

        const conpassErr = document.getElementById("conpassErr");
        conpassErr.innerHTML = "password can't be empty*";
        valid = false;

    }
    else{

        const conpassErr = document.getElementById("conpassErr");
        conpassErr.innerHTML = "";

        if(conpass != pass) {

            const conpassErr = document.getElementById("conpassErr");
            conpassErr.innerHTML = "password didn't match*";
            valid = false;

        }

    }

    if(valid == true) {
        return true;
    }
    else{
        return false;
    }
}

function clear() {
    let fname = document.getElementById("fname").innerHTML = "";
    let lname = document.getElementById("lname").innerHTML = "";
    let email = document.getElementById("email").innerHTML = "";
    let phone = document.getElementById("phone").innerHTML = "";
    let dob = document.getElementById("dob").innerHTML = "";
    let pass = document.getElementById("pass").innerHTML = "";
    let conpass = document.getElementById("conpass").innerHTML = "";
    let gender = document.getElementById("gender").innerHTML = "";
    let file = document.getElementById("file").innerHTML = "";
    let country = document.getElementById("country").innerHTML = "";
    let terms = document.getElementById("terms").innerHTML = "";
}