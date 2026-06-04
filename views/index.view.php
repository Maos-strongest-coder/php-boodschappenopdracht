<?php require __DIR__ . '/../partials/header.php' ?>
    <?php require __DIR__ . '/../partials\nav.php' ?>

    <h2>Grocery list</h2>

    <table id="groceryList">
        <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
        
        <?php foreach ($groceries as $item): ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td class="itemPrice"><?= number_format($item['itemPrice'], 2) ?></td>
            <td><input class="itemQuantity" type="number" value="<?= $item['itemQuantity'] ?>"></td>
            <td class="itemTotalCost"><?= number_format($item['itemTotalCost'], 2) ?></td>
        </tr> 
        <?php endforeach;?>
        
        <tr>
            <td colspan="3"><b>Total</b></td>
            <td id="totalCost"><?= number_format($totalCost, 2)?></td>
        </tr>

    </table>
    <script src="script.js"></script>
<?php require __DIR__ . '/../partials/footer.php' ?>