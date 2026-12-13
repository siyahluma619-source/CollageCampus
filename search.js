function markValidation(){

    let mark = document.forms["MyMarkform"]["mark"].value;
    mark = parseInt(mark);

    let msg;

    if (mark > 0 || mark <= 100) {
        msg = "Marks recorded";
    } else {
        msg = "Invalid Marks entered (1 - 100)";
    }

    window.alert(msg);
}