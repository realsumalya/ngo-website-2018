 
		function fun_phone(){
			var phone = document.getElementById('mob').value;
			if(!isNaN(phone)){
                //alert("Number");
                if(phone.length==10){
                if(phone.substr(0,1)=='9' || phone.substr(0,1)=='8' || phone.substr(0,1)=='7' || phone.substr(0,1)=='6'){
                	document.getElementById("errorPhone").innerHTML="";
                	document.getElementById("btn").disabled=false;

                }else {
                	document.getElementById("errorPhone").innerHTML="<font color='red'>Invalid Mobile Number</font>";
                	document.getElementById("btn").disabled=true;
                } 	 
                }
                else {
                document.getElementById("errorPhone").innerHTML="<font color='red'>Mobile Number must contains 10 digit...</font>";
                document.getElementById("btn").disabled=true;
                }

			}else{
                 document.getElementById("phone").value="";
                 document.getElementById("btn").disabled=true;
			} 
		}
 