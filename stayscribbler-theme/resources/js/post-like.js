function click_heart() {
    heart = document.getElementById("like_icon");
    existing_class = heart.className;
    if (existing_class == "fa fa-heart-o w3-text-red") {
        heart.className = "fa fa-heart w3-text-red";
    }
    else {
        heart.className = "fa fa-heart-o w3-text-red";
    }
}