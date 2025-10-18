<?php
            $feeds = mysqli_query($conn, "SELECT * FROM feeds WHERE unique_id = '{$_GET['user_id']}' ORDER BY datetime  DESC LIMIT 5");
            if(mysqli_num_rows($feeds) > 0){?>
            <div class="feeds-row" style="display: none;">
            <?php
            include("data.php");
            }
             ?>
         
        </div>
        
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="../javascript/jquery.js"></script>
<script>
$(window).scroll(function() {
    if($(window).scrollTop() + $(window).height() >= $(document).height()) {
        var last_id = $(".f:last").attr("id");
        loadMore(last_id);
    }
});

function loadMore(last_id){
  $.ajax({
      url: 'more.php?user_id=<?php echo $_GET['user_id'] ?>&last_id=' + last_id,
      type: "get",
      beforeSend: function(){
          $('.ajax-load').show();
      }
  }).done(function(data){
      $('.ajax-load').hide();
      $(".feeds-row").append(data);
  }).fail(function(jqXHR, ajaxOptions, thrownError){
      alert('server not responding...');
  });
}
</script>
<script>
    const videos = document.querySelectorAll('video');

    for (const video of videos) {
    video.addEventListener('click', function () {
        if (video.paused) {
        video.play();
        } else {
        video.pause();
        }
    });
    }
</script>
<style>
.jnjc{
  display: flex;
}
p.sh {
    width: 32vw;
    height: 45vh;
    animation: skeleto-loading 2s linear infinite alternate;
    margin: 6px;
    border-radius: 11px;
}
p.hc {
    animation: skeleto-loading 2s linear infinite alternate;
    width: 51px;
    height: 52px;
    border-radius: 52px;
    color: transparent;
}
p.hvs {
    animation: skeleto-loading 2s linear infinite alternate;
    width: 121px;
    height: 26px;
    border-radius: 5px;
    margin-left: 3%;
}
.ss {
    display: block;
}
.ss {
    left: 25vw;
    top: 2%;
    width: 37%;
    height: 97%;
    border-radius: 10px;
}
p.hcs {
    width: 55px;
    height: 55px;
}
.djkbcd {
    width: 55%;
}
</style>
<script>
$('.jbdkjbvvd').append('<div class="ss" id="loadingDiv"><div class="jnjc"><p class="hc"></p><div class="djkbcd"><p class="hvs"></p><p class="sh"></p><p class="dcjc"></p></div></div><div class="jnjc"><p class="hc"></p><div class="djkbcd"><p class="hvs"></p><p class="sh"></p><p class="dcjc"></p></div></div></div>')
$(window).on('load', function(){
  setTimeout(removeLoader, 2000); //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#loadingDiv" ).fadeOut(1000, function() {
 //makes page more lightweight 
      $('.feeds-row').toggle("slide");
      $( "#loadingDiv" ).remove();       
 });  
}
</script>

<style>
.ss{
  width: 
}
  .loasder {
    opacity: .7;
    animation: skeletons-loading 5s linear infinite alternate;
    height: 6px;
}

@keyframes skeletons-loading {
  0% {
    background-color: #0043ff;
}
100% {
    background-color: #ff2828;
}

}
@keyframes skeleto-loading {
  0% {
    background-color: transparent;
}
100% {
    background-color: #656565a3;
}
}
</style>
