
function getPostedOtDetails(id)
{
    $.ajax({
        // 
        url: '/marketing/ajax/getPostedOtDetails',
        type: "get",
        data: {id: id},
        cache: false,
        success: function(response) {
            console.log(response);
        }
    });
}