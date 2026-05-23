<?php
include "connection.php";
session_start();

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search != '') {
    // ✅ ټکي په space سره ویشو
    $keywords = explode(" ", $search);

    $where = [];
    $params = [];
    $types = "";

    foreach ($keywords as $word) {
        $word = "%$word%";
        $where[] = "(letter_number COLLATE utf8mb4_general_ci LIKE ? 
                     OR title COLLATE utf8mb4_general_ci LIKE ? 
                     OR status COLLATE utf8mb4_general_ci LIKE ? 
                     OR source COLLATE utf8mb4_general_ci LIKE ? 
                     OR receiver COLLATE utf8mb4_general_ci LIKE ?)";
        $params[] = $word;
        $params[] = $word;
        $params[] = $word;
        $params[] = $word;
        $params[] = $word;
        $types .= "sssss";
    }

    $where_sql = implode(" AND ", $where);

    // د ریکارډونو شمېر
    $count_sql = "SELECT COUNT(*) as total FROM letters WHERE $where_sql";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param($types, ...$params);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_rows = $count_result->fetch_assoc()['total'];

    // اصلي ریکارډونه
    $sql = "SELECT * FROM letters WHERE $where_sql ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);

    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";

    $stmt->bind_param($types, ...$params);

} else {
    // ✅ که سرچ نه وي
    $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM letters");
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_rows = $count_result->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT * FROM letters ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

// ✅ جدول جوړول
$table = '';
while ($row = $result->fetch_assoc()) {
    if (!empty($row['file_path']) && file_exists($row['file_path'])) {
        $fileLink = "<a href='{$row['file_path']}' download class='btn btn-sm btn-primary'>
                        <i class='bi bi-download'></i> ډاونلوډ
                     </a>";
    } else {
        $fileLink = "<span class='text-muted'></span>";
    }

    $table .= "<tr class='text-center'>
                <td>".htmlspecialchars($row['letter_number'])."</td>
                <td>".htmlspecialchars($row['title'])."</td>
                <td>".htmlspecialchars($row['source'])."</td>
                <td>".htmlspecialchars($row['receiver'])."</td>
                <td>".htmlspecialchars($row['letter_date_he'])."</td>
                <td>".htmlspecialchars($row['letter_date_sh'])."</td>
                <td>".htmlspecialchars($row['status'])."</td>
                <td>$fileLink</td>";

    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $table .= "<td>
                      <a href='edit_letter.php?id={$row['id']}' class='btn btn-sm btn-warning'>
                          <i class='bi bi-pencil-square'></i> 
                      </a>
                      <a href='delete_letter.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"ایا ډاډه یی چې دا مکتوب حذف کړې؟\")'>
                          <i class='bi bi-trash'></i> 
                      </a>
                   </td>";
    }

    $table .= "</tr>";
}

// ✅ pagination
$total_pages = ceil($total_rows / $limit);
$pagination = '';

if ($total_pages > 1) {
    $pagination .= '<li class="page-item '.($page<=1?'disabled':'').'"><a class="page-link" data-page="'.($page-1).'" href="#">Prev</a></li>';
    for ($i=1;$i<=$total_pages;$i++) {
        $pagination .= '<li class="page-item '.($page==$i?'active':'').'"><a class="page-link" data-page="'.$i.'" href="#">'.$i.'</a></li>';
    }
    $pagination .= '<li class="page-item '.($page>=$total_pages?'disabled':'').'"><a class="page-link" data-page="'.($page+1).'" href="#">Next</a></li>';
}

echo json_encode([
    'table' => $table,
    'pagination' => $pagination
]);
?>