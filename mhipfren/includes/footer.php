<footer>
<p>© 2026 MediVista Healthcare Information Portal</p>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function(){

const dropdown = document.querySelector(".user-dropdown");
const btn = document.querySelector(".dropbtn");

if(btn){
    btn.addEventListener("click", function(e){
        e.stopPropagation();
        dropdown.classList.toggle("active");
    });

    document.addEventListener("click", function(){
        dropdown.classList.remove("active");
    });
}

});
</script>
</body>
</html>