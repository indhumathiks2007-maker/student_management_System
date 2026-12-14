
function validateForm() {

    let name = document.getElementById("name").value.trim();
    let roll = document.getElementById("roll").value.trim();
    let dept = document.getElementById("dept").value.trim();
    let email = document.getElementById("email").value.trim();

    if (name === "" || roll === "" ||
        dept === "" || email === "") {

        alert("Please fill all fields");
        return false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert("Enter a valid email address");
        return false;
    }

    return true;
}
