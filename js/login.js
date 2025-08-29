document.querySelector('.img-btn').addEventListener('click', function()
   {
      document.querySelector('.cont').classList.toggle('s-signup')
   } 
);
function myFunction() {
   var x = document.getElementById("myInput");
   if (x.type === "password") {
       x.type = "text";
   } else {
       x.type = "password";
   }
}; 