<!DOCTYPE html>
<html>
<body>
<h1>JavaScript Arrays</h1>

   <input type="checkbox" id="foo" name="groupFoo" value="foo" onchange="testimoni(this)"> <br />
   <input type="checkbox" id="bar" name="groupFoo" value="bar" onchange="testimoni(this)"> <br />
   <input type="checkbox" id="baz" name="groupFoo" value="baz" onchange="testimoni(this)"> <br />
<p id="hasil_pilih"></p>
<script type="text/javascript">

var testt=[];
   function testimoni(ok){
    var x = ok.value;
      let menucek=document.getElementById(x);
 if (menucek.checked) {
          testt.push(x);
  } else {
    console.log(testt);
          const index = testt.indexOf(x);
          if (index > -1) { 
            testt.splice(index, 1); 
            console.log(testt);
          }
  }

    // alert(menucek);

          document.getElementById("hasil_pilih").innerHTML = testt;
   }
</script>

</body>
</html>

