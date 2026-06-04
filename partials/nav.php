<nav>
        <?php if (urlIs('/')): ?>
                <span class="bold">Grocery List</span>
        <?php else: ?>
                <a href="/" class="normal>">Grocery list</a>
        <?php endif; ?> 
        
        ||

        <?php if (urlIs('/create')): ?>
                <span class="bold">Add Item</span>
        <?php else: ?>
                <a href="/create" class="normal>">Add Item</a>
        <?php endif; ?>        
</nav>