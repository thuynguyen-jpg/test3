function makeSign(event) {
    if (event) event.preventDefault(); // stop form submit

    const l1 = encodeURIComponent(document.getElementById("l1").value);
    const l2 = encodeURIComponent(document.getElementById("l2").value);
    const l3 = encodeURIComponent(document.getElementById("l3").value);
    const l4 = encodeURIComponent(document.getElementById("l4").value);

    const url = "sign.php?l1=" + l1 + "&l2=" + l2 + "&l3=" + l3 + "&l4=" + l4;

    document.getElementById("signPreview").src = url;
}