errorText = document.querySelector(".error");
popus = document.querySelector(".popup");
const forms = document.querySelector(".create"),
continueBtn = forms.querySelector(".upload");


forms.onsubmit = (e)=>{
    e.preventDefault();
}

continueBtn.onclick = ()=>{
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../assets/image.php", true);
    xhr.onload = ()=>{
      if(xhr.readyState === XMLHttpRequest.DONE){
          if(xhr.status === 200){
              let data = xhr.response;
              if(data === "success"){
                popus.style.display = "none";
              }else{
                errorText.style.display = "block";
                errorText.textContent = data;
              }
          }
      }
    }
    let formData = new FormData(forms);
    xhr.send(formData);
}