<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop X - Pro Mobile ERP</title>
    <?php wp_head(); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="glass-sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-store"></i> Shop X</h2>
                <span class="badge">PRO ERP</span>
            </div>
            <ul class="nav-links">
                <li class="active" data-target="dashboard"><i class="fas fa-home"></i> Dashboard</li>
                <li data-target="inventory"><i class="fas fa-boxes"></i> Inventory & IMEI</li>
                <li data-target="repairs"><i class="fas fa-tools"></i> Repairing Hub</li>
                <li data-target="billing"><i class="fas fa-receipt"></i> Smart Billing</li>
                <li data-target="ledgers"><i class="fas fa-book"></i> Ledgers (Khata)</li>
                <li data-target="staff"><i class="fas fa-users"></i> Staff Mgt.</li>
                <li data-target="expenses"><i class="fas fa-wallet"></i> Expenses</li>
                <li data-target="closing"><i class="fas fa-chart-line"></i> Daily Closing</li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search IMEI, Customers, Invoices...">
                </div>
                <div class="user-info">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" alt="User">
                    <span>Admin</span>
                </div>
            </header>
            
            <div class="content-wrapper">
                <!-- Dashboard Section -->
                <section id="dashboard" class="app-section active-section">
                    <h3>Welcome to Shop X ERP</h3>
                    <div class="stats-grid">
                        <div class="stat-card glass-card">
                            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                            <div class="stat-details">
                                <h4>Today's Sales</h4>
                                <p>Rs. 125,000</p>
                            </div>
                        </div>
                        <div class="stat-card glass-card">
                            <div class="stat-icon"><i class="fas fa-tools"></i></div>
                            <div class="stat-details">
                                <h4>Pending Repairs</h4>
                                <p>14</p>
                            </div>
                        </div>
                        <div class="stat-card glass-card">
                            <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                            <div class="stat-details">
                                <h4>Low Stock</h4>
                                <p>8 Items</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Inventory Section -->
                <section id="inventory" class="app-section">
                    <div class="section-header">
                        <h3>Inventory & IMEI Tracking</h3>
                        <button class="btn btn-primary" onclick="openModal('add-item-modal')"><i class="fas fa-plus"></i> Add Item / Stock</button>
                    </div>
                    <div class="glass-table-wrapper">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Item Name</th>
                                    <th>Type</th>
                                    <th>IMEI 1</th>
                                    <th>Stock</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>iPhone 14 Pro</td>
                                    <td>Mobile</td>
                                    <td>123456789012345</td>
                                    <td>5</td>
                                    <td>Rs. 250,000</td>
                                    <td><button class="btn-sm"><i class="fas fa-edit"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Repairs Section -->
                <section id="repairs" class="app-section">
                    <div class="section-header">
                        <h3>Repairing Hub</h3>
                        <button class="btn btn-primary" onclick="openModal('add-repair-modal')"><i class="fas fa-plus"></i> New Repair Job</button>
                    </div>
                    <div class="glass-table-wrapper">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Model</th>
                                    <th>Fault</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="6" class="text-center">No active repair jobs.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Billing Section -->
                <section id="billing" class="app-section">
                    <div class="section-header">
                        <h3>Smart Billing (POS)</h3>
                    </div>
                    <div class="pos-layout">
                        <div class="pos-items glass-card">
                            <h4>Cart</h4>
                            <div class="cart-items" style="padding: 10px; border: 1px dashed rgba(0,0,0,0.2); border-radius: 8px; margin-top: 10px; min-height: 200px;">
                                <p class="text-center" style="color: var(--secondary-color); margin-top: 80px;">Scan barcode or add items here.</p>
                            </div>
                        </div>
                        <div class="pos-checkout glass-card">
                            <h4>Checkout</h4>
                            <form id="billing-form">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <input type="text" name="b_customer" id="b_customer" required>
                                </div>
                                <div class="form-group">
                                    <label>Total (Rs.)</label>
                                    <input type="number" name="b_total" id="b_total" value="0" required>
                                </div>
                                <div class="form-group">
                                    <label>Discount (Rs.)</label>
                                    <input type="number" name="b_discount" id="b_discount" value="0">
                                </div>
                                <div class="form-group">
                                    <label>Tax / GST (Rs.)</label>
                                    <input type="number" name="b_tax" id="b_tax" value="0">
                                </div>
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-print"></i> Generate PDF Invoice</button>
                            </form>
                        </div>
                    </div>
                </section>
                
                <!-- Ledgers, Staff, Expenses, Closing (Placeholders) -->
                <section id="ledgers" class="app-section"><h3>Ledgers (Khata)</h3><p>Manage Customer and Vendor balances securely.</p></section>
                <section id="staff" class="app-section"><h3>Staff Management</h3><p>Track commissions, bonuses, and salaries.</p></section>
                <section id="expenses" class="app-section"><h3>Expense Tracker</h3><p>Log daily shop expenses like rent, electricity, and tea.</p></section>
                <section id="closing" class="app-section"><h3>Daily Closing Report</h3><button class="btn btn-primary" style="margin-top: 20px;"><i class="fas fa-lock"></i> Generate EOD Summary</button></section>
            </div>
            
            <!-- Metadata & Footer -->
            <footer class="app-footer">
                <p>&copy; 2026 Shop X | Designed and Developed by Sikandar Hayat Baba</p>
            </footer>
        </main>
    </div>

    <!-- Modals -->
    <div id="add-repair-modal" class="modal">
        <div class="modal-content glass-card">
            <span class="close-modal" onclick="closeModal('add-repair-modal')">&times;</span>
            <h3>Add Repair Job</h3>
            <form id="repair-form">
                <div class="form-group" style="margin-top: 15px;">
                    <label>Customer Name</label>
                    <input type="text" id="r_customer" required>
                </div>
                <div class="form-group">
                    <label>Phone Model</label>
                    <input type="text" id="r_model" required>
                </div>
                <div class="form-group">
                    <label>Fault Description</label>
                    <textarea id="r_fault" required style="resize: vertical;"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Est. Cost</label>
                        <input type="number" id="r_cost" required>
                    </div>
                    <div class="form-group">
                        <label>Advance Taken</label>
                        <input type="number" id="r_advance" value="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Technician Assigned</label>
                        <input type="text" id="r_technician">
                    </div>
                    <div class="form-group">
                        <label>Current Status</label>
                        <select id="r_status">
                            <option>Received</option>
                            <option>In-Progress</option>
                            <option>Ready</option>
                            <option>Delivered</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save Job</button>
            </form>
        </div>
    </div>
    
    <div id="add-item-modal" class="modal">
        <div class="modal-content glass-card">
            <span class="close-modal" onclick="closeModal('add-item-modal')">&times;</span>
            <h3>Add New Stock / Item</h3>
            <div style="padding: 20px; text-align: center; color: var(--secondary-color);">
                [Stock Entry Form Will Load Here]
            </div>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>
</html>
