function check_login(){
    let Username= document.getElementById ("Username");
    let Password= document.getElementById ("Password");

      if(Username.value.length ===0){
        alert("Insira Username");

        Username.style.backgroundColor="red";
        return false;
      }

      if(Password.value.length ===0){
        alert("Insira Password");

        Password.style.backgroundColor="red";
        return false;
      }

return true;

     
}

