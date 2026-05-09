function searchStudent() {

    let input = document.getElementById("search").value;

    fetch("search.php?search=" + input)
    .then(response => response.text())
    .then(data => {
        document.getElementById("result").innerHTML = data;
    });
}