<?php
include "connection.php";
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Total rows
$count_sql = "SELECT COUNT(*) as total FROM letters";
$stmt = $conn->prepare($count_sql);
$stmt->execute();
$count_result = $stmt->get_result();
$total_rows = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch data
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
    <title>د مکتوبونو لیست</title>
    <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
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
            padding: 20px;
            margin-bottom: 30px;
        }

        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
        }

        h4.section-title {
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 15px;
        }

        footer {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            padding: 25px 0;
        }

        footer a {
            color: white;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 767px) {
            .navbar-brand img {
                height: 40px;
            }

            header h2 {
                font-size: 1.5rem;
            }

            header h5 {
                font-size: 1rem;
            }

            .table th,
            .table td {
                font-size: 0.8rem;
                padding: 0.4rem;
            }

            .section-title {
                font-size: 1.1rem;
            }

            footer .col-md-4 {
                margin-bottom: 15px;
            }
        }




        .logo-img {
            height: 50px;
            /* default height */
            max-height: 50px;
        }

        @media (max-width: 767px) {
            .logo-img {
                height: 40px;
                /* موبایل لپاره کوچنی لوګو */
            }

            marquee {
                display: none;
                /* موبایل کې پټ کړئ */
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-0">
        <div class="container-fluid d-flex justify-content-between align-items-center shadow">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="general_logo_png_and_transperance.png" alt="لوګو" class="logo-img me-2">
                <marquee class="text-white d-none d-md-block" behavior="scroll" direction="left">
                    ارشیف مدیریتي سیستم
                </marquee>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between d-flex" id="navbarContent">
                <span class="navbar-text text-white  me-3 fw-bold">
                    <?php echo "Welcome User: " . $_SESSION['username']; ?>
                </span>
                <a class="btn btn-danger fw-bold" href="logout.php" onclick="return confirmlogout()">
                    <i class="bi bi-box-arrow-right"></i> وتل
                </a>
            </div>
        </div>
    </nav>

    <header class="text-center mt-3 py-4 bg-primary text-white shadow-sm">
        <h2 class="fw-bold mb-1">د شیخ زاید پوهنتون</h2>
        <h5 class="mb-0">د آرشیف عمومي مدیریت ډیتابیس سیستم</h5>
    </header>

    <div class="container mt-4">
        <div class="form-section">
            <h4 class="section-title text-center">📜 د مکتوبونو لست</h4>
            <input type="text" id="searchInput" class="form-control p-2 fw-bold mb-3" placeholder="د مکتوب شمېره یا موضوع ولیکئ...">

            <div class="table-responsive">
                <table class="table table-bordered table-hover bg-white shadow-sm">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>شمېره</th>
                            <th>موضوع</th>
                            <th>مرجع</th>
                            <th>تسلیم کوونکی</th>
                            <th>ه ق نېټه</th>
                            <th>ه ش نېټه</th>
                            <th>فایل</th>
                        </tr>
                    </thead>
                    <tbody id="lettersTable">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['letter_number']) ?></td>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= htmlspecialchars($row['source']) ?></td>
                                <td><?= htmlspecialchars($row['receiver']) ?></td>
                                <td><?= htmlspecialchars($row['letter_date_he']) ?></td>
                                <td><?= htmlspecialchars($row['letter_date_sh']) ?></td>
                                <td>
                                    <?php if ($row['file_path']): ?>
                                        <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-sm btn-primary">وګوره</a>
                                    <?php else: ?>
                                        ❌
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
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

    <footer class="text-center text-white py-4 mt-5 w-100">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">🖥️ آرشیف مدیریتي سیستم</h5>
                    <p>د شیخ زاید پوهنتون د آرشیف عمومي مدیریت لپاره جوړ شوی سیسټم</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">📞 اړیکې</h5>
                    <p>تلیفون: <a href="tel:0776171950" class="text-warning fw-bold text-decoration-none">0776171950</a></p>
                    <p>ایمیل: <a href="mailto:amirkhanniazai89@gmail.com" class="text-warning text-decoration-none">amirkhanniazai89@gmail.com</a></p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">🌐 ټولنیزې شبکې</h5>
                    <!-- YouTube -->
                    <a href="https://www.youtube.com/@SZU-khost" target="_blank" class="me-3 text-white fs-3">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <!-- X / Twitter -->
                    <a href="https://twitter.com/SZU_khost" target="_blank" class="me-3 text-white fs-3">
                        <i class="bi bi-x"></i>
                    </a>
                    <!-- WhatsApp -->
                    <a href="https://wa.me/93787485538" target="_blank" class="me-3 text-white fs-3">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <!-- Facebook -->
                    <a href="https://facebook.com/SZU-khost" target="_blank" class="me-3 text-white fs-3">
                        <i class="bi bi-facebook"></i>
                    </a>
                </div>
            </div>
            <p class="mt-3 mb-0 small">© <?= date("Y") ?> ټول حقونه خوندي دي | SZU KHOST</p>
        </div>
    </footer>

    <script src="bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmlogout() {
            return confirm("ایا غواړې له سیسټم څخه ووځې؟");
        }

        $(document).ready(function() {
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

            $("#searchInput").on("keyup", function() {
                fetch_data(1, $(this).val());
            });

            $(document).on("click", ".page-link", function(e) {
                e.preventDefault();
                fetch_data($(this).data("page"), $("#searchInput").val());
            });
        });
    </script>
</body>

</html>