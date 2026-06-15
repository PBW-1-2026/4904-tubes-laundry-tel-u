$(document).ready(function(){

    $(document).on("click",".btnSelesai",function(){

        let tombol = $(this);
        let id = tombol.data("id");

        if(confirm("Apakah laundry sudah selesai?"))
        {

            $.ajax({

                url:"update_status.php",

                method:"POST",

                data:{
                    id:id
                },

                success:function(response){

                    if(response=="success")
                    {
                        tombol
                        .closest(".order-card")
                        .find(".statusPesanan")
                        .html(`
                            <span style="
                            color:#28a745;
                            font-weight:bold;
                            ">
                            Selesai
                            </span>
                        `);

                        tombol.remove();
                    }

                }

            });

        }

    });

});