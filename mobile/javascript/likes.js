$(document).ready(function(){
    // when the user clicks on like
   
    $('.like').on('click', function(){
        var postid = $(this).data('id');
            $post = $(this);
        
        
        $.ajax({
            url: 'php/like.php',
            type: 'post',
            data: {
                'liked': 1,
                'postid': postid,

                
            },
            success: function(response){
                $post.parent().find('span.likes_count').text(response);
                $post.addClass('hide');
                $post.siblings().removeClass('hide');
            }
        });
    });

    // when the user clicks on unlike
    $('.unlike').on('click', function(){
        var postid = $(this).data('id');
        $post = $(this);

        $.ajax({
            url: 'php/unlike.php',
            type: 'post',
            data: {
                'unliked': 1,
                'postid': postid
            },
            success: function(response){
                $post.parent().find('span.likes_count').text(response);
                $post.addClass('hide');
                $post.siblings().removeClass('hide');
            }
        });
    });
});