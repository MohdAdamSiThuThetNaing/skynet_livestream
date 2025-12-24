$(document).ready(function() {

    var uploadBtn = $(".custom-file-input");

    var readURL = function(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $(input).closest(".custom-file-group").find("img").attr('src', e.target.result);
                $(input).closest(".custom-file-group").find(".custom-file-label").text(input.files[0].name);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    uploadBtn.on('change', function(){
        readURL(this);
    });
});
