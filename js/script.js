function validateRegisterForm() {
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('confirm_password').value;

    if (password !== confirm) {
        alert('Passwords do not match!');
        return false;
    }

    if (password.length < 6) {
        alert('Password must be at least 6 characters long!');
        return false;
    }

    return true;
}

function validateProductForm() {
    var code = document.getElementById('product_code').value.trim();
    var name = document.getElementById('product_name').value.trim();

    if (code === '') {
        alert('Product code cannot be empty!');
        return false;
    }

    if (name === '') {
        alert('Product name cannot be empty!');
        return false;
    }

    return true;
}

function validateStockForm() {
    var product = document.getElementById('product_code').value;
    var quantity = document.getElementById('quantity').value;
    var price = document.getElementById('unit_price').value;

    if (product === '') {
        alert('Please select a product!');
        return false;
    }

    if (quantity <= 0) {
        alert('Quantity must be greater than zero!');
        return false;
    }

    if (price <= 0) {
        alert('Unit price must be greater than zero!');
        return false;
    }

    return true;
}

function confirmDelete() {
    return confirm('Are you sure you want to delete this product? This action cannot be undone.');
}