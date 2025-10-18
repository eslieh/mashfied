<div class="comunes-list">
        <?php
            $com=mysqli_query($conn, "SELECT *FROM communities  ORDER BY id  DESC LIMIT 10");
            ?>
            <div class="-row">
                <?php
                    include("php/comdata.php");
                ?>
            </div>
           
        </div>
<script src="javascript/jquery.js"></script>
<script>
$(window).scroll(function() {
    if($(window).scrollTop() + $(window).height() >= $(document).height()) {
        var last_id = $(".row:last").attr("id");
        loadMore(last_id);
    }
});

function loadMore(last_id){
  $.ajax({
      url: 'php/commore.php?last_id=' + last_id,
      type: "get",
      beforeSend: function(){
          $('.ajax-load').show();
      }
  }).done(function(data){
      $('.ajax-load').hide();
      $(".-row").append(data);
  }).fail(function(jqXHR, ajaxOptions, thrownError){
      alert('server not responding...');
  });
}
</script>
<style>
div#loadingDiv {
    width: 100%;
    height: 28vh;
    display: block;
}
img.profilea {
    width: 100%;
    height: 41vh;
    object-fit: cover;
}
.kcjbs {
    width: 100%;
    background: #80808059;
    height: 115%;
    margin-top: 6%;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
}
.kjcca {
    height: 19%;
    margin-top: 13px;
    display: block;
}
.kjcbkd {
    height: 62%;
    background: #80808059;
    margin: 6px;
    width: 45%;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    border-radius: 10px;
}
.kjbscs {
    height: 62%;
    background: #80808059;
    margin: 6px;
    width: 35%;
    border-radius: 10px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
}
.kjbsdskbh {
    width: 32%;
    background: #80808059;
    height: 21px;
    position: absolute;
    right: 2%;
    height: 38px;
    margin-top: -11%;
    border-radius: 55px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
}


        </style>
   </div>
</body>
</html>
<script src="../javascript/jquery.js"></script>
<script>
$('.comunes-list').append('<div id="loadingDiv" class="loasdedr"><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div></div>');
$(window).on('load', function(){
  setTimeout(removeLoader, 2000); //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#loadingDiv" ).fadeOut(1000, function() {
 //makes page more lightweight 
      $('.app-container').show();
      $( "#loadingDiv" ).remove(); 
      
  });  
}
</script>
<style>
.loasder {
    opacity: .7;
    animation: skeletons-loading 5s linear infinite alternate;
    height: 6px;
}

@keyframes skeletons-loading {
  0% {
    background-color: grey;
}
100% {
    background-color: #80808059;
}
}
p.asppname {
    font-size: 22px;
    font-weight: 600;
}

.famer {
    font-size: 14px;
    color: gray;
}
.app-container{
    margin-top: 24px;
}
button.joijnb {
    position: absolute;
    right: 2%;
    width: 31%;
    height: 38px;
    margin-top: -8%;
    font-size: 18px;
    border-radius: 30px;
    border: none;
    background: linear-gradient(45deg, #ef03e9, #ffa20c);
    color: white;
}
</style>