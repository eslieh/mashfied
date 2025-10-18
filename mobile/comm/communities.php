<div class="comunes-list">
        <?php
            $com=mysqli_query($conn, "SELECT *FROM communities  ORDER BY id  DESC LIMIT 6");
            ?>
            <div class="-row">
                <?php
                    include("../comm/comdata.php");
                ?>
            </div>
           
        </div>
        <script src="../javascript/jquery.js"></script>
<script>
$(window).scroll(function() {
    if($(window).scrollTop() + $(window).height() >= $(document).height()) {
        var last_id = $(".row:last").attr("id");
        loadMore(last_id);
    }
});

function loadMore(last_id){
  $.ajax({
      url: '../comm/commore.php?last_id=' + last_id,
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
.c-nma:hover{
    display: none;
}
.famer {
    font-size: 13px;
}
.famer {
    display: flex;
    margin-top: -97px;
    border-radius: 4px 4px 24px 24px;
    height: 100px;
    color: transparent;
    display: block;
    position: absolute;
    width: 248px;
    padding-top: 65px;
}
.famer span{
    margin-left: 20px;

}
.famer:hover{
    background: linear-gradient(358deg, #020202, #3e3e3e00);
    color: white;
    visibility: visible;
    transition: 1.3s;
}
.comunes-list {
    width: 37vw;
    flex-direction: row-reverse;
    column-count: 2;
    gap: 9px;
}

img.logoor {
    width: 100%;
    max-height: 259px;
    border-radius: 24px;
    object-fit: cover;
}

p.c-nma {
    width: fit-content;
    padding-bottom: 11px;
    margin-top: -31px;
    color: white;
    border-radius: 4px 2px 23px 23px;
    position: sticky;
    font-weight: 700;
    margin-left: 1px;
    width: 100%;
    background: linear-gradient(0deg, black, transparent);
    padding-left: 6px;
}
.feeds {
    position: absolute;
    padding: 1px 1% 1% 1%;
    width: 70%;
    background: #e8e8e830;
    margin-left: 30%;
    margin-top: 20px;
    border-radius: 19px;
}
.app-container {
    width: 100%;
    margin-top: 28px;
    display: block;
    height: fit-content;
}
img.cover {
    width: 100%;
    border-radius: 24px;
    max-height: 50vh;
    object-fit: cover;
}
</style>