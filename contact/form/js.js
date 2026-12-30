/*<![CDATA[*/
function validateForm(){
var x=document.forms["contact"]["user"].value;
if (x==null || x=="")
  {
  alert("لطفا نام خود را وارد کنید");
  return false;
  }
var x=document.forms["contact"]["email"].value;
if (x==null || x=="")
  {
  alert("لطفا ایمیل خود را وارد کنید");
  return false;
  }
var x=document.forms["contact"]["message"].value;
if (x==null || x=="")
  {
  alert("لطفا پیام خود را وارد کنید");
  return false;
  }    
}
/*]]>*/