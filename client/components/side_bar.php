<?php
if (session_status() === PHP_SESSION_NONE) session_start();

include_once(__DIR__ . '/../conf/config.php');
include_once(__DIR__ . '/../conf/checklogin.php');
check_login();

$current_page = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? null;

// Fetch privileges for current user (NO user_type filter)
$stmt = $mysqli->prepare("
  SELECT p.*
  FROM privileges p
  JOIN user_privileges up ON up.privilege_id = p.id
  WHERE up.user_id = ?
  ORDER BY p.menu_order ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_privs = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Group by parent_code
$menus = [];
foreach ($user_privs as $priv) {
  $parent = $priv['parent_code'] ?: 'root';
  $menus[$parent][] = $priv;
}

// Render menu
function renderMenu($parent, $menus, $current_page) {
  if (!isset($menus[$parent])) return;

  foreach ($menus[$parent] as $item) {
    $is_active = ($current_page === $item['code']) ? 'active' : '';
    $has_children = isset($menus[$item['code']]);

    if ($item['is_menu']) {
      echo '<li class="menu-item">';
      echo '<a href="javascript:void(0);" class="menu-link menu-toggle">';
      echo '<i class="menu-icon tf-icons ri-folder-2-line"></i>';
      echo '<div>' . htmlspecialchars($item['name']) . '</div>';
      echo '</a>';
      echo '<ul class="menu-sub">';
      renderMenu($item['code'], $menus, $current_page);
      echo '</ul>';
      echo '</li>';
    } else {
      echo '<li class="menu-item ' . $is_active . '">';
      echo '<a href="' . htmlspecialchars($item['code']) . '" class="menu-link">';
      echo '<div>' . htmlspecialchars($item['name']) . '</div>';
      echo '</a>';
      echo '</li>';
    }
  }
}
?>

<ul class="menu-inner py-1">
  <?php renderMenu('root', $menus, $current_page); ?>
</ul>
