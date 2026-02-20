function validateForm(){
    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;
    let age = document.getElementById("age").value;
    let email = document.getElementById("email").value;

    let gmailPattern = /^[a-zA-Z0-9._%+-]+@gmail.com$/;

    if(name.length <3){
        alert("Name id too short");
        return false;
    }

    if(isNaN(phone) || phone.length < 11){
        alert("Please Enter a valid 11-digit phone number.");
        return false;
    }

    if(age<=0 || age>100){
        alert("Please enter a valid age.");
        return false;
    }

    if(!gmailPattern.test(email)){
        alert("Please enter a valid Gmail address (e.g., user@gmail.com)");
        return false;
    }
    
    return true;
}