<?php
include "connection.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";

// ✅ د مکتوب ثبتول
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save'])) {
    $letter_number  = trim($_POST['letter_number']);
    $title          = trim($_POST['title']);
    $source         = trim($_POST['source']);
    $receiver       = trim($_POST['receiver']);
    $letter_date_he = trim($_POST['letter_date_he']);
    $letter_date_sh = trim($_POST['letter_date_sh']);
    $status         = trim($_POST['status']); // ✅ نوي فیلډ

    $file_path = "";
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . preg_replace("/[^a-zA-Z0-9\.-]/", "_", basename($_FILES["file"]["name"]));
        $file_path = $targetDir . $fileName;

        if (!move_uploaded_file($_FILES["file"]["tmp_name"], $file_path)) $file_path = "";
    }

    $stmt = $conn->prepare("INSERT INTO letters (letter_number, title, source, receiver, letter_date_he, letter_date_sh, status, file_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $letter_number, $title, $source, $receiver, $letter_date_he, $letter_date_sh, $status, $file_path);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ ستونزه پېښه شوه، مهرباني وکړئ بیا هڅه وکړئ.</div>";
    }
}

// ✅ پیغام د ریډایرکشن وروسته
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "<div class='alert alert-success fw-bold text-center'>✅ مکتوب په بریالیتوب سره ثبت شو!</div>";
}

// ✅ pagination
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// د ټولو ریکارډونو شمېر
$count_sql = "SELECT COUNT(*) as total FROM letters";
$stmt = $conn->prepare($count_sql);
$stmt->execute();
$count_result = $stmt->get_result();
$total_rows = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// د ډیټا راوړل
$sql = "SELECT * FROM letters ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ps" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>د مکتوبونو ثبت او لیست</title>
    <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons-1.13.1/">
    <link rel="stylesheet" href="css/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: "Noto Nastaliq Urdu", serif;
            background-color: #f4f6f9;
        }

        .form-section {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
        }

        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
            word-wrap: break-word;
        }

        h3.section-title {
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 15px;
        }

        footer {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            padding: 25px 0;
            margin-top: 40px;
        }

        footer a {
            color: white;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media(max-width:768px) {
            .table-responsive {
                font-size: 0.85rem;
            }

            .form-section .row>[class*='col-'] {
                margin-bottom: 15px;
            }
        }

        strong {
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-0">
        <div class="container-fluid d-flex justify-content-between shadow bg-primary align-items-center">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="general_logo_png_and_transperance.png" alt="لوګو" style="height:60px; width:auto; object-fit:contain;">
                <marquee class="text-white">ارشیف مدیریتي سیستم</marquee>
            </a>
            <h5 style="color: white; font-weight: bold;"><?php echo "Welcome Admin: " . $_SESSION['username']; ?></h5>
            <a class="btn btn-danger fw-bold" href="logout.php" onclick="return confirmlogout()">
                <i class="bi bi-box-arrow-right"></i> وتل
            </a>
        </div>
    </nav>

    <header class="text-center mt-3 py-4 bg-primary text-white shadow-sm">
        <h2 class="fw-bold mb-1">د شیخ زاید پوهنتون</h2>
        <h5 class="mb-0">د آرشیف عمومي مدیریت ډیتابیس سیستم</h5>
    </header>

    <div class="container mt-4">
        <?= $message ?>

        <!-- د نوي مکتوب ثبتول -->
        <div class="form-section">
            <h3 class="section-title fw-bold text-center">➕ د نوي مکتوب ثبتول</h3>
            <hr>
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب شمېره <strong class="text-danger">*</strong></label>
                        <input type="text" name="letter_number" class="form-control" placeholder="د مکتوب شمیره ولیکئ"  required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب موضوع <strong class="text-danger">*</strong></label>
                        <input type="text" name="title" class="form-control" placeholder="د مکتوب موضوع..."  required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب مرجع <strong class="text-danger">*</strong></label>
                        <input type="text" name="source" class="form-control" placeholder="د صادرولو مرجع...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">تسلیم کوونکی مرجع <strong class="text-danger">*</strong></label>
                        <input type="text" name="receiver" class="form-control"  placeholder="د تسلیم کوونکی نوم...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب ه ق نېټه</label>
                        <input type="text" name="letter_date_he" class="form-control"  placeholder="1447/6/24">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب ه ش نېټه</label>
                        <input type="text" name="letter_date_sh" class="form-control" placeholder="1404/3/18">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب حالت <strong class="text-danger">*</strong></label>
                        <select name="status" class="form-select" required>
                            <option value="" class="fw-bold" disabled selected>حالت انتخاب کړئ</option>
                            <option value="لېږل شوی مکتوب" class="fw-bold">لېږل شوی مکتوب</option>
                            <option value="رالېږل شوی مکتوب" class="fw-bold">رالېږل شوی مکتوب</option>
                        </select>
                    </div>



                    <div class="col-md-6">
                        <label class="form-label fw-bold">د مکتوب فایل <strong class="text-danger">*</strong></label>
                        <input type="file" name="file" class="form-control">
                    </div>
                </div>
                <div class="text-center mt-3">
                    <button type="submit" name="save" class="btn fw-bold w-50 btn-success px-4">
                        <i class="bi bi-save"></i> د مکتوب ثبتول
                    </button>
                </div>
            </form>
        </div>

        <!-- د مکتوبونو لست -->
        <div class="form-section">
            <h3 class="section-title text-center">📜 د مکتوبونو لست</h3>

            <div class="btn mb-4 btn-dark fw-bold">
                <p>د ټولو مکتوبونو شمېر</p>
                <hr>
                <?php
                $selectQuery = "SELECT COUNT(*) FROM letters";
                $resultCount = mysqli_query($conn, $selectQuery);
                $rowCount = mysqli_fetch_array($resultCount);
                echo $rowCount[0];
                ?>
            </div>

            <input type="text" id="searchInput" class="form-control p-3 fw-bold mb-3" placeholder="د مکتوب شمېره، موضوع یا حالت ولیکئ...">

            <div class="table-responsive">
                <table class="table table-bordered table-hover bg-white shadow-sm">
                    <thead class="table-dark text-center">
                        <tr>
                            <th class="fw-bold">د مکتوب شمېره</th>
                            <th class="fw-bold">مکتوب موضوع</th>
                            <th class="fw-bold">د مکتوب مرجع</th>
                            <th class="fw-bold">تسلیم کوونکی</th>
                            <th class="fw-bold">د مکتوب ه ق نېټه</th>
                            <th class="fw-bold">د مکتوب ه ش نېټه</th>
                            <th class="fw-bold">د مکتوب حالت</th>
                            <th class="fw-bold">د مکتوب فایل</th>
                            <th class="fw-bold">عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="lettersTable">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="text-center">
                                <td><?= htmlspecialchars($row['letter_number']) ?></td>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= htmlspecialchars($row['source']) ?></td>
                                <td><?= htmlspecialchars($row['receiver']) ?></td>
                                <td><?= htmlspecialchars($row['letter_date_he']) ?></td>
                                <td><?= htmlspecialchars($row['letter_date_sh']) ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td>
                                    <?php if ($row['file_path']): ?>
                                        <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-sm btn-primary">فایل وګوره</a>
                                    <?php else: ?>
                                        ❌
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- عملیات دلته اضافه کړئ -->
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- ✅ pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mt-3" id="paginationLinks">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?>">Prev</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>


<footer class="text-center text-white py-4 mt-5 w-100" style="background: linear-gradient(135deg,#0d6efd,#6610f2);">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">🖥️ د آرشیف مدیریتي سیستم</h5>
                <p>د شیخ زاید پوهنتون د آرشیف عمومي مدیریت لپاره جوړ شوی سیسټم</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">📞 اړیکې</h5>
                <p>
                    تلیفون: 
                    <a href="tel:0776171950" class="text-warning fw-bold text-decoration-none">0776171950</a>
                </p>
                <p>
                    ایمیل: 
                    <a href="mailto:amirkhanniazai89@gmail.com" class="text-warning text-decoration-none">
                        amirkhanniazai89@gmail.com
                    </a>
                </p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">🌐 ټولنیزې شبکې</h5>

                <!-- ټولنیزې شبکې په یوه رو کې -->
                <div class="d-flex justify-content-center mb-3">
                
                    <a href="https://wa.me/93770466840" target="_blank" class="mx-4 text-white fs-2">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="https://facebook.com/SZU-khost" target="_blank" class="text-white fs-2">
                        <i class="bi bi-facebook"></i>
                    </a>
                </div>

                <!-- ایمیلونه په دوو کالمونو کې -->
                <div class="row">
                    <div class="col-6">
                        <a href="mailto:info@szu.edu.af" class="d-block text-white text-decoration-none">
                            <i class="bi bi-envelope-fill me-2"></i> info@szu.edu.af
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="mailto:chancellor@szu.edu.af" class="d-block text-white text-decoration-none">
                            <i class="bi bi-envelope-paper-fill me-2"></i> chancellor@szu.edu.af
                        </a>
                    </div>
                </div>
            </div>

            <hr>
        </div>
        <p class="mt-3 mb-0 small">© <?= date("Y") ?> ټول حقونه خوندي دي | SZU KHOST</p>
    </div>
</footer>

    <script>
        function confirmlogout() {
            return confirm("ایا غواړئ چې له سیستم څخه ووځئ؟");
        }

        $(document).ready(function() {
            // لومړی load د ټولو ریکارډونو
            fetch_data(1, '');

            function fetch_data(page, query) {
                $.ajax({
                    url: "fetch_letters.php",
                    method: "GET",
                    data: {
                        page: page,
                        search: query
                    },
                    success: function(data) {
                        var obj = JSON.parse(data);
                        $("#lettersTable").html(obj.table);
                        $("#paginationLinks").html(obj.pagination);
                    }
                });
            }

            // live search
            $("#searchInput").on("keyup", function() {
                var query = $(this).val();
                fetch_data(1, query);
            });

            // pagination click
            $(document).on("click", ".page-link", function(e) {
                e.preventDefault();
                var page = $(this).data("page");
                var query = $("#searchInput").val();
                fetch_data(page, query);
            });
        });

    

    </script>
</body>

</html>