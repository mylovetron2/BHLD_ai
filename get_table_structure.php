<?php
include("db.php");

echo "=== BẢNG bhld_ctu ===\n";
$result = mysqli_query($con, "DESCRIBE bhld_ctu");
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}

echo "\n=== BẢNG bhld_ctct ===\n";
$result = mysqli_query($con, "DESCRIBE bhld_ctct");
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
