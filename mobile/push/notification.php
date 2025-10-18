<?php SESSION_START(); 

include_once '../php/config.php';
// include_once 'notconfig.php';

// $database = new Database();
// $db = $database->getConnection();

// $notification = new Notification($db);

// $array=array(); 
// $notification->unique_id = $_SESSION['unique_id'];
// $result = $notification->getNotificationByUser(); 
// $totalNotification = 0;
// while ($userNotification = $result->fetch_assoc()) { 
//     $q = mysqli_query($conn, "SELECT* FROM users WHERE unique_id = '{$userNotification['unique_id']}'");
//     $user = mysqli_fetch_assoc($q);		
//     $data['title'] = $user['uname'];
//     $data['message'] = $userNotification['not_text'];
//     $data['icon'] = `../../sources/profiles/{$user['p_image']}`;
//     $data['url'] = '.../notification.php';
// }
// $array['result'] = true;
// echo json_encode($array);
?>