<?php
            $feeds = mysqli_query($conn, "SELECT * FROM feeds WHERE community IN (SELECT c_unique_id  FROM join_communities WHERE user_id = '{$_SESSION['unique_id']}' ) ORDER BY datetime  DESC LIMIT 10");
            if(mysqli_num_rows($feeds) > 0){?>
            <div class="feed-row" style="display: none;">
            <?php
            include("feed-data.php")
             ?>
             <?php
            }else{?>
               <div class="discovertttt">
                    <a href="communities.php" ><button class="discover">Discover communnities</button></a>

               </div>
            <?php
        }?>
        </div>
        <style>
            button.discover {
    position: absolute;
    top: 37vh;
    left: 12vw;
    padding: 10px;
    border: 2px solid #66c8f7;
    border-radius: 55px;
    color: #000;
    background: transparent;
    width: 16vw;
    color: inherit;
}
button.discover:hover {
    border: none;
    border-radius: 55px;
    color: white;
    background: linear-gradient(336deg, #01c4ff, #0050ff);
    width: 16vw;
    cursor: pointer;
    transition: width 5s;
}
        </style>
        
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="javascript/jquery.js"></script>
<script>
$(window).scroll(function() {
    if($(window).scrollTop() + $(window).height() >= $(document).height()) {
        var last_id = $(".f:last").attr("id");
        loadMore(last_id);
    }
});

function loadMore(last_id){
  $.ajax({
      url: 'php/more-feed.php?last_id=' + last_id,
      type: "get",
      beforeSend: function(){
          $('.ajax-load').show();
      }
  }).done(function(data){
      $('.ajax-load').hide();
      $(".feed-row").append(data);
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