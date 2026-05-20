$(document).on("click", ".delete", function(){
    let id = $(this).data("id");

    if(confirm("Delete this article?")){
        $.post("ajax/delete_article.php", {id:id}, function(response){
            console.log(response); // debug
            location.reload();
        });
    }
});