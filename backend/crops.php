<?php while($row = $result->fetch_assoc()){ ?>

<div class="card">

<h4><?php echo $row['crop_name']; ?></h4>

<form action="order.php" method="POST">

<!-- ✅ THIS LINE FIXES YOUR ERROR -->
<input type="hidden" name="crop_id" value="<?php echo $row['id']; ?>">

Name:<br>
<input type="text" name="buyer_name" required><br>

Phone:<br>
<input type="text" name="phone" required><br>

Quantity:<br>
<input type="number" name="quantity" required><br><br>

<button type="submit">Order Now</button>

</form>

</div>

<?php } ?>