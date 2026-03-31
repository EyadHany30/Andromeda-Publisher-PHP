function toggleAbstract(id){
    let abstract = document.getElementById(id);

    if(abstract.classList.contains("active")){
        abstract.classList.remove("active");
    } else {
        abstract.classList.add("active");
    }
}