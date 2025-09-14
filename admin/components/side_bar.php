<?php 
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {   
    session_start(); 
}  

include_once(__DIR__ . '/../conf/config.php');      // $mysqli
include_once(__DIR__ . '/../conf/checklogin.php');  // login check

check_login();  

$current_page = basename($_SERVER['PHP_SELF']); 
$admin_id = $_SESSION['admin_id'] ?? null;  

// Fetch admin privileges
$stmt = $mysqli->prepare("
   SELECT p.* 
   FROM privileges p 
   JOIN admin_privileges ap ON ap.privilege_id = p.id 
   WHERE ap.admin_id = ? 
   ORDER BY p.menu_order ASC
"); 

$stmt->bind_param("i", $admin_id); 
$stmt->execute(); 
$result = $stmt->get_result(); 
$admin_privs = $result->fetch_all(MYSQLI_ASSOC); 
$stmt->close();  

// Group privileges by parent_code
$menus = []; 
foreach ($admin_privs as $priv) {   
    $parent = $priv['parent_code'] ?? 'root';   
    $menus[$parent][] = $priv; 
}  

// Recursive menu rendering (collapsed by default)
function renderMenu($parent, $menus, $current_page) {   
    if (!isset($menus[$parent])) return;    

    foreach ($menus[$parent] as $item) {     
        $is_active = ($current_page === $item['code']) ? 'active' : '';     
        $has_children = isset($menus[$item['code']]);      

        if ($item['is_menu']) {       
            // Render collapsible menu group (collapsed by default)       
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
            // Render individual page link       
            echo '<li class="menu-item ' . $is_active . '">';       
            echo '<a href="' . htmlspecialchars($item['code']) . '" class="menu-link">';       
            echo '<div>' . htmlspecialchars($item['name']) . '</div>';       
            echo '</a>';       
            echo '</li>';     
        }   
    } 
} 
?>  

<!-- Sidebar Menu -->
<style>
.menu-inner {
    max-height: 100vh;       /* Full viewport height */
    overflow-y: auto;        /* Enable vertical scrolling */
    overflow-x: hidden;      /* Hide horizontal scrollbar */
    padding-right: 6px;      /* Prevent cut-off */
}

/* Optional: nice thin scrollbar */
.menu-inner::-webkit-scrollbar {
    width: 6px;
}
.menu-inner::-webkit-scrollbar-track {
    background: transparent;
}
.menu-inner::-webkit-scrollbar-thumb {
    background-color: rgba(0,0,0,0.2);
    border-radius: 10px;
}
</style>

<ul class="menu-inner py-1">
   <?php renderMenu('root', $menus, $current_page); ?> 
</ul>
