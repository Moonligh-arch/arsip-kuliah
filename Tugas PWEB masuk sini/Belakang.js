function Hitam(){
    var element = document.body;
    element.classList.add("body_dark");
}

function Putih(){
    var element = document.body;
    element.classList.remove("body_dark");
}
document.getElementById("hitam").addEventListener("click", Hitam);
document.getElementById("putih").addEventListener("click", Putih);