function backToList(){
	location.href = listpage;
}
function arrCekField(arrvar) {
	var i, err = false, werr;
	
	// arrvar[0]: id, arrvar[1]: format regular expression, arrvar[3]: apakah harus diisi
	for(i=0;i<arrvar[0].length;i++) {
		e = document.getElementById(arrvar[0][i]);

		if(e != null) {
			werr = false;
			if(e.value != "" && arrvar[1][i] && !e.value.match(arrvar[1][i]))
				werr = true;
			else if(e.value == "" && arrvar[2][i])
				werr = true;
			
			if(werr) {
				e.className = "span6 errorsign";
				e.onfocus = function () { this.className = "span6"; }
				err = true;
			}
		}
	}
	
	if(err) {
		$("#msgbox").show();
		return false;
	}
	return true;
}
function arrCekFieldAlert(arrvar) {
	var i, err = false, werr;
	
	// arrvar[0]: id, arrvar[1]: format regular expression, arrvar[3]: apakah harus diisi
	for(i=0;i<arrvar[0].length;i++) {
		e = document.getElementById(arrvar[0][i]);

		if(e != null) {
			werr = false;
			if(e.value != "" && arrvar[1][i] && !e.value.match(arrvar[1][i]))
				werr = true;
			else if(e.value == "" && arrvar[2][i])
				werr = true;
			
			if(werr) {
				e.className = "span6 errorsign";
				e.onfocus = function () { this.className = "span6"; }
				err = true;
			}
		}
	}
	
	if(err) {
		alert("Data Belum terisi lengkap, Mohon isi isian yang belum terisi!");
		return false;
	}
	return true;
}
function goSimpan(){
	document.getElementById("act").value = "save";
	document.getElementById("frm_detail").method = "post";
	document.getElementById("frm_detail").action = execpage;
	document.getElementById("frm_detail").submit();
}
function goDelete(id){
	//alert(id);
	document.getElementById("key").value = id;
	document.getElementById("act").value = "delete";
	document.getElementById("frm_tbl_data").method = "post";
	document.getElementById("frm_tbl_data").action = execpage;
	document.getElementById("frm_tbl_data").submit();
}
function goBatal(){
	document.getElementById("frm_detail").reset();
}