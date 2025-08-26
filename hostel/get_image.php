<?php
include('includes/config.php');
$roomid = $_POST['roomid'];
$query = "SELECT room_image FROM rooms WHERE room_no=?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('i', $roomid);
$stmt->execute();
$stmt->bind_result($room_image);
$stmt->fetch();
$stmt->close();
if ($room_image) {
	echo '<img src="admin/uploads/' . $room_image . '" alt="Room Image" class="img-responsive" style="max-width: 50%; height: auto;">';
} else {
	echo 'No image available';
}