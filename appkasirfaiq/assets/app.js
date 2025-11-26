// =====================
// ADD TO CART
// =====================
function addToCart(id) {
    let form = document.createElement("form");
    form.method = "POST";
    form.action = "buat.php";

    form.innerHTML = `
        <input type="hidden" name="action" value="add_to_cart">
        <input type="hidden" name="produk" value="${id}">
    `;

    document.body.appendChild(form);
    form.submit();
}

// =====================
// UPDATE QTY
// =====================
function updateQty(index, jumlah) {
    const form = document.createElement("form");
    form.method = "POST";
    form.action = "buat.php";

    form.innerHTML = `
        <input type="hidden" name="action" value="update_cart">
        <input type="hidden" name="index" value="${index}">
        <input type="hidden" name="jumlah" value="${jumlah}">
    `;

    document.body.appendChild(form);
    form.submit();
}

function incrementQty(index, current) {
    updateQty(index, Number(current) + 1);
}

function decrementQty(index, current) {
    if (current > 1) updateQty(index, Number(current) - 1);
}

// =====================
// REMOVE ITEM
// =====================
function removeItem(index) {
    let form = document.createElement("form");
    form.method = "POST";
    form.action = ""; // tetap di halaman buat.php

    form.innerHTML = `
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="index" value="${index}">
    `;

    document.body.appendChild(form);
    form.submit();
}
