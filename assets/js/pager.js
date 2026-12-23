function do_sort(element)
		{
			var curr_sort = $('#sort_column').val();
			var col = element.id;
			if(curr_sort=='' || curr_sort.indexOf('DESC')>0)
			{
				$('#sort_column').val(col+' ASC');
			}
			else
			{
				$('#sort_column').val(col+' DESC');
			}
			show_data();
		}
 function show_data()
    {
    	//alert('sapi');
        var send_data = $("#frm_tbl_data").serializeArray();
        //alert(send_data);
       
        $.ajax({
            type: "POST",
            url: ajaxpage,
            data: send_data,
            timeout: 20000,
            
            success: function(data) {
                $("#div_tbl_data").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
        return false;
    }
function goFilter(){
	show_data();
}
function reset_filter_search()
{
	$("#cari").val('');

	show_data();
}
function addData(){
	location.href = detailpage;
}
function goEdit(id){
	document.getElementById("key").value = id;
	document.getElementById("frm_tbl_data").method = "post";
	document.getElementById("frm_tbl_data").action = detailpage;
	document.getElementById("frm_tbl_data").submit();
}