<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.html");
    exit;
}

$user_role = $_SESSION["role"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brotato Eatery POS System</title>
    <link href="https:fonts.googleapis.com/css2?family=Raleway:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Raleway', sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .header {
            background-color: #6d4c41;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
        }
        
        .header .user-info {
            font-size: 1.1em;
        }

        .header .user-info span {
            text-transform: capitalize;
            font-weight: bold;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 1.1em;
        }

        .nav a {
            margin: 0 15px;
            cursor: pointer;
        }

        .container {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 1700px; 
            flex-wrap: wrap;
            padding: 20px;
            margin: 0 auto;
        }

        .main-content, .order-summary, .admin-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .main-content {
            width: 68%;
        }

        .order-summary {
            width: 30%;
        }
        
        .admin-section {
            width: 100%;
            display: none; 
            margin-top: 20px;
        }

        h2 {
            text-align: center;
            color: #6d4c41;
            margin-bottom: 20px;
        }

        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); 
            gap: 20px;
            margin-top: 20px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .menu-item {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .menu-item:hover {
            transform: scale(1.05);
        }

        .menu-item img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .menu-item .item-info {
            margin-bottom: 10px;
        }
        
        .menu-item .item-info strong {
            font-size: 1.1em;
        }

        .menu-item input.quantity {
            width: 60px;
            padding: 8px;
            text-align: center;
            font-size: 1em;
            margin: 0 auto 10px;
        }

        .add-to-order {
            background-color: #6d4c41;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 1em;
            border-radius: 5px;
        }

        .add-to-order:hover {
            background-color: #8d6e63;
        }

        .order-summary ul {
            list-style: none;
            padding: 0;
            max-height: 50vh;
            overflow-y: auto;
        }

        .order-summary ul li {
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .order-summary button#pay-button {
            background-color: #28a745;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
            font-size: 1.2em;
            margin-top: 20px;
            border-radius: 5px;
        }

        .order-summary button#pay-button:hover {
            background-color: #218838;
        }

        .order-summary input#payment-input {
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            font-size: 1.1em;
            border: 1px solid #ddd;
        }

        .order-summary h3 {
            font-size: 1.5em;
            text-align: right;
            margin-top: 15px;
        }
        
        .form-container, .table-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .form-container input, .filter-container input {
             width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .form-container button, .filter-container button {
            background-color: #6d4c41;
            color: white;
            padding: 12px;
            border: none;
            cursor: pointer;
            font-size: 1.1em;
            border-radius: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
            color: #333;
        }

        .suspend-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .suspend-btn.active {
             background-color: #dc3545;
        }
        .suspend-btn.suspended {
             background-color: #ffc107;
        }
        
        .filter-container {
            display: flex;
            gap: 15px;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        #print-pdf-btn {
            background-color: #007bff;
        }

    </style>
</head>
<body>

    <div class="header">
        <h1>Brotato Eatery</h1>
        <div class="nav">
            <a id="nav-pos">POS</a>
            <a id="nav-reports">Reports</a>
            <a id="nav-add-product" style="display: none;">Add Product</a>
            <a id="nav-user-mgmt" style="display: none;">User Management</a>
        </div>
        <div class="user-info">
            Welcome, <span><?php echo htmlspecialchars($_SESSION["username"]); ?></span> (<?php echo htmlspecialchars($_SESSION["role"]); ?>)
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div id="pos-view">
        <div class="container">
            <div class="main-content">
                <h2>Menu</h2>
                <div class="menu-items" id="menu-items">
                </div>
            </div>

            <div class="order-summary">
                <h2>Ordered Items</h2>
                <ul id="order-list">
                </ul>
                <h3>Total: ₱<span id="total-amount">0.00</span></h3>
                <input type="number" id="payment-input" placeholder="Enter Amount" />
                <button id="pay-button">Pay</button>
            </div>
        </div>
    </div>

    <div id="reports-view" class="admin-section">
        <div class="table-container">
            <h2>Transaction Reports</h2>
            <div class="filter-container">
                <input type="date" id="start-date">
                <input type="date" id="end-date">
                <button id="filter-btn">Filter</button>
                <button id="print-btn">Print</button>
            </div>
            <table id="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Payment Amount</th>
                        <th>Change</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="orders-table-body">
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align:right; font-weight:bold;">Total</td>
                        <td id="reports-total" style="font-weight:bold;"></td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div id="add-product-view" class="admin-section">
        <h2>Add New Product</h2>
        <div class="form-container">
            <form id="add-product-form" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Product Name">
                <input type="number" name="price" step="0.01" placeholder="Price">
                <input type="file" name="image" accept="image/*">
                <button type="submit">Add Product</button>
            </form>
        </div>
    </div>

    <div id="user-mgmt-view" class="admin-section">
        <div class="form-container">
            <h2>Create New Admin User</h2>
            <form id="create-user-form">
                <input type="text" id="new-username" placeholder="Username">
                <input type="password" id="new-password" placeholder="Password (min. 6 characters)">
                <button type="submit">Create User</button>
            </form>
        </div>
        <div class="table-container">
            <h2>Existing Users</h2>
            <table id="users-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Date Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="users-table-body">
                </tbody>
            </table>
        </div>
    </div>


    <script>
        const userRole = '<?php echo $user_role; ?>';
        const posView = document.getElementById('pos-view');
        const reportsView = document.getElementById('reports-view');
        const addProductView = document.getElementById('add-product-view');
        const userMgmtView = document.getElementById('user-mgmt-view');
        const navPos = document.getElementById('nav-pos');
        const navReports = document.getElementById('nav-reports');
        const navAddProduct = document.getElementById('nav-add-product');
        const navUserMgmt = document.getElementById('nav-user-mgmt');

        let order = [];
        let products = [];

        document.addEventListener('DOMContentLoaded', () => {
            setupUI();
            loadProducts();
            showView('pos');
        });

        function setupUI() {
            if (userRole === 'admin' || userRole === 'superadmin') {
                navAddProduct.style.display = 'inline';
            }
            if (userRole === 'superadmin') {
                navUserMgmt.style.display = 'inline';
            }

            navPos.addEventListener('click', () => showView('pos'));
            navReports.addEventListener('click', () => showView('reports'));
            navAddProduct.addEventListener('click', () => showView('add-product'));
            navUserMgmt.addEventListener('click', () => showView('user-mgmt'));
        }
        
        function showView(viewName) {
            posView.style.display = 'none';
            reportsView.style.display = 'none';
            addProductView.style.display = 'none';
            userMgmtView.style.display = 'none';

            if (viewName === 'pos') {
                posView.style.display = 'block';
            } else if (viewName === 'reports') {
                reportsView.style.display = 'block';
                loadOrders();
            } else if (viewName === 'add-product') {
                addProductView.style.display = 'block';
            } else if (viewName === 'user-mgmt') {
                userMgmtView.style.display = 'block';
                loadUsers();
            }
        }

        function loadProducts() {
            fetch('api/get_products.php')
                .then(response => response.json())
                .then(data => {
                    products = data;
                    const menuItemsContainer = document.getElementById('menu-items');
                    menuItemsContainer.innerHTML = '';
                    products.forEach(product => {
                        const itemDiv = document.createElement('div');
                        itemDiv.className = 'menu-item';
                        itemDiv.innerHTML = `
                            <img src="images/${product.image}" alt="${product.name}">
                            <div class="item-info">
                                <strong>${product.name}</strong><br>
                                Price: ₱${parseFloat(product.price).toFixed(2)}
                            </div>
                            <input type="number" value="1" min="1" class="quantity" />
                            <button class="add-to-order" data-id="${product.id}">Add to Order</button>
                        `;
                        menuItemsContainer.appendChild(itemDiv);
                    });
                    
                    document.querySelectorAll('.add-to-order').forEach(button => {
                        button.addEventListener('click', handleAddToOrder);
                    });
                });
        }
        
        function handleAddToOrder(event) {
            const button = event.target;
            const menuItem = button.closest('.menu-item');
            const productId = button.dataset.id;
            const quantity = parseInt(menuItem.querySelector('.quantity').value);
            
            const product = products.find(p => p.id == productId);

            if (quantity > 0 && product) {
                const existingOrderItem = order.find(item => item.id == productId);
                if (existingOrderItem) {
                    existingOrderItem.quantity += quantity;
                } else {
                    order.push({ ...product, quantity: quantity });
                }
                updateOrderSummary();
            }
        }

        function updateOrderSummary() {
            const orderList = document.getElementById('order-list');
            orderList.innerHTML = '';
            let total = 0;

            order.forEach(item => {
                const listItem = document.createElement('li');
                const itemTotal = item.price * item.quantity;
                listItem.textContent = `${item.name} - ${item.quantity} x ₱${parseFloat(item.price).toFixed(2)} = ₱${itemTotal.toFixed(2)}`;
                orderList.appendChild(listItem);
                total += itemTotal;
            });

            document.getElementById('total-amount').textContent = total.toFixed(2);
        }

        document.getElementById('pay-button').addEventListener('click', () => {
            const payment = parseFloat(document.getElementById('payment-input').value);
            const total = parseFloat(document.getElementById('total-amount').textContent);

            if (!order.length) {
                Swal.fire('Empty Order', 'Please add items to the order first.', 'warning');
                return;
            }

            if (isNaN(payment) || payment < total) {
                Swal.fire('Invalid Payment', 'Payment is not enough.', 'error');
                return;
            }
            
            const change = payment - total;
            
            const orderData = {
                total_amount: total,
                payment_amount: payment,
                change_amount: change,
                items: order
            };

            fetch('api/create_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Payment Successful', `Change: ₱${change.toFixed(2)}`, 'success');
                    order = [];
                    updateOrderSummary();
                    document.getElementById('payment-input').value = '';
                } else {
                    Swal.fire('Order Failed', 'Failed to save order. Please try again.', 'error');
                }
            });
        });
        
        document.getElementById('add-product-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const name = formData.get('name');
            const price = formData.get('price');
            const image = formData.get('image');

            if (!name) {
                Swal.fire('Error', 'Product name is required.', 'error');
                return;
            }

            if (!price) {
                Swal.fire('Error', 'Price is required.', 'error');
                return;
            }

            if (!image.name) {
                Swal.fire('Error', 'Image is required.', 'error');
                return;
            }

            fetch('api/add_product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Success', 'Product added successfully!', 'success');
                    this.reset();
                    loadProducts();
                    showView('pos');
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        });
        function loadUsers() {
            fetch('api/get_users.php')
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        const tableBody = document.getElementById('users-table-body');
                        tableBody.innerHTML = '';
                        data.users.forEach(user => {
                            const row = tableBody.insertRow();
                            row.innerHTML = `
                                <td>${user.username}</td>
                                <td>${user.role}</td>
                                <td>${user.status}</td>
                                <td>${user.date_created}</td>
                                <td>
                                    <button class="suspend-btn ${user.status}" data-id="${user.id}">
                                        ${user.status === 'active' ? 'Suspend' : 'Activate'}
                                    </button>
                                </td>
                            `;
                        });
                        document.querySelectorAll('.suspend-btn').forEach(button => {
                            button.addEventListener('click', handleSuspendUser);
                        });
                    }
                });
        }

        document.getElementById('create-user-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const username = document.getElementById('new-username').value;
            const password = document.getElementById('new-password').value;

            if (!username) {
                Swal.fire('Error', 'Username is required.', 'error');
                return;
            }

            if (!password) {
                Swal.fire('Error', 'Password is required.', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('username', username);
            formData.append('password', password);

            fetch('api/create_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Success', 'User created successfully!', 'success');
                    this.reset();
                    loadUsers();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        });

        function handleSuspendUser(event) {
            const button = event.target;
            const userId = button.dataset.id;
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to change this user's status.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('user_id', userId);

                    fetch('api/suspend_user.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Updated!', 'User status has been updated.', 'success');
                            loadUsers(); 
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            });
        }
        document.getElementById('filter-btn').addEventListener('click', loadOrders);

        function loadOrders() {
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;
            
            let url = 'api/get_orders.php';
            const params = new URLSearchParams();
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);
            
            if(params.toString()) url += `?${params.toString()}`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        const tableBody = document.getElementById('orders-table-body');
                        tableBody.innerHTML = '';
                        let totalSum = 0;
                        data.orders.forEach(order => {
                            const row = tableBody.insertRow();
                            row.innerHTML = `
                                <td>${order.id}</td>
                                <td>${order.items}</td>
                                <td>₱${parseFloat(order.total_amount).toFixed(2)}</td>
                                <td>₱${parseFloat(order.payment_amount).toFixed(2)}</td>
                                <td>₱${parseFloat(order.change_amount).toFixed(2)}</td>
                                <td>${order.date_created}</td>
                            `;
                            totalSum += parseFloat(order.total_amount);
                        });
                        document.getElementById('reports-total').textContent = `₱${totalSum.toFixed(2)}`;
                    }
                });
        }

        document.getElementById('print-btn').addEventListener('click', () => {
            window.print();
        });

    </script>

</body>
</html>