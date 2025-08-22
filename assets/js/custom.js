
  
 $(document).ready(function(){
  $("#form-submit").click(function() { 
    var selectedBatch = $(this).val();

    var selectedBatch = $("input[name='batch']:checked").val();

    if(selectedBatch=="Batch 1"){
      window.location.href = "https://risewhileyouraise.graphy.com/single-checkout/65f4525862bd06470a6bb727?pid=p1";
    }
    if(selectedBatch=="Batch 2"){
      window.location.href = "https://risewhileyouraise.graphy.com/single-checkout/65f452c8252a5423deab715f?pid=p1";
    }
  });
});




    $(document).ready(function(){
        $('.custom-radio').click(function(){
            $(this).find('input[type="radio"]').prop("checked", true);
        });
    });


