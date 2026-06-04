<?php require __DIR__ . '/../partials/header.php' ?>

    <?php require __DIR__ . '/../partials\nav.php' ?>
    
    <h2>Add Item</h2>

    <form method="POST">
        <div class="formData">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <?php if (isset($errors['name'])): ?>
                <p class="error"><?php echo $errors['name'] ?></p>
            <?php endif; ?>
            <br>
        </div>
        <div class="formData">
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" step="1" required>
            <?php if (isset($errors['quantity'])): ?>
                <p class="error"><?php echo $errors['quantity'] ?></p>
            <?php endif; ?>
            <br>
        </div>
        <div class="formData">
            <label for="item_price">Item price:</label>
            <input type="number" id="item_price" name="price" min="0" step="0.01" placeholder="0.00" required>
            <?php if (isset($errors['price'])): ?>
                <p class="error"><?php echo $errors['price'] ?></p>
            <?php endif; ?> 
            <br>
        </div>

        <button type="submit">Add item</button>

    </form>
<?php require __DIR__ . '/../partials/footer.php' ?>