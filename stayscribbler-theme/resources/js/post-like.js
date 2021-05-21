function click_heart() {

    jQuery('#like_icon').removeClass("fa-heart");
    jQuery('#like_icon').removeClass("fa-heart-o");
    jQuery('#like_icon').addClass("fa-refresh w3-spin");

    var data = {
        action: 'my_action',
        security : themeAjax.security,
        postid: jQuery('#like_icon').data('post-id')
    };
    jQuery.post(themeAjax.ajaxurl, data, function(res) {
            let result=jQuery.parseJSON( res );
            console.log(result);
            if (result.like == 1) {
                jQuery('#like_icon').removeClass("fa-refresh w3-spin");
                jQuery('#like_icon').addClass("fa-heart");
                jQuery('#likes_counter').html(result.likecount);
            }
            else if (result.dislike == 1) {
                jQuery('#like_icon').removeClass("fa-refresh w3-spin")
                jQuery('#like_icon').addClass("fa-heart-o");
                jQuery('#likes_counter').html(result.likecount);
            }
            else {
                jQuery('#like_icon').removeClass("fa-refresh w3-spin");
                jQuery('#like_icon').addClass("fa-heart");
            }
        }
    );
}