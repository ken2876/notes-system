function confirmDelete(){
    return confirm("Are you sure you want to delete this note?");
}

function countCharacters(){
    let content = document.getElementById("content");
    let counter = document.getElementById("counter");

    counter.innerHTML =
        content.value.length + " characters";
}
