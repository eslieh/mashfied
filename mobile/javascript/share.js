errorText = document.querySelector(".error");
wrapper = document.querySelector(".wrapper");
chatBox = document.querySelector(".chat-box");
popus = document.querySelector(".popup");
const forms = document.querySelector(".create"),
continueBtn = forms.querySelector(".upload");


forms.onsubmit = (e)=>{
    e.preventDefault();
}

continueBtn.onclick = ()=>{
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../php/share.php", true);
    xhr.onload = ()=>{
      if(xhr.readyState === XMLHttpRequest.DONE){
          if(xhr.status === 200){
              let data = xhr.response;
              if(data === "success"){
                popus.style.display = "none";
                scrollToBottom();
                wrapper.classList.remove("active");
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