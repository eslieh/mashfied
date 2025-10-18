const form = document.querySelector(".login form"),
continueBtn = form.querySelector(".button input"),
inputField = form.querySelector(".input-field")
form.onsubmit = (e)=>{
    e.preventDefault();
}
continueBtn.onclick = ()=>{
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../php/feed+.php", true);
    xhr.onload = ()=>{
      if(xhr.readyState === XMLHttpRequest.DONE){
          if(xhr.status === 200){
            inputField.value = "";
            scrollToBottom();
          }
      }
    }
    let formData = new FormData(form);
    xhr.send(formData);
}