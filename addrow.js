var i = 0;
function addrow() {
    i++;
    document,getElementById("show").insertAdjacentHTML('beforeend', '<tr><td>' + i + '</td><td><input type="text">');
}