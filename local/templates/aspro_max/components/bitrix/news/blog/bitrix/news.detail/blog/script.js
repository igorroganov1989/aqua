function setPostLike(el){
    // console.log('elId = '+elId+', likeType = '+likeType);
    
    el = $(el);


    if(!el.hasClass('active') && !el.parent().hasClass('disabled')){
        let postId = el.data('postId');
        let likeType = 'L'; // L = like

        
        // console.log('postId = '+postId);

        if(el.hasClass('dislike'))
            likeType = 'D'; // D = dislike

        $.ajax({
            method: 'GET',
            url: '/ajax/like_post.php',
            dataType: 'json',
            data: {
                POST_ID: postId,
                QUEST: 'SET_LIKE',
                LIKE_PYPE: likeType
            },
            success: function(res){
                // console.log(res);
                
                if(res.STATUS == "Y"){
                    el.addClass('active');
                    el.parent().addClass('disabled');
                }

            },
            error: function(err){
                console.error(err);
            }
        });
    }

}

$(document).ready(function () {

    setTimeout(function(){
        
        let lideBtnCont = $('.like-buttons:eq(0)');

        let postId = lideBtnCont.data('postId');
    
        $.ajax({
            method: 'GET',
            url: '/ajax/like_post.php',
            dataType: 'json',
            data: {
                POST_ID: postId,
                // LIKE_PYPE: likeType,
                QUEST: 'GET_STATUS',
            },
            success: function(res){
                console.log(res);

                if(res.DATA.IS_LIKED == 'N')
                    lideBtnCont.removeClass('disabled');
                else{
                    if(res.DATA.IS_LIKED == 'L'){
                        $('.like', lideBtnCont).addClass('active');
                    }
                    else if(res.DATA.IS_LIKED == 'D'){
                        $('.dislike', lideBtnCont).addClass('active');
                    }
                }

                if(res.STATUS == "Y"){
                    // el.addClass('active');
                    // el.parent().addClass('disabled');
                }
            },
            error: function(err){
                console.error(err);
            }
        });
    }, 1000);
});